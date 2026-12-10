<?php
// Pro settings of the demo shop for the two Pro screenshots. Local demo site only.
if ( 'http://localhost:8893' !== home_url() ) {
	return;
}
$s = get_option( 'digiconsent_settings' );
$s['display_delay']          = 1500;
$s['scroll_trigger']         = 0;
$s['esc_key_close']          = true;
$s['show_manage_button']     = true;
$s['manage_button_position'] = 'bottom-left';
$s['review_consent_months']  = 12;
$s['enable_geolocation']     = true;
$s['geolocation_type']       = 'custom_rules';
$s['geolocation_fallback']   = 'show';
$s['enable_iframe_blocker']  = true;
$s['location_rules']         = array(
	array(
		'name'             => 'European Union',
		'target_type'      => 'EU',
		'fallback'         => 'show',
		'consent_behavior' => 'opt-in',
		'gcm_enabled'      => '1',
		'gcm_default_state' => 'denied',
	),
	array(
		'name'             => 'California',
		'target_type'      => 'us_states',
		'us_states'        => 'CA',
		'fallback'         => 'show',
		'consent_behavior' => 'opt-out',
		'heading_text'     => 'Your privacy choices',
		'reject_button_text' => 'Do Not Sell or Share',
	),
	array(
		'name'             => 'Rest of the world',
		'target_type'      => 'fallback',
		'fallback'         => 'show',
		'consent_behavior' => 'notice-only',
	),
);
update_option( 'digiconsent_settings', $s );
echo "Pro demo settings saved.\n";
