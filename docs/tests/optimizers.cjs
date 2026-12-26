// The banner with each optimization plugin at its most aggressive script settings: real browser runs on the wp-env site.
// Usage: export NODE_PATH=~/Documents/GitHub/DigiBlocks/node_modules
//        node docs/tests/optimizers.cjs http://localhost:8892 [plugin...]
// Needs the plugins installed (wp plugin install autoptimize w3-total-cache litespeed-cache sg-cachepress).
// Each plugin is activated alone, checked, then deactivated; the DigiConsent settings are put back at the end.
const { chromium } = require('playwright');
const { execFileSync } = require('child_process');

const base = process.argv[2] || 'http://localhost:8892';
const only = process.argv.slice(3);
const container = process.env.WP_CLI_CONTAINER || 'wp-env-digicommerce-138356ea-cli-1';
const results = [];
const leak = '<script src="/wp-content/plugins/digiconsent/docs/tests/leak.js"></script>';

function wp(...args) {
	return execFileSync('docker', ['exec', container, 'wp', ...args], { encoding: 'utf8', stdio: ['ignore', 'pipe', 'ignore'] }).trim();
}

function check(name, ok, detail = '') {
	results.push({ name, ok: !!ok });
	console.log(`${ok ? 'PASS' : 'FAIL'} ${name}${detail ? ' (' + detail + ')' : ''}`);
}

function setSettings(values, categories = {}) {
	const payload = JSON.stringify({ values, categories }).replace(/'/g, "\\'");
	wp('eval', `$p = json_decode('${payload}', true); $s = get_option('digiconsent_settings'); foreach ($p['values'] as $k => $v) { $s[$k] = $v; } foreach ($p['categories'] as $c => $f) { foreach ($f as $k => $v) { $s['cookie_categories'][$c][$k] = $v; } } update_option('digiconsent_settings', $s);`);
}

// Each plugin: how to turn on its script optimizations, and the mark its optimized files leave in the page.
const plugins = {
	autoptimize: {
		setup: () => {
			for (const option of ['autoptimize_js', 'autoptimize_js_aggregate', 'autoptimize_js_include_inline', 'autoptimize_js_defer_inline', 'autoptimize_css', 'autoptimize_css_aggregate', 'autoptimize_html']) {
				wp('option', 'update', option, 'on');
			}
		},
		mark: /cache\/autoptimize\//,
	},
	'w3-total-cache': {
		setup: () => {
			for (const [name, value] of [['minify.enabled', 'true'], ['minify.auto', 'true'], ['minify.js.enable', 'true'], ['minify.js.combine.header', 'true'], ['minify.js.combine.body', 'true'], ['minify.js.combine.footer', 'true'], ['minify.css.enable', 'true'], ['pgcache.enabled', 'true']]) {
				wp('w3-total-cache', 'option', 'set', name, value, '--type=boolean');
			}
			// Pages stored on disk and sent by PHP: Apache in the test container sends the .html_gzip files as downloads.
			wp('w3-total-cache', 'option', 'set', 'pgcache.engine', 'file', '--type=string');
			wp('eval', 'w3tc_flush_all();');
		},
		flush: () => wp('eval', "w3tc_flush_all(); require_once ABSPATH . 'wp-admin/includes/file.php'; WP_Filesystem(); global $wp_filesystem; $wp_filesystem->rmdir(WP_CONTENT_DIR . '/cache/page_enhanced', true);"),
		mark: /cache\/minify\//,
	},
	'litespeed-cache': {
		setup: () => {
			for (const [name, value] of [['optm-js_min', '1'], ['optm-js_comb', '1'], ['optm-js_comb_ext_inl', '1'], ['optm-js_defer', '2'], ['optm-css_min', '1'], ['optm-css_comb', '1'], ['optm-html_min', '1']]) {
				wp('litespeed-option', 'set', name, value);
			}
			wp('eval', "do_action('litespeed_purge_all');");
		},
		flush: () => wp('eval', "do_action('litespeed_purge_all');"),
		mark: /\/litespeed\/(js|css)\//,
	},
	'sg-cachepress': {
		setup: () => {
			for (const option of ['siteground_optimizer_optimize_javascript', 'siteground_optimizer_combine_javascript', 'siteground_optimizer_optimize_javascript_async', 'siteground_optimizer_optimize_css', 'siteground_optimizer_combine_css', 'siteground_optimizer_optimize_html']) {
				wp('option', 'update', option, '1');
			}
		},
		mark: /siteground-optimizer-assets/,
	},
};

async function visit(browser) {
	const context = await browser.newContext();
	const page = await context.newPage();
	const errors = [];
	page.on('pageerror', (e) => errors.push(e.message));
	await page.route(/connect\.facebook\.net|googletagmanager\.com|google-analytics\.com/, (route) => route.abort());
	await page.goto(base + '/', { waitUntil: 'load' });
	await page.waitForTimeout(2500);
	return { context, page, errors };
}

async function run(browser, name) {
	await (await browser.newContext()).request.get(base + '/');
	const html = await (await (await browser.newContext()).request.get(base + '/')).text();
	check(`${name}: optimizes the page`, plugins[name].mark.test(html), plugins[name].mark.test(html) ? '' : 'no optimized file found, result not conclusive');
	check(`${name}: Consent Mode tag kept with its attributes`, /<script id="digiconsent-consent-mode" data-no-optimize="1"/.test(html));

	for (const behavior of ['opt-in', 'notice-only']) {
		setSettings({ consent_behavior: behavior });
		// A page cache keeps the page of the former setting until it is purged, as on a real site.
		if (plugins[name].flush) {
			plugins[name].flush();
			// W3 Total Cache serves the purged page once more while it builds the new one.
			await (await browser.newContext()).request.get(base + '/');
			await new Promise((resolve) => setTimeout(resolve, 1000));
		}
		for (const round of ['first visit', 'cached page']) {
			const { context, page, errors } = await visit(browser);
			const state = await page.evaluate(() => ({
				banner: getComputedStyle(document.getElementById('digiconsent-cookie-banner') || document.body).display === 'block',
				leak: window.dcLeak || 0,
				behavior: window.digiconsentData && window.digiconsentData.settings.consent_behavior,
				pixel: typeof window.fbq === 'function',
				first: JSON.stringify(Array.from((window.dataLayer || [])[0] || [])),
			}));
			const label = `${name}, ${behavior}, ${round}`;
			check(`${label}: banner shows without a click`, state.banner);
			check(`${label}: Consent Mode default comes first`, state.first.startsWith('["consent","default"'), state.first.slice(0, 60));
			if ('opt-in' === behavior) {
				check(`${label}: blocked scripts wait for consent`, state.leak === 0 && !state.pixel, `leak=${state.leak} pixel=${state.pixel} behavior=${state.behavior}`);
				await page.click('#digiconsent-cookie-banner [data-action="accept"]');
				await page.waitForTimeout(800);
				const after = await page.evaluate(() => ({ leak: window.dcLeak || 0, pixel: typeof window.fbq === 'function' }));
				check(`${label}: Accept runs them once`, after.leak === 1 && after.pixel, `leak=${after.leak} pixel=${after.pixel}`);
			} else {
				check(`${label}: scripts run once without a choice`, state.leak === 1 && state.pixel, `leak=${state.leak} pixel=${state.pixel}`);
			}
			check(`${label}: no page error`, errors.length === 0, errors.join(' | ').slice(0, 200));
			await context.close();
		}
	}
}

(async () => {
	const stored = wp('option', 'get', 'digiconsent_settings', '--format=json');
	const browser = await chromium.launch();
	try {
		setSettings(
			{ enable_geolocation: '', enable_gcm: true, gcm_default_state: 'denied', gpc_enabled: true, dns_footer_link: false },
			{ marketing: { enabled: true, sale_share: true, head_scripts: leak } }
		);
		for (const name of only.length ? only : Object.keys(plugins)) {
			wp('plugin', 'activate', name);
			try {
				plugins[name].setup();
				await run(browser, name);
			} finally {
				wp('plugin', 'deactivate', name);
			}
		}
	} finally {
		await browser.close();
		wp('eval', `update_option('digiconsent_settings', json_decode('${stored.replace(/'/g, "\\'")}', true));`);
	}
	const failed = results.filter((r) => !r.ok).length;
	console.log(`\n${results.length - failed} passed, ${failed} failed`);
	process.exit(failed ? 1 : 0);
})();
