<?php
/**
 * DigiConsent Settings View
 *
 * phpcs:disable WordPress.Security.NonceVerification.Recommended
 * phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
 *
 * GET parameters used for display/navigation only, not data modification.
 * Local template variables don't need prefixing.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$category_param = isset( $_GET['category'] ) ? sanitize_text_field( wp_unslash( $_GET['category'] ) ) : '';
?>

<div class="wrap digiconsent-admin-wrap">
	<?php require_once DIGICONSENT_PLUGIN_DIR . 'admin/views/partials/header.php'; ?>

	<div class="digiconsent-admin-content">
		<?php if ( isset( $_GET['updated'] ) && 'true' === $_GET['updated'] ) : ?>
			<div class="digiconsent-notice digiconsent-notice-success">
				<?php esc_html_e( 'Settings saved successfully!', 'digiconsent' ); ?>
			</div>
		<?php endif; ?>

		<?php settings_errors( 'digiconsent_settings' ); ?>

		<div class="digiconsent-settings-container">
		<div class="digiconsent-tabs-sidebar">
			<h3><?php esc_html_e( 'General Settings', 'digiconsent' ); ?></h3>
			<ul class="digiconsent-tabs-nav">
				<li><a href="?page=digiconsent-settings&tab=general" class="<?php echo 'general' === $active_tab ? 'active' : ''; ?>"><span class="dashicons dashicons-admin-generic"></span> <?php esc_html_e( 'General', 'digiconsent' ); ?></a></li>
				<li><a href="?page=digiconsent-settings&tab=design" class="<?php echo 'design' === $active_tab ? 'active' : ''; ?>"><span class="dashicons dashicons-admin-appearance"></span> <?php esc_html_e( 'Design', 'digiconsent' ); ?></a></li>
				<?php
				// Allow Pro plugin to add additional tabs.
				do_action( 'digiconsent_settings_tabs_after_design', $active_tab );
				?>
			</ul>

			<h3><?php esc_html_e( 'Cookie Categories', 'digiconsent' ); ?></h3>
			<ul class="digiconsent-tabs-nav">
				<li><a href="?page=digiconsent-settings&tab=necessary" class="<?php echo 'necessary' === $active_tab ? 'active' : ''; ?>"><span class="dashicons dashicons-shield"></span> <?php esc_html_e( 'Necessary', 'digiconsent' ); ?></a></li>
				<li><a href="?page=digiconsent-settings&tab=analytics" class="<?php echo 'analytics' === $active_tab ? 'active' : ''; ?>"><span class="dashicons dashicons-chart-bar"></span> <?php esc_html_e( 'Analytics', 'digiconsent' ); ?></a></li>
				<li><a href="?page=digiconsent-settings&tab=marketing" class="<?php echo 'marketing' === $active_tab ? 'active' : ''; ?>"><span class="dashicons dashicons-megaphone"></span> <?php esc_html_e( 'Marketing', 'digiconsent' ); ?></a></li>
				<li><a href="?page=digiconsent-settings&tab=functional" class="<?php echo 'functional' === $active_tab ? 'active' : ''; ?>"><span class="dashicons dashicons-admin-plugins"></span> <?php esc_html_e( 'Functional', 'digiconsent' ); ?></a></li>
			</ul>

			<h3><?php esc_html_e( 'Tools', 'digiconsent' ); ?></h3>
			<ul class="digiconsent-tabs-nav">
				<li><a href="?page=digiconsent-settings&tab=import-export" class="<?php echo 'import-export' === $active_tab ? 'active' : ''; ?>"><span class="dashicons dashicons-database-import"></span> <?php esc_html_e( 'Import/Export', 'digiconsent' ); ?></a></li>
				<?php
				// Allow Pro plugin to add additional tools tabs.
				do_action( 'digiconsent_settings_tools_tabs', $active_tab );
				?>
			</ul>
		</div>

		<div class="digiconsent-dashboard-columns">
			<div class="digiconsent-dashboard-col digiconsent-dashboard-first">
				<div class="digiconsent-tab-content-wrapper">
					<form method="post" action="<?php echo in_array( $active_tab, array( 'necessary', 'analytics', 'marketing', 'functional' ), true ) ? esc_url( admin_url( 'admin-post.php' ) ) : 'options.php'; ?>" class="digiconsent-form">
						<?php
						if ( in_array( $active_tab, array( 'necessary', 'analytics', 'marketing', 'functional' ), true ) ) {
							wp_nonce_field( 'digiconsent_save_category_settings', 'digiconsent_category_nonce' );
							?>
							<input type="hidden" name="action" value="digiconsent_save_category_settings">
							<input type="hidden" name="category" value="<?php echo esc_attr( $active_tab ); ?>">
							<input type="hidden" name="redirect_page" value="digiconsent-settings">
							<input type="hidden" name="redirect_tab" value="<?php echo esc_attr( $active_tab ); ?>">
							<?php
						} else {
							settings_fields( 'digiconsent_settings' );
						}

						$cookie_categories = array( 'necessary', 'analytics', 'marketing', 'functional' );
						if ( in_array( $active_tab, $cookie_categories, true ) ) {
							$category = $active_tab;
							$category_data = isset( $settings['cookie_categories'][ $category ] ) ? $settings['cookie_categories'][ $category ] : array();
							require DIGICONSENT_PLUGIN_DIR . 'admin/views/settings-tabs/cookie-category.php';
						} else {
							$tab_file = DIGICONSENT_PLUGIN_DIR . 'admin/views/settings-tabs/' . $active_tab . '.php';
							// Allow Pro plugin to override tab file path.
							$tab_file = apply_filters( 'digiconsent_settings_tab_file_path', $tab_file, $active_tab );
							if ( file_exists( $tab_file ) ) {
								require $tab_file;
							} else {
								require DIGICONSENT_PLUGIN_DIR . 'admin/views/settings-tabs/general.php';
							}
						}
						?>

						<?php if ( 'import-export' !== $active_tab ) : ?>
							<div class="digiconsent-form-actions">
								<?php submit_button( __( 'Save Settings', 'digiconsent' ), 'primary', 'submit', false ); ?>
							</div>
						<?php endif; ?>
					</form>
				</div>
			</div>

			<div class="digiconsent-dashboard-col digiconsent-dashboard-second">
				<?php require_once DIGICONSENT_PLUGIN_DIR . 'admin/views/partials/promo-cards.php'; ?>
			</div>
		</div>
	</div>
	</div>
</div>
