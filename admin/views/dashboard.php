<?php
/**
 * Dashboard: the state of the banner in words, four figures of the last 30 days, what is left to set up.
 *
 * Variables from DigiConsent_Admin::render_dashboard_page(): $summary, $settings.
 *
 * @package DigiConsent
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template included from a method: its variables are local.

$settings   = is_array( $settings ) ? $settings : array();
$categories = isset( $settings['cookie_categories'] ) && is_array( $settings['cookie_categories'] ) ? $settings['cookie_categories'] : array();
$behavior   = isset( $settings['consent_behavior'] ) ? $settings['consent_behavior'] : 'notice-only';
$tab_url    = static function ( $tab ) {
	return admin_url( 'admin.php?page=digiconsent-settings&tab=' . $tab );
};

$services = 0;
foreach ( DigiConsent_Admin::CATEGORIES as $category ) {
	foreach ( array_keys( DigiConsent_Admin::get_service_fields( $category ) ) as $field ) {
		if ( ! empty( $categories[ $category ][ $field ] ) ) {
			++$services;
		}
	}
}

$states = array(
	'opt-in'      => __( 'The banner is live and asks visitors before optional cookies load.', 'digiconsent' ),
	'opt-out'     => __( 'The banner is live and optional cookies load until a visitor refuses them.', 'digiconsent' ),
	'notice-only' => __( 'The banner is live and informs visitors, while cookies load right away.', 'digiconsent' ),
);
$state  = isset( $states[ $behavior ] ) ? $states[ $behavior ] : $states['notice-only'];

if ( $services ) {
	/* translators: %d: number of services, such as Google Analytics, set up in the cookie categories */
	$state .= ' ' . sprintf( _n( 'It sets up %d service for you.', 'It sets up %d services for you.', $services, 'digiconsent' ), $services );
}

$todo = array();

if ( empty( $settings['privacy_policy_page'] ) ) {
	$todo[] = array( __( 'Choose your privacy policy page, so the banner links to it.', 'digiconsent' ), $tab_url( 'general' ), __( 'Choose the page', 'digiconsent' ) );
}

if ( ! $services ) {
	$todo[] = array( __( 'Add the ids of the services your site uses, such as Google Analytics or the Meta Pixel.', 'digiconsent' ), $tab_url( 'analytics' ), __( 'Add a service', 'digiconsent' ) );
}

if ( empty( $settings['enable_gcm'] ) && ( ! empty( $categories['analytics']['gtm_id'] ) || ! empty( $categories['analytics']['ga4_id'] ) ) ) {
	$todo[] = array( __( 'Google tags are set up while Google Consent Mode is off, so they do not get the choice of each visitor.', 'digiconsent' ), $tab_url( 'general' ), __( 'Turn it on', 'digiconsent' ) );
}

if ( 'notice-only' === $behavior ) {
	$todo[] = array( __( 'Visitors are only informed. Opt in waits for their yes before optional cookies load.', 'digiconsent' ), $tab_url( 'general' ), __( 'Change the rule', 'digiconsent' ) );
}

$figures = array(
	array( __( 'Banner views', 'digiconsent' ), number_format_i18n( $summary['total_views'] ) ),
	array( __( 'Accepted', 'digiconsent' ), number_format_i18n( $summary['total_accepts'] ) ),
	array( __( 'Rejected', 'digiconsent' ), number_format_i18n( $summary['total_rejects'] ) ),
	array( __( 'Acceptance rate', 'digiconsent' ), number_format_i18n( $summary['acceptance_rate'], 1 ) . '%' ),
);
?>

<div class="wrap digiconsent-admin-wrap">
	<?php require DIGICONSENT_PLUGIN_DIR . 'admin/views/partials/header.php'; ?>

	<div class="digiconsent-sheet">
		<div class="digiconsent-sheet-body">
			<div class="digiconsent-sheet-section">
				<p class="digiconsent-state"><?php echo esc_html( $state ); ?></p>

				<div class="digiconsent-figures">
					<?php foreach ( $figures as $figure ) : ?>
						<div>
							<h3><?php echo esc_html( $figure[0] ); ?></h3>
							<p class="digiconsent-stat-number"><?php echo esc_html( $figure[1] ); ?></p>
							<span class="digiconsent-stat-label"><?php esc_html_e( 'Last 30 days', 'digiconsent' ); ?></span>
						</div>
					<?php endforeach; ?>
				</div>
			</div>

			<div class="digiconsent-sheet-section">
				<h2><?php esc_html_e( 'Next steps', 'digiconsent' ); ?></h2>
				<?php if ( $todo ) : ?>
					<ul class="digiconsent-todo">
						<?php foreach ( $todo as $item ) : ?>
							<li>
								<p><?php echo esc_html( $item[0] ); ?></p>
								<a class="digiconsent-button-secondary" href="<?php echo esc_url( $item[1] ); ?>"><?php echo esc_html( $item[2] ); ?></a>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php else : ?>
					<p class="digiconsent-empty"><?php esc_html_e( 'Everything is set up. The statistics show how visitors answer.', 'digiconsent' ); ?></p>
				<?php endif; ?>
			</div>
		</div>
	</div>

	<?php
	// Once a visitor has answered the banner.
	if ( DigiConsent_Offer::shows( static fn() => $summary['total_accepts'] + $summary['total_rejects'] > 0 ) ) {
		wp_enqueue_script( 'digiconsent-admin' );
		require DIGICONSENT_PLUGIN_DIR . 'admin/views/partials/optin.php';
	}
	?>
</div>
