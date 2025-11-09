<?php
/**
 * DigiConsent Dashboard View
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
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

	<div class="digiconsent-dashboard-columns">
		<div class="digiconsent-dashboard-col digiconsent-dashboard-first">
			<div class="digiconsent-admin-section">
				<div class="digiconsent-section-header">
					<h2><?php esc_html_e( 'Quick Actions', 'digiconsent' ); ?></h2>
					<p><?php esc_html_e( 'Manage your cookie consent settings', 'digiconsent' ); ?></p>
				</div>

				<div class="digiconsent-form-actions" style="margin-top: 20px;">
					<a href="<?php echo esc_url( admin_url( 'admin.php?page=digiconsent-settings' ) ); ?>" class="digiconsent-btn">
						<?php esc_html_e( 'Configure Settings', 'digiconsent' ); ?>
					</a>
					<a href="<?php echo esc_url( admin_url( 'admin.php?page=digiconsent-analytics' ) ); ?>" class="digiconsent-btn digiconsent-btn-secondary">
						<?php esc_html_e( 'View Analytics', 'digiconsent' ); ?>
					</a>
					<a href="<?php echo esc_url( admin_url( 'admin.php?page=digiconsent-logs' ) ); ?>" class="digiconsent-btn digiconsent-btn-secondary">
						<?php esc_html_e( 'Consent Logs', 'digiconsent' ); ?>
					</a>
				</div>
			</div>

			<div class="digiconsent-admin-section">
				<div class="digiconsent-section-header">
					<h2><?php esc_html_e( 'Getting Started', 'digiconsent' ); ?></h2>
				</div>
				<ol style="line-height: 2;">
					<li><?php esc_html_e( 'Configure your cookie banner design and content in Settings', 'digiconsent' ); ?></li>
					<li><?php esc_html_e( 'Add your tracking scripts in cookie category settings', 'digiconsent' ); ?></li>
					<li><?php esc_html_e( 'Monitor consent statistics in the Analytics section', 'digiconsent' ); ?></li>
				</ol>
			</div>
		</div>

		<div class="digiconsent-dashboard-col digiconsent-dashboard-second">
			<?php require_once DIGICONSENT_PLUGIN_DIR . 'admin/views/partials/promo-cards.php'; ?>
		</div>
	</div>
	</div>
</div>
