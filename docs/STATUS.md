# DigiConsent and DigiConsent Pro: state

Read `docs/DESIGN.md` for the look shared with DigiCommerce.

## Done (2026-12-07)

- DigiConsent 1.1.0 and DigiConsent Pro 1.1.0 built, tested on the local site and committed: new look, typed settings, consent on cached pages, visitor address, statistics range, uninstall, scripts per category (Pro), license check, Plugin Check clean on the release zip (one warning: the readme title differs from the plugin name, as in 1.0.10).
- Browser tests: `cc-flow.cjs` (26 checks) and `ccpro-flow.cjs` (19 checks), saving every tab twice gives identical settings.

## Left

- Publish: free on WordPress.org (SVN), Pro on digihold.me. Then the same work on DigiCommerce (its own `docs/STATUS.md`), then DigiFlash, DigiFlash Pro, DigiFusion and DigiFusion Pro.

## Test bed

- `cd ~/Documents/GitHub/DigiCommerce && ~/Documents/GitHub/article-agent/node_modules/.bin/wp-env start`, http://localhost:8892 (admin / password), the four plugins mounted.
- Scripts log in with `export COOKIES="$(~/Documents/GitHub/DigiCommerce/docs/tools/cookies.sh)"` and `export NODE_PATH=~/Documents/GitHub/DigiBlocks/node_modules`.
- `npm run pack` builds `digiconsent.zip`. Plugin Check on the unpacked zip: copy it into the container as `digiconsent-zipcheck`, then `wp plugin check digiconsent-zipcheck --slug=digiconsent`.
