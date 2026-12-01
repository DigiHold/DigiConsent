<?php
/**
 * Optional Cookies Partial
 *
 * Displays checkboxes for optional cookies that users can enable per service.
 * These are additional cookies that may be set depending on configuration.
 *
 * phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
 *
 * Local template variables don't need prefixing.
 *
 * @package DigiConsent
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Variables $category, $category_data are passed from the parent.
$optional_cookies = DigiConsent_Cookie_Database::get_optional_cookies_by_service( $category );

// Don't show section if no optional cookies exist for this category.
if ( empty( $optional_cookies ) ) {
	return;
}

$enabled_optional = isset( $category_data['optional_cookies'] ) ? (array) $category_data['optional_cookies'] : array();

// Service labels for display.
$service_labels = array(
	'ga4'      => __( 'Google Analytics 4', 'digiconsent' ),
	'gtm'      => __( 'Google Tag Manager / Google Ads', 'digiconsent' ),
	'hotjar'   => __( 'Hotjar', 'digiconsent' ),
	'facebook' => __( 'Facebook / Meta', 'digiconsent' ),
	'tiktok'   => __( 'TikTok', 'digiconsent' ),
	'linkedin' => __( 'LinkedIn', 'digiconsent' ),
	'intercom' => __( 'Intercom', 'digiconsent' ),
	'zendesk'  => __( 'Zendesk', 'digiconsent' ),
);
?>
<div class="digiconsent-form-section digiconsent-optional-cookies-section">
	<h2><?php esc_html_e( 'Additional Cookies', 'digiconsent' ); ?></h2>
	<p class="description"><?php esc_html_e( 'Enable additional cookies for services you use. These are optional cookies that may be set depending on your configuration.', 'digiconsent' ); ?></p>

	<div class="digiconsent-optional-cookies-wrapper">
	<?php foreach ( $optional_cookies as $service => $cookies ) : ?>
			<?php
			$service_label = isset( $service_labels[ $service ] ) ? $service_labels[ $service ] : ucfirst( $service );
			?>
			<div class="digiconsent-optional-cookies-group" data-service="<?php echo esc_attr( $service ); ?>">
				<h4 class="digiconsent-optional-cookies-service"><?php echo esc_html( $service_label ); ?></h4>
				<div class="digiconsent-optional-cookies-list">
					<?php foreach ( $cookies as $cookie ) : ?>
						<?php
						// Create a safe key: replace * with 'wildcard' and sanitize.
						$safe_name  = str_replace( '*', 'wildcard', $cookie['name'] );
						$cookie_key = sanitize_key( $service . '_' . $safe_name );
						$is_checked = in_array( $cookie_key, $enabled_optional, true );
						$label      = isset( $cookie['label'] ) ? $cookie['label'] : $cookie['name'];
						$desc       = isset( $cookie['description'] ) ? $cookie['description'] : '';
						?>
						<div class="digiconsent-optional-cookie-item">
							<span class="digiconsent-optional-cookie-content">
								<span class="digiconsent-optional-cookie-label"><?php echo esc_html( $label ); ?></span>
								<?php if ( $desc ) : ?>
									<span class="digiconsent-optional-cookie-desc"><?php echo esc_html( $desc ); ?></span>
								<?php endif; ?>
							</span>
							<label class="digiconsent-toggle-switch">
								<input
									type="checkbox"
									name="cookie_categories[<?php echo esc_attr( $category ); ?>][optional_cookies][]"
									value="<?php echo esc_attr( $cookie_key ); ?>"
									<?php checked( $is_checked ); ?>
								/>
								<span class="digiconsent-toggle-slider"></span>
							</label>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
	<?php endforeach; ?>
	</div>
</div>
