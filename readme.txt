=== DigiConsent - Cookie Consent Banner for GDPR, CCPA & ePrivacy Compliance ===
Contributors: digihold
Tags: cookie consent, gdpr, ccpa, cookie banner, consent mode
Requires at least: 5.8
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.3.3
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A cookie banner for GDPR and CCPA that holds trackers such as Google Analytics and the Meta Pixel until visitors accept, with a consent log.

== Description ==

DigiConsent is a cookie consent plugin for WordPress. It shows a banner that asks each visitor which cookies they accept, and it holds trackers such as Google Analytics and the Meta Pixel back until they've answered.

You paste the id of each service and DigiConsent adds its script for you, with no code to write. Every answer is kept in a consent log as proof. The plugin is built around the rules of GDPR and the ePrivacy Directive in Europe, CCPA and CPRA in California, LGPD in Brazil and POPIA in South Africa.

See the plugin in pictures on the [DigiConsent page](https://digihold.me/wordpress-cookie-consent-plugin/?utm_source=wordpress.org&amp;utm_medium=free%20plugin%20listing&amp;utm_campaign=digi).

= Everything you need for cookie consent, in the free plugin =

As soon as you activate DigiConsent, the banner is on your site with its default texts, and you get all of this:

* A cookie banner in 4 layouts, with your own texts and colors, and your logo on it.
* A choice of consent rule between opt in, opt out and notice only.
* Google Analytics, the Meta Pixel and 6 more services set up by pasting their id, then held back until consent.
* A cookie settings panel where visitors pick their categories and read the list of cookies.
* Google Consent Mode v2, plus Global Privacy Control with its Do Not Sell or Share link.
* A consent log that keeps each answer as proof, and statistics on how visitors answer.

= A banner that looks like your site =

Pick a layout for the banner, a bar at the bottom or at the top, a box in the left or right corner, or a full screen window that darkens the page behind it. Write your own heading and message with a link to your privacy policy page, and show or hide each of its buttons.

The Design tab sets the colors of the banner and of each button, with transparency and a second color for when the pointer is over a button. You also set the corner radius and the shadow, and you choose how the banner appears, with a slide, a fade, a zoom or no animation. The two cookie characters of the default banner can make way for your own logo.

While you change a setting, the General and Design tabs show a live preview of the banner, drawn from the same template and the same styles as on your site.

= You decide what happens before the visitor answers =

DigiConsent has 3 [consent rules](https://digihold.me/docs/digiconsent/consent-modes-explained-opt-in-opt-out-and-notice-only/?utm_source=wordpress.org&amp;utm_medium=free%20plugin%20listing&amp;utm_campaign=digi) to choose from. Opt in keeps every optional cookie off until the visitor says yes, and it's the rule to pick for visitors in Europe. Opt out loads cookies until the visitor refuses, the approach of the CCPA in California. Notice only informs visitors while cookies load right away.

The answer is remembered for 365 days unless you set another duration, from 1 day to 10 years. When a visitor refuses a category, DigiConsent also deletes the cookies it knows for that category from their browser.

= Your trackers set up without code =

Each cookie category has fields for the services most sites use. Paste an id and DigiConsent adds the script of that service. The script follows your consent rule, which means that with opt in it waits until the visitor accepts its category.

The Analytics category takes Google Tag Manager, Google Analytics 4 and Hotjar. Marketing takes the Meta Pixel (Facebook Pixel), the TikTok Pixel and the LinkedIn Insight Tag, and Functional takes the Intercom and Zendesk chats. Google Maps and reCAPTCHA v3 sit in the Necessary category, for sites that can't work without them, and they always load.

= A cookie settings panel visitors can reopen =

The Let Me Choose button opens a panel with your 4 categories. Necessary is always on, and Analytics, Marketing and Functional each have a switch, with a name and a description you can rewrite. Under each category, visitors read the list of its cookies, each with its name, who sets it, what it's for and how long it lasts. DigiConsent fills in that list for the services you set up.

The shortcode `[digiconsent_cookie_list]` shows the same list on your privacy policy page. Any link to `#digiconsent-settings`, in your footer for example, reopens the panel, where visitors can change or withdraw their consent at any time.

= Google Consent Mode v2 =

Turn on [Google Consent Mode v2](https://digihold.me/docs/digiconsent/google-consent-mode-setup-complete-gcm-v2-integration-guide/?utm_source=wordpress.org&amp;utm_medium=free%20plugin%20listing&amp;utm_campaign=digi) and DigiConsent tells Google Analytics and Google Ads what each visitor chose, through the signals `ad_storage`, `ad_user_data`, `ad_personalization` and `analytics_storage`. You choose the state Google gets before the visitor answers, denied or granted, and Google tags learn the choice before they run. Two more options, `url_passthrough` and `ads_data_redaction`, cover visitors who refuse advertising cookies.

= Global Privacy Control and Do Not Sell or Share =

[Global Privacy Control](https://digihold.me/docs/digiconsent/global-privacy-control-and-do-not-sell-or-share-link/?utm_source=wordpress.org&amp;utm_medium=free%20plugin%20listing&amp;utm_campaign=digi) is a browser setting that tells websites not to sell or share personal data, and California and other US states require sites to honor it. When a browser sends the signal, DigiConsent keeps off the categories you marked as selling or sharing personal data, and Marketing is marked from the start. The settings panel tells the visitor the signal was honored, and the consent log marks the answer GPC.

A Do Not Sell or Share link can sit at the bottom of every page, or anywhere you place it with the shortcode `[digiconsent_do_not_sell]` or with its block. It opens the settings panel with those categories already off.

= Proof of consent, and statistics =

Every answer goes into the consent log with its date, the choice made, the categories accepted and the version of your policy. You decide how long the log is kept, from 30 days to 10 years, and whether the IP address of each visitor is shortened before it's stored. You can also turn the log off.

The Statistics screen shows how many visitors saw the banner and how many accepted or rejected, with 4 charts that include the answers day by day and the devices used. Pick a period from the last 7 days to the last 12 months, or your own dates, and download the figures as a CSV file.

= Works with cache and optimization plugins =

Consent is recorded on pages served by a cache plugin or a CDN. WP Rocket, LiteSpeed Cache, Autoptimize, SiteGround Speed Optimizer, W3 Total Cache, Perfmatters and FlyingPress [leave the banner alone](https://digihold.me/docs/digiconsent/caching-plugin-conflicts/?utm_source=wordpress.org&amp;utm_medium=free%20plugin%20listing&amp;utm_campaign=digi), along with its script and the Consent Mode defaults, and you have nothing to paste in their settings.

= Fast, and nothing leaves your site =

On your pages, DigiConsent loads one script of 20 KB and one stylesheet of 18 KB, with no jQuery. The plugin itself calls no outside service unless you ask for the PDF guide, and the consent log and the statistics stay in the database of your site.

The texts of the banner and of the settings panel come in English, French, German, Spanish and Italian, and DigiTranslate, Polylang and WPML can translate the texts you write yourself. Import and export moves every setting to another site as one JSON file, and an option deletes all the data when you delete the plugin.

= DigiConsent Pro, for sites with visitors from several countries =

DigiConsent Pro adds the tools below to the same settings screen. It updates from your WordPress dashboard like any other plugin.

= Pro: a different banner for each country or US state =

Privacy laws change from one place to the next, so DigiConsent Pro reads the country of each visitor and shows the banner that fits. You can show the banner only to visitors from the European Union, from the countries you list or from the US states you list, or give each place [its own banner](https://digihold.me/docs/digiconsent/creating-and-managing-location-based-rules/?utm_source=wordpress.org&amp;utm_medium=free%20plugin%20listing&amp;utm_campaign=digi). A shop could ask visitors from the European Union to opt in, and show visitors from California an opt out banner with a Do Not Sell button.

Each rule can change the consent rule, the layout, the texts, the buttons, the privacy policy page and the Google Consent Mode state. The location is read on your own server from the GeoLite2 database, and no visitor data leaves your site. The Statistics screen gains a chart of the 10 countries your visitors answer from most, and Global Privacy Control can be limited to the US states whose law requires it.

= Pro: your own scripts in each category =

The free plugin sets up the services listed above from their id. With Pro you paste [any script](https://digihold.me/docs/digiconsent/script-management-guide-adding-custom-scripts-to-categories/?utm_source=wordpress.org&amp;utm_medium=free%20plugin%20listing&amp;utm_campaign=digi) in the head, the body or the footer of a category, for example Matomo or the Pinterest tag, and DigiConsent holds it back until the visitor accepts that category.

You can then list the cookies those scripts set, with their name, who sets them, what they're for and how long they last. Visitors see them in the settings panel and in the cookie list of your privacy policy page.

= Pro: videos and maps that wait for consent =

An embedded YouTube or Vimeo video, or a Google Map, can set cookies as soon as the page loads. DigiConsent Pro [puts a placeholder in its place](https://digihold.me/docs/digiconsent/iframe-blocker-setup-blocking-third-party-embeds-until-consent/?utm_source=wordpress.org&amp;utm_medium=free%20plugin%20listing&amp;utm_campaign=digi), with an Accept and load button, until the visitor has accepted its cookies. YouTube, Vimeo and Google Maps each have their own switch.

= Pro: choose when the banner shows and how it closes =

Show the banner [after a delay or once the visitor has scrolled](https://digihold.me/docs/digiconsent/display-delay-and-triggers-for-optimal-user-experience/?utm_source=wordpress.org&amp;utm_medium=free%20plugin%20listing&amp;utm_campaign=digi) a share of the page, so it doesn't cover the first thing they came to read. It can close with the Escape key or with a click outside, and go away on its own after a few seconds or when the pointer leaves the page.

For a strict setup, block the page or blur it until the visitor answers. You can also hide the banner from logged in administrators while they work on the site.

= Pro: a button to change the answer at any time =

A [small round button](https://digihold.me/docs/digiconsent/floating-manage-button-persistent-cookie-preference-access/?utm_source=wordpress.org&amp;utm_medium=free%20plugin%20listing&amp;utm_campaign=digi) stays in the corner of the page you choose and reopens the cookie settings panel, with your own image if you want. You can also ask every visitor again after the number of months you set.

= Pro: a picture or a video on the banner =

[An image or a video](https://digihold.me/docs/digiconsent/hero-media-configuration-adding-images-and-videos-to-consent-banners/?utm_source=wordpress.org&amp;utm_medium=free%20plugin%20listing&amp;utm_campaign=digi) can sit on top of the banner, above your message. Videos start muted and can play in a loop, with a button that lets visitors turn the sound on.

= Pro: ask again when your policy changes =

Give your privacy policy a version number in DigiConsent Pro. When you change it, every visitor is asked again, and the banner can tell those who already answered what changed. The consent log keeps the version each visitor agreed to.

DigiConsent Pro comes with [DigiBundle](https://digihold.me/pricing/?utm_source=wordpress.org&amp;utm_medium=free%20plugin%20listing&amp;utm_campaign=digi), one license for the Pro version of all 18 Digi products. The [DigiConsent page](https://digihold.me/wordpress-cookie-consent-plugin/?utm_source=wordpress.org&amp;utm_medium=free%20plugin%20listing&amp;utm_campaign=digi) compares it with the free plugin.

== Installation ==

1. In Plugins > Add New, search for "DigiConsent", then install and activate it. You can also upload the plugin folder to `/wp-content/plugins/digiconsent`.
2. In DigiConsent > Settings > General, write your message and choose what happens before the visitor answers. Pick Opt in if you have visitors in Europe.
3. Choose your privacy policy page in the same tab, and the banner links to it.
4. In the Analytics, Marketing and Functional tabs, paste the ids of the services your site uses, and remove their old code from your theme or from other plugins.
5. Open your site in a private window to see the banner, answer it, then look at the consent log.

DigiConsent needs WordPress 5.8 and PHP 7.4 or higher. The [quick start guide](https://digihold.me/docs/digiconsent/digiconsent-quick-start-guide/?utm_source=wordpress.org&amp;utm_medium=free%20plugin%20listing&amp;utm_campaign=digi) walks through each step.

== Frequently Asked Questions ==

= Is DigiConsent free? =

Yes, everything described above the Pro sections is in the free plugin, on as many sites as you want. [DigiConsent Pro](https://digihold.me/pricing/?utm_source=wordpress.org&amp;utm_medium=free%20plugin%20listing&amp;utm_campaign=digi) adds the Pro features and comes with DigiBundle.

= Does DigiConsent make my site GDPR compliant? =

DigiConsent gives you what a consent setup needs, such as consent before optional cookies, a reject button, a way to withdraw consent and a record of each answer. Compliance also depends on your privacy policy and on the scripts your site loads outside the plugin, which is why a legal professional should check your setup.

= Does it block cookies before consent? =

With the opt in rule, the services you set up in DigiConsent stay off until the visitor accepts their category. A script added by your theme or by another plugin is outside its reach until you move it into DigiConsent, with the service fields or with the custom scripts of DigiConsent Pro.

= Which services can I set up without code? =

Google Tag Manager, Google Analytics 4, Hotjar, the Meta Pixel, the TikTok Pixel, the LinkedIn Insight Tag, Intercom and Zendesk chat follow the answer of the visitor. Google Maps and reCAPTCHA v3 are in the Necessary category and always load.

= Does DigiConsent support Google Consent Mode v2? =

Yes, turn it on in the General tab and choose the state Google gets before the visitor answers. DigiConsent then sends each choice to your Google tags before they run.

= What does Global Privacy Control do? =

Some browsers and extensions send this signal for visitors who don't want their data sold or shared. DigiConsent honors it from the start by keeping the Marketing category off for them, and you can mark other categories the same way.

= How do visitors change their choice later? =

Add a link to `#digiconsent-settings` in your footer or on your privacy policy page, and it reopens the cookie settings panel. DigiConsent Pro adds a round button that stays on the page.

= Does it work with cache plugins? =

Yes, consent is recorded on cached pages, and the 7 optimization plugins named above need no setting. The [caching guide](https://digihold.me/docs/digiconsent/caching-plugin-conflicts/?utm_source=wordpress.org&amp;utm_medium=free%20plugin%20listing&amp;utm_campaign=digi) covers other setups.

= Where is consent stored? =

The choice of each visitor is kept in a cookie in their browser, and each answer is written to the consent log in the database of your site. No answer is sent to DigiHold or to another service.

= Can I translate the banner? =

The default texts come in English, French, German, Spanish and Italian and follow the language of the site. With DigiTranslate, Polylang or WPML you can translate the texts you write, and the privacy policy link goes to the page in the language of the visitor.

= Does it slow down my site? =

The banner needs one script of 20 KB and one stylesheet of 18 KB, with no jQuery and no request to an outside server.

= Can developers change the banner? =

A theme can override the banner and the settings panel from a `digiconsent` folder, and the plugin has filters such as `digiconsent_should_show_banner` and `digiconsent_frontend_settings`. The source code is on [GitHub](https://github.com/DigiHold/DigiConsent).

== External services ==

DigiConsent itself connects only to digihold.me, for the list of its latest articles and for the PDF guide if you ask for it (see DigiHold below). It adds the script of a service below only once you paste the id or the key of that service in its settings. From then on, the browser of your visitors loads that script from the service and sends it data.

The services of the Analytics, Marketing and Functional tabs follow the consent rule of the General tab. With opt in they load once the visitor accepts their category, with opt out until the visitor refuses, and with notice only right away. Google Maps and Google reCAPTCHA are in the Necessary tab and load on every page, whatever the visitor answers.

**Google Tag Manager**, which runs the tags of your Tag Manager account, loads from www.googletagmanager.com once you save a container ID in the Analytics tab. The data it sends depends on the tags of your container. See its [terms](https://marketingplatform.google.com/about/analytics/tag-manager/use-policy/) and [privacy policy](https://policies.google.com/privacy).

**Google Analytics 4**, which measures visits, loads from www.googletagmanager.com once you save a measurement ID in the Analytics tab. It sends page views and events to Google, with the IP address and the browser details of the visitor. See its [terms](https://marketingplatform.google.com/about/analytics/terms/us/) and [privacy policy](https://policies.google.com/privacy).

**Hotjar**, which records how visitors use your pages, loads from static.hotjar.com once you save a site ID in the Analytics tab. It sends what the visitor does on the page, such as clicks and scrolls, to Hotjar. See its [terms](https://www.hotjar.com/legal/policies/terms-of-service/) and [privacy policy](https://www.hotjar.com/legal/policies/privacy/).

**Meta Pixel** (Facebook Pixel), which measures the results of your ads, loads from connect.facebook.net once you save a pixel ID in the Marketing tab. It sends page views and events to www.facebook.com. See its [terms](https://www.facebook.com/legal/terms) and [privacy policy](https://www.facebook.com/privacy/policy/).

**TikTok Pixel**, which measures the results of your TikTok ads, loads from analytics.tiktok.com once you save a pixel ID in the Marketing tab. It sends page views and events to TikTok. See its [terms](https://www.tiktok.com/legal/terms-of-use) and [privacy policy](https://www.tiktok.com/legal/privacy-policy).

**LinkedIn Insight Tag**, which measures the results of your LinkedIn ads, loads from snap.licdn.com once you save a partner ID in the Marketing tab. It sends page views and conversions to px.ads.linkedin.com. See its [terms](https://www.linkedin.com/legal/user-agreement) and [privacy policy](https://www.linkedin.com/legal/privacy-policy).

**Intercom** loads its chat from widget.intercom.io once you save an app ID in the Functional tab. It sends the messages and the browsing data of the visitor to api-iam.intercom.io. See its [terms](https://www.intercom.com/legal/terms-and-policies) and [privacy policy](https://www.intercom.com/legal/privacy).

**Zendesk** loads its chat from static.zdassets.com once you save a key in the Functional tab. It sends the messages and the details of the visitor to Zendesk. See its [terms](https://www.zendesk.com/company/agreements-and-terms/zendesk-customer-agreement/) and [privacy policy](https://www.zendesk.com/company/agreements-and-terms/privacy-notice/).

**Google Maps**, which draws the maps of your pages, loads from maps.googleapis.com on every page once you save an API key in the Necessary tab. It sends the IP address and the browser details of the visitor to Google. See its [terms](https://cloud.google.com/maps-platform/terms) and [privacy policy](https://policies.google.com/privacy).

**Google reCAPTCHA** (version 3), which protects your forms from bots, loads from www.google.com on every page once you save a site key in the Necessary tab. It sends what the visitor does on the page, with their browser details, to Google. See its [terms](https://policies.google.com/terms) and [privacy policy](https://policies.google.com/privacy).

You're responsible for following the terms of each service you set up.

= DigiHold =

The WordPress Events and News box of the dashboard shows the 3 latest articles of digihold.me, the site of the author of this plugin. When somebody opens the dashboard, your server reads the public feed of that site, at most once every 12 hours, or an hour later when the feed didn't answer. The request holds neither the address of your site nor anything about its users, but digihold.me sees the IP address of your server, as every website does. If you untick the box in the Screen Options of the dashboard, your visits no longer send that request.

Only when you tick the box of the email offer and click its button, the plugin sends your email address and the name of this plugin to digihold.me, the site of its author, to send you the PDF guide you asked for and the DigiHold newsletter. Nothing about your site is sent, and every email has a link to stop it. [Terms](https://digihold.me/terms-conditions/) and [privacy policy](https://digihold.me/privacy-policy/).

== Source code ==

The JavaScript and CSS files of the `assets` folder are built from the sources of the `resources` folder, which ships with the plugin and is on [GitHub](https://github.com/DigiHold/DigiConsent). Run `npm install`, then `npm run build`, to build every file of that folder.

The statistics charts use Chart.js 4.5.1 (MIT License, https://github.com/chartjs/Chart.js) and the color fields use Coloris (MIT License, https://github.com/mdbassit/Coloris). The admin screens use the Inter typeface, shipped in `assets/fonts/` under the SIL Open Font License 1.1 (https://github.com/rsms/inter).

== Screenshots ==

1. The cookie banner on a shop, with its 3 buttons.
2. The cookie settings panel, where each category lists its cookies.
3. The General tab, with a live preview of the banner above the settings.
4. The Design tab, with the colors of the banner and of each button.
5. A cookie category, where pasting an id sets up Google Analytics or Hotjar.
6. Statistics on how visitors answer the banner, day by day.
7. The consent log, with each answer kept as proof.
8. DigiConsent Pro, the Behavior tab that sets when the banner shows and how it closes.
9. DigiConsent Pro, the Advanced tab with one banner per place.

== Changelog ==

= 1.3.3 =
* Updated: The default description of the Analytics category no longer calls the collected information anonymous, since a cookie like _ga keeps a unique ID for up to 2 years. If you never changed this text, your site shows the new one in your language after the update, and a text you wrote yourself stays as it is.
* Fixed: On a site that uses a language pack of WordPress.org, a text newer than the pack shows in your language, where it would have shown in English until the pack was updated.

= 1.3.2 =
* Fixed: The list of cookies now shows the real names of the cookies that DigiConsent sets, digiconsent_consent and digiconsent_id, in the settings panel and in the shortcode. It showed "digiconsent", a cookie that doesn't exist.
* Fixed: The duration shown for the consent cookie follows your "Ask again after" setting, and digiconsent_id is listed only while the consent log or the banner statistics are on.

= 1.3.1 =
* Fixed: On a site with a page cache, a page first opened by a visitor who had accepted the cookies could be stored with its trackers already allowed, and shown that way to everybody. The page now stays the same for all, and the banner starts the trackers that each visitor accepts.
* Fixed: With the country rules of DigiConsent Pro, the banner stays hidden in the places where you chose to hide it, and when the location of a visitor can't be checked, no tracker starts before they make a choice.

= 1.3.0 =
* Added: German and Italian translations, and complete French and Spanish ones, for the admin and for the banner.
* Added: DigiCache keeps every style of the banner when it removes the unused CSS of a page.
* Added: The settings can offer a free PDF guide with 4 tests to check that your banner does its job. Your address goes to digihold.me only when you tick the box and ask.
* Added: Without DigiConsent Pro, the settings show a box about DigiBundle that each admin can hide, and Banner by country appears locked with a link to it.
* Updated: The default texts of the banner show in the language of the site, and each visitor reads them in their own language on a translated site.
* Updated: The charts, dates, devices and countries of the statistics follow the language of the site.
* Updated: Support opens the WordPress.org forum, or the support page of your digihold.me account while a license covers this site. The same link is in the row of the plugin.
* Fixed: A page the browser prepares ahead counts no banner view and starts no timer until the visitor opens it.
* Fixed: When a visitor refuses marketing cookies, the cookies of Google Ads are erased too, on the parent domain as well, and a Meta pixel already running stops writing its own.
* Removed: The notice that asked for a review on WordPress.org.

= 1.2.0 =
* Added: Global Privacy Control. When the browser of a visitor sends the signal, the categories that sell or share personal data stay off, the cookie settings panel says the signal was honored and the consent log marks the answer GPC. It's on by default, in General.
* Added: A Do Not Sell or Share link at the bottom of every page, with the shortcode [digiconsent_do_not_sell] or with its block. It opens the cookie settings panel with those categories off.
* Added: A switch in each cookie category to mark it as selling or sharing personal data. Marketing is marked by default.
* Added: Two Google Consent Mode options for visitors who refuse advertising cookies, url_passthrough and ads_data_redaction.
* Added: WP Rocket, LiteSpeed Cache, Autoptimize, SiteGround Speed Optimizer, W3 Total Cache, Perfmatters and FlyingPress leave the banner, its script and the Consent Mode defaults alone, with nothing to paste in their settings.
* Fixed: A script blocked until consent can no longer run early when an optimization plugin merges script files.
* Fixed: Google tags learn the choice of the visitor before they run, so the first measurement after a choice, or on a returning visit, carries it.
* Fixed: In notice only mode, a visitor who refuses the categories that sell or share personal data no longer gets their scripts.

= 1.1.1 =
* Fixed: The banner preview on General and Design draws the banner your visitors get, from the same template and the same styles, so the picture or video and the logo sit where the site shows them.
* Fixed: A banner taller than the preview keeps the same frame height and scrolls inside it, and every button stays inside the banner.
* Fixed: The preview shows the button colors of the Design tab as soon as the page opens, on every tab.

= 1.1.0 =
* Updated: New admin screens. One panel per screen, the tabs in a side list, one setting per row with its explanation, a live preview of the banner on General and Design, and a save bar that lights up once something changed.
* Updated: The dashboard says in one sentence what the banner does and lists only what is left to set up.
* Added: Switches for the consent log, its duration and the statistics in General, plus an option to shorten visitor addresses before they are stored.
* Added: An option in Import and export to delete the settings, the log and the statistics when the plugin is deleted.
* Fixed: Consent is recorded on pages served by a cache plugin or a CDN. The request of a visitor no longer depends on a security token that expires.
* Fixed: Saving the Advanced tab of DigiConsent Pro 1.0 turned off the consent log and the statistics.
* Fixed: Saving a tab without changing anything no longer changes the stored settings.
* Fixed: The tab name in the address can only open a known tab.
* Fixed: The visitor address comes from the connection, not from headers a visitor can set. A site behind a proxy can name the header it trusts with the digiconsent_client_ip_headers filter.
* Fixed: Statistics follow the dates chosen in the custom period, and accepts and rejects are counted on MariaDB too.
* Fixed: A banner view is counted once a day per browser, without one database row per visitor.
* Fixed: Admin scripts load only on the screens that use them.

= 1.0.10 - December 5, 2026 =
* Updated: Links to the docs, support and Pro pages now point to digihold.me.

= 1.0.9 =
* Added: French and Spanish translations of the plugin texts.
* Added: Banner, popup and category texts still set to their English defaults now show in the site language.
* Added: wpml-config.xml, so Polylang and WPML can translate the banner, popup and category texts.
* Added: Any link to #digiconsent-settings (or any element with a data-digiconsent-settings attribute) reopens the cookie preferences popup, so visitors can change or withdraw their consent from a footer link.
* Fixed: The privacy policy link now points to the page in the visitor's language with Polylang or WPML.
* Fixed: The consent log and banner statistics settings are now respected (no IP or user agent stored when logging is off).
* Fixed: Keyboard users can switch a cookie category on or off in the preferences popup (Space on the checkbox opened the accordion instead).
* Fixed: aria-modal is only set on the fullscreen layout.
* Tested up to WordPress 7.1.

= 1.0.8 =
* Added: Cookies list in the manage cookies popup to see which cookies are added.
* Added: Cookies list shortcodes to display them on your privacy page.
* Added: New fields in General settings to change the popup texts.

= 1.0.7 =
* Fixed: Consent action not properly stored in logs.
* Added: Pagination styles for consent logs.

= 1.0.6 =
* Fixed: Review issues.

= 1.0.5 =
* Fixed: Review issues.

= 1.0.4 =
* Fixed: Review issues.

= 1.0.3 =
* Fixed: Review issues.

= 1.0.2 =
* Fixed: Review issues.

= 1.0.1 =
* Fixed: Review issues.

= 1.0.0 =
First release
