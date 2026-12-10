<?php
// Demo data for the WordPress.org screenshots of DigiConsent, on the local demo shop only.
global $wpdb;

if ( 'http://localhost:8893' !== home_url() ) {
	echo "Wrong site, nothing done.\n";
	return;
}

mt_srand( 20261210 );

$settings = get_option( 'digiconsent_settings' );
$settings['consent_behavior']    = 'opt-in';
$settings['enable_gcm']          = true;
$settings['anonymize_ip']        = true;
$settings['privacy_policy_page'] = 3;
$settings['cookie_categories']['analytics']['ga4_id']            = 'G-7K2M9QX4LD';
$settings['cookie_categories']['analytics']['hotjar_id']         = '3581204';
$settings['cookie_categories']['marketing']['facebook_pixel_id'] = '1048762239015532';
update_option( 'digiconsent_settings', $settings );

$log   = $wpdb->prefix . 'digiconsent_consent_log';
$stats = $wpdb->prefix . 'digiconsent_analytics';
$wpdb->query( "TRUNCATE TABLE $log" );
$wpdb->query( "TRUNCATE TABLE $stats" );

$agents = array(
	'desktop' => 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36',
	'mobile'  => 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_1 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.1 Mobile/15E148 Safari/604.1',
	'tablet'  => 'Mozilla/5.0 (iPad; CPU OS 18_1 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.1 Safari/604.1',
);
// Address blocks reserved for documentation, so no real visitor address shows in a screenshot.
$blocks = array( '192.0.2', '198.51.100', '203.0.113' );
$now    = current_time( 'timestamp' );
$today  = current_time( 'Y-m-d' );
$total  = 0;

for ( $back = 29; $back >= 0; $back-- ) {
	$day     = gmdate( 'Y-m-d', $now - $back * DAY_IN_SECONDS );
	$weekday = (int) gmdate( 'N', strtotime( $day ) );
	$base    = 52 + ( 29 - $back ) * 1.1 + ( $weekday >= 6 ? 14 : 0 );
	$views   = (int) round( $base + mt_rand( -9, 9 ) );
	$answers = (int) round( $views * ( mt_rand( 66, 78 ) / 100 ) );
	$accepts = 0;
	$rejects = 0;
	$cats    = array( 'analytics' => 0, 'marketing' => 0, 'functional' => 0 );
	$limit   = $back ? DAY_IN_SECONDS - 1 : max( 3600, $now - strtotime( $today . ' 00:00:00' ) - 300 );

	for ( $i = 0; $i < $answers; $i++ ) {
		$roll = mt_rand( 1, 100 );
		$gpc  = false;
		if ( $roll <= 61 ) {
			$action     = 'accept';
			$categories = array( 'necessary' => true, 'analytics' => true, 'marketing' => true, 'functional' => true );
			// A browser that sends Global Privacy Control keeps the category that sells or shares data off.
			if ( mt_rand( 1, 100 ) <= 7 ) {
				$gpc                     = true;
				$categories['marketing'] = false;
			}
		} elseif ( $roll <= 83 ) {
			$action     = 'reject';
			$categories = array( 'necessary' => true, 'analytics' => false, 'marketing' => false, 'functional' => false );
			$gpc        = mt_rand( 1, 100 ) <= 9;
		} elseif ( $roll <= 98 ) {
			$action     = 'custom';
			$categories = array( 'necessary' => true, 'analytics' => mt_rand( 1, 100 ) <= 80, 'marketing' => mt_rand( 1, 100 ) <= 22, 'functional' => mt_rand( 1, 100 ) <= 64 );
		} else {
			$action     = 'do_not_sell';
			$categories = array( 'necessary' => true, 'analytics' => true, 'marketing' => false, 'functional' => true );
		}

		$optional = $categories['analytics'] || $categories['marketing'] || $categories['functional'];
		$optional ? $accepts++ : $rejects++;
		foreach ( $cats as $key => $count ) {
			if ( $categories[ $key ] ) {
				$cats[ $key ]++;
			}
		}

		$device_roll = mt_rand( 1, 100 );
		$device      = $device_roll <= 54 ? 'mobile' : ( $device_roll <= 93 ? 'desktop' : 'tablet' );
		$data        = array( 'action' => $action, 'categories' => $categories, 'policy_version' => '1.0' );
		if ( $gpc ) {
			$data['gpc'] = true;
		}
		$when = gmdate( 'Y-m-d H:i:s', strtotime( $day . ' 00:00:00' ) + mt_rand( 0, $limit ) );

		$wpdb->insert(
			$log,
			array(
				'user_id'        => null,
				'ip_address'     => $blocks[ mt_rand( 0, 2 ) ] . '.0',
				'user_agent'     => $agents[ $device ],
				'country'        => null,
				'device'         => $device,
				'consent_data'   => wp_json_encode( $data ),
				'categories'     => wp_json_encode( $categories ),
				'policy_version' => '1.0',
				'created_at'     => $when,
				'updated_at'     => $when,
			)
		);
		$total++;
	}

	$wpdb->insert(
		$stats,
		array(
			'date'                => $day,
			'total_views'         => $views,
			'total_accepts'       => $accepts,
			'total_rejects'       => $rejects,
			'category_analytics'  => wp_json_encode( array( 'count' => $cats['analytics'] ) ),
			'category_marketing'  => wp_json_encode( array( 'count' => $cats['marketing'] ) ),
			'category_functional' => wp_json_encode( array( 'count' => $cats['functional'] ) ),
			'created_at'          => $day . ' 00:00:00',
		)
	);
}

echo "Seeded $total answers over 30 days.\n";
