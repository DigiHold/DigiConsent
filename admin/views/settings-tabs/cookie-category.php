<?php
/**
 * Cookie Category Settings Tab
 *
 * phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
 *
 * Local template variables don't need prefixing.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$category_labels = array(
	'necessary'  => __( 'Necessary Cookies', 'digiconsent' ),
	'analytics'  => __( 'Analytics Cookies', 'digiconsent' ),
	'marketing'  => __( 'Marketing Cookies', 'digiconsent' ),
	'functional' => __( 'Functional Cookies', 'digiconsent' ),
);

$category_tips = array(
	'necessary'  => __( 'Ideal for essential scripts that must load early, security and authentication scripts or session management scripts.', 'digiconsent' ),
	'analytics'  => __( 'Ideal for Google Tag Manager, Google Analytics (gtag.js, GA4) or Matomo tracking code.', 'digiconsent' ),
	'marketing'  => __( 'Ideal for Meta Pixel (Facebook Pixel), TikTok Pixel or Google Ads conversion tracking.', 'digiconsent' ),
	'functional' => __( 'Ideal for Embedded video players or social media widgets.', 'digiconsent' ),
);

$category_descriptions = array(
	'necessary'  => __( 'These cookies are essential for the website to function properly. They cannot be disabled.', 'digiconsent' ),
	'analytics'  => __( 'These cookies help us understand how visitors interact with our website by collecting and reporting information anonymously.', 'digiconsent' ),
	'marketing'  => __( 'These cookies are used to track visitors across websites to display relevant advertisements.', 'digiconsent' ),
	'functional' => __( 'These cookies enable enhanced functionality and personalization, such as videos and live chat.', 'digiconsent' ),
);

$enabled = isset( $category_data['enabled'] ) ? $category_data['enabled'] : true;
$default_state = isset( $category_data['default_state'] ) ? $category_data['default_state'] : false;
$name = isset( $category_data['name'] ) ? $category_data['name'] : $category_labels[ $category ];
$description = isset( $category_data['description'] ) ? $category_data['description'] : $category_descriptions[ $category ];
?>

<div class="digiconsent-form-section">
	<h2><?php echo esc_html( $category_labels[ $category ] ); ?></h2>
	<p><?php echo esc_html( $category_tips[ $category ] ); ?></p>

	<div class="digiconsent-form-wrapper">
		<?php if ( 'necessary' !== $category ) : ?>
			<div class="digiconsent-form-row digiconsent-toggle-wrapper">
				<div class="digiconsent-toggle-caption digicontent-no-flex">
					<label for="cookie_categories[<?php echo esc_attr( $category ); ?>][enabled]"><?php esc_html_e( 'Enable this cookie category', 'digiconsent' ); ?></label>
				</div>
				<div class="digiconsent-field-wrap">
					<label class="digiconsent-toggle-switch">
						<input type="checkbox" id="cookie_categories[<?php echo esc_attr( $category ); ?>][enabled]" name="cookie_categories[<?php echo esc_attr( $category ); ?>][enabled]" value="1" <?php checked( $enabled, true ); ?>>
						<span class="digiconsent-toggle-slider"></span>
					</label>
					<p class="description"><?php esc_html_e( 'When disabled, this category will not appear in the cookie banner.', 'digiconsent' ); ?></p>
				</div>
			</div>

			<div class="digiconsent-form-row digiconsent-toggle-wrapper">
				<div class="digiconsent-toggle-caption digicontent-no-flex">
					<label for="cookie_categories[<?php echo esc_attr( $category ); ?>][default_state]"><?php esc_html_e( 'Enable by default', 'digiconsent' ); ?></label>
				</div>
				<div class="digiconsent-field-wrap">
					<label class="digiconsent-toggle-switch">
						<input type="checkbox" id="cookie_categories[<?php echo esc_attr( $category ); ?>][default_state]" name="cookie_categories[<?php echo esc_attr( $category ); ?>][default_state]" value="1" <?php checked( $default_state, true ); ?>>
						<span class="digiconsent-toggle-slider"></span>
					</label>
					<p class="description"><?php esc_html_e( 'When enabled, this category will be pre-selected when the banner appears.', 'digiconsent' ); ?></p>
				</div>
			</div>
		<?php else : ?>
			<input type="hidden" name="cookie_categories[<?php echo esc_attr( $category ); ?>][enabled]" value="1">
			<input type="hidden" name="cookie_categories[<?php echo esc_attr( $category ); ?>][default_state]" value="1">
		<?php endif; ?>

		<div class="digiconsent-form-row">
			<label for="category_name"><?php esc_html_e( 'Category Name', 'digiconsent' ); ?></label>
			<div class="digiconsent-field-wrap">
				<input type="text" id="category_name" name="cookie_categories[<?php echo esc_attr( $category ); ?>][name]" value="<?php echo esc_attr( $name ); ?>" class="regular-text">
				<p class="description"><?php esc_html_e( 'The name displayed to users in the cookie banner.', 'digiconsent' ); ?></p>
			</div>
		</div>

		<div class="digiconsent-form-row">
			<label for="category_description"><?php esc_html_e( 'Category Description', 'digiconsent' ); ?></label>
			<div class="digiconsent-field-wrap">
				<?php
				wp_editor(
					$description,
					'category_description',
					array(
						'textarea_name' => 'cookie_categories[' . $category . '][description]',
						'textarea_rows' => 5,
						'media_buttons' => false,
						'teeny'         => true,
						'quicktags'     => false,
					)
				);
				?>
				<p class="description"><?php esc_html_e( 'Explain what this category of cookies does. This will be shown to users in the cookie settings modal.', 'digiconsent' ); ?></p>
			</div>
		</div>
	</div>
</div>

<?php if ( 'necessary' === $category ) : ?>
	<?php
	$google_maps_api_key = isset( $category_data['google_maps_api_key'] ) ? $category_data['google_maps_api_key'] : '';
	$recaptcha_site_key = isset( $category_data['recaptcha_site_key'] ) ? $category_data['recaptcha_site_key'] : '';
	?>
	<div class="digiconsent-form-section">
		<h2><?php esc_html_e( 'Quick Add Necessary Services', 'digiconsent' ); ?></h2>
		<p class="description"><?php esc_html_e( 'Add your API keys below for essential services. These scripts will always load as they are required for core functionality.', 'digiconsent' ); ?></p>

		<div class="digiconsent-form-wrapper">
			<div class="digiconsent-form-row">
				<label for="google_maps_api_key"><?php esc_html_e( 'Google Maps API Key', 'digiconsent' ); ?></label>
				<div class="digiconsent-field-wrap">
					<input type="text" id="google_maps_api_key" name="cookie_categories[<?php echo esc_attr( $category ); ?>][google_maps_api_key]" value="<?php echo esc_attr( $google_maps_api_key ); ?>" class="regular-text" placeholder="AIzaSyABCDEFGHIJKLMNOPQRSTUVWXYZ">
					<p class="description"><?php esc_html_e( 'Enter your Google Maps API Key (required for location/map features)', 'digiconsent' ); ?></p>
				</div>
			</div>

			<div class="digiconsent-form-row">
				<label for="recaptcha_site_key"><?php esc_html_e( 'Google reCAPTCHA Site Key', 'digiconsent' ); ?></label>
				<div class="digiconsent-field-wrap">
					<input type="text" id="recaptcha_site_key" name="cookie_categories[<?php echo esc_attr( $category ); ?>][recaptcha_site_key]" value="<?php echo esc_attr( $recaptcha_site_key ); ?>" class="regular-text" placeholder="6LeIxAcTAAAAAJcZVRqyHh71UMIEGNQ_MXjiZKhI">
					<p class="description"><?php esc_html_e( 'Enter your reCAPTCHA v3 Site Key (required for spam/bot protection)', 'digiconsent' ); ?></p>
				</div>
			</div>
		</div>
	</div>
<?php elseif ( 'analytics' === $category ) : ?>
	<?php
	$gtm_id = isset( $category_data['gtm_id'] ) ? $category_data['gtm_id'] : '';
	$ga4_id = isset( $category_data['ga4_id'] ) ? $category_data['ga4_id'] : '';
	$hotjar_id = isset( $category_data['hotjar_id'] ) ? $category_data['hotjar_id'] : '';
	?>
	<div class="digiconsent-form-section">
		<h2><?php esc_html_e( 'Quick Add Analytics', 'digiconsent' ); ?></h2>
		<p class="description"><?php esc_html_e( 'Add your tracking IDs below and scripts will be automatically generated. Leave blank to manually add scripts in Script Management section.', 'digiconsent' ); ?></p>

		<div class="digiconsent-form-wrapper">
			<div class="digiconsent-form-row">
				<label for="gtm_id"><?php esc_html_e( 'Google Tag Manager (GTM)', 'digiconsent' ); ?></label>
				<div class="digiconsent-field-wrap">
					<input type="text" id="gtm_id" name="cookie_categories[<?php echo esc_attr( $category ); ?>][gtm_id]" value="<?php echo esc_attr( $gtm_id ); ?>" class="regular-text" placeholder="GTM-XXXXXXX">
					<p class="description"><?php esc_html_e( 'Enter your GTM Container ID (starts with GTM-). Note: Do not use both GTM and GA4 fields - if using GTM, manage GA4 inside GTM instead.', 'digiconsent' ); ?></p>
				</div>
			</div>

			<div class="digiconsent-form-row">
				<label for="ga4_id"><?php esc_html_e( 'Google Analytics 4 (GA4)', 'digiconsent' ); ?></label>
				<div class="digiconsent-field-wrap">
					<input type="text" id="ga4_id" name="cookie_categories[<?php echo esc_attr( $category ); ?>][ga4_id]" value="<?php echo esc_attr( $ga4_id ); ?>" class="regular-text" placeholder="G-XXXXXXXXXX">
					<p class="description"><?php esc_html_e( 'Enter your GA4 Measurement ID (starts with G-). Leave blank if using GTM above.', 'digiconsent' ); ?></p>
				</div>
			</div>

			<div class="digiconsent-form-row">
				<label for="hotjar_id"><?php esc_html_e( 'Hotjar Site ID', 'digiconsent' ); ?></label>
				<div class="digiconsent-field-wrap">
					<input type="text" id="hotjar_id" name="cookie_categories[<?php echo esc_attr( $category ); ?>][hotjar_id]" value="<?php echo esc_attr( $hotjar_id ); ?>" class="regular-text" placeholder="1234567">
					<p class="description"><?php esc_html_e( 'Enter your Hotjar Site ID (number)', 'digiconsent' ); ?></p>
				</div>
			</div>
		</div>
	</div>
<?php elseif ( 'marketing' === $category ) : ?>
	<?php
	$facebook_pixel_id = isset( $category_data['facebook_pixel_id'] ) ? $category_data['facebook_pixel_id'] : '';
	$tiktok_pixel_id = isset( $category_data['tiktok_pixel_id'] ) ? $category_data['tiktok_pixel_id'] : '';
	$linkedin_partner_id = isset( $category_data['linkedin_partner_id'] ) ? $category_data['linkedin_partner_id'] : '';
	?>
	<div class="digiconsent-form-section">
		<h2><?php esc_html_e( 'Quick Add Marketing', 'digiconsent' ); ?></h2>
		<p class="description"><?php esc_html_e( 'Add your pixel/tag IDs below and scripts will be automatically generated. Leave blank to manually add scripts in Script Management section.', 'digiconsent' ); ?></p>

		<div class="digiconsent-form-wrapper">
			<div class="digiconsent-form-row">
				<label for="facebook_pixel_id"><?php esc_html_e( 'Facebook Pixel', 'digiconsent' ); ?></label>
				<div class="digiconsent-field-wrap">
					<input type="text" id="facebook_pixel_id" name="cookie_categories[<?php echo esc_attr( $category ); ?>][facebook_pixel_id]" value="<?php echo esc_attr( $facebook_pixel_id ); ?>" class="regular-text" placeholder="123456789012345">
					<p class="description"><?php esc_html_e( 'Enter your Facebook Pixel ID (15-16 digits)', 'digiconsent' ); ?></p>
				</div>
			</div>

			<div class="digiconsent-form-row">
				<label for="tiktok_pixel_id"><?php esc_html_e( 'TikTok Pixel', 'digiconsent' ); ?></label>
				<div class="digiconsent-field-wrap">
					<input type="text" id="tiktok_pixel_id" name="cookie_categories[<?php echo esc_attr( $category ); ?>][tiktok_pixel_id]" value="<?php echo esc_attr( $tiktok_pixel_id ); ?>" class="regular-text" placeholder="ABCDEFGHIJKLMNOP">
					<p class="description"><?php esc_html_e( 'Enter your TikTok Pixel ID', 'digiconsent' ); ?></p>
				</div>
			</div>

			<div class="digiconsent-form-row">
				<label for="linkedin_partner_id"><?php esc_html_e( 'LinkedIn Insight Tag', 'digiconsent' ); ?></label>
				<div class="digiconsent-field-wrap">
					<input type="text" id="linkedin_partner_id" name="cookie_categories[<?php echo esc_attr( $category ); ?>][linkedin_partner_id]" value="<?php echo esc_attr( $linkedin_partner_id ); ?>" class="regular-text" placeholder="123456">
					<p class="description"><?php esc_html_e( 'Enter your LinkedIn Partner ID (number)', 'digiconsent' ); ?></p>
				</div>
			</div>
		</div>
	</div>
<?php elseif ( 'functional' === $category ) : ?>
	<?php
	$intercom_app_id = isset( $category_data['intercom_app_id'] ) ? $category_data['intercom_app_id'] : '';
	$zendesk_key     = isset( $category_data['zendesk_key'] ) ? $category_data['zendesk_key'] : '';
	?>
	<div class="digiconsent-form-section">
		<h2><?php esc_html_e( 'Quick Add Functional', 'digiconsent' ); ?></h2>
		<p class="description"><?php esc_html_e( 'Add your API keys below and scripts will be automatically generated. Leave blank to manually add scripts in Script Management section.', 'digiconsent' ); ?></p>

		<div class="digiconsent-form-wrapper">
			<div class="digiconsent-form-row">
				<label for="intercom_app_id"><?php esc_html_e( 'Intercom App ID', 'digiconsent' ); ?></label>
				<div class="digiconsent-field-wrap">
					<input type="text" id="intercom_app_id" name="cookie_categories[<?php echo esc_attr( $category ); ?>][intercom_app_id]" value="<?php echo esc_attr( $intercom_app_id ); ?>" class="regular-text" placeholder="abcd1234">
					<p class="description"><?php esc_html_e( 'Enter your Intercom App ID', 'digiconsent' ); ?></p>
				</div>
			</div>

			<div class="digiconsent-form-row">
				<label for="zendesk_key"><?php esc_html_e( 'Zendesk Chat Key', 'digiconsent' ); ?></label>
				<div class="digiconsent-field-wrap">
					<input type="text" id="zendesk_key" name="cookie_categories[<?php echo esc_attr( $category ); ?>][zendesk_key]" value="<?php echo esc_attr( $zendesk_key ); ?>" class="regular-text" placeholder="xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx">
					<p class="description"><?php esc_html_e( 'Enter your Zendesk Chat Key (UUID format)', 'digiconsent' ); ?></p>
				</div>
			</div>
		</div>
	</div>
<?php endif; ?>

<?php
// Include optional cookies section for this category.
include DIGICONSENT_PLUGIN_DIR . 'admin/views/partials/optional-cookies.php';
?>

<?php
/**
 * Allow Pro plugin to add custom script management section.
 *
 * @param string $category Current cookie category being edited.
 * @param array  $category_data Category data including any saved scripts.
 */
do_action( 'digiconsent_after_category_settings', $category, $category_data );

// Show Pro CTA if custom scripts action was not handled by Pro plugin.
if ( ! has_action( 'digiconsent_after_category_settings' ) ) :
?>
<div class="digiconsent-form-section digiconsent-pro-cta">
	<h2><?php esc_html_e( 'Custom Script Management', 'digiconsent' ); ?></h2>
	<div class="digiconsent-pro-cta-content">
		<div class="digiconsent-pro-cta-icon">
			<span class="dashicons dashicons-lock"></span>
		</div>
		<div class="digiconsent-pro-cta-text">
			<h3><?php esc_html_e( 'Unlock Custom Scripts with DigiConsent Pro', 'digiconsent' ); ?></h3>
			<p><?php esc_html_e( 'Add custom scripts to head, body, or footer sections for each cookie category. Perfect for custom tracking codes, third-party integrations, and advanced implementations.', 'digiconsent' ); ?></p>
			<ul class="digiconsent-pro-features">
				<li><span class="dashicons dashicons-yes"></span> <?php esc_html_e( 'Head, Body & Footer script injection', 'digiconsent' ); ?></li>
				<li><span class="dashicons dashicons-yes"></span> <?php esc_html_e( 'Code editor with syntax highlighting', 'digiconsent' ); ?></li>
				<li><span class="dashicons dashicons-yes"></span> <?php esc_html_e( 'Consent-based script blocking', 'digiconsent' ); ?></li>
				<li><span class="dashicons dashicons-yes"></span> <?php esc_html_e( 'Per-category script management', 'digiconsent' ); ?></li>
			</ul>
			<a href="https://digihold.click/digiconsent-pro" target="_blank" rel="noopener noreferrer" class="button button-primary button-hero">
				<?php esc_html_e( 'Upgrade to Pro', 'digiconsent' ); ?>
				<span class="dashicons dashicons-external"></span>
			</a>
		</div>
	</div>
</div>
<?php endif; ?>
