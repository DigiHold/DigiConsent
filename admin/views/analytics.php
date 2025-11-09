<?php
/**
 * DigiConsent Analytics View
 *
 * phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
 *
 * Local template variables don't need prefixing.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$summary = DigiConsent_Analytics::get_summary();
?>

<div class="wrap digiconsent-admin-wrap">
	<?php require_once DIGICONSENT_PLUGIN_DIR . 'admin/views/partials/header.php'; ?>

	<div class="digiconsent-admin-content">
		<div class="digiconsent-stats-overview">
			<div class="digiconsent-stat-card">
				<div class="digiconsent-stat-icon">
					<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512" fill="currentColor"><path d="M288 80c-65.2 0-118.8 29.6-159.9 67.7C89.6 183.5 63 226 49.4 256c13.6 30 40.2 72.5 78.6 108.3C169.2 402.4 222.8 432 288 432s118.8-29.6 159.9-67.7C486.4 328.5 513 286 526.6 256c-13.6-30-40.2-72.5-78.6-108.3C406.8 109.6 353.2 80 288 80zM95.4 112.6C142.5 68.8 207.2 32 288 32s145.5 36.8 192.6 80.6c46.8 43.5 78.1 95.4 93 131.1c3.3 7.9 3.3 16.7 0 24.6c-14.9 35.7-46.2 87.7-93 131.1C433.5 443.2 368.8 480 288 480s-145.5-36.8-192.6-80.6C48.6 356 17.3 304 2.5 268.3c-3.3-7.9-3.3-16.7 0-24.6C17.3 208 48.6 156 95.4 112.6zM288 336c44.2 0 80-35.8 80-80s-35.8-80-80-80c-.7 0-1.3 0-2 0c1.3 5.1 2 10.5 2 16c0 35.3-28.7 64-64 64c-5.5 0-10.9-.7-16-2c0 .7 0 1.3 0 2c0 44.2 35.8 80 80 80zm0-208a128 128 0 1 1 0 256 128 128 0 1 1 0-256z"/></svg>
				</div>
				<div class="digiconsent-stat-content">
					<h4><?php esc_html_e( 'Total Views', 'digiconsent' ); ?></h4>
					<p class="digiconsent-stat-number"><?php echo esc_html( number_format( $summary['total_views'] ) ); ?></p>
					<span class="digiconsent-stat-label"><?php esc_html_e( 'Last 30 days', 'digiconsent' ); ?></span>
				</div>
			</div>

			<div class="digiconsent-stat-card">
				<div class="digiconsent-stat-icon digiconsent-stat-icon-success">
					<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" fill="currentColor"><path d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM369 209L241 337c-9.4 9.4-24.6 9.4-33.9 0l-64-64c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l47 47L335 175c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9z"/></svg>
				</div>
				<div class="digiconsent-stat-content">
					<h4><?php esc_html_e( 'Total Accepts', 'digiconsent' ); ?></h4>
					<p class="digiconsent-stat-number"><?php echo esc_html( number_format( $summary['total_accepts'] ) ); ?></p>
					<span class="digiconsent-stat-label"><?php esc_html_e( 'Last 30 days', 'digiconsent' ); ?></span>
				</div>
			</div>

			<div class="digiconsent-stat-card">
				<div class="digiconsent-stat-icon digiconsent-stat-icon-danger">
					<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" fill="currentColor"><path d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM175 175c9.4-9.4 24.6-9.4 33.9 0l47 47 47-47c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9l-47 47 47 47c9.4 9.4 9.4 24.6 0 33.9s-24.6 9.4-33.9 0l-47-47-47 47c-9.4 9.4-24.6 9.4-33.9 0s-9.4-24.6 0-33.9l47-47-47-47c-9.4-9.4-9.4-24.6 0-33.9z"/></svg>
				</div>
				<div class="digiconsent-stat-content">
					<h4><?php esc_html_e( 'Total Rejects', 'digiconsent' ); ?></h4>
					<p class="digiconsent-stat-number"><?php echo esc_html( number_format( $summary['total_rejects'] ) ); ?></p>
					<span class="digiconsent-stat-label"><?php esc_html_e( 'Last 30 days', 'digiconsent' ); ?></span>
				</div>
			</div>

			<div class="digiconsent-stat-card">
				<div class="digiconsent-stat-icon digiconsent-stat-icon-info">
					<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" fill="currentColor"><path d="M64 64c0-17.7-14.3-32-32-32S0 46.3 0 64L0 400c0 44.2 35.8 80 80 80l400 0c17.7 0 32-14.3 32-32s-14.3-32-32-32L80 416c-8.8 0-16-7.2-16-16L64 64zm406.6 86.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L320 210.7l-57.4-57.4c-12.5-12.5-32.8-12.5-45.3 0l-112 112c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0L240 221.3l57.4 57.4c12.5 12.5 32.8 12.5 45.3 0l128-128z"/></svg>
				</div>
				<div class="digiconsent-stat-content">
					<h4><?php esc_html_e( 'Acceptance Rate', 'digiconsent' ); ?></h4>
					<p class="digiconsent-stat-number"><?php echo esc_html( number_format( $summary['acceptance_rate'], 1 ) ); ?>%</p>
					<span class="digiconsent-stat-label"><?php esc_html_e( 'Last 30 days', 'digiconsent' ); ?></span>
				</div>
			</div>
		</div>

		<div class="digiconsent-analytics-filters">
			<div class="digiconsent-filter-group">
				<label for="digiconsent-date-range"><?php esc_html_e( 'Date Range:', 'digiconsent' ); ?></label>
				<select id="digiconsent-date-range">
					<option value="7"><?php esc_html_e( 'Last 7 Days', 'digiconsent' ); ?></option>
					<option value="30" selected><?php esc_html_e( 'Last 30 Days', 'digiconsent' ); ?></option>
					<option value="90"><?php esc_html_e( 'Last 90 Days', 'digiconsent' ); ?></option>
					<option value="180"><?php esc_html_e( 'Last 6 Months', 'digiconsent' ); ?></option>
					<option value="365"><?php esc_html_e( 'Last Year', 'digiconsent' ); ?></option>
					<option value="custom"><?php esc_html_e( 'Custom Range', 'digiconsent' ); ?></option>
				</select>
			</div>

			<div class="digiconsent-filter-group digiconsent-custom-date-range" style="display: none;">
				<label for="digiconsent-start-date"><?php esc_html_e( 'Start Date:', 'digiconsent' ); ?></label>
				<input type="date" id="digiconsent-start-date" />

				<label for="digiconsent-end-date"><?php esc_html_e( 'End Date:', 'digiconsent' ); ?></label>
				<input type="date" id="digiconsent-end-date" />

				<button type="button" id="digiconsent-apply-custom-range" class="button button-primary"><?php esc_html_e( 'Apply', 'digiconsent' ); ?></button>
			</div>

			<div class="digiconsent-filter-group">
				<button type="button" id="digiconsent-export-analytics" class="button">
					<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="14" height="14" fill="currentColor"><path d="M288 32c0-17.7-14.3-32-32-32s-32 14.3-32 32l0 242.7-73.4-73.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3l128 128c12.5 12.5 32.8 12.5 45.3 0l128-128c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L288 274.7 288 32zM64 352c-35.3 0-64 28.7-64 64l0 32c0 35.3 28.7 64 64 64l384 0c35.3 0 64-28.7 64-64l0-32c0-35.3-28.7-64-64-64l-101.5 0-45.3 45.3c-25 25-65.5 25-90.5 0L165.5 352 64 352zm368 56a24 24 0 1 1 0 48 24 24 0 1 1 0-48z"/></svg>
					<?php esc_html_e( 'Export CSV', 'digiconsent' ); ?>
				</button>
			</div>
		</div>

		<div class="digiconsent-analytics-container">
			<div class="digiconsent-chart-container digiconsent-chart-half-width">
				<h3><?php esc_html_e( 'Consent Trends', 'digiconsent' ); ?></h3>
				<div style="position: relative; height: 400px;">
					<canvas id="digiconsent-analytics-chart"></canvas>
				</div>
			</div>

			<div class="digiconsent-chart-container digiconsent-chart-half-width">
				<h3><?php esc_html_e( 'Category Breakdown', 'digiconsent' ); ?></h3>
				<div style="position: relative; height: 400px;">
					<canvas id="digiconsent-category-chart"></canvas>
				</div>
			</div>

			<div class="digiconsent-chart-container digiconsent-chart-half-width">
				<h3><?php esc_html_e( 'Acceptance vs Rejection Rate', 'digiconsent' ); ?></h3>
				<div style="position: relative; height: 300px;">
					<canvas id="digiconsent-rate-chart"></canvas>
				</div>
			</div>

			<div class="digiconsent-chart-container digiconsent-chart-half-width">
				<h3><?php esc_html_e( 'Device Breakdown', 'digiconsent' ); ?></h3>
				<div style="position: relative; height: 300px;">
					<canvas id="digiconsent-device-chart"></canvas>
				</div>
			</div>

			<?php
			$settings = get_option( 'digiconsent_settings', array() );
			$is_pro_active = defined( 'DIGICONSENT_PRO_VERSION' ) || class_exists( 'DigiConsent_Pro' );

			if ( $is_pro_active && digiconsent_pro_has_access() && ! empty( $settings['enable_geolocation'] ) ) :
			?>
			<div class="digiconsent-chart-container digiconsent-chart-full-width">
				<h3><?php esc_html_e( 'Geographic Distribution (Top 10 Countries)', 'digiconsent' ); ?></h3>
				<div style="position: relative; height: 400px;">
					<canvas id="digiconsent-geo-chart"></canvas>
				</div>
			</div>
			<?php elseif ( ! $is_pro_active ) : ?>
			<div class="digiconsent-chart-container digiconsent-chart-full-width digiconsent-pro-feature-locked">
				<h3><?php esc_html_e( 'Geographic Distribution', 'digiconsent' ); ?> <span class="digiconsent-pro-badge">PRO</span></h3>
				<div class="digiconsent-pro-feature-overlay">
					<div class="digiconsent-pro-feature-message">
						<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="48" height="48" fill="#4F46E5">
							<path d="M352 256c0 22.2-1.2 43.6-3.3 64l-185.3 0c-2.2-20.4-3.3-41.8-3.3-64s1.2-43.6 3.3-64l185.3 0c2.2 20.4 3.3 41.8 3.3 64zm28.8-64l123.1 0c5.3 20.5 8.1 41.9 8.1 64s-2.8 43.5-8.1 64l-123.1 0c2.1-20.6 3.2-42 3.2-64s-1.1-43.4-3.2-64zm112.6-32l-116.7 0c-10-63.9-29.8-117.4-55.3-151.6c78.3 20.7 142 77.5 171.9 151.6zm-149.1 0l-176.6 0c6.1-36.4 15.5-68.6 27-94.7c10.5-23.6 22.2-40.7 33.5-51.5C239.4 3.2 248.7 0 256 0s16.6 3.2 27.8 13.8c11.3 10.8 23 27.9 33.5 51.5c11.6 26 20.9 58.2 27 94.7zm-209 0L18.6 160C48.6 85.9 112.2 29.1 190.6 8.4C165.1 42.6 145.3 96.1 135.3 160zM8.1 192l123.1 0c-2.1 20.6-3.2 42-3.2 64s1.1 43.4 3.2 64L8.1 320C2.8 299.5 0 278.1 0 256s2.8-43.5 8.1-64zM194.7 446.6c-11.6-26-20.9-58.2-27-94.6l176.6 0c-6.1 36.4-15.5 68.6-27 94.6c-10.5 23.6-22.2 40.7-33.5 51.5C272.6 508.8 263.3 512 256 512s-16.6-3.2-27.8-13.8c-11.3-10.8-23-27.9-33.5-51.5zM135.3 352c10 63.9 29.8 117.4 55.3 151.6C112.2 482.9 48.6 426.1 18.6 352l116.7 0zm358.1 0c-30 74.1-93.6 130.9-171.9 151.6c25.5-34.2 45.2-87.7 55.3-151.6l116.7 0z"/>
						</svg>
						<h4><?php esc_html_e( 'Geographic Analytics', 'digiconsent' ); ?></h4>
						<p><?php esc_html_e( 'Upgrade to DigiConsent Pro to unlock geographic distribution analytics and see where your consents are coming from.', 'digiconsent' ); ?></p>
						<a href="https://digihold.click/digiconsent-pro" target="_blank" class="digiconsent-button">
							<span><?php esc_html_e( 'Upgrade to Pro', 'digiconsent' ); ?></span>
							<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="1em" height="1em">
								<path d="M505 273c9.4-9.4 9.4-24.6 0-33.9L369 103c-9.4-9.4-24.6-9.4-33.9 0s-9.4 24.6 0 33.9l95 95L24 232c-13.3 0-24 10.7-24 24s10.7 24 24 24l406.1 0-95 95c-9.4 9.4-9.4 24.6 0 33.9s24.6 9.4 33.9 0L505 273z"/>
							</svg>
						</a>
					</div>
				</div>
			</div>
			<?php endif; ?>
		</div>
	</div>
</div>
