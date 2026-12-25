<?php
/**
 * Runs when DigiConsent is deleted from the Plugins screen. Data stays unless the owner asked for it to go.
 *
 * @package DigiConsent
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

$digiconsent_settings = get_option( 'digiconsent_settings', array() );

if ( empty( $digiconsent_settings['delete_data_on_uninstall'] ) ) {
	return;
}

global $wpdb;

$wpdb->query( "DROP TABLE IF EXISTS {$wpdb->prefix}digiconsent_consent_log" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- Removes the plugin table on request.
$wpdb->query( "DROP TABLE IF EXISTS {$wpdb->prefix}digiconsent_analytics" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- Removes the plugin table on request.

// The timestamp and the dismissal come from the review notice of 1.2.0 and before.
foreach ( array( 'digiconsent_settings', 'digiconsent_activation_timestamp', 'digiconsent_review_notice_dismissed' ) as $digiconsent_option ) {
	delete_option( $digiconsent_option );
}

require_once __DIR__ . '/admin/class-digiconsent-offer.php';
DigiConsent_Offer::forget();

delete_transient( 'digiconsent_review_notice_dismissed_temporarily' );
wp_clear_scheduled_hook( 'digiconsent_daily_cleanup' );

// Day counters of visitors that made a choice, stored before 1.1.0.
$wpdb->query( "DELETE FROM {$wpdb->options} WHERE option_name LIKE '\\_transient\\_digiconsent\\_%' OR option_name LIKE '\\_transient\\_timeout\\_digiconsent\\_%'" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery -- Removes the plugin transients on request.
