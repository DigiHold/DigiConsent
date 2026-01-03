<?php
/**
 * DigiConsent Script Generator
 *
 * Generates tracking scripts from quick-add field values.
 *
 * phpcs:disable WordPress.WP.EnqueuedResources.NonEnqueuedScript
 *
 * IMPORTANT - Script Enqueue Exemption:
 * This class generates inline tracking scripts (Google Analytics, Facebook Pixel, GTM, etc.)
 * that cannot use wp_add_inline_script() because:
 *
 * 1. Third-party tracking scripts require exact formatting specified by vendors (Google, Meta, etc.)
 * 2. Consent-based blocking requires custom attributes (type="text/plain" data-category="...")
 *    which wp_add_inline_script() does not support
 * 3. Some scripts must load before the main frontend script (e.g., Google Consent Mode)
 *
 * SECURITY:
 * - All dynamic values (IDs, keys) are escaped with esc_js() before insertion
 * - Output is sanitized with wp_kses() in class-digiconsent-scripts.php
 * - Only administrator users can configure these scripts (manage_options capability)
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Handles automatic script generation for popular tracking services.
 *
 * All generated scripts use esc_js() for dynamic value escaping.
 */
class DigiConsent_Script_Generator {
	/**
	 * Generate Google Tag Manager script (head section).
	 *
	 * @param string $container_id GTM Container ID (GTM-XXXXXXX).
	 * @return string Generated script tag.
	 */
	public static function generate_gtm_script( $container_id ) {
		if ( empty( $container_id ) ) {
			return '';
		}

		return sprintf(
			'<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({\'gtm.start\':
new Date().getTime(),event:\'gtm.js\'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!=\'dataLayer\'?\'&l=\'+l:\'\';j.async=true;j.src=
\'https://www.googletagmanager.com/gtm.js?id=\'+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,\'script\',\'dataLayer\',\'%s\');</script>
<!-- End Google Tag Manager -->',
			esc_js( $container_id )
		);
	}

	/**
	 * Generate Google Tag Manager noscript (body section).
	 *
	 * @param string $container_id GTM Container ID (GTM-XXXXXXX).
	 * @return string Generated noscript tag.
	 */
	public static function generate_gtm_noscript( $container_id ) {
		if ( empty( $container_id ) ) {
			return '';
		}

		return sprintf(
			'<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=%s"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->',
			esc_js( $container_id )
		);
	}

	/**
	 * Generate Google Analytics 4 script.
	 *
	 * @param string $measurement_id GA4 Measurement ID (G-XXXXXXXXXX).
	 * @return string Generated script tag.
	 */
	public static function generate_ga4_script( $measurement_id ) {
		if ( empty( $measurement_id ) ) {
			return '';
		}

		return sprintf(
			'<!-- Google Analytics 4 -->
<script async src="https://www.googletagmanager.com/gtag/js?id=%1$s"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag(\'js\', new Date());
  gtag(\'config\', \'%1$s\');
</script>',
			esc_js( $measurement_id )
		);
	}

	/**
	 * Generate Hotjar script.
	 *
	 * @param string $site_id Hotjar Site ID.
	 * @return string Generated script tag.
	 */
	public static function generate_hotjar_script( $site_id ) {
		if ( empty( $site_id ) ) {
			return '';
		}

		return sprintf(
			'<!-- Hotjar Tracking Code -->
<script>
  (function(h,o,t,j,a,r){
    h.hj=h.hj||function(){(h.hj.q=h.hj.q||[]).push(arguments)};
    h._hjSettings={hjid:%s,hjsv:6};
    a=o.getElementsByTagName(\'head\')[0];
    r=o.createElement(\'script\');r.async=1;
    r.src=t+h._hjSettings.hjid+j+h._hjSettings.hjsv;
    a.appendChild(r);
  })(window,document,\'https://static.hotjar.com/c/hotjar-\',\'.js?sv=\');
</script>',
			esc_js( $site_id )
		);
	}

	/**
	 * Generate Facebook Pixel script.
	 *
	 * @param string $pixel_id Facebook Pixel ID.
	 * @return string Generated script tag.
	 */
	public static function generate_facebook_pixel_script( $pixel_id ) {
		if ( empty( $pixel_id ) ) {
			return '';
		}

		return sprintf(
			'<!-- Meta Pixel Code -->
<script>
  !function(f,b,e,v,n,t,s)
  {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
  n.callMethod.apply(n,arguments):n.queue.push(arguments)};
  if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version=\'2.0\';
  n.queue=[];t=b.createElement(e);t.async=!0;
  t.src=v;s=b.getElementsByTagName(e)[0];
  s.parentNode.insertBefore(t,s)}(window, document,\'script\',
  \'https://connect.facebook.net/en_US/fbevents.js\');
  fbq(\'init\', \'%s\');
  fbq(\'track\', \'PageView\');
</script>
<noscript><img height="1" width="1" style="display:none"
  src="https://www.facebook.com/tr?id=%s&ev=PageView&noscript=1"
/></noscript>',
			esc_js( $pixel_id ),
			esc_js( $pixel_id )
		);
	}

	/**
	 * Generate TikTok Pixel script.
	 *
	 * @param string $pixel_id TikTok Pixel ID.
	 * @return string Generated script tag.
	 */
	public static function generate_tiktok_pixel_script( $pixel_id ) {
		if ( empty( $pixel_id ) ) {
			return '';
		}

		return sprintf(
			'<!-- TikTok Pixel Code -->
<script>
  !function (w, d, t) {
    w.TiktokAnalyticsObject=t;var ttq=w[t]=w[t]||[];ttq.methods=["page","track","identify","instances","debug","on","off","once","ready","alias","group","enableCookie","disableCookie"],ttq.setAndDefer=function(t,e){t[e]=function(){t.push([e].concat(Array.prototype.slice.call(arguments,0)))}};for(var i=0;i<ttq.methods.length;i++)ttq.setAndDefer(ttq,ttq.methods[i]);ttq.instance=function(t){for(var e=ttq._i[t]||[],n=0;n<ttq.methods.length;n++)ttq.setAndDefer(e,ttq.methods[n]);return e},ttq.load=function(e,n){var i="https://analytics.tiktok.com/i18n/pixel/events.js";ttq._i=ttq._i||{},ttq._i[e]=[],ttq._i[e]._u=i,ttq._t=ttq._t||{},ttq._t[e]=+new Date,ttq._o=ttq._o||{},ttq._o[e]=n||{};var o=document.createElement("script");o.type="text/javascript",o.async=!0,o.src=i+"?sdkid="+e+"&lib="+t;var a=document.getElementsByTagName("script")[0];a.parentNode.insertBefore(o,a)};
    ttq.load(\'%s\');
    ttq.page();
  }(window, document, \'ttq\');
</script>',
			esc_js( $pixel_id )
		);
	}

	/**
	 * Generate LinkedIn Insight Tag script.
	 *
	 * @param string $partner_id LinkedIn Partner ID.
	 * @return string Generated script tag.
	 */
	public static function generate_linkedin_insight_script( $partner_id ) {
		if ( empty( $partner_id ) ) {
			return '';
		}

		return sprintf(
			'<!-- LinkedIn Insight Tag -->
<script type="text/javascript">
  _linkedin_partner_id = "%s";
  window._linkedin_data_partner_ids = window._linkedin_data_partner_ids || [];
  window._linkedin_data_partner_ids.push(_linkedin_partner_id);
</script>
<script type="text/javascript">
  (function(l) {
    if (!l){window.lintrk = function(a,b){window.lintrk.q.push([a,b])};
    window.lintrk.q=[]}
    var s = document.getElementsByTagName("script")[0];
    var b = document.createElement("script");
    b.type = "text/javascript";b.async = true;
    b.src = "https://snap.licdn.com/li.lms-analytics/insight.min.js";
    s.parentNode.insertBefore(b, s);})(window.lintrk);
</script>
<noscript>
  <img height="1" width="1" style="display:none;" alt="" src="https://px.ads.linkedin.com/collect/?pid=%s&fmt=gif" />
</noscript>',
			esc_js( $partner_id ),
			esc_js( $partner_id )
		);
	}

	/**
	 * Generate Google Maps API script.
	 *
	 * @param string $api_key Google Maps API Key.
	 * @return string Generated script tag.
	 */
	public static function generate_google_maps_script( $api_key ) {
		if ( empty( $api_key ) ) {
			return '';
		}

		return sprintf(
			'<!-- Google Maps API -->
<script async src="https://maps.googleapis.com/maps/api/js?key=%s&callback=initMap"></script>',
			esc_js( $api_key )
		);
	}

	/**
	 * Generate Google reCAPTCHA v3 script.
	 *
	 * @param string $site_key reCAPTCHA Site Key.
	 * @return string Generated script tag.
	 */
	public static function generate_recaptcha_script( $site_key ) {
		if ( empty( $site_key ) ) {
			return '';
		}

		return sprintf(
			'<!-- Google reCAPTCHA v3 -->
<script src="https://www.google.com/recaptcha/api.js?render=%s"></script>',
			esc_js( $site_key )
		);
	}

	/**
	 * Generate Intercom script.
	 *
	 * @param string $app_id Intercom App ID.
	 * @return string Generated script tag.
	 */
	public static function generate_intercom_script( $app_id ) {
		if ( empty( $app_id ) ) {
			return '';
		}

		return sprintf(
			'<!-- Intercom -->
<script>
  window.intercomSettings = {
    api_base: "https://api-iam.intercom.io",
    app_id: "%s"
  };
</script>
<script>
  (function(){var w=window;var ic=w.Intercom;if(typeof ic==="function"){ic(\'reattach_activator\');ic(\'update\',w.intercomSettings);}else{var d=document;var i=function(){i.c(arguments);};i.q=[];i.c=function(args){i.q.push(args);};w.Intercom=i;var l=function(){var s=d.createElement(\'script\');s.type=\'text/javascript\';s.async=true;s.src=\'https://widget.intercom.io/widget/%s\';var x=d.getElementsByTagName(\'script\')[0];x.parentNode.insertBefore(s,x);};if(document.readyState===\'complete\'){l();}else if(w.attachEvent){w.attachEvent(\'onload\',l);}else{w.addEventListener(\'load\',l,false);}}})();
</script>',
			esc_js( $app_id ),
			esc_js( $app_id )
		);
	}

	/**
	 * Generate Zendesk Chat script.
	 *
	 * @param string $key Zendesk Chat Key.
	 * @return string Generated script tag.
	 */
	public static function generate_zendesk_script( $key ) {
		if ( empty( $key ) ) {
			return '';
		}

		return sprintf(
			'<!-- Zendesk Chat -->
<script id="ze-snippet" src="https://static.zdassets.com/ekr/snippet.js?key=%s"></script>',
			esc_js( $key )
		);
	}

	/**
	 * Generate all scripts for a given category based on quick-add fields.
	 *
	 * @param string $category Category name (analytics, marketing, functional).
	 * @param array  $category_data Category data array with quick-add fields.
	 * @param string $section Section name (head, body, footer).
	 * @return string Generated scripts combined.
	 */
	public static function generate_category_scripts( $category, $category_data, $section ) {
		$generated_scripts = array();

		// Generate Necessary scripts
		if ( 'necessary' === $category ) {
			if ( 'head' === $section ) {
				if ( ! empty( $category_data['google_maps_api_key'] ) ) {
					$generated_scripts[] = self::generate_google_maps_script( $category_data['google_maps_api_key'] );
				}

				if ( ! empty( $category_data['recaptcha_site_key'] ) ) {
					$generated_scripts[] = self::generate_recaptcha_script( $category_data['recaptcha_site_key'] );
				}
			}
		}

		// Generate Analytics scripts
		if ( 'analytics' === $category ) {
			if ( 'head' === $section ) {
				// GTM head script
				if ( ! empty( $category_data['gtm_id'] ) ) {
					$generated_scripts[] = self::generate_gtm_script( $category_data['gtm_id'] );
				}

				// GA4 direct implementation
				if ( ! empty( $category_data['ga4_id'] ) ) {
					$generated_scripts[] = self::generate_ga4_script( $category_data['ga4_id'] );
				}

				if ( ! empty( $category_data['hotjar_id'] ) ) {
					$generated_scripts[] = self::generate_hotjar_script( $category_data['hotjar_id'] );
				}
			}

			if ( 'body' === $section ) {
				// GTM noscript tag (must be immediately after opening body tag)
				if ( ! empty( $category_data['gtm_id'] ) ) {
					$generated_scripts[] = self::generate_gtm_noscript( $category_data['gtm_id'] );
				}
			}
		}

		// Generate Marketing scripts
		if ( 'marketing' === $category ) {
			if ( 'head' === $section ) {
				if ( ! empty( $category_data['facebook_pixel_id'] ) ) {
					$generated_scripts[] = self::generate_facebook_pixel_script( $category_data['facebook_pixel_id'] );
				}

				if ( ! empty( $category_data['tiktok_pixel_id'] ) ) {
					$generated_scripts[] = self::generate_tiktok_pixel_script( $category_data['tiktok_pixel_id'] );
				}

				if ( ! empty( $category_data['linkedin_partner_id'] ) ) {
					$generated_scripts[] = self::generate_linkedin_insight_script( $category_data['linkedin_partner_id'] );
				}
			}
		}

		// Generate Functional scripts
		if ( 'functional' === $category ) {
			if ( 'head' === $section ) {
				if ( ! empty( $category_data['intercom_app_id'] ) ) {
					$generated_scripts[] = self::generate_intercom_script( $category_data['intercom_app_id'] );
				}

				if ( ! empty( $category_data['zendesk_key'] ) ) {
					$generated_scripts[] = self::generate_zendesk_script( $category_data['zendesk_key'] );
				}
			}
		}

		return ! empty( $generated_scripts ) ? implode( "\n\n", $generated_scripts ) : '';
	}
}
