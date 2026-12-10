// Final captures for WordPress.org: 1280 x 800 viewport at 1.5x, so 1920 x 1200 files.
// Usage: NODE_PATH=~/Documents/GitHub/DigiBlocks/node_modules node shots.cjs <out dir> [name,name]
const { chromium } = require('playwright');
const { execFileSync } = require('child_process');
const fs = require('fs');
const base = 'http://localhost:8893';
const container = 'wp-env-digicommerce-138356ea-tests-cli-1';
const out = process.argv[2] || 'shots';
const only = (process.argv[3] || '').split(',').filter(Boolean);

function cookies() {
	const json = execFileSync('docker', ['exec', container, 'wp', 'eval', '$e = time() + 86400; echo json_encode( array( AUTH_COOKIE => wp_generate_auth_cookie( 1, $e, "auth" ), LOGGED_IN_COOKIE => wp_generate_auth_cookie( 1, $e, "logged_in" ) ) );'], { encoding: 'utf8', stdio: ['ignore', 'pipe', 'ignore'] });
	return Object.entries(JSON.parse(json)).map(([name, value]) => ({ name, value, url: base }));
}

// Counters of the test site (updates, comments) say nothing about the plugin.
const adminCss = '#wp-admin-bar-updates, #wp-admin-bar-comments, .update-plugins, .awaiting-mod { display: none !important; }';

// Scrolls so the heading with this text sits just under the admin bar.
async function scrollToText(page, text, offset = 70) {
	let heading = page.getByRole('heading', { name: text, exact: true }).first();
	if (!(await heading.count())) heading = page.getByText(text, { exact: true }).first();
	await heading.evaluate((el, off) => window.scrollTo(0, el.getBoundingClientRect().top + window.scrollY - off), offset);
	await page.waitForTimeout(500);
}

const shots = {
	'shop-banner': { front: true, url: '/digital-product/' },
	'settings-panel': {
		front: true,
		url: '/digital-product/',
		async prepare(page) {
			await page.click('.digiconsent-btn-settings');
			await page.waitForTimeout(900);
			const headers = page.locator('#digiconsent-settings-modal .digiconsent-category-header-left');
			await headers.nth(1).click();
			await page.waitForTimeout(900);
		},
	},
	general: { url: '/wp-admin/admin.php?page=digiconsent-settings' },
	design: { url: '/wp-admin/admin.php?page=digiconsent-settings&tab=design' },
	category: {
		url: '/wp-admin/admin.php?page=digiconsent-settings&tab=analytics',
		async prepare(page) {
			await scrollToText(page, 'Services set up for you');
		},
	},
	stats: { url: '/wp-admin/admin.php?page=digiconsent-analytics' },
	logs: { url: '/wp-admin/admin.php?page=digiconsent-logs' },
	dashboard: { url: '/wp-admin/admin.php?page=digiconsent' },
	behavior: { url: '/wp-admin/admin.php?page=digiconsent-settings&tab=behavior' },
	advanced: {
		url: '/wp-admin/admin.php?page=digiconsent-settings&tab=advanced',
		async prepare(page) {
			await scrollToText(page, 'One banner per place', 335);
		},
	},
};

(async () => {
	fs.mkdirSync(out, { recursive: true });
	const browser = await chromium.launch();
	for (const [name, shot] of Object.entries(shots)) {
		if (only.length && !only.includes(name)) continue;
		const context = await browser.newContext({ viewport: { width: 1280, height: 800 }, deviceScaleFactor: 1.5 });
		if (!shot.front) await context.addCookies(cookies());
		const page = await context.newPage();
		await page.route(/connect\.facebook\.net|googletagmanager\.com|google-analytics\.com|hotjar\.com/, (r) => r.abort());
		await page.goto(base + shot.url, { waitUntil: 'networkidle' });
		if (!shot.front) await page.addStyleTag({ content: adminCss });
		await page.waitForTimeout(1500);
		if (shot.prepare) await shot.prepare(page);
		await page.screenshot({ path: `${out}/${name}.png` });
		console.log('done', name);
		await context.close();
	}
	await browser.close();
})();
