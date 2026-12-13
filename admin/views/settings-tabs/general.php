<?php
/**
 * General tab: what the banner says, what happens to cookies before an answer, the buttons.
 *
 * @package DigiConsent
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template included from a method: its variables are local.

$ui = 'DigiConsent_Admin_UI';

require DIGICONSENT_PLUGIN_DIR . 'admin/views/partials/banner-preview.php';

$ui::section_open( __( 'Banner', 'digiconsent' ), __( 'What visitors read the first time they open your site, and what happens to cookies before they answer.', 'digiconsent' ) );

$ui::choice(
	array(
		'key'        => 'layout',
		'label'      => __( 'Layout', 'digiconsent' ),
		'value'      => $settings['layout'],
		'options'    => array(
			'bottom'     => __( 'Bottom', 'digiconsent' ),
			'top'        => __( 'Top', 'digiconsent' ),
			'side'       => __( 'Corner', 'digiconsent' ),
			'fullscreen' => __( 'Full screen', 'digiconsent' ),
		),
		'attributes' => array( 'data-preview-layout' => '1' ),
	)
);

$ui::choice(
	array(
		'key'        => 'position',
		'label'      => __( 'Corner', 'digiconsent' ),
		'value'      => $settings['position'],
		'options'    => array(
			'left'  => __( 'Left', 'digiconsent' ),
			'right' => __( 'Right', 'digiconsent' ),
		),
		'attributes' => array( 'data-preview-position' => '1' ),
		'show'       => array(
			'when'    => 'layout',
			'value'   => 'side',
			'visible' => 'side' === $settings['layout'],
		),
	)
);

$ui::select(
	array(
		'key'         => 'consent_behavior',
		'label'       => __( 'Before the visitor answers', 'digiconsent' ),
		'description' => __( 'Opt in keeps every optional cookie off until the visitor says yes.', 'digiconsent' ),
		'value'       => $settings['consent_behavior'],
		'options'     => array(
			'notice-only' => __( 'Notice only, cookies load right away', 'digiconsent' ),
			'opt-in'      => __( 'Opt in, cookies wait for a yes', 'digiconsent' ),
			'opt-out'     => __( 'Opt out, cookies load until a no', 'digiconsent' ),
		),
	)
);

if ( ! defined( 'DIGICONSENT_PRO_VERSION' ) ) :
	?>
	<div class="digiconsent-form-row digiconsent-locked">
		<div class="digiconsent-row-label">
			<span class="digiconsent-row-title"><?php esc_html_e( 'Banner by country', 'digiconsent' ); ?> <span class="digiconsent-pro-tag">Pro</span></span>
			<p class="description"><?php esc_html_e( 'Show a different banner to visitors from each country or US state.', 'digiconsent' ); ?></p>
		</div>
		<div class="digiconsent-field-wrap">
			<label class="digiconsent-toggle-switch"><input type="checkbox" disabled aria-label="<?php esc_attr_e( 'Banner by country', 'digiconsent' ); ?>"><span class="digiconsent-toggle-slider"></span></label>
			<p class="description"><a href="https://digihold.me/pricing/?utm_source=digiconsent&amp;utm_medium=locked-setting" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Available in DigiBundle', 'digiconsent' ); ?></a></p>
		</div>
	</div>
	<?php
endif;

$ui::text(
	array(
		'key'        => 'pre_heading_text',
		'label'      => __( 'Line above the heading', 'digiconsent' ),
		'value'      => $settings['pre_heading_text'],
		'attributes' => array( 'data-feeds' => 'pre_heading' ),
	)
);

$ui::text(
	array(
		'key'        => 'heading_text',
		'label'      => __( 'Heading', 'digiconsent' ),
		'value'      => $settings['heading_text'],
		'attributes' => array( 'data-feeds' => 'heading' ),
	)
);

$ui::textarea(
	array(
		'key'         => 'description_text',
		'label'       => __( 'Message', 'digiconsent' ),
		'description' => __( 'Two short sentences read better than a legal paragraph.', 'digiconsent' ),
		'value'       => $settings['description_text'],
		'attributes'  => array( 'data-feeds' => 'message' ),
	)
);

$ui::page_select(
	array(
		'key'         => 'privacy_policy_page',
		'label'       => __( 'Privacy policy page', 'digiconsent' ),
		'description' => __( 'The banner links to it after the message.', 'digiconsent' ),
		'value'       => $settings['privacy_policy_page'],
		'none'        => __( 'No link', 'digiconsent' ),
		'attributes'  => array( 'data-preview-privacy' => '1' ),
	)
);

$ui::text(
	array(
		'key'        => 'privacy_policy_text',
		'label'      => __( 'Text of that link', 'digiconsent' ),
		'value'      => $settings['privacy_policy_text'],
		'attributes' => array( 'data-feeds' => 'privacy' ),
		'show'       => array(
			'when'    => 'privacy_policy_page',
			'not'     => '0',
			'visible' => ! empty( $settings['privacy_policy_page'] ),
		),
	)
);

$ui::number(
	array(
		'key'         => 'consent_expiry',
		'label'       => __( 'Ask again after', 'digiconsent' ),
		'description' => __( 'How long an answer stays valid before the banner comes back.', 'digiconsent' ),
		'value'       => $settings['consent_expiry'],
		'min'         => 1,
		'max'         => 3650,
		'unit'        => __( 'days', 'digiconsent' ),
	)
);

$ui::section_close();

$ui::section_open( __( 'Buttons', 'digiconsent' ), __( 'The choices a visitor gets on the banner, in the order they appear, each with its own text.', 'digiconsent' ) );

$buttons = array(
	'reject'   => array( __( 'Reject', 'digiconsent' ), __( 'Keeps only the necessary cookies.', 'digiconsent' ) ),
	'settings' => array( __( 'Choose', 'digiconsent' ), __( 'Opens the panel where a visitor picks categories one by one.', 'digiconsent' ) ),
	'accept'   => array( __( 'Accept', 'digiconsent' ), __( 'Turns every cookie category on.', 'digiconsent' ) ),
);

foreach ( $buttons as $button => $texts ) {
	$ui::toggle_text(
		array(
			'key'             => 'show_' . $button . '_button',
			'label'           => $texts[0],
			'description'     => $texts[1],
			/* translators: %s: name of a banner button, such as Reject */
			'aria_label'      => sprintf( __( 'Show the %s button', 'digiconsent' ), $texts[0] ),
			'checked'         => ! empty( $settings[ 'show_' . $button . '_button' ] ),
			'text_key'        => $button . '_button_text',
			'text'            => $settings[ $button . '_button_text' ],
			'text_attributes' => array( 'data-feeds' => $button ),
		)
	);
}

$ui::section_close();

$ui::section_open( __( 'Cookie settings panel', 'digiconsent' ), __( 'The panel that opens from the Choose button, with one switch per category.', 'digiconsent' ) );

$ui::text(
	array(
		'key'   => 'cookie_settings_title',
		'label' => __( 'Title', 'digiconsent' ),
		'value' => $settings['cookie_settings_title'],
	)
);

$ui::textarea(
	array(
		'key'   => 'cookie_settings_description',
		'label' => __( 'Introduction', 'digiconsent' ),
		'value' => $settings['cookie_settings_description'],
	)
);

$ui::section_close();

$ui::section_open( __( 'Google Consent Mode', 'digiconsent' ), __( 'For sites that load Google Analytics or Google Ads through Google Tag Manager or gtag.', 'digiconsent' ) );

$ui::toggle(
	array(
		'key'         => 'enable_gcm',
		'label'       => __( 'Send consent to Google', 'digiconsent' ),
		'description' => __( 'Google tags then follow the choice of each visitor, with Consent Mode v2.', 'digiconsent' ),
		'checked'     => ! empty( $settings['enable_gcm'] ),
	)
);

$gcm_shown = array(
	'when'    => 'enable_gcm',
	'value'   => '1',
	'visible' => ! empty( $settings['enable_gcm'] ),
);

$ui::choice(
	array(
		'key'         => 'gcm_default_state',
		'label'       => __( 'Before the visitor answers', 'digiconsent' ),
		'description' => __( 'Denied keeps Google tags from setting cookies until the visitor accepts.', 'digiconsent' ),
		'value'       => $settings['gcm_default_state'],
		'options'     => array(
			'denied'  => __( 'Denied', 'digiconsent' ),
			'granted' => __( 'Granted', 'digiconsent' ),
		),
		'show'        => $gcm_shown,
	)
);

$ui::toggle(
	array(
		'key'         => 'gcm_url_passthrough',
		'label'       => __( 'Pass ad clicks in page addresses', 'digiconsent' ),
		'description' => __( 'When a visitor refuses advertising cookies, the click id of the ad follows them from page to page in the address instead of a cookie, so Google can still count some of the conversions.', 'digiconsent' ),
		'checked'     => ! empty( $settings['gcm_url_passthrough'] ),
		'show'        => $gcm_shown,
	)
);

$ui::toggle(
	array(
		'key'         => 'gcm_ads_data_redaction',
		'label'       => __( 'Remove ad click ids', 'digiconsent' ),
		'description' => __( 'When a visitor refuses advertising cookies, Google Ads and Floodlight tags drop the ad click ids from the requests they send.', 'digiconsent' ),
		'checked'     => ! empty( $settings['gcm_ads_data_redaction'] ),
		'show'        => $gcm_shown,
	)
);

$ui::section_close();

$ui::section_open( __( 'Do Not Sell or Share', 'digiconsent' ), __( 'US privacy laws let visitors refuse the sale or sharing of their personal data, by a link on your site or by a setting of their browser.', 'digiconsent' ) );

$ui::toggle(
	array(
		'key'         => 'gpc_enabled',
		'label'       => __( 'Honor Global Privacy Control', 'digiconsent' ),
		'description' => __( 'When the browser of a visitor sends this signal, the categories that sell or share personal data stay off without a question, and the cookie settings panel says the signal was honored.', 'digiconsent' ),
		'checked'     => ! empty( $settings['gpc_enabled'] ),
	)
);

$ui::toggle_text(
	array(
		'key'         => 'dns_footer_link',
		'label'       => __( 'Link at the bottom of every page', 'digiconsent' ),
		'description' => __( 'A click turns off the categories that sell or share personal data, logs it, and opens the cookie settings panel to show the result.', 'digiconsent' ),
		'checked'     => ! empty( $settings['dns_footer_link'] ),
		'text_key'    => 'dns_link_text',
		'text'        => $settings['dns_link_text'],
	)
);

$ui::copy(
	array(
		'id'          => 'digiconsent_shortcode_dns',
		'label'       => __( 'Link anywhere else', 'digiconsent' ),
		'description' => __( 'Paste this shortcode, or add the Do Not Sell or Share block, in a menu, a footer or your privacy page.', 'digiconsent' ),
		'value'       => '[digiconsent_do_not_sell]',
	)
);

$ui::section_close();

if ( DigiConsent_Admin::pro_is_active() ) {
	$ui::section_open(
		__( 'Global Privacy Control by state', 'digiconsent' ),
		__( 'Limit the signal to the US states whose law requires it, with the visitor location of the Advanced tab. Without that location, the signal counts everywhere.', 'digiconsent' ),
		array(
			'when'  => 'gpc_enabled',
			'value' => '1',
		)
	);

	$ui::choice(
		array(
			'key'     => 'gpc_scope',
			'label'   => __( 'Where the signal counts', 'digiconsent' ),
			'value'   => $settings['gpc_scope'],
			'options' => array(
				'everywhere' => __( 'Everywhere', 'digiconsent' ),
				'us_states'  => __( 'US states', 'digiconsent' ),
			),
		)
	);

	$ui::text(
		array(
			'key'         => 'gpc_us_states',
			'label'       => __( 'States', 'digiconsent' ),
			'description' => __( 'Two letter codes, separated by commas. Filled with the states whose law requires the signal in December 2026.', 'digiconsent' ),
			'value'       => '' !== $settings['gpc_us_states'] ? $settings['gpc_us_states'] : DigiConsent::GPC_US_STATES,
			'attributes'  => array(
				'autocomplete' => 'off',
				'spellcheck'   => 'false',
			),
			'show'        => array(
				'when'    => 'gpc_scope',
				'value'   => 'us_states',
				'visible' => 'us_states' === $settings['gpc_scope'],
			),
		)
	);

	$ui::section_close();
}

$ui::section_open( __( 'Proof and statistics', 'digiconsent' ), __( 'What DigiConsent keeps about the answers of your visitors.', 'digiconsent' ) );

$ui::toggle(
	array(
		'key'         => 'log_consent',
		'label'       => __( 'Keep a log of each answer', 'digiconsent' ),
		'description' => __( 'Listed in Consent logs, with what the visitor chose and when.', 'digiconsent' ),
		'checked'     => ! empty( $settings['log_consent'] ),
	)
);

$log_shown = array(
	'when'    => 'log_consent',
	'value'   => '1',
	'visible' => ! empty( $settings['log_consent'] ),
);

$ui::number(
	array(
		'key'         => 'log_retention_days',
		'label'       => __( 'Keep answers for', 'digiconsent' ),
		'description' => __( 'Older answers are deleted once a day, after 30 days at the least.', 'digiconsent' ),
		'value'       => $settings['log_retention_days'],
		'min'         => 30,
		'max'         => 3650,
		'unit'        => __( 'days', 'digiconsent' ),
		'show'        => $log_shown,
	)
);

$ui::toggle(
	array(
		'key'         => 'anonymize_ip',
		'label'       => __( 'Shorten visitor addresses', 'digiconsent' ),
		'description' => __( 'The end of each address is replaced by zeros before it is stored.', 'digiconsent' ),
		'checked'     => ! empty( $settings['anonymize_ip'] ),
		'show'        => $log_shown,
	)
);

$ui::toggle(
	array(
		'key'         => 'enable_analytics',
		'label'       => __( 'Count views and answers', 'digiconsent' ),
		'description' => __( 'Feeds the Statistics screen with one count per day, with no address stored.', 'digiconsent' ),
		'checked'     => ! empty( $settings['enable_analytics'] ),
	)
);

$ui::section_close();

$ui::section_open( __( 'Shortcodes', 'digiconsent' ), __( 'Paste these in your privacy or cookie policy page to list the cookies of your site.', 'digiconsent' ) );

$ui::copy(
	array(
		'id'          => 'digiconsent_shortcode_all',
		'label'       => __( 'Every cookie', 'digiconsent' ),
		'description' => __( 'All cookies, grouped by category.', 'digiconsent' ),
		'value'       => '[digiconsent_cookie_list]',
	)
);

$ui::copy(
	array(
		'id'          => 'digiconsent_shortcode_category',
		'label'       => __( 'One category', 'digiconsent' ),
		'description' => __( 'Replace analytics by necessary, marketing or functional.', 'digiconsent' ),
		'value'       => '[digiconsent_cookie_list category="analytics"]',
	)
);

$ui::section_close();
