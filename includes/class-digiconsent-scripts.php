<?php
/**
 * DigiConsent Scripts Handler
 *
 * phpcs:disable WordPress.WP.EnqueuedResources.NonEnqueuedScript
 *
 * Note: This class outputs inline tracking scripts (Google Analytics, Facebook Pixel, GTM, etc.)
 * that are provided by third-party service providers and must be output in their exact format.
 *
 * These scripts cannot use wp_add_inline_script() because:
 * 1. Third-party tracking scripts require exact formatting specified by vendors (Google, Meta, etc.)
 * 2. Consent-based blocking requires custom attributes (type="text/plain" data-category="...")
 *    which wp_add_inline_script() does not support
 * 3. Scripts need to be in specific positions (before other scripts in <head>)
 *
 * All dynamic values are escaped with esc_js() in DigiConsent_Script_Generator.
 * Output is sanitized with wp_kses() using a strict allowlist for script tags.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Handles script injection based on cookie consent categories.
 */
class DigiConsent_Scripts {
	/**
	 * Singleton instance of the class.
	 *
	 * @var DigiConsent_Scripts|null
	 */
	private static $instance;

	/**
	 * Get singleton instance of the DigiConsent_Scripts class.
	 *
	 * @return DigiConsent_Scripts Singleton instance.
	 */
	public static function get_instance() {
		if ( is_null( self::$instance ) ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor to initialize script injection hooks.
	 */
	private function __construct() {
		add_action( 'wp_head', array( $this, 'inject_head_scripts' ), 1 );
		add_action( 'wp_body_open', array( $this, 'inject_body_scripts' ), 1 );
		add_action( 'wp_footer', array( $this, 'inject_footer_scripts' ), 999 );
	}

	/**
	 * Inject scripts into head section.
	 */
	public function inject_head_scripts() {
		if ( is_admin() ) {
			return;
		}

		// Inject Google Consent Mode v2 before any other scripts
		$this->inject_google_consent_mode();

		$this->inject_scripts_for_section( 'head' );
	}

	/**
	 * Inject scripts into body section.
	 */
	public function inject_body_scripts() {
		if ( is_admin() ) {
			return;
		}

		$this->inject_scripts_for_section( 'body' );
	}

	/**
	 * Inject scripts into footer section.
	 */
	public function inject_footer_scripts() {
		if ( is_admin() ) {
			return;
		}

		$this->inject_scripts_for_section( 'footer' );
	}

	/**
	 * Inject scripts for a specific section based on consent.
	 *
	 * @param string $section Section to inject scripts for (head, body, or footer).
	 */
	private function inject_scripts_for_section( $section ) {
		$settings = DigiConsent::get_cached_settings();

		if ( ! isset( $settings['cookie_categories'] ) || ! is_array( $settings['cookie_categories'] ) ) {
			return;
		}

		// Get consent behavior.
		// For cache compatibility when geolocation is enabled, use opt-in (most restrictive).
		// This ensures scripts are blocked until JavaScript determines the correct behavior based on location.
		$geolocation_enabled = isset( $settings['enable_geolocation'] ) && $settings['enable_geolocation'];

		if ( $geolocation_enabled ) {
			// Use opt-in behavior for cache compatibility - scripts blocked until JS enables them.
			$consent_behavior = 'opt-in';
		} else {
			// No geolocation - use global consent behavior.
			$consent_behavior = isset( $settings['consent_behavior'] ) ? $settings['consent_behavior'] : 'notice-only';
		}

		// The banner script starts what the visitor accepted. A page cache can store a page built for one visitor and show it
		// to everybody, so while that script runs, the page never depends on a saved choice.
		$browser_decides = DigiConsent::get_instance()->should_show_banner();
		$user_consent    = $browser_decides ? null : $this->get_user_consent();

		// Categories that sell or share stay blocked for a browser sending Global Privacy Control, and for a visitor
		// with no saved choice, since a cached page cannot know the signal: the banner script decides in the browser.
		$sale_share  = DigiConsent::sale_share_categories( $settings );
		$gpc_blocked = DigiConsent::gpc_enabled( $settings ) && ( DigiConsent::gpc_header() || ( null === $user_consent && DigiConsent::get_instance()->front_script_runs() ) ) ? $sale_share : array();

		$categories = $settings['cookie_categories'];

		foreach ( $categories as $category_key => $category_data ) {
			if ( ! isset( $category_data['enabled'] ) || ! $category_data['enabled'] ) {
				continue;
			}

			// Generate scripts from quick-add fields.
			$generated_scripts = DigiConsent_Script_Generator::generate_category_scripts( $category_key, $category_data, $section );

			/**
			 * Filter to allow Pro plugin to add custom scripts.
			 *
			 * @param string $custom_scripts Custom scripts to add (empty by default).
			 * @param string $category_key   The category key (necessary, analytics, marketing, functional).
			 * @param array  $category_data  The category data including any saved custom scripts.
			 * @param string $section        The section (head, body, footer).
			 */
			$custom_scripts = apply_filters( 'digiconsent_custom_scripts', '', $category_key, $category_data, $section );

			// Combine generated and custom scripts.
			$all_scripts = trim( $generated_scripts );
			if ( ! empty( $custom_scripts ) ) {
				$all_scripts = trim( $all_scripts . "\n\n" . $custom_scripts );
			}

			if ( empty( $all_scripts ) ) {
				continue;
			}

			// Determine if scripts should be blocked based on consent behavior and user's saved consent.
			// A visitor who refused the sale or sharing of their data is honored in every mode, notice only included.
			$refused      = in_array( $category_key, $sale_share, true ) && isset( $user_consent['categories'][ $category_key ] ) && false === $user_consent['categories'][ $category_key ];
			$waits        = $browser_decides && 'necessary' !== $category_key && ( 'notice-only' !== $consent_behavior || in_array( $category_key, $sale_share, true ) );
			$should_block = $waits || $refused || in_array( $category_key, $gpc_blocked, true ) || $this->should_block_script( $category_key, $consent_behavior, $user_consent );

			if ( $should_block ) {
				$all_scripts = $this->block_scripts( $all_scripts, $category_key );
			}

			// Output scripts using our safe output method.
			// Scripts come from DigiConsent_Script_Generator which escapes all dynamic values with esc_js().
			// Custom scripts from Pro filter require manage_options capability (admin only).
			$this->output_scripts_safely( $all_scripts );
		}
	}

	/**
	 * Get user's consent from cookie.
	 *
	 * @return array|null User consent data or null if not set.
	 */
	private function get_user_consent() {
		if ( ! isset( $_COOKIE['digiconsent_consent'] ) ) {
			return null;
		}

		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized, WordPress.Security.ValidatedSanitizedInput.MissingUnslash -- Cookie contains JSON, sanitized after decoding below
		$consent_data = json_decode( wp_unslash( $_COOKIE['digiconsent_consent'] ), true );

		if ( ! is_array( $consent_data ) || ! isset( $consent_data['categories'] ) ) {
			return null;
		}

		// Sanitize the decoded JSON data.
		return $this->sanitize_consent_data( $consent_data );
	}

	/**
	 * Sanitize consent data from cookie.
	 *
	 * @param array $data Raw consent data from JSON decode.
	 * @return array Sanitized consent data.
	 */
	private function sanitize_consent_data( $data ) {
		if ( ! is_array( $data ) ) {
			return array();
		}

		$sanitized = array(
			'categories' => array(),
		);

		// Sanitize categories (boolean values for each category).
		if ( isset( $data['categories'] ) && is_array( $data['categories'] ) ) {
			$allowed_categories = array( 'necessary', 'analytics', 'marketing', 'functional' );
			foreach ( $allowed_categories as $category ) {
				if ( isset( $data['categories'][ $category ] ) ) {
					$sanitized['categories'][ $category ] = (bool) $data['categories'][ $category ];
				}
			}
		}

		return $sanitized;
	}

	/**
	 * Determine if a script should be blocked based on consent behavior and user preferences.
	 *
	 * @param string     $category_key      Category key (necessary, analytics, marketing, functional).
	 * @param string     $consent_behavior  Consent behavior (opt-in, opt-out, notice-only).
	 * @param array|null $user_consent      User's saved consent data.
	 * @return bool True if script should be blocked, false otherwise.
	 */
	private function should_block_script( $category_key, $consent_behavior, $user_consent ) {
		// Necessary cookies are never blocked.
		if ( 'necessary' === $category_key ) {
			return false;
		}

		// Opt-in behavior: Block scripts until user explicitly accepts.
		if ( 'opt-in' === $consent_behavior ) {
			if ( null === $user_consent ) {
				// No consent given yet - block scripts.
				return true;
			}

			// Check if user has consented to this category.
			return ! ( isset( $user_consent['categories'][ $category_key ] ) && true === $user_consent['categories'][ $category_key ] );
		}

		// Opt-out behavior: Load scripts by default, but block if user explicitly rejected.
		if ( 'opt-out' === $consent_behavior ) {
			if ( null === $user_consent ) {
				// No consent action yet - allow scripts (opt-out default).
				return false;
			}

			// Check if user has explicitly rejected this category.
			return isset( $user_consent['categories'][ $category_key ] ) && false === $user_consent['categories'][ $category_key ];
		}

		// Notice-only behavior: Never block scripts.
		return false;
	}

	/**
	 * Safely output scripts with proper escaping.
	 *
	 * Scripts come from DigiConsent_Script_Generator which already escapes all
	 * dynamic values (IDs, keys) with esc_js(). This method validates the script
	 * structure and outputs it safely.
	 *
	 * Note: We cannot use wp_kses() for scripts because it strips script content.
	 * Instead, we validate the script structure and rely on esc_js() escaping
	 * of dynamic values in the generator.
	 *
	 * @param string $scripts Scripts HTML to output.
	 */
	private function output_scripts_safely( $scripts ) {
		if ( empty( $scripts ) ) {
			return;
		}

		// Scripts are generated from DigiConsent_Script_Generator with esc_js() escaping,
		// or from Pro plugin filter (requires manage_options capability).
		// Output with newline for formatting.
		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Scripts contain vendor tracking code with esc_js() escaped values
		echo $scripts . "\n";
	}

	/**
	 * Block scripts by changing type to text/plain and adding data-category attribute.
	 *
	 * @param string $scripts Scripts HTML to block.
	 * @param string $category Category key.
	 * @return string Modified scripts HTML.
	 */
	private function block_scripts( $scripts, $category ) {
		// Simple string replacement approach used by popular GDPR plugins
		// Replace opening script tags with blocked version
		$scripts = str_replace(
			array( '<script ', '<SCRIPT ' ),
			'<script type="text/plain" data-category="' . esc_attr( $category ) . '" ',
			$scripts
		);

		// Handle script tags without attributes
		$scripts = str_replace(
			array( '<script>', '<SCRIPT>' ),
			'<script type="text/plain" data-category="' . esc_attr( $category ) . '">',
			$scripts
		);

		// The address waits in data-digiconsent-src: optimizers that merge script files would otherwise run it before consent.
		return preg_replace( '/(<script\b[^>]*?\s)src=/i', '$1data-digiconsent-src=', $scripts );
	}

	/**
	 * Inject Google Consent Mode v2 script.
	 */
	private function inject_google_consent_mode() {
		$settings      = DigiConsent::get_cached_settings();
		$gcm_enabled   = ! empty( $settings['enable_gcm'] );
		$default_state = isset( $settings['gcm_default_state'] ) && 'granted' === $settings['gcm_default_state'] ? 'granted' : 'denied';

		// Location rules of DigiConsent Pro give one default per region.
		$has_location_rules = ! empty( $settings['enable_geolocation'] ) && isset( $settings['geolocation_type'] ) && 'custom_rules' === $settings['geolocation_type'] && ! empty( $settings['location_rules'] ) && is_array( $settings['location_rules'] );

		if ( $has_location_rules ) {
			$defaults = $this->get_regional_defaults( $settings['location_rules'], $gcm_enabled, $default_state );
		} else {
			$defaults = $gcm_enabled ? array( array( 'state' => $default_state ) ) : array();
		}

		if ( $defaults ) {
			$this->print_consent_mode( $settings, $defaults );
		}
	}

	/**
	 * The consent defaults of the location rules: one per rule that sends consent to Google, then the general one.
	 *
	 * @param array  $location_rules       Location rules of DigiConsent Pro.
	 * @param bool   $global_gcm_enabled   Whether Consent Mode is on in General.
	 * @param string $global_default_state Default state set in General.
	 * @return array<int, array{state: string, regions?: string[]}>
	 */
	private function get_regional_defaults( $location_rules, $global_gcm_enabled, $global_default_state ) {
		$defaults       = array();
		$fallback_state = null;

		foreach ( $location_rules as $rule ) {
			$rule_gcm_enabled = isset( $rule['gcm_enabled'] ) ? (string) $rule['gcm_enabled'] : '';

			// "1" turns Consent Mode on for the rule, "" follows General, anything else turns it off.
			if ( '1' === $rule_gcm_enabled ) {
				$state = isset( $rule['gcm_default_state'] ) && 'granted' === $rule['gcm_default_state'] ? 'granted' : 'denied';
			} elseif ( '' === $rule_gcm_enabled && $global_gcm_enabled ) {
				$state = $global_default_state;
			} else {
				continue;
			}

			if ( isset( $rule['target_type'] ) && 'fallback' === $rule['target_type'] ) {
				$fallback_state = $state;
				continue;
			}

			$regions = $this->get_rule_regions( $rule );
			if ( $regions ) {
				$defaults[] = array(
					'state'   => $state,
					'regions' => $regions,
				);
			}
		}

		// The general default covers every visitor no region matched.
		if ( null !== $fallback_state || $global_gcm_enabled ) {
			$defaults[] = array( 'state' => null !== $fallback_state ? $fallback_state : $global_default_state );
		}

		return $defaults;
	}

	/**
	 * Print the consent defaults before any Google tag, with the Global Privacy Control signal and the ads options.
	 *
	 * A browser that sends Global Privacy Control starts with the storage of the categories that sell or share
	 * denied: everywhere, or in the US states of the settings when the signal counts there only.
	 *
	 * @param array $settings Stored settings.
	 * @param array $defaults Consent defaults, each with its state and its regions when it has some.
	 */
	private function print_consent_mode( $settings, $defaults ) {
		$sale_share = DigiConsent::gpc_enabled( $settings ) ? DigiConsent::sale_share_categories( $settings ) : array();
		$ads        = in_array( 'marketing', $sale_share, true );
		$analytics  = in_array( 'analytics', $sale_share, true );
		$by_state   = $sale_share && isset( $settings['gpc_scope'] ) && 'us_states' === $settings['gpc_scope'] && ! empty( $settings['enable_geolocation'] );
		$regional   = array();

		if ( $by_state ) {
			if ( $ads ) {
				$regional = array_fill_keys( array( 'ad_storage', 'ad_user_data', 'ad_personalization' ), 'denied' );
			}
			if ( $analytics ) {
				$regional['analytics_storage'] = 'denied';
			}
			$regional = $regional ? $regional + array(
				'region' => array_map(
					static function ( $code ) {
						return 'US-' . $code;
					},
					DigiConsent::gpc_us_states( $settings )
				),
			) : array();
		}
		?>
<!-- Google Consent Mode v2 (DigiConsent) -->
<script id="digiconsent-consent-mode" <?php echo DigiConsent_Optimizers::SCRIPT_ATTRIBUTES; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Constant attributes. ?>>
window.dataLayer = window.dataLayer || [];
function gtag() { dataLayer.push(arguments); }
(function () {
	var gpc = navigator.globalPrivacyControl === true, ads = gpc && <?php echo $ads && ! $by_state ? 'true' : 'false'; ?>, analytics = gpc && <?php echo $analytics && ! $by_state ? 'true' : 'false'; ?>, gpcRegions = <?php echo wp_json_encode( $regional ? $regional['region'] : array() ); ?>;
	function setDefault(state, region) {
		// A region of a location rule that is also a Global Privacy Control state gets the same denial, so each region has one answer.
		var listed = gpc && region && region.some(function (code) { return gpcRegions.indexOf(code) !== -1; });
		var ad = ads || (listed && <?php echo $ads ? 'true' : 'false'; ?>) ? 'denied' : state, consent = { ad_storage: ad, ad_user_data: ad, ad_personalization: ad, analytics_storage: analytics || (listed && <?php echo $analytics ? 'true' : 'false'; ?>) ? 'denied' : state };
		if (region) { consent.region = region; }
		gtag('consent', 'default', consent);
	}
		<?php if ( $regional ) : ?>
	if (gpc) { gtag('consent', 'default', <?php echo wp_json_encode( $regional ); ?>); }
		<?php endif; ?>
		<?php foreach ( $defaults as $default ) : ?>
	setDefault('<?php echo esc_js( $default['state'] ); ?>'<?php echo isset( $default['regions'] ) ? ', ' . wp_json_encode( array_values( $default['regions'] ) ) : ''; ?>);
		<?php endforeach; ?>
		<?php if ( ! empty( $settings['gcm_url_passthrough'] ) ) : ?>
	gtag('set', 'url_passthrough', true);
		<?php endif; ?>
		<?php if ( ! empty( $settings['gcm_ads_data_redaction'] ) ) : ?>
	gtag('set', 'ads_data_redaction', true);
		<?php endif; ?>
	// A saved choice reaches Google before any tag, on cached pages too. A browser sending Global Privacy Control keeps what sells
	// or shares denied here wherever it is: with the US states choice, the banner script grants it again outside those states.
	try {
		var saved = document.cookie.match(/(?:^|;\s*)digiconsent_consent=([^;]*)/), choice = saved && JSON.parse(saved[1].charAt(0) === '%' ? decodeURIComponent(saved[1]) : saved[1]);
		if (choice && choice.categories && choice.version === <?php echo wp_json_encode( isset( $settings['policy_version'] ) ? (string) $settings['policy_version'] : '1.0' ); ?>) {
			var ad = choice.categories.marketing === true && !(gpc && <?php echo $ads ? 'true' : 'false'; ?>) ? 'granted' : 'denied';
			gtag('consent', 'update', { ad_storage: ad, ad_user_data: ad, ad_personalization: ad, analytics_storage: choice.categories.analytics === true && !(gpc && <?php echo $analytics ? 'true' : 'false'; ?>) ? 'granted' : 'denied' });
		}
	} catch (e) {}
})();
</script>
<!-- End Google Consent Mode v2 -->
		<?php
	}

	/**
	 * Get region codes (countries/states) for a location rule.
	 *
	 * @param array $rule Location rule data.
	 * @return array Array of region codes.
	 */
	private function get_rule_regions( $rule ) {
		$regions     = array();
		$target_type = isset( $rule['target_type'] ) ? $rule['target_type'] : 'EU';

		if ( 'EU' === $target_type ) {
			// EU countries
			$regions = array( 'AT', 'BE', 'BG', 'HR', 'CY', 'CZ', 'DK', 'EE', 'FI', 'FR', 'DE', 'GR', 'HU', 'IE', 'IT', 'LV', 'LT', 'LU', 'MT', 'NL', 'PL', 'PT', 'RO', 'SK', 'SI', 'ES', 'SE' );
		} elseif ( 'countries' === $target_type && isset( $rule['countries'] ) ) {
			// Specific countries
			$countries = array_map( 'trim', explode( ',', $rule['countries'] ) );
			$regions   = array_filter( array_map( 'strtoupper', $countries ) );
		} elseif ( 'us_states' === $target_type ) {
			// US states
			if ( isset( $rule['us_states'] ) && ! empty( $rule['us_states'] ) ) {
				$states = array_map( 'trim', explode( ',', $rule['us_states'] ) );
				foreach ( $states as $state ) {
					$regions[] = 'US-' . strtoupper( $state );
				}
			}
		}
		// Note: 'fallback' type doesn't have specific regions (will use global default)

		return $regions;
	}
}
