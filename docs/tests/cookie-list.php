<?php
/**
 * The cookie list names the cookies front.js really sets, with their durations.
 * Run with: wp eval-file docs/tests/cookie-list.php (the settings change in memory only, nothing is saved).
 */
defined( 'WP_CLI' ) || exit;
$fails = 0;
$check = static function ( string $what, $got, $want ) use ( &$fails ) {
	$ok     = $got === $want;
	$fails += $ok ? 0 : 1;
	WP_CLI::log( ( $ok ? 'ok    ' : 'FAIL  ' ) . $what . ( $ok ? '' : ': ' . wp_json_encode( $got ) ) );
};

$front = (string) file_get_contents( WP_PLUGIN_DIR . '/digiconsent/assets/js/front.js' );
preg_match_all( '/setCookie\(\s*["\'](digiconsent_[a-z]+)["\']/', $front, $set );
$real = array_values( array_unique( $set[1] ) );
sort( $real );
$check( 'cookies set by front.js', $real, array( 'digiconsent_consent', 'digiconsent_id' ) );

$own = static function ( array $change ): array {
	$cached = new ReflectionProperty( 'DigiConsent', 'settings_cache' );
	$cached->setAccessible( true );
	$before = DigiConsent::get_cached_settings();
	$cached->setValue( null, array_merge( (array) $before, $change ) );
	$rows = array();
	foreach ( DigiConsent_Cookie_Database::get_active_cookies( 'necessary', array() ) as $cookie ) {
		if ( 'core' === $cookie['service'] ) {
			$rows[ $cookie['name'] ] = $cookie['expiry'];
		}
	}
	$cached->setValue( null, $before );
	return $rows;
};
$on  = array( 'log_consent' => true, 'enable_analytics' => true );
$off = array( 'log_consent' => false, 'enable_analytics' => false );
$year = __( '1 year', 'digiconsent' );
$days = static fn( int $n ): string => sprintf( _n( '%s day', '%s days', $n, 'digiconsent' ), number_format_i18n( $n ) );
$check( 'both on, 365 days', $own( $on + array( 'consent_expiry' => '365' ) ), array( 'digiconsent_consent' => $year, 'digiconsent_id' => $year ) );
$check( 'both off', $own( $off + array( 'consent_expiry' => '365' ) ), array( 'digiconsent_consent' => $year ) );
$check( 'log only', array_keys( $own( array( 'log_consent' => true, 'enable_analytics' => false ) ) ), array( 'digiconsent_consent', 'digiconsent_id' ) );
$check( 'statistics only', array_keys( $own( array( 'log_consent' => false, 'enable_analytics' => true ) ) ), array( 'digiconsent_consent', 'digiconsent_id' ) );
$check( '180 days', $own( $off + array( 'consent_expiry' => '180' ) ), array( 'digiconsent_consent' => $days( 180 ) ) );
$check( '1 day', $own( $off + array( 'consent_expiry' => 1 ) ), array( 'digiconsent_consent' => $days( 1 ) ) );
$list = do_shortcode( '[digiconsent_cookie_list]' );
$check( 'shortcode shows the consent cookie', substr_count( $list, '<code>digiconsent_consent</code>' ), 1 );
$check( 'shortcode has no digiconsent cookie', substr_count( $list, '<code>digiconsent</code>' ), 0 );
$fails ? WP_CLI::error( "$fails failed" ) : WP_CLI::success( 'all passed' );
