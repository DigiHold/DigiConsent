# Google Consent Mode: ad click options

New section for the existing page `google-consent-mode-setup-complete-gcm-v2-integration-guide`, after the section on the default state.

## What do the two ad click options do?

From version 1.2.0, the Google Consent Mode section of DigiConsent, Settings, General, has two more switches. They show once Send consent to Google is on, both start off, and both only act on visitors who refused advertising cookies.

Pass ad clicks in page addresses turns on the `url_passthrough` setting of Google. When `ad_storage` is denied, Google can't keep the click id of an ad in a cookie, so with this switch the id follows the visitor from page to page in the address instead. Google Ads can then still count some of the conversions of those visitors, and Google Analytics can link their pages into one visit when analytics is accepted.

Remove ad click ids turns on the `ads_data_redaction` setting of Google. When `ad_storage` is denied, Google Ads and Floodlight tags drop the ad click ids from the requests they send. The switch has no effect for a visitor who accepted advertising cookies.

DigiConsent adds both settings in the same script as the consent defaults, before any Google tag, as Google asks. They work with Google Tag Manager and with Google Analytics loaded on its own.

## When does Google learn the choice of a visitor?

Before the tags it governs run. A visitor who accepts in the banner has their choice sent to Google first, then the blocked Google scripts start. A returning visitor has their saved choice read from the head of the page, so the first measurement of the visit already carries it, on cached pages too.
