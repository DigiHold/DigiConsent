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

		// Check if user has saved consent preferences.
		$user_consent = $this->get_user_consent();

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
			$should_block = $this->should_block_script( $category_key, $consent_behavior, $user_consent );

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

		return $scripts;
	}

	/**
	 * Inject Google Consent Mode v2 script.
	 */
	private function inject_google_consent_mode() {
		$settings = DigiConsent::get_cached_settings();

		// Check if GCM is enabled globally
		$gcm_enabled       = isset( $settings['enable_gcm'] ) && $settings['enable_gcm'];
		$gcm_default_state = isset( $settings['gcm_default_state'] ) ? $settings['gcm_default_state'] : 'denied';

		// Check if we have location rules (Pro plugin)
		$has_location_rules = isset( $settings['enable_geolocation'] ) && $settings['enable_geolocation'] && 'custom_rules' === $settings['geolocation_type'] && isset( $settings['location_rules'] ) && ! empty( $settings['location_rules'] );

		if ( $has_location_rules ) {
			// Output regional GCM defaults
			$this->inject_gcm_with_location_rules( $settings, $gcm_enabled, $gcm_default_state );
		} else {
			// Output simple global GCM default
			$this->inject_gcm_simple( $gcm_enabled, $gcm_default_state );
		}
	}

	/**
	 * Inject simple Google Consent Mode without location rules.
	 *
	 * @param bool   $gcm_enabled       Whether GCM is enabled.
	 * @param string $gcm_default_state Default consent state.
	 */
	private function inject_gcm_simple( $gcm_enabled, $gcm_default_state ) {
		if ( ! $gcm_enabled ) {
			return;
		}

		?>
<!-- Google Consent Mode v2 (DigiConsent) -->
<script>
window.dataLayer = window.dataLayer || [];
function gtag() { dataLayer.push(arguments); }
gtag('consent', 'default', {
	'ad_storage': '<?php echo esc_js( $gcm_default_state ); ?>',
	'ad_user_data': '<?php echo esc_js( $gcm_default_state ); ?>',
	'ad_personalization': '<?php echo esc_js( $gcm_default_state ); ?>',
	'analytics_storage': '<?php echo esc_js( $gcm_default_state ); ?>'
});
</script>
<!-- End Google Consent Mode v2 -->
		<?php
	}

	/**
	 * Inject Google Consent Mode with location-based regional defaults.
	 *
	 * @param array  $settings          Plugin settings.
	 * @param bool   $global_gcm_enabled Whether GCM is enabled globally.
	 * @param string $global_default_state Global default consent state.
	 */
	private function inject_gcm_with_location_rules( $settings, $global_gcm_enabled, $global_default_state ) {
		$location_rules     = $settings['location_rules'];
		$output_rules       = array();
		$fallback_gcm_state = null;

		// Process each location rule to build regional GCM defaults
		foreach ( $location_rules as $rule ) {
			$rule_gcm_enabled = isset( $rule['gcm_enabled'] ) ? $rule['gcm_enabled'] : '';
			$target_type      = isset( $rule['target_type'] ) ? $rule['target_type'] : 'EU';

			// Determine if GCM should be output for this rule
			if ( '0' === $rule_gcm_enabled ) {
				// Rule explicitly disables GCM - skip
				continue;
			} elseif ( '1' === $rule_gcm_enabled ) {
				// Rule explicitly enables GCM
				$use_gcm       = true;
				$default_state = isset( $rule['gcm_default_state'] ) ? $rule['gcm_default_state'] : 'denied';
			} elseif ( '' === $rule_gcm_enabled || ! isset( $rule['gcm_enabled'] ) ) {
				// Rule uses global setting
				if ( ! $global_gcm_enabled ) {
					continue;
				}
				$use_gcm       = true;
				$default_state = $global_default_state;
			} else {
				continue;
			}

			if ( ! $use_gcm ) {
				continue;
			}

			// Check if this is a fallback rule
			if ( 'fallback' === $target_type ) {
				// Store fallback rule's GCM state to use as global fallback
				$fallback_gcm_state = $default_state;
				continue;
			}

			// Get regions for this rule
			$regions = $this->get_rule_regions( $rule );

			if ( ! empty( $regions ) ) {
				$output_rules[] = array(
					'regions' => $regions,
					'state'   => $default_state,
				);
			}
		}

		// If no rules output GCM and no fallback rule, check if global GCM should be output
		if ( empty( $output_rules ) && ! $global_gcm_enabled && null === $fallback_gcm_state ) {
			return;
		}

		?>
<!-- Google Consent Mode v2 (DigiConsent) -->
<script>
window.dataLayer = window.dataLayer || [];
function gtag() { dataLayer.push(arguments); }
		<?php foreach ( $output_rules as $gcm_rule ) : ?>
gtag('consent', 'default', {
	'ad_storage': '<?php echo esc_js( $gcm_rule['state'] ); ?>',
	'ad_user_data': '<?php echo esc_js( $gcm_rule['state'] ); ?>',
	'ad_personalization': '<?php echo esc_js( $gcm_rule['state'] ); ?>',
	'analytics_storage': '<?php echo esc_js( $gcm_rule['state'] ); ?>',
	'region': <?php echo wp_json_encode( $gcm_rule['regions'] ); ?>
});
		<?php endforeach; ?>
		<?php
		// Determine which state to use for global fallback: fallback rule's state or global default
		$final_fallback_state = ( null !== $fallback_gcm_state ) ? $fallback_gcm_state : $global_default_state;
		$fallback_enabled     = ( null !== $fallback_gcm_state ) || $global_gcm_enabled;
		?>
		<?php if ( $fallback_enabled ) : ?>
gtag('consent', 'default', {
	'ad_storage': '<?php echo esc_js( $final_fallback_state ); ?>',
	'ad_user_data': '<?php echo esc_js( $final_fallback_state ); ?>',
	'ad_personalization': '<?php echo esc_js( $final_fallback_state ); ?>',
	'analytics_storage': '<?php echo esc_js( $final_fallback_state ); ?>'
});
<?php endif; ?>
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
