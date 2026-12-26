// Consent Mode options with the real gtag.js of Google: the visitor accepts analytics and refuses marketing.
// The measurement requests are caught and stopped, nothing reaches Google Analytics.
// Usage: export NODE_PATH=~/Documents/GitHub/DigiBlocks/node_modules
//        node docs/tests/consent-mode-ga4.cjs http://localhost:8892
const { chromium } = require('playwright');
const { execFileSync } = require('child_process');

const base = process.argv[2] || 'http://localhost:8892';
const container = process.env.WP_CLI_CONTAINER || 'wp-env-digicommerce-138356ea-cli-1';
const results = [];

function wp(...args) {
	return execFileSync('docker', ['exec', container, 'wp', ...args], { encoding: 'utf8', stdio: ['ignore', 'pipe', 'ignore'] }).trim();
}

function check(name, ok, detail = '') {
	results.push({ name, ok: !!ok });
	console.log(`${ok ? 'PASS' : 'FAIL'} ${name}${detail ? ' (' + detail + ')' : ''}`);
}

function setSettings(values) {
	const payload = JSON.stringify(values).replace(/'/g, "\\'");
	wp('eval', `$v = json_decode('${payload}', true); $s = get_option('digiconsent_settings'); foreach ($v as $k => $x) { $s[$k] = $x; } update_option('digiconsent_settings', $s);`);
}

async function session(browser, options) {
	setSettings({ consent_behavior: 'opt-in', enable_geolocation: '', enable_gcm: true, gcm_default_state: 'denied', gcm_url_passthrough: options, gcm_ads_data_redaction: options });
	const context = await browser.newContext();
	const page = await context.newPage();
	const hits = [];
	await page.route(/google-analytics\.com|analytics\.google\.com|googleadservices|doubleclick/, (route) => {
		hits.push(route.request().url());
		route.abort();
	});
	await page.route(/connect\.facebook\.net/, (route) => route.abort());
	await page.goto(base + '/?gclid=TESTCLICK123');
	await page.waitForFunction(() => window.DigiConsent);
	await page.click('#digiconsent-cookie-banner [data-action="settings"]');
	await page.evaluate(() => {
		document.querySelector('#digiconsent-settings-modal [data-category="analytics"]').checked = true;
		document.querySelector('#digiconsent-settings-modal [data-category="marketing"]').checked = false;
	});
	await page.click('#digiconsent-settings-modal .digiconsent-btn-secondary');
	await page.waitForTimeout(6000);
	const links = await page.evaluate(() => Array.from(document.querySelectorAll('a[href^="' + location.origin + '"]')).map((a) => a.href));
	// gtag.js adds the click id to internal links when the visitor follows one: hover them as a visitor would.
	const first = page.locator(`a[href^="${base}"]`).first();
	if (await first.count()) {
		await first.dispatchEvent('mousedown');
	}
	const decorated = await page.evaluate(() => Array.from(document.querySelectorAll('a[href^="' + location.origin + '"]')).some((a) => /gclid|_gl=/.test(a.href)));
	await context.close();
	return { hits, links, decorated };
}

(async () => {
	const stored = wp('option', 'get', 'digiconsent_settings', '--format=json');
	const browser = await chromium.launch();
	try {
		const on = await session(browser, true);
		const collect = on.hits.find((url) => /\/g\/collect/.test(url)) || '';
		check('options on: gtag.js measured the visit', !!collect, collect.slice(0, 120));
		check('options on: analytics granted, ads denied in the request (gcs=G101)', /[?&]gcs=G101/.test(collect), (collect.match(/gcs=[^&]*/) || [''])[0]);
		check('options on: internal links carry the ad click (url_passthrough)', on.decorated);

		const off = await session(browser, false);
		const collectOff = off.hits.find((url) => /\/g\/collect/.test(url)) || '';
		check('options off: gtag.js measured the visit', !!collectOff);
		check('options off: internal links left alone', !off.decorated);

		// A returning visitor: the saved choice must reach Google before the first measurement.
		setSettings({ consent_behavior: 'opt-in', enable_geolocation: '', enable_gcm: true, gcm_default_state: 'denied' });
		const context = await browser.newContext();
		const value = JSON.stringify({ categories: { necessary: true, analytics: true, marketing: false, functional: false }, version: '1.0', timestamp: new Date().toISOString(), action: 'custom', policy_version: '1.0' });
		// The banner script writes plain JSON, never an encoded value.
		await context.addCookies([{ name: 'digiconsent_consent', value, url: base }]);
		const page = await context.newPage();
		const hits = [];
		await page.route(/google-analytics\.com|analytics\.google\.com/, (route) => {
			hits.push(route.request().url());
			route.abort();
		});
		await page.goto(base + '/');
		await page.waitForTimeout(6000);
		const first = hits.find((url) => /\/g\/collect/.test(url)) || '';
		check('returning visitor: first measurement already has analytics granted (gcs=G101)', /[?&]gcs=G101/.test(first), (first.match(/gcs=[^&]*/) || ['none'])[0]);
		await context.close();
	} finally {
		await browser.close();
		wp('eval', `update_option('digiconsent_settings', json_decode('${stored.replace(/'/g, "\\'")}', true));`);
	}
	const failed = results.filter((r) => !r.ok).length;
	console.log(`\n${results.length - failed} passed, ${failed} failed`);
	process.exit(failed ? 1 : 0);
})();
