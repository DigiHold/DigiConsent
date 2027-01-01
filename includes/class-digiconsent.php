<?php
/**
 * DigiConsent Plugin
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Main plugin class that initializes all components.
 */
class DigiConsent {
	/**
	 * Singleton instance of the class.
	 *
	 * @var DigiConsent|null
	 */
	private static $instance;

	/**
	 * Request-level cache for settings to avoid repeated get_option() calls.
	 *
	 * @var array|null
	 */
	private static $settings_cache = null;

	/**
	 * Plugin name identifier.
	 *
	 * @var string
	 */
	private $plugin_name = 'digiconsent';

	/**
	 * US states whose privacy law makes sites honor an opt-out signal such as Global Privacy Control.
	 */
	const GPC_US_STATES = 'CA,CO,CT,DE,MD,MN,MT,NE,NH,NJ,OR,TX';

	/**
	 * Default descriptions of the Analytics category up to 1.3.2, in every language they shipped in. They called the
	 * information anonymous, which a cookie with a unique ID isn't. Activation can store the translated one.
	 */
	const FORMER_ANALYTICS_TEXTS = array(
		'Analytics cookies help us understand how visitors interact with our website by collecting and reporting information anonymously. This helps us improve our website.',
		'Les cookies de statistiques nous aident à comprendre comment les internautes interagissent avec notre site, en recueillant et en transmettant des informations de manière anonyme. Cela nous aide à améliorer notre site.',
		'Les cookies de statistiques nous aident à comprendre comment les visiteurs utilisent notre site, en recueillant des informations de façon anonyme. Cela nous aide à améliorer le site.',
		'Las cookies analíticas nos ayudan a entender cómo interactúan los visitantes con nuestro sitio web, recogiendo y comunicando información de forma anónima. Esto nos ayuda a mejorar el sitio web.',
		'Las cookies de estadísticas nos ayudan a entender cómo usan los visitantes nuestro sitio, recogiendo información de forma anónima. Esto nos ayuda a mejorar el sitio.',
		'I cookie statistici ci aiutano a capire come i visitatori interagiscono con il nostro sito web, raccogliendo e comunicando informazioni in forma anonima. Questo ci aiuta a migliorare il sito.',
		'Statistik-Cookies helfen uns zu verstehen, wie Besucher mit unserer Website interagieren, indem sie Informationen anonym erfassen und melden. So können wir unsere Website verbessern.',
	);

	/**
	 * Whether a Do Not Sell or Share link is on the page, so the preferences panel it opens is printed.
	 *
	 * @var bool
	 */
	private static $dns_link_used = false;

	/**
	 * Get singleton instance of the DigiConsent class.
	 *
	 * @return DigiConsent Singleton instance.
	 */
	public static function get_instance() {
		if ( is_null( self::$instance ) ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor to initialize the plugin.
	 */
	private function __construct() {
		require_once DIGICONSENT_PLUGIN_DIR . 'includes/class-digiconsent-database.php';
		require_once DIGICONSENT_PLUGIN_DIR . 'includes/class-digiconsent-settings-schema.php';
		require_once DIGICONSENT_PLUGIN_DIR . 'includes/class-digiconsent-consent.php';
		require_once DIGICONSENT_PLUGIN_DIR . 'includes/class-digiconsent-scripts.php';
		require_once DIGICONSENT_PLUGIN_DIR . 'includes/class-digiconsent-optimizers.php';
		require_once DIGICONSENT_PLUGIN_DIR . 'includes/class-digiconsent-analytics.php';
		require_once DIGICONSENT_PLUGIN_DIR . 'includes/class-digiconsent-cookie-database.php';
		require_once DIGICONSENT_PLUGIN_DIR . 'includes/class-digiconsent-shortcodes.php';
		require_once DIGICONSENT_PLUGIN_DIR . 'admin/class-digiconsent-offer.php';
		require_once DIGICONSENT_PLUGIN_DIR . 'admin/class-digiconsent-admin.php';
		require_once DIGICONSENT_PLUGIN_DIR . 'admin/class-digiconsent-admin-ui.php';
		if ( is_admin() ) {
			require_once DIGICONSENT_PLUGIN_DIR . 'admin/class-digiconsent-news.php';
			DigiConsent_News::register();
		}

		register_activation_hook( DIGICONSENT_PLUGIN_FILE, array( $this, 'plugin_activation' ) );
		register_deactivation_hook( DIGICONSENT_PLUGIN_FILE, array( $this, 'plugin_deactivation' ) );

		add_action( 'init', array( $this, 'init' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_frontend_assets' ) );
		add_action( 'wp_footer', array( $this, 'render_dns_footer_link' ), 998 );
		add_action( 'wp_footer', array( $this, 'render_cookie_banner' ), 999 );
		add_action( 'digiconsent_daily_cleanup', array( 'DigiConsent_Database', 'cleanup_old_logs' ) );
	}

	/**
	 * Handle plugin activation.
	 */
	public function plugin_activation() {
		DigiConsent_Database::create_tables();
		$this->set_default_options();
		flush_rewrite_rules();

		// Schedule daily cleanup cron job
		if ( ! wp_next_scheduled( 'digiconsent_daily_cleanup' ) ) {
			wp_schedule_event( time(), 'daily', 'digiconsent_daily_cleanup' );
		}
	}

	/**
	 * Handle plugin deactivation.
	 */
	public function plugin_deactivation() {
		flush_rewrite_rules();

		// Clear scheduled cron jobs
		wp_clear_scheduled_hook( 'digiconsent_daily_cleanup' );
	}

	/**
	 * Get default plugin options.
	 *
	 * @return array Default plugin options.
	 */
	public function get_default_options() {
		$default_logo        = DIGICONSENT_PLUGIN_URL . 'assets/images/cookies.svg';
		$default_manage_icon = DIGICONSENT_PLUGIN_URL . 'assets/images/cookie.svg';

		$defaults = array(
			'layout'                           => 'bottom',
			'position'                         => 'left',
			'background_color'                 => '#FFFFFF',
			'pre_heading_color'                => '#52555A',
			'heading_color'                    => '#111827',
			'text_color'                       => '#1F2937',
			'button_style'                     => 'rounded',
			'border_radius'                    => '12px',
			'box_shadow'                       => true,
			'overlay_opacity'                  => '50',
			'animation_type'                   => 'slide',
			'animation_speed'                  => '400',
			'show_logo'                        => true,
			'logo_url'                         => $default_logo,
			'logo_width'                       => '100px',
			'logo_height'                      => '64px',
			'pre_heading_text'                 => __( 'Hi there!', 'digiconsent' ),
			'heading_text'                     => __( 'We\'re the cookies!', 'digiconsent' ),
			'description_text'                 => __( 'We need to know if we can keep you company during this visit. We are useful for making this site work.', 'digiconsent' ),
			'accept_button_text'               => __( 'Ok For Me', 'digiconsent' ),
			'reject_button_text'               => __( 'No Thanks', 'digiconsent' ),
			'settings_button_text'             => __( 'Let Me Choose', 'digiconsent' ),
			'close_button_text'                => __( 'Close', 'digiconsent' ),
			'show_accept_button'               => true,
			'show_reject_button'               => true,
			'show_settings_button'             => true,
			'reject_button_color'              => '#ffffff',
			'reject_button_hover_color'        => '#e9e9e9',
			'reject_button_text_color'         => '#111827',
			'reject_button_hover_text_color'   => '#111827',
			'settings_button_color'            => '#ffffff',
			'settings_button_hover_color'      => '#e9e9e9',
			'settings_button_text_color'       => '#111827',
			'settings_button_hover_text_color' => '#111827',
			'accept_button_color'              => '#3ca47d',
			'accept_button_hover_color'        => '#64748b',
			'accept_button_text_color'         => '#FFFFFF',
			'accept_button_hover_text_color'   => '#FFFFFF',
			'consent_expiry'                   => 365,
			'privacy_policy_page'              => 0,
			'privacy_policy_text'              => __( 'Privacy Policy', 'digiconsent' ),
			'consent_behavior'                 => 'notice-only',
			'enable_gcm'                       => false,
			'gcm_default_state'                => 'denied',
			'gcm_url_passthrough'              => false,
			'gcm_ads_data_redaction'           => false,
			'gpc_enabled'                      => true,
			'gpc_scope'                        => 'everywhere',
			'gpc_us_states'                    => self::GPC_US_STATES,
			'dns_footer_link'                  => false,
			'dns_link_text'                    => __( 'Do Not Sell or Share My Personal Information', 'digiconsent' ),
			'cookie_categories'                => array(
				'necessary'  => array(
					'enabled'       => true,
					'default_state' => true,
					'sale_share'    => false,
					'name'          => __( 'Necessary Cookies', 'digiconsent' ),
					'description'   => __( 'Necessary cookies help make a website usable by enabling basic functions like page navigation and access to secure areas. The website cannot function properly without these cookies.', 'digiconsent' ),
				),
				'analytics'  => array(
					'enabled'       => true,
					'default_state' => false,
					'sale_share'    => false,
					'name'          => __( 'Analytics Cookies', 'digiconsent' ),
					'description'   => __( 'Analytics cookies help us understand how visitors interact with our website by collecting and reporting information about their visits. This helps us improve our website.', 'digiconsent' ),
				),
				'marketing'  => array(
					'enabled'       => true,
					'default_state' => false,
					'sale_share'    => true,
					'name'          => __( 'Marketing Cookies', 'digiconsent' ),
					'description'   => __( 'Marketing cookies are used to track visitors across websites. The intention is to display ads that are relevant and engaging for the individual user.', 'digiconsent' ),
				),
				'functional' => array(
					'enabled'       => true,
					'default_state' => false,
					'sale_share'    => false,
					'name'          => __( 'Functional Cookies', 'digiconsent' ),
					'description'   => __( 'Functional cookies enable the website to provide enhanced functionality and personalization. They may be set by us or by third party providers.', 'digiconsent' ),
				),
			),
			'enable_analytics'                 => true,
			'log_consent'                      => true,
			'log_retention_days'               => 730,
		);

		return apply_filters( 'digiconsent_default_settings', $defaults );
	}

	/**
	 * Set default plugin options.
	 */
	private function set_default_options() {
		add_option( 'digiconsent_settings', $this->get_default_options() );
	}

	/**
	 * Get cached settings to avoid repeated database queries.
	 *
	 * @return array Plugin settings.
	 */
	public static function get_cached_settings() {
		if ( null === self::$settings_cache ) {
			self::$settings_cache = get_option( 'digiconsent_settings', array() );
		}
		return self::$settings_cache;
	}

	/**
	 * Get plugin settings merged with defaults.
	 *
	 * @param array|null $saved Settings to complete, the stored ones when null.
	 * @return array Plugin settings with defaults applied.
	 */
	private function get_settings_with_defaults( $saved = null ) {
		$defaults = $this->get_default_options();
		$saved    = null === $saved ? self::get_cached_settings() : $saved;

		if ( empty( $saved ) ) {
			return $defaults;
		}

		foreach ( $defaults as $key => $default_value ) {
			if ( ! isset( $saved[ $key ] ) || ( is_string( $saved[ $key ] ) && '' === $saved[ $key ] ) ) {
				$saved[ $key ] = $default_value;
			} elseif ( is_array( $default_value ) && is_array( $saved[ $key ] ) ) {
				$saved[ $key ] = array_replace_recursive( $default_value, $saved[ $key ] );
			}
		}

		return self::translate_default_texts( $saved );
	}

	/**
	 * Show the visitor facing texts that still hold the English defaults in the site language.
	 *
	 * Activation stores the default texts in English, because the plugin textdomain is not loaded
	 * yet at that point. A stored text equal to its English default is therefore replaced by its
	 * translation at render time. Texts changed by the admin, or translated by Polylang or WPML,
	 * are kept as they are.
	 *
	 * @param array $settings Plugin settings.
	 * @return array Settings with untouched default texts translated.
	 */
	public static function translate_default_texts( $settings ) {
		return self::swap_default_texts( $settings, 0, 1 );
	}

	/**
	 * Put the English default back in place of a text that still holds its translation.
	 *
	 * The settings screen shows the defaults in the language of the site. Stored in English, they
	 * keep following the language of each visitor.
	 *
	 * @param array $settings Settings about to be stored.
	 * @return array Settings with untouched default texts in English.
	 */
	public static function restore_default_texts( $settings ) {
		return self::swap_default_texts( $settings, 1, 0 );
	}

	/**
	 * Replace each text equal to one version of its default by the other version.
	 *
	 * A category text can list its former defaults in third place: a site that still stores one of them never changed it,
	 * so it gets the current default.
	 *
	 * @param array $settings Plugin settings.
	 * @param int   $from     Version to look for: 0 for English, 1 for the language of the site.
	 * @param int   $to       Version to write.
	 * @return array
	 */
	private static function swap_default_texts( $settings, $from, $to ) {
		$texts = array(
			'pre_heading_text'            => array( 'Hi there!', __( 'Hi there!', 'digiconsent' ) ),
			'heading_text'                => array( "We're the cookies!", __( 'We\'re the cookies!', 'digiconsent' ) ),
			'description_text'            => array( 'We need to know if we can keep you company during this visit. We are useful for making this site work.', __( 'We need to know if we can keep you company during this visit. We are useful for making this site work.', 'digiconsent' ) ),
			'accept_button_text'          => array( 'Ok For Me', __( 'Ok For Me', 'digiconsent' ) ),
			'reject_button_text'          => array( 'No Thanks', __( 'No Thanks', 'digiconsent' ) ),
			'settings_button_text'        => array( 'Let Me Choose', __( 'Let Me Choose', 'digiconsent' ) ),
			'close_button_text'           => array( 'Close', __( 'Close', 'digiconsent' ) ),
			'privacy_policy_text'         => array( 'Privacy Policy', __( 'Privacy Policy', 'digiconsent' ) ),
			'dns_link_text'               => array( 'Do Not Sell or Share My Personal Information', __( 'Do Not Sell or Share My Personal Information', 'digiconsent' ) ),
			'cookie_settings_title'       => array( 'Cookie Settings', __( 'Cookie Settings', 'digiconsent' ) ),
			'cookie_settings_description' => array( 'We use cookies to enhance your browsing experience. You can choose which cookies you want to accept.', __( 'We use cookies to enhance your browsing experience. You can choose which cookies you want to accept.', 'digiconsent' ) ),
		);
		foreach ( $texts as $key => $text ) {
			$missing = ! isset( $settings[ $key ] ) || '' === $settings[ $key ];
			if ( $missing ? 1 === $to : $text[ $from ] === $settings[ $key ] ) {
				$settings[ $key ] = $text[ $to ];
			}
		}

		$categories = array(
			'necessary'  => array(
				'name'        => array( 'Necessary Cookies', __( 'Necessary Cookies', 'digiconsent' ) ),
				'description' => array( 'Necessary cookies help make a website usable by enabling basic functions like page navigation and access to secure areas. The website cannot function properly without these cookies.', __( 'Necessary cookies help make a website usable by enabling basic functions like page navigation and access to secure areas. The website cannot function properly without these cookies.', 'digiconsent' ) ),
			),
			'analytics'  => array(
				'name'        => array( 'Analytics Cookies', __( 'Analytics Cookies', 'digiconsent' ) ),
				'description' => array(
					'Analytics cookies help us understand how visitors interact with our website by collecting and reporting information about their visits. This helps us improve our website.',
					__( 'Analytics cookies help us understand how visitors interact with our website by collecting and reporting information about their visits. This helps us improve our website.', 'digiconsent' ),
					self::FORMER_ANALYTICS_TEXTS,
				),
			),
			'marketing'  => array(
				'name'        => array( 'Marketing Cookies', __( 'Marketing Cookies', 'digiconsent' ) ),
				'description' => array( 'Marketing cookies are used to track visitors across websites. The intention is to display ads that are relevant and engaging for the individual user.', __( 'Marketing cookies are used to track visitors across websites. The intention is to display ads that are relevant and engaging for the individual user.', 'digiconsent' ) ),
			),
			'functional' => array(
				'name'        => array( 'Functional Cookies', __( 'Functional Cookies', 'digiconsent' ) ),
				'description' => array( 'Functional cookies enable the website to provide enhanced functionality and personalization. They may be set by us or by third party providers.', __( 'Functional cookies enable the website to provide enhanced functionality and personalization. They may be set by us or by third party providers.', 'digiconsent' ) ),
			),
		);
		foreach ( $categories as $category => $fields ) {
			if ( ! isset( $settings['cookie_categories'][ $category ] ) || ! is_array( $settings['cookie_categories'][ $category ] ) ) {
				continue;
			}
			foreach ( $fields as $field => $text ) {
				$known = array_merge( array( $text[ $from ] ), isset( $text[2] ) ? $text[2] : array() );
				if ( isset( $settings['cookie_categories'][ $category ][ $field ] ) && in_array( $settings['cookie_categories'][ $category ][ $field ], $known, true ) ) {
					$settings['cookie_categories'][ $category ][ $field ] = $text[ $to ];
				}
			}
		}

		return $settings;
	}

	/**
	 * Initialize plugin components.
	 */
	public function init() {
		// Bundled translations in /languages: on demand loading only reads WP_LANG_DIR, so they need this call.
		load_plugin_textdomain( 'digiconsent', false, dirname( DIGICONSENT_PLUGIN_BASENAME ) . '/languages' ); // phpcs:ignore PluginCheck.CodeAnalysis.DiscouragedFunctions.load_plugin_textdomainFound

		// A language pack of WordPress.org hides the bundled file, and a text newer than the pack would show in English.
		// Loaded second, the bundled file only gives the texts the pack doesn't have.
		$file = 'digiconsent-' . determine_locale() . '.mo';
		if ( is_readable( WP_LANG_DIR . '/plugins/' . $file ) ) {
			load_textdomain( 'digiconsent', WP_LANG_DIR . '/plugins/' . $file );
			load_textdomain( 'digiconsent', DIGICONSENT_PLUGIN_DIR . 'languages/' . $file );
		}

		DigiConsent_Consent::get_instance();
		DigiConsent_Scripts::get_instance();
		DigiConsent_Optimizers::get_instance();
		DigiConsent_Analytics::get_instance();
		DigiConsent_Shortcodes::get_instance();
		DigiConsent_Admin::get_instance();
	}

	/**
	 * Enqueue frontend assets.
	 */
	public function enqueue_frontend_assets() {
		if ( $this->front_script_runs() ) {
			$this->load_frontend_assets();
		}
	}

	/**
	 * Whether the banner script loads on this page: with the banner, or with the preferences panel alone.
	 *
	 * @return bool
	 */
	public function front_script_runs() {
		return $this->should_show_banner() || $this->should_show_modal() || self::$dns_link_used;
	}

	/**
	 * The banner styles and script, with their settings.
	 */
	private function load_frontend_assets() {
		// Each asset once, even when a Do Not Sell or Share link asks again after wp_enqueue_scripts.
		if ( wp_script_is( 'digiconsent-front', 'enqueued' ) ) {
			return;
		}

		wp_enqueue_style(
			'digiconsent-front',
			DIGICONSENT_PLUGIN_URL . 'assets/css/front.css',
			array(),
			DIGICONSENT_VERSION
		);

		// For cache compatibility, always use global settings.
		// Location-specific config will be fetched client-side via REST API when geolocation is enabled.
		$settings = $this->get_settings_with_defaults();

		$custom_css = $this->generate_custom_css( $settings );
		wp_add_inline_style( 'digiconsent-front', $custom_css );

		wp_enqueue_script(
			'digiconsent-front',
			DIGICONSENT_PLUGIN_URL . 'assets/js/front.js',
			array(),
			DIGICONSENT_VERSION,
			true
		);

		// Prepare clean frontend settings without recursive data.
		$frontend_settings = $this->prepare_frontend_settings( $settings );

		// Check if geolocation is enabled for client-side detection.
		$geolocation_enabled = isset( $settings['enable_geolocation'] ) && $settings['enable_geolocation'];

		$localize_data = array(
			'ajaxUrl'       => admin_url( 'admin-ajax.php' ),
			'nonce'         => wp_create_nonce( 'digiconsent-nonce' ),
			'settings'      => $frontend_settings,
			'consentExpiry' => intval( $settings['consent_expiry'] ),
			'policyVersion' => isset( $settings['policy_version'] ) ? $settings['policy_version'] : '1.0',
			'i18n'          => array(
				'cookiePreferences'   => __( 'Cookie Preferences', 'digiconsent' ),
				'failedToSaveConsent' => __( 'DigiConsent: Failed to save consent to server', 'digiconsent' ),
			),
		);

		// Add geolocation config if enabled.
		if ( $geolocation_enabled ) {
			$localize_data['geolocation'] = array(
				'enabled'     => true,
				'apiEndpoint' => rest_url( 'digiconsent/v1/config' ),
			);
		}

		wp_localize_script(
			'digiconsent-front',
			'digiconsentData',
			$localize_data
		);
	}

	/**
	 * Prepare clean frontend settings without recursive data.
	 *
	 * @param array $settings Plugin settings.
	 * @return array Clean settings for frontend.
	 */
	private function prepare_frontend_settings( $settings ) {
		$cookie_categories = array();
		$valid_categories  = array( 'necessary', 'analytics', 'marketing', 'functional' );

		if ( isset( $settings['cookie_categories'] ) && is_array( $settings['cookie_categories'] ) ) {
			foreach ( $settings['cookie_categories'] as $key => $category ) {
				// Only process valid cookie category keys.
				if ( ! in_array( $key, $valid_categories, true ) ) {
					continue;
				}

				// Only include essential category data for frontend consent tracking.
				if ( is_array( $category ) ) {
					$cookie_categories[ $key ] = array(
						'enabled'       => isset( $category['enabled'] ) ? (bool) $category['enabled'] : false,
						'default_state' => isset( $category['default_state'] ) ? (bool) $category['default_state'] : false,
					);
				}
			}
		}

		$frontend_settings = array(
			'consent_behavior'  => isset( $settings['consent_behavior'] ) ? $settings['consent_behavior'] : 'notice-only',
			'cookie_categories' => $cookie_categories,
			'log_consent'       => ! isset( $settings['log_consent'] ) || ! empty( $settings['log_consent'] ),
			'enable_analytics'  => ! isset( $settings['enable_analytics'] ) || ! empty( $settings['enable_analytics'] ),
			'sale_share'        => self::sale_share_categories( $settings ),
		);

		if ( self::gpc_enabled( $settings ) ) {
			// The US states choice needs the visitor location of DigiConsent Pro; without it the signal counts everywhere.
			$by_state                 = 'us_states' === ( isset( $settings['gpc_scope'] ) ? $settings['gpc_scope'] : '' ) && ! empty( $settings['enable_geolocation'] );
			$frontend_settings['gpc'] = array(
				'scope'  => $by_state ? 'us_states' : 'everywhere',
				'states' => $by_state ? self::gpc_us_states( $settings ) : array(),
			);
		}

		/**
		 * Filter frontend settings before passing to JavaScript.
		 *
		 * Allows Pro or other extensions to add additional settings.
		 *
		 * @since 1.0.0
		 *
		 * @param array $frontend_settings Prepared frontend settings.
		 * @param array $settings          Full plugin settings array.
		 */
		return apply_filters( 'digiconsent_frontend_settings', $frontend_settings, $settings );
	}

	/**
	 * Generate custom CSS based on plugin settings.
	 *
	 * @param array $settings Plugin settings.
	 * @return string Generated CSS.
	 */
	private function generate_custom_css( $settings ) {
		$css = ':root {';

		$css .= '--digiconsent-bg-color: ' . esc_attr( $settings['background_color'] ) . ';';
		$css .= '--digiconsent-pre-heading-color: ' . esc_attr( $settings['pre_heading_color'] ) . ';';
		$css .= '--digiconsent-heading-color: ' . esc_attr( $settings['heading_color'] ) . ';';
		$css .= '--digiconsent-text-color: ' . esc_attr( $settings['text_color'] ) . ';';
		$css .= '--digiconsent-border-radius: ' . esc_attr( $settings['border_radius'] ) . ';';

		$css .= '--digiconsent-accept-btn-color: ' . esc_attr( ! empty( $settings['accept_button_color'] ) ? $settings['accept_button_color'] : '#3ca47d' ) . ';';
		$css .= '--digiconsent-accept-btn-hover-color: ' . esc_attr( ! empty( $settings['accept_button_hover_color'] ) ? $settings['accept_button_hover_color'] : '#64748b' ) . ';';
		$css .= '--digiconsent-accept-btn-text-color: ' . esc_attr( ! empty( $settings['accept_button_text_color'] ) ? $settings['accept_button_text_color'] : '#FFFFFF' ) . ';';
		$css .= '--digiconsent-accept-btn-hover-text-color: ' . esc_attr( ! empty( $settings['accept_button_hover_text_color'] ) ? $settings['accept_button_hover_text_color'] : '#FFFFFF' ) . ';';

		$css .= '--digiconsent-reject-btn-color: ' . esc_attr( ! empty( $settings['reject_button_color'] ) ? $settings['reject_button_color'] : '#EF4444' ) . ';';
		$css .= '--digiconsent-reject-btn-hover-color: ' . esc_attr( ! empty( $settings['reject_button_hover_color'] ) ? $settings['reject_button_hover_color'] : '#DC2626' ) . ';';
		$css .= '--digiconsent-reject-btn-text-color: ' . esc_attr( ! empty( $settings['reject_button_text_color'] ) ? $settings['reject_button_text_color'] : '#FFFFFF' ) . ';';
		$css .= '--digiconsent-reject-btn-hover-text-color: ' . esc_attr( ! empty( $settings['reject_button_hover_text_color'] ) ? $settings['reject_button_hover_text_color'] : '#FFFFFF' ) . ';';

		$css .= '--digiconsent-settings-btn-color: ' . esc_attr( ! empty( $settings['settings_button_color'] ) ? $settings['settings_button_color'] : '#6366F1' ) . ';';
		$css .= '--digiconsent-settings-btn-hover-color: ' . esc_attr( ! empty( $settings['settings_button_hover_color'] ) ? $settings['settings_button_hover_color'] : '#4B5563' ) . ';';
		$css .= '--digiconsent-settings-btn-text-color: ' . esc_attr( ! empty( $settings['settings_button_text_color'] ) ? $settings['settings_button_text_color'] : '#FFFFFF' ) . ';';
		$css .= '--digiconsent-settings-btn-hover-text-color: ' . esc_attr( ! empty( $settings['settings_button_hover_text_color'] ) ? $settings['settings_button_hover_text_color'] : '#FFFFFF' ) . ';';

		if ( isset( $settings['box_shadow'] ) && ! $settings['box_shadow'] ) {
			$css .= '--digiconsent-box-shadow: none;';
		} else {
			$css .= '--digiconsent-box-shadow: 0 0 20px 0 rgba(0, 0, 0, 0.1);';
		}

		if ( 'fullscreen' === $settings['layout'] && ! empty( $settings['overlay_opacity'] ) ) {
			$opacity = intval( $settings['overlay_opacity'] ) / 100;
			$css    .= '--digiconsent-overlay-opacity: ' . esc_attr( $opacity ) . ';';
		}

		if ( ! empty( $settings['animation_speed'] ) ) {
			$speed = intval( $settings['animation_speed'] );
			$css  .= '--digiconsent-animation-speed: ' . $speed . 'ms;';
		}

		if ( ! empty( $settings['logo_width'] ) ) {
			$css .= '--digiconsent-logo-width: ' . esc_attr( $settings['logo_width'] ) . ';';
		}

		if ( ! empty( $settings['logo_height'] ) ) {
			$css .= '--digiconsent-logo-height: ' . esc_attr( $settings['logo_height'] ) . ';';
		}

		$css .= '}';

		if ( isset( $settings['show_logo'] ) && $settings['show_logo'] && ! empty( $settings['logo_url'] ) ) {
			$css .= '.digiconsent-banner-logo img {';
			$css .= 'width: var(--digiconsent-logo-width);';
			$css .= 'height: var(--digiconsent-logo-height);';
			$css .= '}';
		}

		if ( ! empty( $settings['animation_type'] ) && 'none' !== $settings['animation_type'] ) {
			$css .= '.digiconsent-banner {';
			$css .= 'transition: all var(--digiconsent-animation-speed) ease;';
			$css .= '}';
		}

		return $css;
	}

	/**
	 * Render the cookie consent banner and/or modal.
	 */
	public function render_cookie_banner() {
		$show_banner = $this->should_show_banner();
		$show_modal  = $this->should_show_modal() || self::$dns_link_used;

		// If neither banner nor modal should be shown, bail early.
		if ( ! $show_banner && ! $show_modal ) {
			return;
		}

		// For cache compatibility, always use global settings.
		// Location-specific config will be fetched client-side via REST API when geolocation is enabled.
		$settings = $this->get_settings_with_defaults();

		// Render banner if needed (for users without consent or with expired consent).
		if ( $show_banner ) {
			$this->load_template( 'cookie-banner.php', array( 'settings' => $settings ) );
		}

		// Always render modal if banner is shown OR if floating button is enabled.
		if ( $show_banner || $show_modal ) {
			$this->load_template( 'cookie-settings-modal.php', array( 'settings' => $settings ) );
		}
	}

	/**
	 * The Do Not Sell or Share link at the bottom of every page, when the setting asks for it.
	 */
	public function render_dns_footer_link() {
		$settings = $this->get_settings_with_defaults();

		if ( empty( $settings['dns_footer_link'] ) ) {
			return;
		}

		echo '<div class="digiconsent-dns-footer">' . self::dns_link() . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in dns_link().
	}

	/**
	 * A Do Not Sell or Share link: it opens the preferences with the categories that sell or share turned off.
	 *
	 * @param string $text  Link text, the one of the settings when empty.
	 * @param string $attrs Extra attributes, already escaped (the block wrapper attributes).
	 * @return string
	 */
	public static function dns_link( $text = '', $attrs = '' ) {
		if ( '' === trim( $text ) ) {
			$text = self::dns_link_text();
		}

		self::$dns_link_used = true;

		// A link placed after wp_enqueue_scripts, on a page that shows no banner, still needs the script.
		if ( did_action( 'wp_enqueue_scripts' ) ) {
			self::get_instance()->load_frontend_assets();
		}

		return sprintf(
			'<a href="#digiconsent-do-not-sell" class="digiconsent-dns-link" data-digiconsent-do-not-sell%s>%s</a>',
			$attrs ? ' ' . $attrs : '',
			esc_html( $text )
		);
	}

	/**
	 * Text of the Do Not Sell or Share link set in General, in the site language while it is the default.
	 *
	 * @return string
	 */
	public static function dns_link_text() {
		$settings = self::get_instance()->get_settings_with_defaults();

		return $settings['dns_link_text'];
	}

	/**
	 * Whether the site honors the Global Privacy Control signal (on unless the admin turned it off).
	 *
	 * @param array $settings Stored settings.
	 * @return bool
	 */
	public static function gpc_enabled( $settings ) {
		return ! isset( $settings['gpc_enabled'] ) || ! empty( $settings['gpc_enabled'] );
	}

	/**
	 * Keys of the categories that sell or share personal information. Marketing is one until the admin says otherwise.
	 *
	 * @param array $settings Stored settings.
	 * @return string[]
	 */
	public static function sale_share_categories( $settings ) {
		$keys = array();

		foreach ( array( 'analytics', 'marketing', 'functional' ) as $key ) {
			$category = isset( $settings['cookie_categories'][ $key ] ) && is_array( $settings['cookie_categories'][ $key ] ) ? $settings['cookie_categories'][ $key ] : array();
			if ( isset( $category['sale_share'] ) ? ! empty( $category['sale_share'] ) : 'marketing' === $key ) {
				$keys[] = $key;
			}
		}

		return $keys;
	}

	/**
	 * Two letter codes of the US states where the signal counts, when the admin limits it to them.
	 *
	 * @param array $settings Stored settings.
	 * @return string[]
	 */
	public static function gpc_us_states( $settings ) {
		$codes = isset( $settings['gpc_us_states'] ) && '' !== $settings['gpc_us_states'] ? $settings['gpc_us_states'] : self::GPC_US_STATES;

		return array_values( array_filter( explode( ',', strtoupper( (string) $codes ) ) ) );
	}

	/**
	 * Whether the request carries the Global Privacy Control header of the browser.
	 *
	 * @return bool
	 */
	public static function gpc_header() {
		return isset( $_SERVER['HTTP_SEC_GPC'] ) && '1' === trim( sanitize_text_field( wp_unslash( $_SERVER['HTTP_SEC_GPC'] ) ) );
	}

	/**
	 * Page shown in the preview of the settings screen: the banner visitors get, from the same
	 * template and styles, with the settings given, on a blank page that scrolls when it is taller.
	 *
	 * @param array $saved Settings as stored, or as the form holds them before a save.
	 */
	public function render_banner_preview( $saved ) {
		$settings = $this->get_settings_with_defaults( $saved );
		$styles   = wp_styles();
		$before   = $styles->queue;

		// The global styles of a block theme give the banner the line height and the link color it has on the site.
		if ( function_exists( 'wp_is_block_theme' ) && function_exists( 'wp_get_global_stylesheet' ) && wp_is_block_theme() ) {
			wp_register_style( 'digiconsent-preview-theme', false, array(), DIGICONSENT_VERSION );
			wp_add_inline_style( 'digiconsent-preview-theme', wp_get_global_stylesheet() );
			wp_enqueue_style( 'digiconsent-preview-theme' );
		}

		wp_enqueue_style( 'digiconsent-front', DIGICONSENT_PLUGIN_URL . 'assets/css/front.css', array(), DIGICONSENT_VERSION );
		wp_add_inline_style( 'digiconsent-front', $this->generate_custom_css( $settings ) );

		// DigiConsent Pro adds the styles of the picture and the video on wp_enqueue_scripts: only its callbacks run here.
		global $wp_filter;
		if ( isset( $wp_filter['wp_enqueue_scripts'] ) ) {
			foreach ( $wp_filter['wp_enqueue_scripts']->callbacks as $callbacks ) {
				foreach ( $callbacks as $callback ) {
					$function = $callback['function'];
					if ( is_array( $function ) && is_object( $function[0] ) && 0 === strpos( get_class( $function[0] ), 'DigiConsent_Pro' ) ) {
						call_user_func( $function );
					}
				}
			}
		}

		$handles = array_values( array_diff( $styles->queue, $before ) );
		wp_enqueue_style( 'digiconsent-preview-frame', DIGICONSENT_PLUGIN_URL . 'assets/css/preview-frame.css', $handles, DIGICONSENT_VERSION );
		$handles[] = 'digiconsent-preview-frame';
		?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<meta name="robots" content="noindex" />
<title><?php esc_html_e( 'Preview of your banner', 'digiconsent' ); ?></title>
		<?php wp_print_styles( $handles ); ?>
</head>
<body>
<div class="digiconsent-preview-stage" data-layout="<?php echo esc_attr( $settings['layout'] ); ?>">
		<?php $this->load_template( 'cookie-banner.php', array( 'settings' => $settings ) ); ?>
</div>
		<?php
		// Links do not leave the preview; the sound button works as on the site.
		wp_print_inline_script_tag(
			"document.addEventListener('click',function(e){e.preventDefault();var t=e.target.closest('.digiconsent-video-sound-toggle'),v=document.querySelector('.digiconsent-hero-video');if(!t||!v){return;}v.muted=!v.muted;t.querySelector('.digiconsent-sound-off-icon').style.display=v.muted?'':'none';t.querySelector('.digiconsent-sound-on-icon').style.display=v.muted?'none':'';},true);"
		);
		?>
</body>
</html>
		<?php
	}

	/**
	 * Load a template file with theme override support.
	 *
	 * @param string $template_name Template file name.
	 * @param array  $args          Optional. Arguments to extract for template use.
	 * @return void
	 */
	private function load_template( $template_name, $args = array() ) {
		// Allow themes to override templates by placing them in theme/digiconsent/ folder.
		$theme_template = locate_template( array( 'digiconsent/' . $template_name ) );

		if ( $theme_template ) {
			$template_path = $theme_template;
		} else {
			$template_path = DIGICONSENT_PLUGIN_DIR . 'templates/' . $template_name;
		}

		// Extract arguments to make them available in the template.
		if ( ! empty( $args ) && is_array( $args ) ) {
			extract( $args ); // phpcs:ignore WordPress.PHP.DontExtract.extract_extract -- Controlled extraction for template variables.
		}

		if ( file_exists( $template_path ) ) {
			require $template_path;
		}
	}

	/**
	 * Check if modal should be shown (for floating button when consent exists).
	 *
	 * @return bool True if modal should be shown, false otherwise.
	 */
	private function should_show_modal() {
		$settings = $this->get_settings_with_defaults();

		// The floating button and the footer Do Not Sell or Share link both open the preferences.
		return ! empty( $settings['show_manage_button'] ) || ! empty( $settings['dns_footer_link'] );
	}

	/**
	 * Determine whether to show the cookie banner.
	 *
	 * Cache-compatible: Always renders banner HTML, JavaScript controls visibility.
	 *
	 * @return bool True if banner should be shown, false otherwise.
	 */
	public function should_show_banner() {
		// Let Pro geolocation filter this first (it may return false based on location).
		$should_show = apply_filters( 'digiconsent_should_show_banner', true );

		// If geolocation says don't show, respect that.
		if ( ! $should_show ) {
			return false;
		}

		// Always render banner HTML - JavaScript will handle visibility based on cookies.
		// This makes the plugin compatible with page caching (WP Rocket, Cloudflare, etc.).
		return true;
	}
}
