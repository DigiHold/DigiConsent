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
		'show'        => array(
			'when'    => 'enable_gcm',
			'value'   => '1',
			'visible' => ! empty( $settings['enable_gcm'] ),
		),
	)
);

$ui::section_close();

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
