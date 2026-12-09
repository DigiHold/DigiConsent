# DigiConsent and DigiConsent Pro: state

Read `docs/DESIGN.md` for the look shared with DigiCommerce.

## Built, not released: free 1.2.0 (2026-12-09)

Committed on `main`, not pushed, not on WordPress.org. Pro is unchanged (1.1.1) and needs no release: the state choice of GPC is in the free plugin and shows when Pro is active.

- Global Privacy Control and Do Not Sell or Share link (footer option, `[digiconsent_do_not_sell]`, block `digiconsent/do-not-sell`); switch "Sells or shares personal data" per category, Marketing on by default; log answers marked GPC or `do_not_sell`; signal limited to the US states of a list with the location of Pro.
- `DigiConsent_Optimizers`: exclusions for WP Rocket, LiteSpeed Cache, Autoptimize, SiteGround Speed Optimizer, W3 Total Cache, Perfmatters, FlyingPress; blocked scripts keep their address in `data-digiconsent-src`; they start in page order.
- Consent Mode: `url_passthrough` and `ads_data_redaction`; the saved choice reaches Google in the head and before the blocked tags start (first hit was sent as denied).
- Checks run: `docs/tests/gpc-flow.cjs` (46), `optimizers.cjs` (80, the four free plugins at their most aggressive script settings), `consent-mode-ga4.cjs` (6, real gtag.js, hits stopped); every tab saved twice identical; update in place from the published 1.1.1 with its data (settings, 22 log rows and statistics unchanged, scripts and declared cookies kept); free 1.2.0 with Pro 1.1.1 and with Pro 1.0.4; PHP 7.4 lint of every file; `code-review` high, seven findings fixed with a test each; Plugin Check on the release zip clean apart from the known readme title warning.
- Not tested in a browser: WP Rocket, Perfmatters and FlyingPress (paid), set from their documented filters and source. FlyingPress delay and defer filters come from a page of its documentation that is gone.
- Translations: 33 new strings in French and Spanish. 250 older strings of the two `.po` files were already untranslated before 1.2.0.
- Documentation for digihold.me in `docs/user-docs/`: one new page, one section for the Consent Mode page, one for the caching page.

### Next, on the owner's go only

1. Push `main`, tag and commit 1.2.0 to WordPress.org SVN (zip from `npm run pack`).
2. Publish the three texts of `docs/user-docs/` on digihold.me/docs/digiconsent/ once 1.2.0 is out.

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
