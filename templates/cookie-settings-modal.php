<?php
/**
 * Cookie Settings Modal Template
 *
 * Variables are extracted from $args in load_template() call.
 *
 * phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$animation_type = isset( $settings['animation_type'] ) ? $settings['animation_type'] : 'slide';
$categories     = isset( $settings['cookie_categories'] ) ? $settings['cookie_categories'] : array();

$animation_class = 'none' !== $animation_type ? 'digiconsent-animation-' . $animation_type : '';
?>

<div id="digiconsent-settings-modal" class="digiconsent-banner digiconsent-settings-modal digiconsent-layout-fullscreen <?php echo esc_attr( $animation_class ); ?>" role="dialog" aria-label="<?php esc_attr_e( 'Cookie Settings', 'digiconsent' ); ?>" aria-modal="true" style="display: none;">
	<div class="digiconsent-banner-overlay"></div>
	<div class="digiconsent-banner-container">
		<div class="digiconsent-banner-inner">
			<button class="digiconsent-close" aria-label="<?php esc_attr_e( 'Close', 'digiconsent' ); ?>">
				<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
					<path d="M18 6L6 18M6 6L18 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
				</svg>
			</button>

			<div class="digiconsent-banner-content">
				<span class="digiconsent-banner-heading-text"><?php esc_html_e( 'Cookie Settings', 'digiconsent' ); ?></span>
				<p>
					<?php esc_html_e( 'We use cookies to enhance your browsing experience. You can choose which cookies you want to accept.', 'digiconsent' ); ?>
				</p>
			</div>

			<div class="digiconsent-categories">
				<?php foreach ( $categories as $category_key => $category_data ) : ?>
					<?php
					if ( empty( $category_key ) || ! isset( $category_data['name'] ) || empty( $category_data['name'] ) ) {
						continue;
					}
					$is_enabled = isset( $category_data['enabled'] ) ? $category_data['enabled'] : true;
					if ( ! $is_enabled && 'necessary' !== $category_key ) {
						continue;
					}
					$default_state = isset( $category_data['default_state'] ) ? $category_data['default_state'] : false;
					?>
					<div class="digiconsent-category">
						<div class="digiconsent-category-header">
							<span class="digiconsent-category-header-text"><?php echo esc_html( $category_data['name'] ); ?></span>
							<label class="digiconsent-category-toggle">
								<input
									type="checkbox"
									name="digiconsent_category_<?php echo esc_attr( $category_key ); ?>"
									data-category="<?php echo esc_attr( $category_key ); ?>"
									<?php checked( 'necessary' === $category_key || $default_state ); ?>
									<?php disabled( 'necessary' === $category_key ); ?>
								/>
								<span class="digiconsent-slider"></span>
							</label>
						</div>
						<p class="digiconsent-category-description"><?php echo esc_html( $category_data['description'] ); ?></p>
					</div>
				<?php endforeach; ?>
			</div>

			<div class="digiconsent-banner-actions">
				<button class="digiconsent-btn digiconsent-btn-secondary"><?php esc_html_e( 'Save Preferences', 'digiconsent' ); ?></button>
				<button class="digiconsent-btn digiconsent-btn-accept"><?php esc_html_e( 'Accept All', 'digiconsent' ); ?></button>
			</div>
		</div>
	</div>
</div>
