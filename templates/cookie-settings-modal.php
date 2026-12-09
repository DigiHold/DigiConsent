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

<?php
$cookie_settings_title       = isset( $settings['cookie_settings_title'] ) ? $settings['cookie_settings_title'] : __( 'Cookie Settings', 'digiconsent' );
$cookie_settings_description = isset( $settings['cookie_settings_description'] ) ? $settings['cookie_settings_description'] : __( 'We use cookies to enhance your browsing experience. You can choose which cookies you want to accept.', 'digiconsent' );
?>

<div id="digiconsent-settings-modal" class="digiconsent-banner digiconsent-settings-modal digiconsent-layout-fullscreen <?php echo esc_attr( $animation_class ); ?>" role="dialog" aria-label="<?php echo esc_attr( $cookie_settings_title ); ?>" aria-modal="true" style="display: none;">
	<div class="digiconsent-banner-overlay"></div>
	<div class="digiconsent-banner-container">
		<div class="digiconsent-banner-inner">
			<button class="digiconsent-close" aria-label="<?php esc_attr_e( 'Close', 'digiconsent' ); ?>">
				<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
					<path d="M18 6L6 18M6 6L18 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
				</svg>
			</button>

			<div class="digiconsent-banner-content">
				<span class="digiconsent-banner-heading-text"><?php echo esc_html( $cookie_settings_title ); ?></span>
				<p>
					<?php echo esc_html( $cookie_settings_description ); ?>
				</p>
				<p class="digiconsent-gpc-notice" hidden><?php esc_html_e( 'We honored the opt out preference signal of your browser (Global Privacy Control), so the categories that sell or share personal data stay off.', 'digiconsent' ); ?></p>
			</div>

			<div class="digiconsent-categories">
				<?php
				$category_order = array( 'necessary', 'analytics', 'marketing', 'functional' );
				foreach ( $category_order as $category_key ) :
					if ( ! isset( $categories[ $category_key ] ) ) {
						continue;
					}
					$category_data = $categories[ $category_key ];
					if ( empty( $category_key ) || ! isset( $category_data['name'] ) || empty( $category_data['name'] ) ) {
						continue;
					}
					$is_enabled = isset( $category_data['enabled'] ) ? $category_data['enabled'] : true;
					if ( ! $is_enabled && 'necessary' !== $category_key ) {
						continue;
					}
					$default_state = isset( $category_data['default_state'] ) ? $category_data['default_state'] : false;

					// Get cookies for this category.
					$category_cookies = DigiConsent_Cookie_Database::get_active_cookies( $category_key, $category_data );

					/**
					 * Filter cookies displayed in the settings modal.
					 *
					 * @param array  $category_cookies Cookies for this category.
					 * @param string $category_key     Category identifier.
					 * @param array  $category_data    Category settings.
					 */
					$category_cookies = apply_filters( 'digiconsent_modal_cookies', $category_cookies, $category_key, $category_data );
					$cookie_count     = count( $category_cookies );
					?>
					<div class="digiconsent-category">
						<div class="digiconsent-category-header" role="button" tabindex="0" aria-expanded="false">
							<div class="digiconsent-category-header-left">
								<span class="digiconsent-category-arrow">
									<svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
										<path d="M2 4L6 8L10 4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
									</svg>
								</span>
								<span class="digiconsent-category-header-text"><?php echo esc_html( $category_data['name'] ); ?></span>
							</div>
							<label class="digiconsent-category-toggle" onclick="event.stopPropagation();">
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
						<div class="digiconsent-category-content" hidden>
							<p class="digiconsent-category-description"><?php echo wp_kses_post( $category_data['description'] ); ?></p>

							<?php if ( ! empty( $category_cookies ) ) : ?>
								<div class="digiconsent-category-cookies">
									<table class="digiconsent-cookies-table">
										<thead>
											<tr>
												<th><?php esc_html_e( 'Cookie', 'digiconsent' ); ?></th>
												<th><?php esc_html_e( 'Provider', 'digiconsent' ); ?></th>
												<th class="digiconsent-col-purpose"><?php esc_html_e( 'Purpose', 'digiconsent' ); ?></th>
												<th><?php esc_html_e( 'Expiry', 'digiconsent' ); ?></th>
											</tr>
										</thead>
										<tbody>
											<?php foreach ( $category_cookies as $cookie ) : ?>
												<tr>
													<td data-label="<?php esc_attr_e( 'Cookie', 'digiconsent' ); ?>"><code><?php echo esc_html( $cookie['name'] ); ?></code></td>
													<td data-label="<?php esc_attr_e( 'Provider', 'digiconsent' ); ?>"><?php echo esc_html( $cookie['provider'] ); ?></td>
													<td data-label="<?php esc_attr_e( 'Purpose', 'digiconsent' ); ?>" class="digiconsent-col-purpose"><?php echo esc_html( $cookie['purpose'] ); ?></td>
													<td data-label="<?php esc_attr_e( 'Expiry', 'digiconsent' ); ?>"><?php echo esc_html( $cookie['expiry'] ); ?></td>
												</tr>
											<?php endforeach; ?>
										</tbody>
									</table>
								</div>
							<?php endif; ?>
						</div>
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
