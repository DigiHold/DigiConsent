<?php
/**
 * Statistics: the period, four figures, then the charts.
 *
 * @package DigiConsent
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template included from a method: its variables are local.

$summary  = DigiConsent_Analytics::get_summary();
$settings = get_option( 'digiconsent_settings', array() );
$figures  = array(
	array( __( 'Banner views', 'digiconsent' ), number_format_i18n( $summary['total_views'] ) ),
	array( __( 'Accepted', 'digiconsent' ), number_format_i18n( $summary['total_accepts'] ) ),
	array( __( 'Rejected', 'digiconsent' ), number_format_i18n( $summary['total_rejects'] ) ),
	array( __( 'Acceptance rate', 'digiconsent' ), number_format_i18n( $summary['acceptance_rate'], 1 ) . '%' ),
);
$charts   = array(
	'digiconsent-analytics-chart' => __( 'Answers by day', 'digiconsent' ),
	'digiconsent-category-chart'  => __( 'Categories accepted', 'digiconsent' ),
	'digiconsent-rate-chart'      => __( 'Accepted and rejected', 'digiconsent' ),
	'digiconsent-device-chart'    => __( 'Devices', 'digiconsent' ),
);
?>

<div class="wrap digiconsent-admin-wrap">
	<?php require DIGICONSENT_PLUGIN_DIR . 'admin/views/partials/header.php'; ?>

	<div class="digiconsent-sheet">
		<div class="digiconsent-sheet-body">
			<div class="digiconsent-list-head">
				<div>
					<h1><?php esc_html_e( 'Statistics', 'digiconsent' ); ?></h1>
					<p><?php esc_html_e( 'How visitors answer the banner, day by day.', 'digiconsent' ); ?></p>
				</div>
				<div class="digiconsent-list-actions">
					<select id="digiconsent-date-range" aria-label="<?php esc_attr_e( 'Period', 'digiconsent' ); ?>">
						<option value="7"><?php esc_html_e( 'Last 7 days', 'digiconsent' ); ?></option>
						<option value="30" selected><?php esc_html_e( 'Last 30 days', 'digiconsent' ); ?></option>
						<option value="90"><?php esc_html_e( 'Last 90 days', 'digiconsent' ); ?></option>
						<option value="180"><?php esc_html_e( 'Last 6 months', 'digiconsent' ); ?></option>
						<option value="365"><?php esc_html_e( 'Last 12 months', 'digiconsent' ); ?></option>
						<option value="custom"><?php esc_html_e( 'Dates of my choice', 'digiconsent' ); ?></option>
					</select>
					<span class="digiconsent-list-actions digiconsent-custom-date-range" hidden>
						<input type="date" id="digiconsent-start-date" aria-label="<?php esc_attr_e( 'From', 'digiconsent' ); ?>" />
						<input type="date" id="digiconsent-end-date" aria-label="<?php esc_attr_e( 'To', 'digiconsent' ); ?>" />
						<button type="button" id="digiconsent-apply-custom-range" class="digiconsent-button-secondary"><?php esc_html_e( 'Show', 'digiconsent' ); ?></button>
					</span>
					<button type="button" id="digiconsent-export-analytics" class="digiconsent-button-secondary"><?php esc_html_e( 'Download as CSV', 'digiconsent' ); ?></button>
				</div>
			</div>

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
	</div>

	<div class="digiconsent-charts">
		<?php foreach ( $charts as $chart_id => $chart_title ) : ?>
			<section class="digiconsent-chart">
				<h2><?php echo esc_html( $chart_title ); ?></h2>
				<div><canvas id="<?php echo esc_attr( $chart_id ); ?>"></canvas></div>
			</section>
		<?php endforeach; ?>

		<section class="digiconsent-chart is-wide">
			<h2><?php esc_html_e( 'Countries', 'digiconsent' ); ?></h2>
			<?php if ( DigiConsent_Admin::pro_is_active() && ! empty( $settings['enable_geolocation'] ) ) : ?>
				<div><canvas id="digiconsent-geo-chart"></canvas></div>
			<?php elseif ( DigiConsent_Admin::pro_is_active() ) : ?>
				<p class="digiconsent-pro-line">
					<?php
					printf(
						/* translators: %s: link to the Advanced tab */
						esc_html__( 'Turn on the visitor location in %s to see the countries of your visitors.', 'digiconsent' ),
						'<a href="' . esc_url( admin_url( 'admin.php?page=digiconsent-settings&tab=advanced' ) ) . '">' . esc_html__( 'Advanced', 'digiconsent' ) . '</a>'
					);
					?>
				</p>
			<?php else : ?>
				<p class="digiconsent-pro-line">
					<?php
					printf(
						/* translators: %s: link to DigiConsent Pro */
						esc_html__( '%s shows the ten countries your visitors answer from most.', 'digiconsent' ),
						'<a href="https://digihold.me/pricing/" target="_blank" rel="noopener noreferrer">DigiConsent Pro</a>'
					);
					?>
				</p>
			<?php endif; ?>
		</section>
	</div>
</div>
