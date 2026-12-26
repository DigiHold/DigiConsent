<?php
/**
 * Plugin Name: DigiConsent
 * Plugin URI: https://digihold.me/wordpress-cookie-consent-plugin/
 * Description: A powerful and beautiful consent management solution for WordPress with advanced features, analytics, and full customization.
 * Version: 1.3.2
 * Author: DigiHold
 * Author URI: https://digihold.me?utm_source=wordpress.org&utm_medium=referral&utm_campaign=plugin_directory&utm_content=digiconsent
 * Text Domain: digiconsent
 * Domain Path: /languages
 * Requires at least: 5.8
 * Requires PHP: 7.4
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 *
 * @package DigiConsent
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'DIGICONSENT_VERSION' ) ) {
	define( 'DIGICONSENT_VERSION', '1.3.2' );
}
if ( ! defined( 'DIGICONSENT_PLUGIN_DIR' ) ) {
	define( 'DIGICONSENT_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
}
if ( ! defined( 'DIGICONSENT_PLUGIN_URL' ) ) {
	define( 'DIGICONSENT_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
}
if ( ! defined( 'DIGICONSENT_PLUGIN_FILE' ) ) {
	define( 'DIGICONSENT_PLUGIN_FILE', __FILE__ );
}
if ( ! defined( 'DIGICONSENT_PLUGIN_BASENAME' ) ) {
	define( 'DIGICONSENT_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );
}

require_once DIGICONSENT_PLUGIN_DIR . 'includes/class-digiconsent.php';
require_once DIGICONSENT_PLUGIN_DIR . 'includes/class-digiconsent-script-generator.php';

require_once DIGICONSENT_PLUGIN_DIR . 'includes/helpers.php';

/**
 * Initialize the DigiConsent plugin.
 *
 * @return DigiConsent Singleton instance of the DigiConsent class.
 */
function digiconsent_init() {
	return DigiConsent::get_instance();
}

digiconsent_init();

/**
 * Where Support leads: the WordPress.org forum, or the support space of the digihold.me account while a licence
 * covers DigiConsent Pro on this site.
 *
 * @return string
 */
function digiconsent_support_url() {
	if ( function_exists( 'digihold_license' ) && did_action( 'plugins_loaded' ) && digihold_license()->can_update( 'digiconsent-pro' ) ) {
		return 'https://digihold.me/my-account/?section=support';
	}
	return 'https://wordpress.org/support/plugin/digiconsent/';
}

/**
 * The Support link under the description of the plugin row.
 *
 * @param array  $links Links of the row.
 * @param string $file  Plugin file of the row.
 * @return array
 */
function digiconsent_row_meta( $links, $file ) {
	if ( DIGICONSENT_PLUGIN_BASENAME === $file ) {
		$links[] = '<a href="' . esc_url( digiconsent_support_url() ) . '" target="_blank" rel="noopener noreferrer">' . esc_html__( 'Support', 'digiconsent' ) . '</a>';
	}
	return $links;
}
add_filter( 'plugin_row_meta', 'digiconsent_row_meta', 10, 2 );
