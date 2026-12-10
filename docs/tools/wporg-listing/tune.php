<?php
// First page of the demo log: one row of each kind of answer the screen can show. Local demo site only.
global $wpdb;
if ( 'http://localhost:8893' !== home_url() ) {
	return;
}
$log = $wpdb->prefix . 'digiconsent_consent_log';
$ids = $wpdb->get_col( "SELECT id FROM $log ORDER BY created_at DESC LIMIT 12" );
// Position in the newest rows => action, categories accepted, Global Privacy Control mark.
$rows = array(
	4  => array( 'custom', array( 'necessary' => true, 'analytics' => true, 'marketing' => false, 'functional' => true ), false ),
	5  => array( 'accept', array( 'necessary' => true, 'analytics' => true, 'marketing' => false, 'functional' => true ), true ),
	8  => array( 'custom', array( 'necessary' => true, 'analytics' => true, 'marketing' => false, 'functional' => false ), false ),
	10 => array( 'do_not_sell', array( 'necessary' => true, 'analytics' => true, 'marketing' => false, 'functional' => true ), false ),
);
foreach ( $rows as $position => $row ) {
	if ( ! isset( $ids[ $position ] ) ) {
		continue;
	}
	$data = array( 'action' => $row[0], 'categories' => $row[1], 'policy_version' => '1.0' );
	if ( $row[2] ) {
		$data['gpc'] = true;
	}
	$wpdb->update( $log, array( 'consent_data' => wp_json_encode( $data ), 'categories' => wp_json_encode( $row[1] ) ), array( 'id' => $ids[ $position ] ) );
}
echo "Tuned.\n";
