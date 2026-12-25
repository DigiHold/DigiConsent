<?php
/**
 * Keeps the banner out of the reach of optimization plugins.
 *
 * The Consent Mode default must run before any Google tag, the banner script must run without waiting for a
 * click, and a script blocked until consent must never be merged into a bundle that runs anyway. Each plugin
 * below is told so through the filters it documents, and the tags carry the attributes several of them honor.
 *
 * @package DigiConsent
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Exclusions for WP Rocket, LiteSpeed Cache, Autoptimize, SiteGround Speed Optimizer, W3 Total Cache, Perfmatters, FlyingPress and DigiCache.
 */
class DigiConsent_Optimizers {

	/**
	 * Attributes that LiteSpeed Cache, Autoptimize, WP Rocket and Cloudflare Rocket Loader read as "leave this script alone".
	 */
	const SCRIPT_ATTRIBUTES = 'data-no-optimize="1" data-noptimize="1" data-no-defer="1" data-no-minify="1" data-cfasync="false" nowprocket';

	/**
	 * Singleton instance.
	 *
	 * @var DigiConsent_Optimizers|null
	 */
	private static $instance;

	/**
	 * Get the instance.
	 *
	 * @return DigiConsent_Optimizers
	 */
	public static function get_instance() {
		if ( is_null( self::$instance ) ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Register the filters. Each one only runs when its plugin calls it.
	 */
	private function __construct() {
		add_filter( 'script_loader_tag', array( $this, 'front_script_tag' ), 10, 2 );
		add_filter( 'wp_inline_script_attributes', array( $this, 'inline_script_attributes' ) );

		// WP Rocket: delay, defer, minify and combine, inline combine, unused CSS.
		add_filter( 'rocket_delay_js_exclusions', array( $this, 'add_keyword' ) );
		add_filter( 'rocket_exclude_defer_js', array( $this, 'add_script_path_pattern' ) );
		add_filter( 'rocket_exclude_js', array( $this, 'add_script_path_pattern' ) );
		add_filter( 'rocket_excluded_inline_js_content', array( $this, 'add_inline_markers' ) );
		add_filter( 'rocket_rucss_safelist', array( $this, 'add_stylesheet_path' ) );

		// LiteSpeed Cache: combine and minify, defer and delay, unused CSS.
		add_filter( 'litespeed_optimize_js_excludes', array( $this, 'add_keyword' ) );
		add_filter( 'litespeed_optm_js_defer_exc', array( $this, 'add_keyword' ) );
		add_filter( 'litespeed_optimize_ucss_file_exc_inline', array( $this, 'add_stylesheet_path' ) );

		// Autoptimize: aggregation and the deferring of inline scripts.
		add_filter( 'autoptimize_filter_js_exclude', array( $this, 'autoptimize_exclude' ) );

		// SiteGround Speed Optimizer: combine, defer and minify by handle, inline content and tag id.
		add_filter( 'sgo_javascript_combine_exclude', array( $this, 'add_handle' ) );
		add_filter( 'sgo_js_async_exclude', array( $this, 'add_handle' ) );
		add_filter( 'sgo_js_minify_exclude', array( $this, 'add_handle' ) );
		add_filter( 'sgo_javascript_combine_exclude_ids', array( $this, 'add_tag_ids' ) );
		add_filter( 'sgo_javascript_combine_excluded_inline_content', array( $this, 'add_inline_markers' ) );

		// W3 Total Cache: automatic minify and combine of script tags.
		add_filter( 'w3tc_minify_js_do_tag_minification', array( $this, 'w3tc_tag_minification' ), 10, 2 );

		// Perfmatters: delay, defer and unused CSS.
		add_filter( 'perfmatters_delay_js_exclusions', array( $this, 'add_delay_keywords' ) );
		add_filter( 'perfmatters_defer_js_exclusions', array( $this, 'add_keyword' ) );
		add_filter( 'perfmatters_rucss_excluded_stylesheets', array( $this, 'add_stylesheet_path' ) );

		// FlyingPress: minify, delay and defer.
		add_filter( 'flying_press_exclude_from_minify:js', array( $this, 'add_keyword' ) );
		add_filter( 'flying_press_exclude_from_delay:js', array( $this, 'add_delay_keywords' ) );
		add_filter( 'flying_press_exclude_from_defer:js', array( $this, 'add_keyword' ) );

		// DigiCache: its unused CSS cut keeps every class of the banner. It already leaves the tags above in place.
		add_filter( 'digicache_used_css_safelist', array( $this, 'add_class_prefix' ) );
	}

	/**
	 * The banner script tag, marked so optimizers leave it as it is.
	 *
	 * @param string $tag    Script tag.
	 * @param string $handle Script handle.
	 * @return string
	 */
	public function front_script_tag( $tag, $handle ) {
		if ( 'digiconsent-front' !== $handle ) {
			return $tag;
		}

		return preg_replace( '/<script(?=[\s>])(?![^>]*data-no-optimize)/', '<script ' . self::SCRIPT_ATTRIBUTES, $tag );
	}

	/**
	 * The settings printed before the banner script get the same attributes.
	 *
	 * @param array $attributes Inline script attributes.
	 * @return array
	 */
	public function inline_script_attributes( $attributes ) {
		if ( ! isset( $attributes['id'] ) || 'digiconsent-front-js-extra' !== $attributes['id'] ) {
			return $attributes;
		}

		return array_merge(
			$attributes,
			array(
				'data-no-optimize' => '1',
				'data-noptimize'   => '1',
				'data-no-defer'    => '1',
				'data-no-minify'   => '1',
				'data-cfasync'     => 'false',
				'nowprocket'       => true,
			)
		);
	}

	/**
	 * Every DigiConsent tag holds "digiconsent" in its id, its address or its content.
	 *
	 * @param mixed $items Exclusions.
	 * @return array
	 */
	public function add_keyword( $items ) {
		return $this->merge( $items, array( 'digiconsent' ) );
	}

	/**
	 * Delay exclusions match inline content too: the Consent Mode default holds no "digiconsent" in its code.
	 *
	 * @param mixed $items Exclusions.
	 * @return array
	 */
	public function add_delay_keywords( $items ) {
		return $this->merge( $items, array( 'digiconsent', "gtag('consent'" ) );
	}

	/**
	 * WP Rocket matches these as regular expressions on the address of the file.
	 *
	 * @param mixed $items Exclusions.
	 * @return array
	 */
	public function add_script_path_pattern( $items ) {
		return $this->merge( $items, array( wp_make_link_relative( DIGICONSENT_PLUGIN_URL ) . 'assets/js/(.*).js' ) );
	}

	/**
	 * The banner stylesheet stays whole when unused CSS is removed: the floating button and the panel states are drawn by the script.
	 *
	 * @param mixed $items Safelist.
	 * @return array
	 */
	public function add_stylesheet_path( $items ) {
		return $this->merge( $items, array( wp_make_link_relative( DIGICONSENT_PLUGIN_URL ) . 'assets/css/front.css' ) );
	}

	/**
	 * Every class of the banner starts with "digiconsent-": a trailing "*" makes DigiCache keep them all.
	 *
	 * @param mixed $items Class names.
	 * @return array
	 */
	public function add_class_prefix( $items ) {
		return $this->merge( $items, array( 'digiconsent-*' ) );
	}

	/**
	 * Inline scripts kept out of bundles: the settings of the banner and the Consent Mode default.
	 *
	 * @param mixed $items Exclusions.
	 * @return array
	 */
	public function add_inline_markers( $items ) {
		return $this->merge( $items, array( 'digiconsentData', "gtag('consent'" ) );
	}

	/**
	 * SiteGround lists handles.
	 *
	 * @param mixed $items Handles.
	 * @return array
	 */
	public function add_handle( $items ) {
		return $this->merge( $items, array( 'digiconsent-front' ) );
	}

	/**
	 * SiteGround lists exact tag ids.
	 *
	 * @param mixed $items Ids.
	 * @return array
	 */
	public function add_tag_ids( $items ) {
		return $this->merge( $items, array( 'digiconsent-consent-mode', 'digiconsent-front-js', 'digiconsent-front-js-extra' ) );
	}

	/**
	 * Autoptimize takes a comma separated string, or an array whose keys are the patterns.
	 *
	 * @param mixed $exclude Exclusions.
	 * @return mixed
	 */
	public function autoptimize_exclude( $exclude ) {
		if ( is_array( $exclude ) ) {
			$exclude['digiconsent'] = '';
			return $exclude;
		}

		$exclude = trim( (string) $exclude );

		return ( '' === $exclude ? '' : $exclude . ', ' ) . 'digiconsent';
	}

	/**
	 * W3 Total Cache keeps our tags, and any script blocked until consent, out of its minified files.
	 *
	 * @param bool   $do_tag Whether the tag is minified.
	 * @param string $tag    Script tag.
	 * @return bool
	 */
	public function w3tc_tag_minification( $do_tag, $tag ) {
		if ( false !== stripos( (string) $tag, 'digiconsent' ) || false !== stripos( (string) $tag, 'text/plain' ) ) {
			return false;
		}

		return $do_tag;
	}

	/**
	 * Add values to a list a plugin passes, whatever the list holds.
	 *
	 * @param mixed $items  List from the plugin.
	 * @param array $values Values to add.
	 * @return array
	 */
	private function merge( $items, array $values ) {
		$items = is_array( $items ) ? $items : ( '' === $items || null === $items ? array() : (array) $items );

		return array_values( array_unique( array_merge( $items, $values ) ) );
	}
}
