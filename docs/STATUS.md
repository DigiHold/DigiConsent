# DigiConsent and DigiConsent Pro: state

Read `docs/DESIGN.md` for the look shared with DigiCommerce.

## Released on 2027-01-01: 1.3.3

DigiConsent 1.3.3 is on WordPress.org (SVN r3907061, tag 1.3.3) and on digihold.me (the version before is in `/root/backups/2027-01-01-digiconsent-1.3.3`). Pro stays at 1.2.1.

- The default description of Analytics no longer calls the information anonymous, in English and in the 5 translations, since `_ga` keeps a unique ID for 2 years.
- `FORMER_ANALYTICS_TEXTS` holds the 7 default texts shipped up to 1.3.2, the translated ones included, because activation on a recent WordPress stores the translated texts. A site that still stores one of them shows the new text, and the next save stores it in English.
- WordPress.org serves a Spanish language pack for 1.3.2, and WordPress loads it in place of the bundled file, so the new text showed in English there. `init()` now loads the bundled file after the pack, for the texts the pack doesn't have.
- Checks, on WordPress 6.3 with PHP 7.4 for the Spanish pack, and on a throwaway WordPress 7.2 updated from the published 1.3.2: the 7 former texts and a text of the owner of the site in 6 languages, the open panel at 1440 and 390, and the Analytics screen saved in French and in Spanish.
- Known and not fixed: a site activated in French keeps the French names and texts of the other categories for a visitor in another language, because `set_default_options()` stores the translated defaults.

## Released on 2026-12-26: 1.3.2

DigiConsent 1.3.2 is on WordPress.org (SVN r3894133, tag 1.3.2) and on digihold.me. Pro stays at 1.2.1.

- The cookie list showed `digiconsent`, a cookie that doesn't exist. `DigiConsent_Cookie_Database::get_own_cookies()` lists the 2 cookies `front.js` sets: `digiconsent_consent`, with the duration of "Ask again after", and `digiconsent_id`, only while the consent log or the banner statistics are on. Nothing is saved in the settings, so existing sites need no migration.
- With Pro, a country rule can give its own duration to the consent cookie. The list keeps the general one.
- Checks: `docs/tests/cookie-list.php` (9, `wp eval-file`), update from 1.3.1 with its settings unchanged, and the list compared with the cookies of a real browser on digihold.me at 1440 and 390.

## Released on 2026-12-26: 1.3.1 and Pro 1.2.1

DigiConsent 1.3.1 is on WordPress.org (SVN r3892556, tag 1.3.1), and Pro 1.2.1 is in the shop of digihold.me.

- What the server prints no longer depends on the saved choice while the banner script runs (`inject_scripts_for_section()`, and `replace_iframe()` in Pro). Before, a page built for a visitor who had accepted could enter a page cache with its trackers allowed. `front.js` starts what each visitor accepted.
- Country rules: the API of Pro uses `DigiConsent_Pro_Geolocation::should_show_banner()`, since its own copy never read the lists of countries and states. A hidden banner stays hidden (`hiddenHere` in `front.js`), and trackers run there, except the ones that Global Privacy Control stops. When the API fails (any answer but 400 and 404), the page works as opt-in. The country codes XX and T1 of Cloudflare count as unknown.
- Checks run on 2026-12-26: `gpc-flow.cjs` 46, `consent-mode-ga4.cjs` 6, `optimizers.cjs` 80, and 9 places simulated on digihold.me. The tests need Chrome or `npx playwright install` in DigiBlocks.

## Released on 2026-12-26: 1.3.0 and Pro 1.2.0

DigiConsent 1.3.0 is on WordPress.org (SVN r3892506, tag 1.3.0), and Pro 1.2.0 is in the shop of digihold.me. What it holds:

- Changelog line: "Added: an optional email offer on the dashboard of the plugin, for a PDF guide with 4 tests that check your cookie banner. Nothing is sent unless you tick its box and click its button".
- Email offer (guide `check-your-cookie-banner`, source `digiconsent`), on the dashboard of the plugin once a visitor has answered the banner. The guide replaces the cookie law alerts since 2026-12-25, because somebody had to write each alert by hand. Since 2026-12-25 one offer serves every free Digi plugin of the site, following `DigiHold/docs/emails/plugin-optins.md`: nothing during the 3 days after the first visit of a Digi screen, one card at a time, and one answer in any of them closes it in all of them. The site option `digihold_email_offer` holds the state (`since`, `who`, `until`, `done`), and the last Digi plugin deleted from the site deletes it. Only administrators see the card, never while a Pro plugin of DigiHold is active, and nothing leaves the site before the box is ticked and the button clicked. The code of the offer lives in `admin/class-digiconsent-admin.php` and `class-digiconsent-offer.php`.
- The notice that asked for a WordPress.org review is gone since 2026-12-25 (owner), because digihold.me asks once by email. The link in the footer of the screens stays. Changelog line: "Removed: The notice that asked for a review on WordPress.org".
- Readme: new DigiHold entry in External services, and the three sentences that said nothing goes out now name the guide as the exception, or speak of the consent answers alone. Description plus External services and Source code: 2,479 words of the 2,500.

## WordPress.org listing redone (2026-12-10)

Published on his yes, with no new version: SVN r3860196 sends the rewritten `readme.txt` to `trunk` and `tags/1.2.0`, and 9 screenshots of the new design to `/assets` (the 13 old ones, from 2026-01-02 and 850 px wide, are deleted). A copy with `preview.html` is in `~/Downloads/digiconsent-wporg/`.

- Readme: claims the code doesn't back are gone (custom positioning, typography settings, REST API, export of the consent log, "Exit intent shows the banner", extra Pro layouts, EU/EEA, banner drawn in the browser). External services now says Google Maps and reCAPTCHA sit in Necessary and always load (it said they waited for functional consent). One section per Pro function, with the 4 that were missing: button that stays on the page, embedded videos and maps, policy versions, declared cookies. "Twelve US states" became "California and other US states", because sources give 10 or 12.
- Screenshots: 9 files of 1920 x 1200 on the demo shop Lumen Prints (7 free, 2 Pro). Scripts and steps to redo them: `docs/tools/wporg-listing/`.
- WordPress.org cuts the description after 2,500 words, extra sections included. It holds 2,398.
- Waiting for his decision: the "Accept and load" button of a video or map placeholder (Pro) saves an accept of every category, not only the one of that content (`unblockIframe` in `resources/js/front/front.js`). The French and Spanish files translate what visitors read, and 247 admin strings are still in English.
- DigiConsent Pro, in its repository and in no release yet: the text under "Wait for consent before loading them" said functional cookies for everything, while videos wait for marketing cookies.

## Released: free 1.2.0 (2026-12-09)

On WordPress.org since 2026-12-09 (SVN trunk r3854938, tag r3854940); the zip WordPress.org serves is identical to the `npm run pack` zip. `main` pushed to GitHub. Pro is unchanged (1.1.1) and needs no release: the state choice of GPC is in the free plugin and shows when Pro is active. digihold.me and the demo sites still ran 1.1.1 at the release; the nightly maintenance (`plugin update --all`, 04:30) installs 1.2.0.

- Global Privacy Control and Do Not Sell or Share link (footer option, `[digiconsent_do_not_sell]`, block `digiconsent/do-not-sell`); switch "Sells or shares personal data" per category, Marketing on by default; log answers marked GPC or `do_not_sell`; signal limited to the US states of a list with the location of Pro.
- `DigiConsent_Optimizers`: exclusions for WP Rocket, LiteSpeed Cache, Autoptimize, SiteGround Speed Optimizer, W3 Total Cache, Perfmatters, FlyingPress; blocked scripts keep their address in `data-digiconsent-src`; they start in page order.
- Consent Mode: `url_passthrough` and `ads_data_redaction`; the saved choice reaches Google in the head and before the blocked tags start (first hit was sent as denied).
- Checks run: `docs/tests/gpc-flow.cjs` (46), `optimizers.cjs` (80, the four free plugins at their most aggressive script settings), `consent-mode-ga4.cjs` (6, real gtag.js, hits stopped); every tab saved twice identical; update in place from the published 1.1.1 with its data (settings, 22 log rows and statistics unchanged, scripts and declared cookies kept); free 1.2.0 with Pro 1.1.1 and with Pro 1.0.4; PHP 7.4 lint of every file; `code-review` high, seven findings fixed with a test each; Plugin Check on the release zip clean apart from the known readme title warning.
- Not tested in a browser: WP Rocket, Perfmatters and FlyingPress (paid), set from their documented filters and source. FlyingPress delay and defer filters come from a page of its documentation that is gone.
- Translations: 33 new strings in French and Spanish. 250 older strings of the two `.po` files were already untranslated before 1.2.0.
- Documentation for digihold.me in `docs/user-docs/`: one new page, one section for the Consent Mode page, one for the caching page.

### Documentation on digihold.me (2026-12-09)

- New page 4588, child of 3993: https://digihold.me/docs/digiconsent/global-privacy-control-and-do-not-sell-or-share-link/ , linked in the General list of the index.
- New sections in page 4018 (Consent Mode, before "Testing Google Consent Mode") and page 4052 (caching, before "Why Caching Conflicts with Consent Management").
- Contents before the change, and the files sent, in `/root/backups/2026-12-09-digiconsent-docs-120/` on the server. Sources of the texts in `docs/user-docs/`.

## Done (2026-12-07)

- 1.1.1 (2026-12-07, same day): the banner preview of General, Design and the Pro Advanced tab is a frame showing the real banner (template `cookie-banner.php`, `front.css`, the Pro styles, the global styles of a block theme) from `admin-post.php?action=digiconsent_banner_preview`, reloaded with the form values 300 ms after a change; 210 px high with a thin scrollbar. Tests `dc-preview.cjs`: same size and places as the site for the video, logo, heading and buttons on every tab. Free on WordPress.org (SVN r3850511, tag r3850512), Pro on product 1738 (backup of the 1.1.0 zip and meta in `/root/backups/2026-12-07-digihold-consent-111/`), both installed on digihold.me.

- DigiConsent 1.1.0 and DigiConsent Pro 1.1.0 built, tested on the local site and committed: new look, typed settings, consent on cached pages, visitor address, statistics range, uninstall, scripts per category (Pro), license check, Plugin Check clean on the release zip (one warning: the readme title differs from the plugin name, as in 1.0.10).
- Browser tests: `cc-flow.cjs` (26 checks) and `ccpro-flow.cjs` (19 checks), saving every tab twice gives identical settings.
- digihold.me itself runs DigiCommerce 1.1.0, DigiCommerce Pro 1.1.1, DigiConsent 1.1.0 and DigiConsent Pro 1.1.0 since 19:16 (backup in `/root/backups/2026-12-07-digihold-commerce-consent-110/` on the server). Store settings, REST routes, webhook answers and the license server answer are the same before and after; no PHP error.

## Released (2026-12-07)

- Free 1.1.0 on WordPress.org (SVN revision 3849705). Pro 1.1.0 on digihold.me: product 1738 serves the new `digiconsent-pro.zip` (280,816 bytes, plugin folder at its root), version 1.1.0 on top of `digi_files[0].versions`. Backups of the 1.0.4 zip and both metas in `/root/backup-2026-12-07-commerce-consent-1.1.0/` on the server. The demo sites see 1.1.0 through their license; the nightly maintenance installs it.
- Before the release the repository of Pro was compared with the published 1.0.4: it lacked the cookie declaration, the custom scripts class and the geolocation privacy fields. 1.1.0 now stores scripts and declared cookies under the keys of 1.0.4 (`head_scripts`, `body_scripts`, `footer_scripts`, `custom_cookies`), takes the geolocation file of 1.0.4, and keeps those keys with an older DigiConsent too. Checked both ways with the real 1.0.4 and 1.0.10 (`dcs-flow.cjs`, 13 checks).
- A PHPCS fix had turned the service key `wordpress` into `WordPress`, which hid the core cookies from the cookie list; fixed before the release.

## Test bed

- `cd ~/Documents/GitHub/DigiCommerce && ~/Documents/GitHub/DigiAgent/node_modules/.bin/wp-env start` (the site may ask `wp core update-db` after a WordPress update), http://localhost:8892 (admin / password), the four plugins mounted.
- Scripts log in with `export COOKIES="$(~/Documents/GitHub/DigiCommerce/docs/tools/cookies.sh)"` and `export NODE_PATH=~/Documents/GitHub/DigiBlocks/node_modules`.
- `npm run pack` builds `digiconsent.zip`. Plugin Check on the unpacked zip: unzip it into a new plugin folder of the container (1.2.0 used `digiconsent-zipcheck120`), then `wp plugin check <folder> --slug=digiconsent`.
- Also installed and inactive on the test site: the published 1.1.1 (`digiconsent-published`), Pro 1.0.4 (`digiconsent-pro-104`), Autoptimize, W3 Total Cache, LiteSpeed Cache, SiteGround Speed Optimizer.
