# Optimization plugins DigiConsent handles on its own

New section for the existing page `caching-plugin-conflicts`, at the top, before the settings of each plugin. The manual exclusions listed further down that page are no longer needed for these plugins from version 1.2.0, so that section of the page should say so.

## Which optimization plugins does DigiConsent handle?

From version 1.2.0, DigiConsent tells WP Rocket, LiteSpeed Cache, Autoptimize, SiteGround Speed Optimizer, W3 Total Cache, Perfmatters and FlyingPress to leave the banner alone, through the filters each of them documents. You have nothing to paste in their exclusion fields. The sections further down this page describe the manual exclusions older versions needed. From 1.2.0 DigiConsent sets them itself, and the advice on page caching in those sections still applies.

Three things stay as they are, whatever the plugin does to the rest of the page:

- the Google Consent Mode defaults run first in the head, before any Google tag, never delayed nor merged into another file;
- the banner script and its settings load without waiting for a click or a scroll, so the banner shows to every new visitor at once;
- a script blocked until consent is never merged into a file that runs anyway. DigiConsent keeps its address in a `data-digiconsent-src` attribute until the visitor accepts, so a plugin that combines script files doesn't pick it up.

The banner stylesheet is also kept whole by the features that remove unused CSS, because the floating button and some states of the panel only appear once the banner script runs.

## What about other optimization plugins?

DigiConsent marks its own script tags with the attributes many optimizers and Cloudflare Rocket Loader read as an exclusion: `data-no-optimize`, `data-noptimize`, `data-no-defer`, `data-no-minify`, `data-cfasync="false"` and `nowprocket`. Every one of its tags also has an id or an address that contains the word `digiconsent`. If your optimizer has an exclusion field, add `digiconsent` and `gtag('consent'` to it.

## Do I still need to purge the cache after changing a setting?

Yes, since a page cache keeps the pages it stored until you purge it. Purge it after you change the settings of DigiConsent. Otherwise visitors get the banner of the former settings until the cache expires.
