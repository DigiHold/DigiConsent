// Global Privacy Control, Do Not Sell or Share link, Consent Mode options: real browser runs on the wp-env site.
// Usage: export NODE_PATH=~/Documents/GitHub/DigiBlocks/node_modules
//        node docs/tests/gpc-flow.cjs http://localhost:8892
// It changes the DigiConsent settings of the test site and puts the stored ones back at the end.
const { chromium } = require('playwright');
const { execFileSync } = require('child_process');

const base = process.argv[2] || 'http://localhost:8892';
const container = process.env.WP_CLI_CONTAINER || 'wp-env-digicommerce-138356ea-cli-1';
const results = [];

function wp(...args) {
	return execFileSync('docker', ['exec', container, 'wp', ...args], { encoding: 'utf8', stdio: ['ignore', 'pipe', 'ignore'] }).trim();
}

function php(code) {
	return wp('eval', code);
}

function check(name, ok, detail = '') {
	results.push({ name, ok: !!ok });
	console.log(`${ok ? 'PASS' : 'FAIL'} ${name}${detail ? ' (' + detail + ')' : ''}`);
}

// Merge values into the stored settings, one category key at a time when given.
function setSettings(values, categories = {}) {
	const payload = JSON.stringify({ values, categories }).replace(/'/g, "\\'");
	php(`$p = json_decode('${payload}', true); $s = get_option('digiconsent_settings'); foreach ($p['values'] as $k => $v) { $s[$k] = $v; } foreach ($p['categories'] as $c => $f) { foreach ($f as $k => $v) { $s['cookie_categories'][$c][$k] = $v; } } update_option('digiconsent_settings', $s);`);
}

async function visitor(browser, { gpc = false, cookies = [] } = {}) {
	const context = await browser.newContext({ extraHTTPHeaders: gpc ? { 'Sec-GPC': '1' } : {} });
	if (gpc) {
		await context.addInitScript(() => Object.defineProperty(Navigator.prototype, 'globalPrivacyControl', { get: () => true }));
	}
	if (cookies.length) {
		await context.addCookies(cookies.map((c) => ({ ...c, url: base })));
	}
	const page = await context.newPage();
	const errors = [];
	page.on('pageerror', (e) => errors.push(e.message));
	// Third party trackers are not needed to test the consent logic.
	await page.route(/connect\.facebook\.net|googletagmanager\.com|google-analytics\.com/, (route) => route.abort());
	return { context, page, errors };
}

async function consentCookie(context) {
	const cookie = (await context.cookies(base)).find((c) => c.name === 'digiconsent_consent');
	return cookie ? JSON.parse(decodeURIComponent(cookie.value)) : null;
}

async function settled(page) {
	await page.waitForFunction(() => window.DigiConsent && document.readyState === 'complete');
	await page.waitForTimeout(600);
}

(async () => {
	const stored = wp('option', 'get', 'digiconsent_settings', '--format=json');
	const pages = [];
	const browser = await chromium.launch();

	try {
		setSettings(
			{ consent_behavior: 'notice-only', enable_geolocation: '', gpc_enabled: true, gpc_scope: 'everywhere', dns_footer_link: false, enable_gcm: false, log_consent: true },
			{ marketing: { enabled: true, sale_share: true } }
		);

		// 1. No signal: the pixel waits for the banner script, then loads.
		{
			const { context, page, errors } = await visitor(browser);
			const html = await (await page.request.get(base + '/')).text();
			check('no signal: pixel printed blocked when no choice is saved', /type="text\/plain" data-category="marketing"/.test(html));
			await page.goto(base + '/');
			await settled(page);
			check('no signal: pixel loads after the script', await page.evaluate(() => typeof window.fbq === 'function'));
			check('no signal: no page error', errors.length === 0, errors.join(' | '));
			await context.close();
		}

		// 2. Signal sent: the pixel never loads, the panel says why, Accept all keeps marketing off and the log says GPC.
		{
			const before = Number(php('global $wpdb; echo $wpdb->get_var("SELECT MAX(id) FROM {$wpdb->prefix}digiconsent_consent_log");')) || 0;
			const { context, page, errors } = await visitor(browser, { gpc: true });
			await page.goto(base + '/');
			await settled(page);
			check('signal: pixel stays blocked', await page.evaluate(() => typeof window.fbq === 'undefined' && !!document.querySelector('script[type="text/plain"][data-category="marketing"]')));
			check('signal: analytics still load (not sold or shared)', await page.evaluate(() => !document.querySelector('script[type="text/plain"][data-category="analytics"]')));
			await page.click('#digiconsent-cookie-banner [data-action="settings"]');
			const state = await page.evaluate(() => {
				const box = document.querySelector('#digiconsent-settings-modal [data-category="marketing"]');
				return { checked: box.checked, disabled: box.disabled, notice: !document.querySelector('.digiconsent-gpc-notice').hidden };
			});
			check('signal: marketing switch off and locked in the panel', !state.checked && state.disabled);
			check('signal: panel says the signal was honored', state.notice);
			await page.click('#digiconsent-settings-modal .digiconsent-btn-accept');
			await page.waitForTimeout(1500);
			const cookie = await consentCookie(context);
			check('signal: Accept all saves marketing off', cookie && cookie.categories.marketing === false && cookie.categories.analytics === true && cookie.gpc === true);
			const row = php(`global $wpdb; echo $wpdb->get_var("SELECT consent_data FROM {$wpdb->prefix}digiconsent_consent_log WHERE id > ${before} ORDER BY id DESC LIMIT 1");`);
			check('signal: the log marks the answer GPC with marketing off', /"gpc":true/.test(row) && /"marketing":false/.test(row), row.slice(0, 160));
			check('signal: no page error', errors.length === 0, errors.join(' | '));
			await context.close();
		}

		// 3. A choice saved before the signal granted marketing: the signal wins.
		{
			const value = encodeURIComponent(JSON.stringify({ categories: { necessary: true, analytics: true, marketing: true, functional: true }, version: '1.0', timestamp: new Date().toISOString(), action: 'accept', policy_version: '1.0' }));
			const { context, page } = await visitor(browser, { gpc: true, cookies: [{ name: 'digiconsent_consent', value }] });
			const html = await (await page.request.get(base + '/')).text();
			check('old yes plus signal: pixel printed blocked', /type="text\/plain" data-category="marketing"/.test(html));
			await page.goto(base + '/');
			await settled(page);
			check('old yes plus signal: pixel never loads', await page.evaluate(() => typeof window.fbq === 'undefined'));
			await context.close();
		}

		// 4. Signal off in the settings: everything as before.
		{
			setSettings({ gpc_enabled: false });
			const { context, page } = await visitor(browser, { gpc: true });
			await page.goto(base + '/');
			await settled(page);
			check('setting off: the signal is ignored', await page.evaluate(() => typeof window.fbq === 'function'));
			await context.close();
			setSettings({ gpc_enabled: true });
		}

		// 5. Footer link, shortcode and block open the panel with marketing off.
		{
			setSettings({ dns_footer_link: true, dns_link_text: 'Do Not Sell or Share My Personal Information' });
			const shortcode = wp('post', 'create', '--post_type=page', '--post_status=publish', '--post_title=DNS shortcode', '--post_content=[digiconsent_do_not_sell text="Opt out here"]', '--porcelain');
			const block = wp('post', 'create', '--post_type=page', '--post_status=publish', '--post_title=DNS block', '--post_content=<!-- wp:digiconsent/do-not-sell {"text":"Block opt out"} /-->', '--porcelain');
			pages.push(shortcode, block);

			const value = encodeURIComponent(JSON.stringify({ categories: { necessary: true, analytics: true, marketing: true, functional: true }, version: '1.0', timestamp: new Date().toISOString(), action: 'accept', policy_version: '1.0' }));
			const { context, page, errors } = await visitor(browser, { cookies: [{ name: 'digiconsent_consent', value }] });
			await page.goto(base + '/');
			await settled(page);
			check('footer link printed', await page.locator('.digiconsent-dns-footer a[data-digiconsent-do-not-sell]').count() === 1);
			check('accepted visitor: pixel loaded', await page.evaluate(() => typeof window.fbq === 'function'));
			const before = Number(php('global $wpdb; echo $wpdb->get_var("SELECT MAX(id) FROM {$wpdb->prefix}digiconsent_consent_log");')) || 0;
			await Promise.all([page.waitForNavigation(), page.click('.digiconsent-dns-footer a')]);
			await settled(page);
			const state = await page.evaluate(() => {
				const modal = document.querySelector('#digiconsent-settings-modal');
				const box = modal.querySelector('[data-category="marketing"]');
				return { open: modal.style.display === 'block', marketing: box.checked, locked: box.disabled, analytics: modal.querySelector('[data-category="analytics"]').checked };
			});
			check('footer link: refusal saved, page reloaded, panel shows marketing off and analytics kept', state.open && !state.marketing && !state.locked && state.analytics);
			const cookie = await consentCookie(context);
			check('footer link: cookie holds marketing off and the pixel stopped', cookie && cookie.categories.marketing === false && cookie.categories.analytics === true && (await page.evaluate(() => typeof window.fbq === 'undefined')));
			const row = php(`global $wpdb; echo $wpdb->get_var("SELECT consent_data FROM {$wpdb->prefix}digiconsent_consent_log WHERE id > ${before} ORDER BY id DESC LIMIT 1");`);
			check('footer link: the log holds the answer do_not_sell', /"action":"do_not_sell"/.test(row), row.slice(0, 120));

			await page.goto(base + '/?page_id=' + shortcode);
			await settled(page);
			const sc = page.locator('.entry-content a[data-digiconsent-do-not-sell], .wp-block-post-content a[data-digiconsent-do-not-sell]');
			check('shortcode: link with its own text', (await sc.count()) === 1 && (await sc.textContent()) === 'Opt out here');
			await sc.click();
			check('shortcode: opens the panel', await page.evaluate(() => document.querySelector('#digiconsent-settings-modal').style.display === 'block'));

			await page.goto(base + '/?page_id=' + block);
			await settled(page);
			const bl = page.locator('p.wp-block-digiconsent-do-not-sell a[data-digiconsent-do-not-sell]');
			check('block: link with its own text', (await bl.count()) === 1 && (await bl.textContent()) === 'Block opt out');
			await bl.click();
			check('block: opens the panel', await page.evaluate(() => document.querySelector('#digiconsent-settings-modal').style.display === 'block'));
			check('links: no page error', errors.length === 0, errors.join(' | '));
			await context.close();
		}

		// 6. Consent Mode: defaults denied for advertising under the signal, and the two ads options.
		{
			setSettings({ enable_gcm: true, gcm_default_state: 'granted', gcm_url_passthrough: true, gcm_ads_data_redaction: true });
			const read = (page) =>
				page.evaluate(() =>
					(window.dataLayer || []).map((entry) => Array.from(entry)).filter((args) => args[0] === 'consent' || args[0] === 'set').map((args) => JSON.stringify(args))
				);
			for (const gpc of [false, true]) {
				const { context, page } = await visitor(browser, { gpc });
				await page.goto(base + '/');
				await settled(page);
				const calls = await read(page);
				const first = calls.find((c) => c.includes('"default"')) || '';
				const ads = gpc ? 'denied' : 'granted';
				check(`consent mode ${gpc ? 'with' : 'without'} signal: ad storage ${ads}, analytics granted`, first.includes(`"ad_storage":"${ads}"`) && first.includes('"analytics_storage":"granted"'), first);
				check(`consent mode ${gpc ? 'with' : 'without'} signal: url_passthrough and ads_data_redaction set`, calls.some((c) => c === '["set","url_passthrough",true]') && calls.some((c) => c === '["set","ads_data_redaction",true]'));
				await context.close();
			}
			setSettings({ gcm_url_passthrough: false, gcm_ads_data_redaction: false });
			const html = await (await (await browser.newContext()).request.get(base + '/')).text();
			check('consent mode options off: nothing set', !/url_passthrough|ads_data_redaction/.test(html));
		}

		// 7. Opt in: the signal still keeps marketing off after Accept on the banner.
		{
			setSettings({ consent_behavior: 'opt-in', enable_gcm: false });
			const { context, page } = await visitor(browser, { gpc: true });
			await page.goto(base + '/');
			await settled(page);
			await page.click('#digiconsent-cookie-banner [data-action="accept"]');
			await page.waitForTimeout(800);
			const cookie = await consentCookie(context);
			check('opt in plus signal: Accept keeps marketing off', cookie && cookie.categories.marketing === false && cookie.categories.analytics === true);
			check('opt in plus signal: pixel never loads', await page.evaluate(() => typeof window.fbq === 'undefined'));
			await context.close();
		}

		// 8. Marketing no longer marked as selling or sharing: the signal leaves it alone.
		{
			setSettings({ consent_behavior: 'notice-only' }, { marketing: { sale_share: false } });
			const { context, page } = await visitor(browser, { gpc: true });
			await page.goto(base + '/');
			await settled(page);
			check('category not sold or shared: pixel loads under the signal', await page.evaluate(() => typeof window.fbq === 'function'));
			await context.close();
		}
		// 10. Blocked files start in page order: an inline script that needs a file runs after it.
		{
			setSettings({ consent_behavior: 'notice-only', enable_geolocation: '', gpc_scope: 'everywhere', enable_gcm: false }, { marketing: { sale_share: true, head_scripts: '<script src="/wp-content/plugins/digiconsent/docs/tests/lib.js"></script><script>window.dcLibInit = window.dcLib ? "ok" : "missing";</script>' } });
			const { context, page, errors } = await visitor(browser);
			await page.goto(base + '/');
			await settled(page);
			check('script order: the inline script found the file loaded before it', (await page.evaluate(() => window.dcLibInit)) === 'ok', await page.evaluate(() => String(window.dcLibInit)));
			check('script order: no page error', errors.length === 0, errors.join(' | '));
			await context.close();
			setSettings({}, { marketing: { head_scripts: '' } });
		}

		// 11. Refusing marketing leaves the cookies of the site alone (trp_language starts like the pattern "tr").
		{
			const { context, page } = await visitor(browser, { cookies: [{ name: 'trp_language', value: 'fr_FR' }, { name: '_fbp', value: 'fb.1.1' }] });
			await page.goto(base + '/');
			await settled(page);
			await page.click('#digiconsent-cookie-banner [data-action="reject"]').catch(() => {});
			await page.waitForTimeout(1500);
			const names = (await context.cookies(base)).map((c) => c.name);
			check('cookie cleanup: the site cookie trp_language kept', names.includes('trp_language'));
			check('cookie cleanup: the Meta cookie _fbp deleted', !names.includes('_fbp'));
			await context.close();
		}

		// 12. The PHP API follows the header of the browser.
		{
			const cookie = JSON.stringify({ categories: { necessary: true, analytics: true, marketing: true, functional: true }, version: '1.0' }).replace(/"/g, '\\"');
			const answer = php(`$_COOKIE['digiconsent_consent'] = "${cookie}"; $a = DigiConsent_Consent::has_consent('marketing') ? 'yes' : 'no'; $_SERVER['HTTP_SEC_GPC'] = '1'; $b = DigiConsent_Consent::has_consent('marketing') ? 'yes' : 'no'; $c = DigiConsent_Consent::has_consent('analytics') ? 'yes' : 'no'; echo "$a $b $c";`);
			check('has_consent: marketing yes without the header, no with it, analytics still yes', answer === 'yes no yes', answer);
		}

		// 9. Signal limited to US states (location of DigiConsent Pro): honored in California, not in Florida.
		{
			setSettings({ consent_behavior: 'notice-only', enable_geolocation: '1', geolocation_type: '', gpc_scope: 'us_states', gpc_us_states: 'CA,CO', enable_gcm: true, gcm_default_state: 'granted' }, { marketing: { sale_share: true } });
			for (const [state, honored] of [['FL', false], ['CA', true], ['UNKNOWN', true]]) {
				const { context, page, errors } = await visitor(browser, { gpc: true });
				await page.route(/digiconsent\/v1\/config/, (route) =>
					route.fulfill({ contentType: 'application/json', body: JSON.stringify({ should_show: true, config: { consent_behavior: 'notice-only' }, detected: { country: 'US', state } }) })
				);
				await page.goto(base + '/');
				await settled(page);
				const loaded = await page.evaluate(() => typeof window.fbq === 'function');
				check(`US states, visitor in ${state}: signal ${honored ? 'honored' : 'not counted'}`, loaded === !honored);
				const regional = await page.evaluate(() => (window.dataLayer || []).map((e) => JSON.stringify(Array.from(e))).find((c) => c.includes('"region":["US-CA","US-CO"]')) || '');
				check(`US states, visitor in ${state}: Google gets the regional default for the listed states`, regional.includes('"ad_storage":"denied"'), regional);
				check(`US states, visitor in ${state}: no page error`, errors.length === 0, errors.join(' | '));
				await context.close();
			}

			// A Pro location rule for California with Consent Mode granted: a GPC browser gets one answer, denied.
			setSettings({ geolocation_type: 'custom_rules', location_rules: [{ target_type: 'us_states', us_states: 'CA', gcm_enabled: '1', gcm_default_state: 'granted' }] });
			const { context, page } = await visitor(browser, { gpc: true });
			await page.route(/digiconsent\/v1\/config/, (route) => route.fulfill({ contentType: 'application/json', body: JSON.stringify({ should_show: true, config: { consent_behavior: 'notice-only' }, detected: { country: 'US', state: 'CA' } }) }));
			await page.goto(base + '/');
			await settled(page);
			const californian = await page.evaluate(() => (window.dataLayer || []).map((e) => Array.from(e)).filter((a) => a[0] === 'consent' && a[1] === 'default' && a[2].region && a[2].region.includes('US-CA')).map((a) => a[2].ad_storage));
			check('location rule plus signal: every default for US-CA denies ads', californian.length >= 2 && californian.every((v) => v === 'denied'), JSON.stringify(californian));
			await context.close();
			setSettings({ geolocation_type: '', location_rules: [] });
		}
	} finally {
		await browser.close();
		for (const id of pages) {
			wp('post', 'delete', id, '--force');
		}
		php(`update_option('digiconsent_settings', json_decode('${stored.replace(/'/g, "\\'")}', true));`);
	}

	const failed = results.filter((r) => !r.ok).length;
	console.log(`\n${results.length - failed} passed, ${failed} failed`);
	process.exit(failed ? 1 : 0);
})();
