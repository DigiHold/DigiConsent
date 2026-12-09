<?php
/**
 * One cookie category: whether visitors are offered it, its name and text, the services it sets up.
 *
 * Variables from views/settings.php: $settings, $category, $category_data.
 *
 * @package DigiConsent
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template included from a method: its variables are local.

$ui      = 'DigiConsent_Admin_UI';
$prefix  = 'cookie_categories[' . $category . ']';
$id_base = 'digiconsent_' . $category . '_';

$titles = array(
	'necessary'  => __( 'Necessary cookies', 'digiconsent' ),
	'analytics'  => __( 'Analytics cookies', 'digiconsent' ),
	'marketing'  => __( 'Marketing cookies', 'digiconsent' ),
	'functional' => __( 'Functional cookies', 'digiconsent' ),
);

$intros = array(
	'necessary'  => __( 'Cookies the site cannot work without, such as the login or the cart. They are always on and the visitor cannot turn them off.', 'digiconsent' ),
	'analytics'  => __( 'Cookies that measure visits, such as Google Analytics or Hotjar.', 'digiconsent' ),
	'marketing'  => __( 'Cookies of advertising networks, such as the Meta Pixel or TikTok Pixel.', 'digiconsent' ),
	'functional' => __( 'Cookies of extra features, such as a chat or an embedded video.', 'digiconsent' ),
);

$where = array(
	'google_maps_api_key' => __( 'In the Google Cloud console, under APIs and services, Credentials.', 'digiconsent' ),
	'recaptcha_site_key'  => __( 'In the reCAPTCHA admin console, under the settings of your site. Version 3 keys only.', 'digiconsent' ),
	'gtm_id'              => __( 'Starts with GTM. Use Tag Manager or the Google Analytics field below, not both.', 'digiconsent' ),
	'ga4_id'              => __( 'Starts with G. Leave it empty when Google Analytics runs inside Tag Manager.', 'digiconsent' ),
	'hotjar_id'           => __( 'The number in Hotjar, under Sites and organizations.', 'digiconsent' ),
	'facebook_pixel_id'   => __( 'The number of your pixel in Meta Events Manager.', 'digiconsent' ),
	'tiktok_pixel_id'     => __( 'The code of your pixel in TikTok Events Manager.', 'digiconsent' ),
	'linkedin_partner_id' => __( 'The number in LinkedIn Campaign Manager, under Insight Tag.', 'digiconsent' ),
	'intercom_app_id'     => __( 'In Intercom, under Settings, Installation.', 'digiconsent' ),
	'zendesk_key'         => __( 'The key of the Zendesk chat widget.', 'digiconsent' ),
);

$placeholders = array(
	'gtm_id'            => 'GTM-XXXXXXX',
	'ga4_id'            => 'G-XXXXXXXXXX',
	'facebook_pixel_id' => '123456789012345',
);

$is_necessary = 'necessary' === $category;

$ui::section_open( $titles[ $category ], $intros[ $category ] );

if ( $is_necessary ) {
	printf( '<input type="hidden" name="%1$s[enabled]" value="1" /><input type="hidden" name="%1$s[default_state]" value="1" />', esc_attr( $prefix ) );
} else {
	$ui::toggle(
		array(
			'name'        => $prefix . '[enabled]',
			'id'          => $id_base . 'enabled',
			'label'       => __( 'Offered to visitors', 'digiconsent' ),
			'description' => __( 'When off, this category is not shown in the cookie settings panel.', 'digiconsent' ),
			'checked'     => ! isset( $category_data['enabled'] ) || ! empty( $category_data['enabled'] ),
		)
	);

	$ui::toggle(
		array(
			'name'        => $prefix . '[default_state]',
			'id'          => $id_base . 'default_state',
			'label'       => __( 'Ticked in the settings panel', 'digiconsent' ),
			'description' => __( 'Its switch starts on when a visitor opens the cookie settings panel.', 'digiconsent' ),
			'checked'     => ! empty( $category_data['default_state'] ),
		)
	);

	$ui::toggle(
		array(
			'name'        => $prefix . '[sale_share]',
			'id'          => $id_base . 'sale_share',
			'label'       => __( 'Sells or shares personal data', 'digiconsent' ),
			'description' => __( 'As US privacy laws define it, such as ads that follow visitors from site to site. Global Privacy Control and the Do Not Sell or Share link turn this category off.', 'digiconsent' ),
			'checked'     => isset( $category_data['sale_share'] ) ? ! empty( $category_data['sale_share'] ) : 'marketing' === $category,
		)
	);
}

$ui::text(
	array(
		'name'        => $prefix . '[name]',
		'id'          => $id_base . 'name',
		'label'       => __( 'Name', 'digiconsent' ),
		'description' => __( 'What visitors read in the cookie settings panel.', 'digiconsent' ),
		'value'       => isset( $category_data['name'] ) ? $category_data['name'] : $titles[ $category ],
	)
);

echo '<div class="digiconsent-form-row"><div class="digiconsent-row-label">';
printf( '<label for="%s">%s</label>', esc_attr( $id_base . 'description' ), esc_html__( 'Description', 'digiconsent' ) );
printf( '<p class="description">%s</p>', esc_html__( 'Shown under the name in the cookie settings panel.', 'digiconsent' ) );
echo '</div><div class="digiconsent-field-wrap">';
wp_editor(
	isset( $category_data['description'] ) ? $category_data['description'] : '',
	$id_base . 'description',
	array(
		'textarea_name' => $prefix . '[description]',
		'textarea_rows' => 4,
		'media_buttons' => false,
		'teeny'         => true,
		'quicktags'     => false,
	)
);
echo '</div></div>';

$ui::section_close();

$services = DigiConsent_Admin::get_service_fields( $category );

if ( $services ) {
	$ui::section_open(
		__( 'Services set up for you', 'digiconsent' ),
		$is_necessary
			? __( 'Paste a key and DigiConsent adds the script of that service. These scripts always load.', 'digiconsent' )
			: __( 'Paste an id and DigiConsent adds the script of that service, which follows the consent rule set in General.', 'digiconsent' )
	);

	foreach ( $services as $field => $service ) {
		$ui::text(
			array(
				'name'        => $prefix . '[' . $field . ']',
				'id'          => $id_base . $field,
				'label'       => $service,
				'description' => isset( $where[ $field ] ) ? $where[ $field ] : '',
				'value'       => isset( $category_data[ $field ] ) ? $category_data[ $field ] : '',
				'placeholder' => isset( $placeholders[ $field ] ) ? $placeholders[ $field ] : '',
				'attributes'  => array(
					'autocomplete' => 'off',
					'spellcheck'   => 'false',
				),
			)
		);
	}

	$ui::section_close();
}

require DIGICONSENT_PLUGIN_DIR . 'admin/views/partials/optional-cookies.php';

/**
 * Sections another plugin adds under a cookie category, such as the scripts of DigiConsent Pro.
 *
 * @param string $category      Category key.
 * @param array  $category_data Stored category.
 */
do_action( 'digiconsent_after_category_settings', $category, $category_data );

if ( ! defined( 'DIGICONSENT_PRO_VERSION' ) ) {
	$ui::section_open( __( 'Your own scripts', 'digiconsent' ) );
	echo '<p class="digiconsent-pro-line">';
	printf(
		/* translators: %s: link to DigiConsent Pro */
		esc_html__( '%s lets you paste any script in the head, the body or the footer of this category, loaded only after consent.', 'digiconsent' ),
		'<a href="https://digihold.me/pricing/" target="_blank" rel="noopener noreferrer">DigiConsent Pro</a>'
	);
	echo '</p>';
	$ui::section_close();
}
