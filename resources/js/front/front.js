(function() {
    'use strict';

    class DigiConsent {
        constructor() {
            this.settings = window.digiconsentData?.settings || {};
            this.consentExpiry = window.digiconsentData?.consentExpiry || 365;
            this.policyVersion = window.digiconsentData?.policyVersion || '1.0';
            this.i18n = window.digiconsentData?.i18n || {};
            this.geolocation = window.digiconsentData?.geolocation || {};
            this.locationConfig = null;
            this.hiddenHere = false;
            this.banner = null;
            this.modal = null;
            this.consent = this.getConsent();

            // Global Privacy Control: categories that sell or share stay off where the signal counts.
            this.gpc = this.settings.gpc || null;
            this.saleShare = Array.isArray(this.settings.sale_share) ? this.settings.sale_share : [];
            this.gpcSignal = !!this.gpc && navigator.globalPrivacyControl === true;
            this.gpcApplies = false;

            // Store initial consent state (before any modifications).
            // This is crucial for determining if user had previous consent for changelog display.
            this.hadPreviousConsent = this.consent !== null;

            // Pro features state
            this.scrollTriggered = false;
            this.exitIntentTriggered = false;
            this.bannerShown = false;

            this.init();
        }

        init() {
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', () => this.setup());
            } else {
                this.setup();
            }
        }

        async setup() {
            this.banner = document.getElementById('digiconsent-cookie-banner');
            this.modal = document.getElementById('digiconsent-settings-modal');

            // If geolocation is enabled, fetch location-specific config first.
            if (this.geolocation.enabled && this.geolocation.apiEndpoint) {
                await this.fetchLocationConfig();
            }

            this.gpcApplies = this.gpcAppliesHere();
            if (this.gpcApplies) {
                // A choice saved before the signal loses what sells or shares, once: the cookie keeps the new state.
                if (this.consent?.categories && this.saleShare.some(category => this.consent.categories[category] === true)) {
                    this.consent.categories = this.withGpc(this.consent.categories);
                    this.setCookie('digiconsent_consent', JSON.stringify(this.consent), this.consentExpiry);
                    this.deleteRejectedCategoryCookies(this.withGpc({}));
                }
                this.denySaleShareInGoogle();
            }

            // If neither banner nor modal exists, nothing to do.
            if (!this.banner && !this.modal) return;

            // Setup modal event listeners if modal exists (needed for floating button scenario).
            if (this.modal) {
                this.attachModalEventListeners();
            }

            // Setup floating button regardless of banner presence (may only have modal).
            this.setupFloatingManageButton();

            // Links to #digiconsent-settings reopen the preferences popup, so visitors can change their choice at any time.
            this.setupSettingsLinks();

            // After a Do Not Sell or Share click that had to reload the page, the panel shows the new choice.
            try {
                if (window.sessionStorage.getItem('digiconsent_open') && this.modal) {
                    window.sessionStorage.removeItem('digiconsent_open');
                    this.openSettings();
                }
            } catch (e) {
                // Storage blocked: the choice is saved, only the panel does not reopen.
            }

            // Setup iframe unblocking (Pro feature)
            this.setupIframeUnblocking();

            // Only enable scripts if user already has valid consent saved.
            if (this.consent && this.consent.version === this.policyVersion) {
                // Google learns the choice before the tags it governs run.
                this.updateGoogleConsentMode(this.consent.categories);
                this.enableBlockedScripts();
                // Unblock iframes based on saved consent
                this.unblockAllIframes();
                // Fire event for third-party integrations
                this.triggerConsentEvent(this.consent);
            }

            // If no banner, we're done (user has consent, only modal for floating button).
            if (!this.banner) return;

            // Banner exists, set up all banner-related features.
            this.attachBannerEventListeners();
            this.setupHeroMediaControls();
            this.setupProFeatures();
            this.checkConsent();
        }

        attachBannerEventListeners() {
            const acceptBtn = this.banner.querySelector('[data-action="accept"]');
            const rejectBtn = this.banner.querySelector('[data-action="reject"]');
            const settingsBtn = this.banner.querySelector('[data-action="settings"]');
            const closeBtn = this.banner.querySelector('[data-action="close"]');

            if (acceptBtn) {
                acceptBtn.addEventListener('click', () => this.acceptAll());
            }

            if (rejectBtn) {
                rejectBtn.addEventListener('click', () => this.rejectAll());
            }

            if (settingsBtn) {
                settingsBtn.addEventListener('click', () => this.openSettings());
            }

            if (closeBtn) {
                closeBtn.addEventListener('click', () => this.closeBanner());
            }
        }

        attachModalEventListeners() {
            const modalClose = this.modal.querySelector('.digiconsent-close');
            const modalOverlay = this.modal.querySelector('.digiconsent-banner-overlay');
            const saveBtn = this.modal.querySelector('.digiconsent-btn-secondary');
            const acceptAllBtn = this.modal.querySelector('.digiconsent-btn-accept');

            if (modalClose) {
                modalClose.addEventListener('click', () => this.closeSettings());
            }

            if (modalOverlay) {
                modalOverlay.addEventListener('click', () => this.closeSettings());
            }

            if (saveBtn) {
                saveBtn.addEventListener('click', () => this.savePreferences());
            }

            if (acceptAllBtn) {
                acceptAllBtn.addEventListener('click', () => {
                    this.acceptAll();
                    this.closeSettings();
                });
            }

            // Category accordion toggle
            const categoryHeaders = this.modal.querySelectorAll('.digiconsent-category-header');
            categoryHeaders.forEach(header => {
                header.addEventListener('click', (e) => {
                    // Don't toggle if clicking on the toggle switch
                    if (e.target.closest('.digiconsent-category-toggle')) {
                        return;
                    }

                    const content = header.nextElementSibling;
                    const isExpanded = header.getAttribute('aria-expanded') === 'true';

                    header.setAttribute('aria-expanded', !isExpanded);

                    if (content) {
                        content.hidden = isExpanded;
                    }
                });

                // Keyboard accessibility
                header.addEventListener('keydown', (e) => {
                    // Keys pressed on the category checkbox must toggle it, not the accordion.
                    if (e.target !== header) return;

                    if (e.key === 'Enter' || e.key === ' ') {
                        e.preventDefault();
                        header.click();
                    }
                });
            });

        }

        setupHeroMediaControls() {
            const videoSoundToggle = this.banner.querySelector('.digiconsent-video-sound-toggle');
            const heroVideo = this.banner.querySelector('.digiconsent-hero-video');

            if (videoSoundToggle && heroVideo) {
                const soundOffIcon = videoSoundToggle.querySelector('.digiconsent-sound-off-icon');
                const soundOnIcon = videoSoundToggle.querySelector('.digiconsent-sound-on-icon');

                videoSoundToggle.addEventListener('click', () => {
                    if (heroVideo.muted) {
                        heroVideo.muted = false;
                        soundOffIcon.style.display = 'none';
                        soundOnIcon.style.display = 'block';
                    } else {
                        heroVideo.muted = true;
                        soundOffIcon.style.display = 'block';
                        soundOnIcon.style.display = 'none';
                    }
                });
            }
        }

        checkConsent() {
            const consentBehavior = this.settings.consent_behavior || 'notice-only';

            // Check if consent needs review based on review_consent_months setting
            if (this.consent && this.consent.version === this.policyVersion) {
                const reviewMonths = parseInt(this.settings.review_consent_months) || 0;
                if (reviewMonths > 0 && this.isConsentExpiredForReview(reviewMonths)) {
                    // Consent exists but needs review - treat as if no consent
                    this.consent = null;
                } else {
                    // Enable any blocked scripts based on existing consent.
                    return;
                }
            }

            // No consent yet OR outdated consent.
            if (this.banner && (!this.consent || this.consent.version !== this.policyVersion)) {
                if (!this.consent && ('opt-out' === consentBehavior || 'notice-only' === consentBehavior)) {
                    this.implicitlyAcceptAll();
                }

                // Pro: Only show banner immediately if no scroll trigger is set
                const scrollTrigger = parseInt(this.settings.scroll_trigger) || 0;
                if (scrollTrigger === 0) {
                    this.showBanner();
                }
                // If scroll trigger is set, banner will show via scroll listener
            }
        }

        isConsentExpiredForReview(months) {
            if (!this.consent || !this.consent.timestamp) {
                return false;
            }

            try {
                const consentDate = new Date(this.consent.timestamp);
                const now = new Date();
                const monthsDiff = (now.getTime() - consentDate.getTime()) / (1000 * 60 * 60 * 24 * 30.44); // Average days per month
                return monthsDiff >= months;
            } catch (e) {
                return false;
            }
        }

        showBanner() {
            if (!this.banner || this.hiddenHere) return;

            // Mark that banner has been shown
            this.bannerShown = true;

            // Show/hide policy changelog based on whether user has previous consent.
            this.handlePolicyChangelog();

            const displayDelay = parseInt(this.settings.display_delay) || 0;

            const actuallyShow = () => {
                // A page the browser prepares ahead is not seen yet: no view counted, no timer, until it is shown.
                if (document.prerendering) {
                    document.addEventListener('prerenderingchange', actuallyShow, { once: true });
                    return;
                }
                this.banner.style.display = 'block';
                document.body.style.overflow = this.isFullscreen() ? 'hidden' : '';

                // Track banner view in analytics
                this.trackBannerView();

                // Pro: Auto-hide/accept after specified seconds
                const autoHideSeconds = parseInt(this.settings.auto_hide_seconds) || 0;
                if (autoHideSeconds > 0) {
                    setTimeout(() => {
                        // Auto-accept all cookies when timeout is reached
                        this.acceptAll();
                    }, autoHideSeconds * 1000);
                }
            };

            // Pro: Display delay
            if (displayDelay > 0) {
                setTimeout(actuallyShow, displayDelay);
            } else {
                actuallyShow();
            }
        }

        trackBannerView() {
            // Track banner view in analytics via AJAX, only when the banner analytics setting is on.
            if (!this.settings.enable_analytics || !window.digiconsentData?.ajaxUrl) return;

            // One view a day per visitor: the day of the last view stays in this browser.
            const today = new Date().toISOString().slice(0, 10);
            try {
                if (window.localStorage.getItem('digiconsent_view_day') === today) return;
                window.localStorage.setItem('digiconsent_view_day', today);
            } catch (e) {
                // Storage blocked: the view is still counted.
            }

            // Get or create a functional user ID cookie (GDPR-compliant, strictly necessary)
            let userId = this.getCookie('digiconsent_id');
            if (!userId) {
                userId = this.generateUserId();
                this.setCookie('digiconsent_id', userId, 365);
            }

            const formData = new FormData();
            formData.append('action', 'digiconsent_track_view');
            formData.append('nonce', window.digiconsentData.nonce || '');
            formData.append('user_id', userId);

            // Use sendBeacon instead of fetch to prevent blocking page load metrics
            if (navigator.sendBeacon) {
                navigator.sendBeacon(window.digiconsentData.ajaxUrl, formData);
            } else {
                // Fallback to fetch for older browsers, but use keepalive to minimize impact
                fetch(window.digiconsentData.ajaxUrl, {
                    method: 'POST',
                    body: formData,
                    keepalive: true
                }).catch(error => {
                    console.error('DigiConsent: Failed to track banner view', error);
                });
            }
        }

        generateUserId() {
            // Generate a random, non-identifiable ID
            // Format: dc_timestamp_randomstring
            return 'dc_' + Date.now() + '_' + Math.random().toString(36).substr(2, 9);
        }

        hideBanner() {
            // Hide the banner (not remove, just hide) after user interaction.
            // Banner/modal presence in DOM is controlled server-side.
            if (this.banner) {
                this.banner.style.display = 'none';
                document.body.style.overflow = '';
                document.body.style.filter = '';
                document.body.classList.remove('digiconsent-page-locked');
                document.body.classList.remove('digiconsent-page-blurred');
            }
        }

        closeBanner() {
            this.hideBanner();
        }

        isFullscreen() {
            return this.banner && this.banner.classList.contains('digiconsent-layout-fullscreen');
        }

        acceptAll() {
            const categories = {};
            const categoryElements = this.modal?.querySelectorAll('[data-category]') || [];

            categoryElements.forEach(element => {
                const category = element.getAttribute('data-category');
                categories[category] = true;
            });

            if (Object.keys(categories).length === 0) {
                categories.necessary = true;
                categories.analytics = true;
                categories.marketing = true;
                categories.functional = true;
            }

            this.saveConsent(categories, 'accept');
        }

        rejectAll() {
            const categories = {
                necessary: true,
                analytics: false,
                marketing: false,
                functional: false
            };

            // Check if scripts were already loaded BEFORE saving new consent
            // This handles both saved consent AND implicit consent (opt-out scenario)
            const scriptsWereLoaded = this.hasAcceptedNonEssential();

            this.saveConsent(categories, 'reject');

            // Always reload if non-essential scripts were previously loaded
            // This ensures tracking scripts are properly blocked after rejection
            if (scriptsWereLoaded) {
                window.location.reload();
            }
        }

        savePreferences() {
            const categories = {};
            const checkboxes = this.modal?.querySelectorAll('[data-category]') || [];

            checkboxes.forEach(checkbox => {
                const category = checkbox.getAttribute('data-category');
                categories[category] = checkbox.checked;
            });

            // Check BEFORE updating consent state, otherwise we compare new state with itself
            const shouldReload = this.isRemovingConsent(categories);

            this.saveConsent(categories, 'custom');

            // Only reload if user is UNCHECKING categories (removing consent).
            // When checking (adding consent), we can dynamically load scripts without reload.
            if (shouldReload) {
                window.location.reload();
            }
        }

        saveConsent(categories, action) {
            categories = this.withGpc(categories);

            const consentData = {
                categories: categories,
                version: this.policyVersion,
                timestamp: new Date().toISOString(),
                action: action,
                policy_version: this.policyVersion
            };

            if (this.gpcApplies) {
                consentData.gpc = true;
            }

            this.setCookie('digiconsent_consent', JSON.stringify(consentData), this.consentExpiry);
            this.consent = consentData;

            this.hideBanner();
            this.closeSettings();

            // Delete cookies for rejected categories BEFORE enabling scripts
            // This ensures proper cleanup for GDPR compliance
            this.deleteRejectedCategoryCookies(categories);

            // Google learns the choice before the tags it governs run.
            this.updateGoogleConsentMode(categories);

            // A Meta pixel already running would write its cookie again at its next event.
            if (typeof window.fbq === 'function') {
                window.fbq('consent', categories.marketing === true ? 'grant' : 'revoke');
            }

            this.enableBlockedScripts();

            this.saveConsentToServer(consentData);
            this.triggerConsentEvent(consentData);
        }

        updateGoogleConsentMode(categories) {
            categories = this.withGpc(categories);

            // Determine consent state based on user's category choices
            // For analytics and marketing, we update all related GCM parameters
            const analyticsConsent = categories.analytics === true ? 'granted' : 'denied';
            const marketingConsent = categories.marketing === true ? 'granted' : 'denied';

            // Check if gtag is available
            if (typeof gtag === 'function') {
                // Use gtag if available
                gtag('consent', 'update', {
                    'ad_storage': marketingConsent,
                    'ad_user_data': marketingConsent,
                    'ad_personalization': marketingConsent,
                    'analytics_storage': analyticsConsent
                });
            } else if (typeof window.dataLayer !== 'undefined') {
                // Fallback: Push directly to dataLayer if gtag isn't loaded yet
                window.dataLayer.push({
                    'event': 'consent_update',
                    'consent': {
                        'ad_storage': marketingConsent,
                        'ad_user_data': marketingConsent,
                        'ad_personalization': marketingConsent,
                        'analytics_storage': analyticsConsent
                    }
                });

                // Also push using consent command format for compatibility
                window.dataLayer.push(['consent', 'update', {
                    'ad_storage': marketingConsent,
                    'ad_user_data': marketingConsent,
                    'ad_personalization': marketingConsent,
                    'analytics_storage': analyticsConsent
                }]);
            }
        }

        getConsent() {
            const cookieValue = this.getCookie('digiconsent_consent');
            if (!cookieValue) return null;

            try {
                return JSON.parse(cookieValue);
            } catch (e) {
                return null;
            }
        }

        hasConsent(category) {
            if (category === 'necessary') return true;
            if (this.isBlockedByGpc(category)) return false;
            if (!this.consent || !this.consent.categories) return false;
            return this.consent.categories[category] === true;
        }

        hasValidConsent() {
            return this.consent && this.consent.version === this.policyVersion;
        }

        hasAcceptedNonEssential() {
            if (!this.consent || !this.consent.categories) return false;
            return this.consent.categories.analytics === true ||
                   this.consent.categories.marketing === true ||
                   this.consent.categories.functional === true;
        }

        handlePolicyChangelog() {
            // Show changelog only if user has previous consent.
            // The changelog HTML is always rendered (for cache compatibility),
            // but hidden by default. We show it client-side if conditions are met.
            const changelogElement = this.banner?.querySelector('[data-requires-previous-consent="true"]');
            if (!changelogElement) return;

            // Only show changelog if user had a previous consent cookie when page loaded.
            // We use hadPreviousConsent (captured in constructor) not this.consent,
            // because this.consent may have been set by implicitlyAcceptAll() for new users.
            if (this.hadPreviousConsent) {
                changelogElement.style.display = '';
            }
        }

        isRejectingPreviouslyAcceptedCategories(newCategories) {
            if (!this.consent || !this.consent.categories) return false;

            const nonEssentialCategories = ['analytics', 'marketing', 'functional'];

            for (const category of nonEssentialCategories) {
                // If category was previously accepted but now being rejected, reload is needed
                if (this.consent.categories[category] === true && newCategories[category] === false) {
                    return true;
                }
            }

            return false;
        }

        isRemovingConsent(newCategories) {
            // Check if user is unchecking any categories (removing consent).
            // We need to reload when removing consent, but not when adding it.

            const allCategories = ['necessary', 'analytics', 'marketing', 'functional'];

            for (const category of allCategories) {
                // Get old value (default to false if no previous consent)
                const oldValue = this.consent?.categories?.[category] === true;
                const newValue = newCategories[category] === true;

                // If category was previously TRUE and is now FALSE, user is removing consent
                if (oldValue === true && newValue === false) {
                    return true;
                }
            }

            return false;
        }

        implicitlyAcceptAll() {
            const categories = this.withGpc({
                necessary: true,
                analytics: true,
                marketing: true,
                functional: true
            });

            const consentData = {
                categories: categories,
                version: this.policyVersion,
                timestamp: new Date().toISOString(),
                action: 'implicit_accept',
                policy_version: this.policyVersion
            };

            this.consent = consentData;
            this.enableBlockedScripts();
        }

        openSettings() {
            if (!this.modal) return;

            const checkboxes = this.modal.querySelectorAll('[data-category]');
            checkboxes.forEach(checkbox => {
                const category = checkbox.getAttribute('data-category');
                const blocked = this.isBlockedByGpc(category);
                if (blocked) {
                    checkbox.checked = false;
                } else if (this.consent && this.consent.categories) {
                    checkbox.checked = this.consent.categories[category] === true;
                } else {
                    checkbox.checked = checkbox.defaultChecked;
                }
                if (category !== 'necessary') {
                    checkbox.disabled = blocked;
                }
            });

            const gpcNotice = this.modal.querySelector('.digiconsent-gpc-notice');
            if (gpcNotice) {
                gpcNotice.hidden = !this.gpcApplies;
            }

            this.modal.style.display = 'block';
            document.body.style.overflow = 'hidden';
        }

        closeSettings() {
            if (!this.modal) return;

            this.modal.style.display = 'none';
            document.body.style.overflow = '';
        }

        revokeConsent() {
            this.deleteCookie('digiconsent_consent');
            this.consent = null;
            this.showBanner();
            this.triggerConsentEvent({ action: 'revoked' });
            window.location.reload();
        }

        enableBlockedScripts() {
            const queue = Array.from(document.querySelectorAll('script[type="text/plain"][data-category]'))
                .filter(script => this.hasConsent(script.getAttribute('data-category')));

            // Taken out of the selector at once, so a second call while files load never runs a script twice.
            queue.forEach(script => script.setAttribute('type', 'text/digiconsent-queued'));

            const next = () => {
                const oldScript = queue.shift();
                if (!oldScript) return;

                const newScript = document.createElement('script');

                // Copy all attributes from old script except type and data-category; the blocked address becomes src again.
                Array.from(oldScript.attributes).forEach(attr => {
                    if (attr.name === 'data-digiconsent-src') {
                        newScript.setAttribute('src', attr.value);
                    } else if (attr.name !== 'type' && attr.name !== 'data-category') {
                        newScript.setAttribute(attr.name, attr.value);
                    }
                });

                if (oldScript.innerHTML) {
                    newScript.innerHTML = oldScript.innerHTML;
                }

                // As when the browser reads the page: a file without async or defer runs before the scripts after it.
                const waits = newScript.hasAttribute('src') && !newScript.hasAttribute('async') && !newScript.hasAttribute('defer');
                if (waits) {
                    newScript.async = false;
                    newScript.addEventListener('load', next);
                    newScript.addEventListener('error', next);
                }

                oldScript.parentNode.insertBefore(newScript, oldScript);
                oldScript.remove();

                if (!waits) next();
            };

            next();
        }

        setCookie(name, value, days) {
            const date = new Date();
            date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
            const expires = "expires=" + date.toUTCString();
            document.cookie = name + "=" + value + ";" + expires + ";path=/;SameSite=Lax";
        }

        getCookie(name) {
            const nameEQ = name + "=";
            const ca = document.cookie.split(';');
            for (let i = 0; i < ca.length; i++) {
                let c = ca[i];
                while (c.charAt(0) === ' ') c = c.substring(1, c.length);
                if (c.indexOf(nameEQ) === 0) return c.substring(nameEQ.length, c.length);
            }
            return null;
        }

        deleteCookie(name) {
            document.cookie = name + '=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;';
        }

        /**
         * Delete cookies associated with rejected categories.
         * This is critical for GDPR compliance - blocking future scripts isn't enough,
         * we must also remove cookies that were already set.
         *
         * @param {Object} categories - The consent categories object
         */
        deleteRejectedCategoryCookies(categories) {
            // Get all cookies
            const allCookies = document.cookie.split(';');

            // Define cookie patterns for each category
            // Covers most common tracking services: GA4, Universal Analytics, Facebook, TikTok, Hotjar, etc.
            const cookiePatterns = {
                analytics: [
                    // Google Analytics (Universal Analytics & GA4)
                    '_ga', '_gid', '_gat', '__utma', '__utmb', '__utmc', '__utmt', '__utmz', '__utmv',
                    // Google Analytics 4
                    '_ga_',
                    // Hotjar
                    '_hj', 'hjSessionUser_', 'hjSession_', 'hjActiveViewportIds', 'hjViewportId',
                    // Matomo (formerly Piwik)
                    '_pk_id', '_pk_ses', '_pk_ref', '_pk_cvar', '_pk_hsr',
                    // Yandex Metrica
                    '_ym_', 'yandexuid', 'ymex', 'yuidss',
                    // Adobe Analytics
                    's_cc', 's_sq', 's_vi', 's_fid',
                    // Mixpanel
                    'mp_', '__mp',
                    // Heap Analytics
                    '_heap', 'heap_',
                    // Clicky
                    '_jsuid', '_eventqueue'
                ],
                marketing: [
                    // Facebook Pixel
                    '_fbp', '_fbc', 'fr', 'xs', 'c_user', 'datr', 'sb', 'wd',
                    // TikTok Pixel
                    '_ttp', '_tt_enable_cookie', '_ttp_',
                    // Twitter/X Pixel
                    'muc_ads', 'personalization_id', 'guest_id',
                    // LinkedIn Ads
                    'li_sugr', 'UserMatchHistory', 'AnalyticsSyncHistory', 'lms_ads', 'bcookie', 'lidc',
                    // Google Ads & DoubleClick
                    '_gcl_', '_gac_', 'IDE', 'test_cookie', '__gads', '__gpi', 'DSID', 'FLC', 'AID', 'TAID', 'exchange_uid',
                    // Bing Ads
                    '_uetsid', '_uetvid', 'MUID', 'MUIDB',
                    // Pinterest
                    '_pinterest_sess', '_pinterest_ct', '_pin_unauth',
                    // Snapchat
                    '_scid', '_sctr', 'sc_at',
                    // Reddit Pixel
                    '_rdt_uuid', 'reddaid',
                    // Criteo
                    'cto_bundle', 'cto_idcpy', 'criteo',
                    // Taboola
                    'taboola_', 't_gid',
                    // Outbrain
                    'outbrain',
                    // AdRoll
                    '__adroll', '__ar_v4',
                    // Amazon Ads
                    'ad-id', 'ad-privacy',
                    // Generic ad/tracking cookies
                    'anj', 'tr', 'uuid2'
                ]
            };

            // For each category that is rejected
            for (const [category, isAccepted] of Object.entries(categories)) {
                if (category === 'necessary') continue; // Never delete necessary cookies

                if (!isAccepted && cookiePatterns[category]) {
                    // Delete cookies matching this category's patterns
                    allCookies.forEach(cookie => {
                        const cookieName = cookie.split('=')[0].trim();

                        // Check if this cookie matches any pattern for the rejected category
                        cookiePatterns[category].forEach(pattern => {
                            // Short names match exactly, so a cookie of the site such as trp_language is never taken for "tr".
                            const prefix = pattern.startsWith('_') || pattern.endsWith('_') || pattern.length >= 6;
                            if (prefix ? cookieName.startsWith(pattern) : cookieName === pattern) {
                                this.deleteCookie(cookieName);
                                // Trackers set theirs on the widest domain they can, so every parent domain is tried too.
                                const labels = window.location.hostname.split('.');
                                for (let i = 0; i < labels.length - 1; i++) {
                                    document.cookie = cookieName + '=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/; domain=.' + labels.slice(i).join('.');
                                }
                            }
                        });
                    });
                }
            }
        }

        saveConsentToServer(consentData) {
            // Nothing is stored server side when both the consent log and the banner analytics are off.
            if (!this.settings.log_consent && !this.settings.enable_analytics) return;
            if (!window.digiconsentData?.ajaxUrl) return;

            // Get user ID for analytics tracking
            let userId = this.getCookie('digiconsent_id');
            if (!userId) {
                userId = this.generateUserId();
                this.setCookie('digiconsent_id', userId, 365);
            }

            const formData = new FormData();
            formData.append('action', 'digiconsent_save_consent');
            formData.append('nonce', window.digiconsentData.nonce || '');
            formData.append('consent_data', JSON.stringify(consentData));
            formData.append('user_id', userId);

            // Use sendBeacon instead of fetch to prevent blocking page load metrics
            if (navigator.sendBeacon) {
                navigator.sendBeacon(window.digiconsentData.ajaxUrl, formData);
            } else {
                // Fallback to fetch for older browsers, but use keepalive to minimize impact
                fetch(window.digiconsentData.ajaxUrl, {
                    method: 'POST',
                    body: formData,
                    keepalive: true
                }).catch(error => {
                    console.error(this.i18n.failedToSaveConsent || 'DigiConsent: Failed to save consent to server', error);
                });
            }
        }

        triggerConsentEvent(data) {
            // Trigger main consent event with full data
            const event = new CustomEvent('digiconsent:consent', {
                detail: data
            });
            window.dispatchEvent(event);

            // Also trigger category-specific event for easier third-party integration
            if (data.categories) {
                const categoryEvent = new CustomEvent('digiconsent:fire_categories', {
                    detail: {
                        categories: data.categories,
                        action: data.action
                    }
                });
                window.dispatchEvent(categoryEvent);
            }

            // Trigger revoke event if user revoked consent
            if (data.action === 'revoked') {
                const revokeEvent = new CustomEvent('digiconsent:revoke');
                window.dispatchEvent(revokeEvent);
            }
        }

        setConsent(category, value) {
            if (!this.consent) {
                this.consent = {
                    categories: {},
                    version: this.policyVersion,
                    timestamp: new Date().toISOString(),
                    action: 'custom',
                    policy_version: this.policyVersion
                };
            }

            this.consent.categories[category] = value && !this.isBlockedByGpc(category);
            this.setCookie('digiconsent_consent', JSON.stringify(this.consent), this.consentExpiry);
            this.saveConsentToServer(this.consent);
            this.triggerConsentEvent(this.consent);
        }

        setupProFeatures() {
            // Scroll trigger - show banner when user scrolls to threshold
            // Only set up scroll listener if user doesn't have valid consent yet
            if (this.settings.scroll_trigger && this.settings.scroll_trigger > 0 && !this.hasValidConsent()) {
                window.addEventListener('scroll', () => {
                    if (this.scrollTriggered || this.bannerShown) return;

                    const scrollPercent = (window.scrollY / (document.documentElement.scrollHeight - window.innerHeight)) * 100;
                    if (scrollPercent >= parseInt(this.settings.scroll_trigger)) {
                        this.scrollTriggered = true;
                        this.showBanner();
                    }
                });
            }

            // Exit intent - hide banner when user tries to leave
            if (this.settings.hide_on_exit_intent) {
                document.addEventListener('mouseout', (e) => {
                    if (!e.toElement && !e.relatedTarget && !this.exitIntentTriggered && this.banner) {
                        this.exitIntentTriggered = true;
                        this.hideBanner();
                    }
                });
            }

            // Click outside to dismiss
            if (this.settings.click_outside_dismiss) {
                document.addEventListener('click', (e) => {
                    if (this.banner && !this.banner.contains(e.target) && this.banner.style.display !== 'none') {
                        this.closeBanner();
                    }
                });
            }

            // Lock page until consent - only if user hasn't given consent yet
            if (this.settings.lock_page_until_consent && !this.hiddenHere && !this.hasValidConsent()) {
                document.body.classList.add('digiconsent-page-locked');
            }

            // Blur page content - only if user hasn't given consent yet
            if (this.settings.blur_page_content && !this.hiddenHere && !this.hasValidConsent()) {
                document.body.classList.add('digiconsent-page-blurred');
            }

            // ESC key close
            if (this.settings.esc_key_close) {
                document.addEventListener('keydown', (e) => {
                    if (e.key === 'Escape' && this.banner && this.banner.style.display === 'block') {
                        this.closeBanner();
                    }
                });
            }
        }

        setupSettingsLinks() {
            if (!this.modal) return;

            document.addEventListener('click', (e) => {
                const optOut = e.target.closest('a[href$="#digiconsent-do-not-sell"], [data-digiconsent-do-not-sell]');
                const link = optOut || e.target.closest('a[href$="#digiconsent-settings"], [data-digiconsent-settings]');
                if (!link) return;

                e.preventDefault();
                if (optOut) {
                    this.doNotSell();
                } else {
                    this.openSettings();
                }
            });
        }

        // The visitor refuses the sale or sharing of their data: saved and logged at once, the rest of their choice kept.
        doNotSell() {
            const categories = { necessary: true };
            if (this.consent?.categories) {
                Object.assign(categories, this.consent.categories);
            } else {
                this.modal.querySelectorAll('[data-category]').forEach(box => {
                    categories[box.getAttribute('data-category')] = box.defaultChecked;
                });
            }
            this.saleShare.forEach(category => {
                categories[category] = false;
            });

            // Scripts already running stop only with a new page.
            const reload = this.isRemovingConsent(categories);
            this.saveConsent(categories, 'do_not_sell');

            if (reload) {
                try {
                    window.sessionStorage.setItem('digiconsent_open', '1');
                } catch (e) {
                    // Storage blocked: the page reloads without the panel.
                }
                window.location.reload();
                return;
            }

            this.openSettings();
        }

        // Where the signal counts: everywhere, or in the listed US states, and wherever the location is unknown.
        gpcAppliesHere() {
            if (!this.gpcSignal) return false;
            if (this.gpc.scope !== 'us_states') return true;

            const detected = this.locationConfig?.detected || {};
            const country = String(detected.country || '').toUpperCase();
            const state = String(detected.state || '').toUpperCase();

            if (!/^[A-Z]{2}$/.test(country) || country === 'XX' || country === 'T1') return true;
            if (country !== 'US') return false;
            if (!/^[A-Z]{2}$/.test(state)) return true;

            return (this.gpc.states || []).includes(state);
        }

        isBlockedByGpc(category) {
            return this.gpcApplies && this.saleShare.includes(category);
        }

        // The same choice with the categories that sell or share turned off, when the signal counts.
        withGpc(categories) {
            if (!this.gpcApplies) return categories;

            const result = { ...categories };
            this.saleShare.forEach(category => {
                result[category] = false;
            });
            return result;
        }

        // Google tags stop the storage of the categories that sell or share, whatever the default of the site.
        denySaleShareInGoogle() {
            if (typeof gtag !== 'function') return;

            const update = {};
            if (this.saleShare.includes('marketing')) {
                update.ad_storage = 'denied';
                update.ad_user_data = 'denied';
                update.ad_personalization = 'denied';
            }
            if (this.saleShare.includes('analytics')) {
                update.analytics_storage = 'denied';
            }
            if (Object.keys(update).length) {
                gtag('consent', 'update', update);
            }
        }

        setupFloatingManageButton() {
            if (!this.settings.show_manage_button) return;

            const existingBtn = document.getElementById('digiconsent-floating-manage');
            if (existingBtn) return;

            const button = document.createElement('button');
            button.id = 'digiconsent-floating-manage';
            button.className = 'digiconsent-floating-manage';
            button.setAttribute('aria-label', this.i18n.cookiePreferences || 'Cookie Preferences');

            const imageUrl = this.settings.manage_button_image || '';
            if (imageUrl) {
                const img = document.createElement('img');
                img.src = imageUrl;
                img.alt = this.i18n.cookiePreferences || 'Cookie Preferences';
                img.style.width = '40px';
                img.style.height = '40px';
                button.appendChild(img);
            }

            const position = this.settings.manage_button_position || 'bottom-left';
            button.classList.add(`digiconsent-position-${position}`);

            button.addEventListener('click', () => this.openSettings());
            document.body.appendChild(button);
        }

        setupIframeUnblocking() {
            // Setup event delegation for iframe unblock buttons
            document.addEventListener('click', (e) => {
                if (e.target.classList.contains('digiconsent-unblock-iframe')) {
                    const placeholder = e.target.closest('.digiconsent-iframe-placeholder');
                    if (placeholder) {
                        this.unblockIframe(placeholder);
                    }
                }
            });

            // Also unblock iframes when consent is updated
            window.addEventListener('digiconsent:consent', () => {
                this.unblockAllIframes();
            });
        }

        unblockIframe(placeholder) {
            const category = placeholder.getAttribute('data-category');
            const src = placeholder.getAttribute('data-src');

            if (!category || !src) return;

            // Check if consent is explicitly saved (not just implicit)
            const hasExplicitConsent = this.consent && this.consent.action !== 'implicit_accept';

            // If user has explicit consent for this category, just show the iframe
            if (hasExplicitConsent && this.hasConsent(category)) {
                this.replaceWithIframe(placeholder, src);
                return;
            }

            // User clicked to unblock - accept ALL cookies and save consent like the banner button
            const newCategories = {
                necessary: true,
                analytics: true,
                marketing: true,
                functional: true
            };

            // Save consent (accept all) - this saves cookie and triggers the consent event
            this.saveConsent(newCategories, 'accept');

            // The consent event will trigger unblockAllIframes(), but we also call it directly
            // to ensure immediate unblocking without waiting for the event to propagate
            this.unblockAllIframes();
        }

        unblockAllIframes() {
            // Find all iframe placeholders and replace them if user has consent
            const placeholders = document.querySelectorAll('.digiconsent-iframe-placeholder');
            placeholders.forEach(placeholder => {
                const category = placeholder.getAttribute('data-category');
                const src = placeholder.getAttribute('data-src');

                if (category && src && this.hasConsent(category)) {
                    this.replaceWithIframe(placeholder, src);
                }
            });
        }

        replaceWithIframe(placeholder, src) {
            const iframe = document.createElement('iframe');
            iframe.src = src;
            iframe.setAttribute('frameborder', '0');
            iframe.setAttribute('allowfullscreen', '');

            // Replace placeholder with iframe (no inline styles)
            placeholder.parentNode.replaceChild(iframe, placeholder);
        }

        /**
         * Fetch location-specific configuration from REST API.
         * This enables cache compatibility by determining correct settings client-side.
         */
        async fetchLocationConfig() {
            try {
                const response = await fetch(this.geolocation.apiEndpoint, {
                    method: 'GET',
                    credentials: 'same-origin'
                });

                if (!response.ok) {
                    // 400 and 404: the country rules are off, or DigiConsent Pro is gone, so the settings of the site apply.
                    if (response.status !== 400 && response.status !== 404) this.settings.consent_behavior = 'opt-in';
                    console.warn('DigiConsent: Failed to fetch location config, using defaults');
                    return;
                }

                const data = await response.json();
                this.locationConfig = data;

                // No banner in this place: nothing is asked there, so nothing waits. An unknown place keeps the settings of the site.
                if (!data.should_show) {
                    this.hiddenHere = true;
                    if (data.detected?.country && data.detected.country !== 'UNKNOWN') this.settings.consent_behavior = 'notice-only';
                    return;
                }

                // Apply location-specific configuration
                if (data.config) {
                    this.applyLocationConfig(data.config);
                }

            } catch (error) {
                // Without an answer the visitor may be in a country that asks first: nothing starts before a choice.
                this.settings.consent_behavior = 'opt-in';
                console.warn('DigiConsent: Error fetching location config', error);
            }
        }

        /**
         * Apply location-specific configuration to banner and settings.
         * Updates text, buttons, and behavior based on user's location.
         */
        applyLocationConfig(config) {
            // Merge location config into settings
            this.settings = { ...this.settings, ...config };

            // Update consent expiry if location-specific
            if (config.consent_expiry) {
                this.consentExpiry = parseInt(config.consent_expiry);
            }

            // If banner doesn't exist yet, config will be used when it's created
            if (!this.banner) {
                return;
            }

            // Update banner text elements
            if (config.pre_heading_text) {
                const preHeading = this.banner.querySelector('.digiconsent-banner-pre-heading');
                if (preHeading) {
                    preHeading.textContent = config.pre_heading_text;
                }
            }

            if (config.heading_text) {
                const heading = this.banner.querySelector('.digiconsent-banner-heading-text');
                if (heading) {
                    heading.textContent = config.heading_text;
                }
            }

            // Handle description and privacy link updates together
            const description = this.banner.querySelector('.digiconsent-banner-content p');
            if (description) {
                // Store privacy link data before any modifications
                let existingLink = description.querySelector('.digiconsent-privacy-link');
                let privacyLinkData = null;

                if (existingLink) {
                    privacyLinkData = {
                        href: existingLink.href,
                        text: existingLink.textContent
                    };
                }

                // Update description text if provided
                if (config.description_text) {
                    description.innerHTML = config.description_text;
                }

                // Determine privacy link settings - config overrides existing
                const privacyUrl = config.privacy_policy_url || (privacyLinkData ? privacyLinkData.href : null);
                const privacyText = config.privacy_policy_text || (privacyLinkData ? privacyLinkData.text : null) || this.i18n.privacyPolicy || 'Privacy Policy';
                const hasPrivacyPage = config.privacy_policy_page || privacyLinkData;

                // Add privacy link if we have URL (from config or preserved)
                if (hasPrivacyPage && privacyUrl) {
                    let privacyLink = description.querySelector('.digiconsent-privacy-link');
                    if (!privacyLink) {
                        privacyLink = document.createElement('a');
                        privacyLink.className = 'digiconsent-privacy-link';
                        privacyLink.target = '_blank';
                        description.appendChild(document.createTextNode(' '));
                        description.appendChild(privacyLink);
                    }
                    privacyLink.href = privacyUrl;
                    privacyLink.textContent = privacyText;
                }
            }

            // Update button text and visibility
            const acceptBtn = this.banner.querySelector('[data-action="accept"]');
            if (acceptBtn) {
                if (config.show_accept_button === false) {
                    acceptBtn.style.display = 'none';
                } else if (config.accept_button_text) {
                    acceptBtn.textContent = config.accept_button_text;
                }
            }

            const rejectBtn = this.banner.querySelector('[data-action="reject"]');
            if (rejectBtn) {
                if (config.show_reject_button === false) {
                    rejectBtn.style.display = 'none';
                } else if (config.reject_button_text) {
                    rejectBtn.textContent = config.reject_button_text;
                }
            }

            const settingsBtn = this.banner.querySelector('[data-action="settings"]');
            if (settingsBtn) {
                if (config.show_settings_button === false) {
                    settingsBtn.style.display = 'none';
                } else if (config.settings_button_text) {
                    settingsBtn.textContent = config.settings_button_text;
                }
            }

            // Note: Implicit acceptance for opt-out/notice-only is handled in checkConsent()
            // to ensure banner can still be shown if configured to do so.
        }
    }

    window.DigiConsent = new DigiConsent();
})();