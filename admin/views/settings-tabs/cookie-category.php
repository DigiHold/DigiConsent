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
$head_scripts = isset( $category_data['head_scripts'] ) ? $category_data['head_scripts'] : '';
$body_scripts = isset( $category_data['body_scripts'] ) ? $category_data['body_scripts'] : '';
$footer_scripts = isset( $category_data['footer_scripts'] ) ? $category_data['footer_scripts'] : '';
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

<div class="digiconsent-form-section">
	<h2><?php esc_html_e( 'Script Management', 'digiconsent' ); ?></h2>
	<p class="description"><?php esc_html_e( 'Add your tracking scripts, analytics codes, or any other code that should only run when users consent to this cookie category.', 'digiconsent' ); ?></p>

	<div class="digiconsent-script-tabs">
		<div class="digiconsent-script-tabs-nav">
			<button type="button" class="digiconsent-script-tab-btn active" data-tab="head">
				<span class="dashicons dashicons-code-standards"></span>
				<?php esc_html_e( 'Head Scripts', 'digiconsent' ); ?>
			</button>
			<button type="button" class="digiconsent-script-tab-btn" data-tab="body">
				<span class="dashicons dashicons-editor-code"></span>
				<?php esc_html_e( 'Body Scripts', 'digiconsent' ); ?>
			</button>
			<button type="button" class="digiconsent-script-tab-btn" data-tab="footer">
				<span class="dashicons dashicons-media-code"></span>
				<?php esc_html_e( 'Footer Scripts', 'digiconsent' ); ?>
			</button>
		</div>

		<div class="digiconsent-script-tabs-content">
			<div class="digiconsent-script-tab-pane active" data-pane="head">
				<label for="head_scripts"><?php esc_html_e( 'Head Scripts', 'digiconsent' ); ?></label>
				<textarea id="head_scripts" name="cookie_categories[<?php echo esc_attr( $category ); ?>][head_scripts]" rows="15" class="large-text code digiconsent-code-editor" spellcheck="false"><?php echo esc_textarea( $head_scripts ); ?></textarea>
			</div>

			<div class="digiconsent-script-tab-pane" data-pane="body">
				<label for="body_scripts"><?php esc_html_e( 'Body Scripts', 'digiconsent' ); ?></label>
				<textarea id="body_scripts" name="cookie_categories[<?php echo esc_attr( $category ); ?>][body_scripts]" rows="15" class="large-text code digiconsent-code-editor" spellcheck="false"><?php echo esc_textarea( $body_scripts ); ?></textarea>
			</div>

			<div class="digiconsent-script-tab-pane" data-pane="footer">
				<label for="footer_scripts"><?php esc_html_e( 'Footer Scripts', 'digiconsent' ); ?></label>
				<textarea id="footer_scripts" name="cookie_categories[<?php echo esc_attr( $category ); ?>][footer_scripts]" rows="15" class="large-text code digiconsent-code-editor" spellcheck="false"><?php echo esc_textarea( $footer_scripts ); ?></textarea>
			</div>
		</div>

		<div class="digiconsent-script-help">
			<div class="digiconsent-help-box">
				<h4><?php esc_html_e( 'Important Notes:', 'digiconsent' ); ?></h4>
				<ul>
					<li><?php esc_html_e( '• Include full <script> tags in your code', 'digiconsent' ); ?></li>
					<?php if ( 'necessary' !== $category ) : ?>
						<li><?php esc_html_e( '• Scripts will only execute after user consent', 'digiconsent' ); ?></li>
					<?php else : ?>
						<li><?php esc_html_e( '• These scripts will always load (user cannot disable)', 'digiconsent' ); ?></li>
					<?php endif; ?>
					<li><?php esc_html_e( '• Test your scripts thoroughly after adding them', 'digiconsent' ); ?></li>
					<li><?php esc_html_e( '• Clear your cache after making changes', 'digiconsent' ); ?></li>
				</ul>
			</div>

			<div class="digiconsent-help-box">
				<h4><?php esc_html_e( 'Example Script:', 'digiconsent' ); ?></h4>
				<?php if ( 'necessary' === $category ) : ?>
					<pre><code>&lt;script&gt;
// Session management example
// Add your essential scripts here
&lt;/script&gt;</code></pre>
				<?php elseif ( 'analytics' === $category ) : ?>
					<pre><code>&lt;script&gt;
// Google Tag Manager Example
(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-XXXXXXX');
&lt;/script&gt;</code></pre>
				<?php elseif ( 'marketing' === $category ) : ?>
					<pre><code>&lt;script&gt;
// Meta Pixel (Facebook Pixel) Example
!function(f,b,e,v,n,t,s)
{if(f.fbq)return;n=f.fbq=function(){n.callMethod?
n.callMethod.apply(n,arguments):n.queue.push(arguments)};
if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
n.queue=[];t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];
s.parentNode.insertBefore(t,s)}(window, document,'script',
'https://connect.facebook.net/en_US/fbevents.js');
fbq('init', 'YOUR_PIXEL_ID');
fbq('track', 'PageView');
&lt;/script&gt;</code></pre>
				<?php elseif ( 'functional' === $category ) : ?>
					<pre><code>&lt;script&gt;
// Intercom (Live Chat) Example
(function(){var w=window;var ic=w.Intercom;if(typeof ic==="function"){
ic('reattach_activator');ic('update',w.intercomSettings);}else{
var d=document;var i=function(){i.c(arguments);};i.q=[];i.c=function(args){
i.q.push(args);};w.Intercom=i;var l=function(){var s=d.createElement('script');
s.type='text/javascript';s.async=true;
s.src='https://widget.intercom.io/widget/YOUR_APP_ID';
var x=d.getElementsByTagName('script')[0];x.parentNode.insertBefore(s,x);};
if(document.readyState==='complete'){l();}else if(w.attachEvent){
w.attachEvent('onload',l);}else{w.addEventListener('load',l,false);}}})();
&lt;/script&gt;</code></pre>
				<?php endif; ?>
			</div>
		</div>
	</div>
</div>
