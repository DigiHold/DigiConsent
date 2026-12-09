=== DigiConsent - Cookie Consent Banner for GDPR, CCPA & ePrivacy Compliance ===
Contributors: digihold
Tags: cookie consent, gdpr, ccpa, cookie banner, privacy
Requires at least: 5.8
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.2.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Cookie consent solution for WordPress. GDPR, CCPA, LGPD & ePrivacy compliant banners with analytics and geolocation support.

== Description ==

= 🍪 COOKIE CONSENT FOR GDPR, CCPA, LGPD & EPRIVACY =

DigiConsent is a powerful cookie consent plugin that helps you comply with GDPR (EU), CCPA/CPRA (California), LGPD (Brazil), POPIA (South Africa), and other privacy regulations while maintaining a great user experience. Create beautiful, customizable cookie banners with advanced features like script management, detailed analytics, and geolocation targeting.

= ✅ FREE FEATURES =

Everything you need for cookie compliance, included in the free version:

* **Beautiful Cookie Banners** - Modern, customizable designs that match your brand
* **Multiple Banner Positions** - Bottom, top, fullscreen overlay, or custom positioning
* **Cookie Categories** - Essential, analytics, marketing, and functional categories
* **Granular Consent** - Let users choose exactly which cookies they accept
* **Consent Logging** - Track and audit all consent decisions with timestamps
* **Analytics Dashboard** - View acceptance rates, trends, and statistics
* **Advanced Color Picker** - RGB/RGBA support with transparency control
* **Import/Export Settings** - Easily transfer settings between sites
* **Quick Script Setup** - Built-in templates for Google Analytics, Facebook Pixel, and more
* **Google Consent Mode v2** - Full support for Google's consent framework
* **Global Privacy Control**: honors the opt out signal of the browser for the categories that sell or share personal data, as twelve US states require
* **Do Not Sell or Share Link**: at the bottom of every page, with a shortcode or with a block
* **Works With Optimization Plugins**: WP Rocket, LiteSpeed Cache, Autoptimize, SiteGround Speed Optimizer, W3 Total Cache, Perfmatters and FlyingPress leave the banner alone
* **Privacy Policy Links** - Direct links to your privacy policy page
* **Responsive Design** - Perfect display on all devices and screen sizes
* **Translation Ready** - Full support for multilingual sites

= 🚀 PRO FEATURES =

Upgrade to [DigiConsent Pro](https://digihold.me/pricing/) for advanced targeting and behavior control:

**🌍 Geolocation Targeting**
* **Country Targeting** - Show different banners to visitors from specific countries
* **EU/EEA Automatic** - Target all EU/EEA countries with one click
* **US State Targeting** - Comply with state-specific laws (CPRA, VCDPA, etc.)
* **IP Geolocation** - Automatic visitor location detection using MaxMind GeoLite2
* **Location Rules** - Create custom rules with different settings per region
* **Fallback Options** - Control what happens when location can't be detected

**🎯 Advanced Behavior Controls**
* **Display Delay** - Show banner after X seconds
* **Scroll Trigger** - Display banner after user scrolls X% of page
* **Exit Intent** - Show banner when user attempts to leave
* **Auto-Hide** - Automatically hide banner after X seconds
* **Page Lock** - Prevent page interaction until consent is given
* **Blur Effect** - Blur page content until user makes a choice
* **ESC Key Close** - Allow users to close banner with ESC key

**🎨 Enhanced Design Options**
* **Hero Media** - Add images or videos to your banner
* **Video Backgrounds** - Autoplay, loop, and mute controls
* **Multiple Layouts** - Additional banner layout options
* **Per-Location Customization** - Different designs for different countries

**⚙️ Regional Compliance**
* **Regional Consent Modes** - Different opt-in/opt-out behavior per location
* **Regional Google Consent Mode** - Location-specific GCM settings
* **Global Privacy Control by State**: honor the signal only in the US states whose law requires it
* **Consent Expiry Per Region** - Different cookie lifetimes by location
* **Regional Button Visibility** - Show/hide buttons based on location

**📜 Custom Script Management**
* **Head Scripts** - Add custom JavaScript/tracking codes to the document head
* **Body Scripts** - Inject scripts right after the opening body tag
* **Footer Scripts** - Add scripts before the closing body tag
* **Per-Category Scripts** - Assign custom scripts to specific cookie categories
* **Consent-Based Loading** - Scripts only execute after user consent

[Learn more about DigiConsent Pro →](https://digihold.me/pricing/)

= 🎨 Extensive Customization =

Every aspect of the cookie banner can be customized:

* **Colors & Transparency** - Advanced color picker with RGBA support
* **Typography** - Customize fonts, sizes, and styles
* **Button Styling** - Full control over button appearance
* **Animations** - Choose from slide, fade, zoom, or no animation
* **Custom Content** - Write your own banner text and privacy policy links
* **Logo Integration** - Add your brand logo to the banner

= 📊 Analytics & Reporting =

Track consent performance with detailed analytics:

* **Consent Statistics** - View total accepts, rejects, and acceptance rates
* **Trend Charts** - Visualize consent data over time
* **Category Analytics** - See which cookie categories users accept most
* **Geographic Distribution** - View consents by country (requires Pro)
* **Device Analytics** - Track consents by device type
* **Consent Logs** - Detailed audit trail of all consent decisions
* **Export Data** - Download consent logs for compliance reporting

= 🔧 Developer-Friendly =

Built with developers in mind:

* **Clean Code** - Well-structured, documented codebase
* **Hooks & Filters** - Extensive customization options
* **REST API Ready** - Modern WordPress development practices
* **No jQuery** - Vanilla JavaScript for better performance
* **Template Override** - Override templates in your theme

= 🚀 Performance Optimized =

DigiConsent is built for speed:

* **Lightweight** - Minimal footprint on page load
* **Conditional Loading** - Scripts load only when needed
* **Optimized Assets** - Minified CSS and JavaScript
* **No External Dependencies** - Everything self-contained
* **Cache Compatible** - Works with all major caching plugins

= 🤝 Privacy First =

We take privacy seriously:

* **No Data Collection** - DigiConsent doesn't send data to external servers
* **Local Storage** - All consent data stored on your server
* **Open Source** - Transparent, auditable code
* **Regular Updates** - Stay compliant with changing regulations
* **Privacy Law Compliant** - Built for GDPR, CCPA, LGPD, ePrivacy and other regulations

== Installation ==

= Quick Start Guide =

1. **Upload & Activate**
   * Visit Plugins > Add New
   * Search for "DigiConsent"
   * Click "Install Now" and then "Activate"
   * Or upload the plugin files manually to `/wp-content/plugins/digiconsent`

2. **Configure Your Banner**
   * Go to DigiConsent > Settings in your WordPress admin
   * Customize the banner design and content
   * Add your tracking scripts to cookie categories

3. **Test & Launch**
   * Preview your cookie banner on the frontend
   * Test acceptance and rejection flows
   * Monitor analytics in the dashboard

= System Requirements =

* WordPress 5.8 or higher
* PHP 7.4 or higher
* Modern browser (Chrome, Firefox, Safari, Edge)

= Source Code =

This plugin uses compiled/minified JavaScript and CSS files for optimal performance. The source code for all compiled assets is included in the plugin's `resources` directory:

* **JavaScript Source Files:**
  - `resources/js/admin/admin.js` - Compiled to `assets/js/admin.js`
  - `resources/js/front/front.js` - Compiled to `assets/js/front.js`
  - `resources/js/admin/review-notice.js` - Compiled to `assets/js/review-notice.js`
  - `resources/js/vendor/chart.js` - Compiled to `assets/js/chart.min.js` (Chart.js library v4.5.1)
  - `resources/js/vendor/coloris.js` - Compiled to `assets/js/coloris.min.js` (Coloris color picker library)

* **CSS Source Files:**
  - `resources/css/admin/admin.css` - Compiled to `assets/css/admin.css`
  - `resources/css/front/front.css` - Compiled to `assets/css/front.css`
  - `resources/css/admin/review-notice.css` - Compiled to `assets/css/review-notice.css`
  - `resources/css/vendor/coloris.css` - Compiled to `assets/css/coloris.min.css` (Coloris styles)

**Third-Party Libraries:**
- Chart.js (v4.5.1) - MIT License - https://github.com/chartjs/Chart.js
- Coloris - MIT License - https://github.com/mdbassit/Coloris
- Inter typeface, in `assets/fonts/` for the admin screens - SIL Open Font License 1.1 - https://github.com/rsms/inter

**Build Instructions:**
The plugin uses npm for dependency management and build processes. To rebuild the assets from source:

1. Install Node.js and npm
2. Run `npm install` in the plugin directory
3. Run `npm run build` to compile all assets
4. Individual assets can be built with `npm run build:css-admin`, `npm run build:js-front`, etc.

See `package.json` for all available build commands.

== External Services ==

**IMPORTANT:** DigiConsent itself does not connect to any external services. However, it provides optional integration templates that allow users to add third-party tracking and analytics scripts to their cookie categories. These scripts are only loaded when users provide the necessary IDs/keys and when visitors consent to the respective cookie category.

When you configure these optional integrations, the following external services may be contacted:

= Analytics Services (Optional) =

**Google Analytics 4**
* **Purpose:** Web analytics and tracking
* **Data Sent:** User behavior, page views, events (configured by site owner)
* **When:** Only when visitor consents to analytics cookies AND site owner has configured a GA4 Measurement ID
* **Service URL:** https://www.googletagmanager.com/gtag/js
* **Privacy Policy:** https://policies.google.com/privacy
* **Terms of Service:** https://marketingplatform.google.com/about/analytics/terms/us/

**Google Tag Manager**
* **Purpose:** Tag and script management
* **Data Sent:** Varies based on configured tags
* **When:** Only when visitor consents to analytics cookies AND site owner has configured a GTM Container ID
* **Service URL:** https://www.googletagmanager.com/gtm.js
* **Privacy Policy:** https://policies.google.com/privacy
* **Terms of Service:** https://marketingplatform.google.com/about/analytics/terms/us/

**Hotjar**
* **Purpose:** Behavior analytics and user feedback
* **Data Sent:** User interactions, heatmaps, session recordings
* **When:** Only when visitor consents to analytics cookies AND site owner has configured a Hotjar Site ID
* **Service URL:** https://static.hotjar.com
* **Privacy Policy:** https://www.hotjar.com/legal/policies/privacy/
* **Terms of Service:** https://www.hotjar.com/legal/policies/terms-of-service/

= Marketing Services (Optional) =

**Facebook Pixel**
* **Purpose:** Ad tracking and conversion measurement
* **Data Sent:** Page views, events, user behavior
* **When:** Only when visitor consents to marketing cookies AND site owner has configured a Facebook Pixel ID
* **Service URL:** https://connect.facebook.net and https://www.facebook.com/tr
* **Privacy Policy:** https://www.facebook.com/privacy/policy/
* **Terms of Service:** https://www.facebook.com/legal/terms

**LinkedIn Insight Tag**
* **Purpose:** LinkedIn ad tracking and analytics
* **Data Sent:** Page views, conversions, demographic data
* **When:** Only when visitor consents to marketing cookies AND site owner has configured a LinkedIn Partner ID
* **Service URL:** https://snap.licdn.com and https://px.ads.linkedin.com
* **Privacy Policy:** https://www.linkedin.com/legal/privacy-policy
* **Terms of Service:** https://www.linkedin.com/legal/user-agreement

**TikTok Pixel**
* **Purpose:** TikTok ad tracking and analytics
* **Data Sent:** Page views, events, conversions
* **When:** Only when visitor consents to marketing cookies AND site owner has configured a TikTok Pixel ID
* **Service URL:** https://analytics.tiktok.com
* **Privacy Policy:** https://www.tiktok.com/legal/privacy-policy
* **Terms of Service:** https://www.tiktok.com/legal/terms-of-use

= Functional Services (Optional) =

**Google Maps**
* **Purpose:** Interactive maps display
* **Data Sent:** Location requests, map interactions
* **When:** Only when visitor consents to functional cookies AND site owner has configured a Google Maps API Key
* **Service URL:** https://maps.googleapis.com
* **Privacy Policy:** https://policies.google.com/privacy
* **Terms of Service:** https://cloud.google.com/maps-platform/terms

**Google reCAPTCHA**
* **Purpose:** Spam and bot prevention
* **Data Sent:** User interaction data, browser information
* **When:** Only when visitor consents to functional cookies AND site owner has configured a reCAPTCHA Site Key
* **Service URL:** https://www.google.com/recaptcha/api.js
* **Privacy Policy:** https://policies.google.com/privacy
* **Terms of Service:** https://policies.google.com/terms

**Intercom**
* **Purpose:** Customer messaging and support
* **Data Sent:** User information, messages, behavior data
* **When:** Only when visitor consents to functional cookies AND site owner has configured an Intercom App ID
* **Service URL:** https://widget.intercom.io and https://api-iam.intercom.io
* **Privacy Policy:** https://www.intercom.com/legal/privacy
* **Terms of Service:** https://www.intercom.com/legal/terms-and-policies

**Zendesk Chat**
* **Purpose:** Customer support chat
* **Data Sent:** Chat messages, user information
* **When:** Only when visitor consents to functional cookies AND site owner has configured a Zendesk Key
* **Service URL:** https://static.zdassets.com
* **Privacy Policy:** https://www.zendesk.com/company/agreements-and-terms/privacy-notice/
* **Terms of Service:** https://www.zendesk.com/company/agreements-and-terms/master-subscription-agreement/

**Note:** All of these integrations are completely optional. DigiConsent does not send any data to these services unless you explicitly configure the integration AND visitors provide consent. You are responsible for ensuring compliance with the terms of service and privacy policies of any third-party services you choose to integrate.

== Frequently Asked Questions ==

= Is DigiConsent compliant with GDPR, CCPA, and other privacy laws? =

Yes! DigiConsent follows best practices for GDPR (EU), CCPA/CPRA (California), LGPD (Brazil), ePrivacy Directive, and other privacy regulations including granular consent, consent logging, and proper cookie categorization. However, you should consult with a legal professional to ensure your complete setup meets all requirements.

= What's the difference between Free and Pro? =

The free version includes everything you need for basic cookie compliance: cookie consent banners, quick script setup templates (Google Analytics, Facebook Pixel, etc.), consent logging, and analytics. DigiConsent Pro adds custom script management (add any JavaScript to head, body, or footer), advanced geolocation targeting, behavior controls (display delays, scroll triggers, exit intent), and regional compliance features for businesses operating in multiple countries or US states.

= Does DigiConsent work with caching plugins? =

Yes, DigiConsent is compatible with all major caching plugins (WP Rocket, W3 Total Cache, WP Super Cache, etc.). The banner is rendered client-side to ensure it always displays correctly regardless of caching.

= Can I customize the banner appearance? =

Absolutely! DigiConsent offers extensive customization options including colors (with transparency), animations, positioning, and custom content. You can match it perfectly to your brand. Pro version adds hero media (images/videos).

= Does it block tracking scripts automatically? =

Yes, when you add scripts to cookie categories, DigiConsent will automatically block them until the user provides consent for that category. This works with opt-in, opt-out, and notice-only consent modes.

= Can I use DigiConsent on multiple websites? =

Yes, you can use DigiConsent (both free and Pro versions) on as many websites as you want. Use the import/export feature to easily transfer settings between sites.

= How does geolocation work? (Pro Feature) =

With DigiConsent Pro, you can detect visitor location using MaxMind GeoLite2 database and show different banners to visitors from specific countries or US states. This is useful for showing opt-in banners to EU visitors while showing notice-only banners to other regions. You can create location rules with completely different settings per region.

= Are consent records stored? =

Yes, DigiConsent logs all consent decisions with timestamps, IP addresses (optional), user agents, and consent choices. These logs can be viewed in the dashboard and exported for compliance audits. You can configure log retention period (minimum 30 days).

= Does DigiConsent slow down my website? =

No. DigiConsent is built with performance in mind. The plugin uses minimal resources, loads assets only when needed, and works seamlessly with page caching. Pro version uses intelligent caching for geolocation lookups.

= Can I export my settings? =

Yes, DigiConsent includes import/export functionality so you can easily transfer settings between websites or create backups of your configuration.

= Does it support Google Consent Mode v2? =

Yes! DigiConsent fully supports Google Consent Mode v2, including regional settings (Pro feature). This ensures proper integration with Google Analytics, Google Ads, and other Google services.

= Can I translate the banner to different languages? =

Yes, DigiConsent is fully translation-ready and works with WPML, Polylang, and other translation plugins. All banner text can be customized in the settings.

== Screenshots ==

1. **Dashboard** - View consent statistics and analytics at a glance
2. **Settings** - Customize banner layout, behavior, texts and other settings
3. **Design** - Customize design, colors, logo and animation
4. **Necessary** - Configure essential cookies required for basic site functionality
5. **Analytics** - Set up analytics tracking scripts like Google Analytics and Hotjar
6. **Marketing** - Configure advertising pixels like Facebook, TikTok and LinkedIn
7. **Functional** - Add functional scripts like live chat and interactive features
8. **Import/Export** - Backup and transfer your settings between sites
9. **Consent Logs** - View detailed audit trail of all visitor consent decisions
10. **Analytics Dashboard** - Track acceptance rates, trends, and statistics over time
11. **Script Management** - Configure custom tracking scripts for each cookie category (Pro)
12. **Behavior Settings** - Control display delays, scroll triggers and exit intent (Pro)
13. **Geolocation Settings** - Target specific countries or regions (Pro)

== Changelog ==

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

== Upgrade to Pro ==

Get DigiConsent Pro for advanced features:

* 📜 Custom script management (head, body, footer injection)
* 🌍 Geolocation targeting (countries, EU, US states)
* 🎯 Advanced behavior controls (delays, scroll triggers, exit intent)
* 📍 Location-based rules with regional settings
* 🎨 Hero media support (images and videos)
* ⚙️ Regional compliance features
* 🔄 Priority support and updates

[Upgrade to DigiConsent Pro →](https://digihold.me/pricing/)
