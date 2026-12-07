# DigiConsent and DigiConsent Pro: state

Read `docs/DESIGN.md` for the look shared with DigiCommerce.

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

- `cd ~/Documents/GitHub/DigiCommerce && ~/Documents/GitHub/article-agent/node_modules/.bin/wp-env start`, http://localhost:8892 (admin / password), the four plugins mounted.
- Scripts log in with `export COOKIES="$(~/Documents/GitHub/DigiCommerce/docs/tools/cookies.sh)"` and `export NODE_PATH=~/Documents/GitHub/DigiBlocks/node_modules`.
- `npm run pack` builds `digiconsent.zip`. Plugin Check on the unpacked zip: copy it into the container as `digiconsent-zipcheck`, then `wp plugin check digiconsent-zipcheck --slug=digiconsent`.
