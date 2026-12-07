<?php
/**
 * The optional cookies the services of a category may set, one switch each.
 *
 * Variables from the category tab: $category, $category_data, $prefix.
 *
 * @package DigiConsent
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template included from a method: its variables are local.

$optional_cookies = DigiConsent_Cookie_Database::get_optional_cookies_by_service( $category );

if ( empty( $optional_cookies ) ) {
	return;
}

$enabled_optional = isset( $category_data['optional_cookies'] ) ? (array) $category_data['optional_cookies'] : array();

$service_labels = array(
	'ga4'      => 'Google Analytics 4',
	'gtm'      => __( 'Google Tag Manager and Google Ads', 'digiconsent' ),
	'hotjar'   => 'Hotjar',
	'facebook' => 'Meta',
	'tiktok'   => 'TikTok',
	'linkedin' => 'LinkedIn',
	'intercom' => 'Intercom',
	'zendesk'  => 'Zendesk',
);
?>
<div class="digiconsent-form-section">
	<h2><?php esc_html_e( 'More cookies to list', 'digiconsent' ); ?></h2>
	<p class="description"><?php esc_html_e( 'Some services set extra cookies depending on how you use them. Turn on the ones your site sets, so the cookie list shows them.', 'digiconsent' ); ?></p>

	<?php foreach ( $optional_cookies as $service => $cookies ) : ?>
		<div class="digiconsent-service">
			<h3><?php echo esc_html( isset( $service_labels[ $service ] ) ? $service_labels[ $service ] : ucfirst( $service ) ); ?></h3>
			<?php foreach ( $cookies as $cookie ) : ?>
				<?php
				$cookie_key = sanitize_key( $service . '_' . str_replace( '*', 'wildcard', $cookie['name'] ) );
				$cookie_id  = 'digiconsent_optional_' . $cookie_key;
				?>
				<div class="digiconsent-cookie-row">
					<label for="<?php echo esc_attr( $cookie_id ); ?>">
						<strong><?php echo esc_html( isset( $cookie['label'] ) ? $cookie['label'] : $cookie['name'] ); ?></strong>
						<?php if ( ! empty( $cookie['description'] ) ) : ?>
							<span><?php echo esc_html( $cookie['description'] ); ?></span>
						<?php endif; ?>
					</label>
					<label class="digiconsent-toggle-switch">
						<input type="checkbox" id="<?php echo esc_attr( $cookie_id ); ?>" name="<?php echo esc_attr( $prefix ); ?>[optional_cookies][]" value="<?php echo esc_attr( $cookie_key ); ?>" <?php checked( in_array( $cookie_key, $enabled_optional, true ) ); ?> />
						<span class="digiconsent-toggle-slider"></span>
					</label>
				</div>
			<?php endforeach; ?>
		</div>
	<?php endforeach; ?>
</div>
