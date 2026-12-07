<?php
/**
 * Design tab: colours, shape, animation and logo of the banner.
 *
 * @package DigiConsent
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template included from a method: its variables are local.

$ui       = 'DigiConsent_Admin_UI';
$defaults = DigiConsent::get_instance()->get_default_options();

require DIGICONSENT_PLUGIN_DIR . 'admin/views/partials/banner-preview.php';

$ui::section_open( __( 'Colors', 'digiconsent' ), __( 'The colors of the banner and of the cookie settings panel.', 'digiconsent' ) );

$texts = array(
	'background_color'  => __( 'Background', 'digiconsent' ),
	'pre_heading_color' => __( 'Line above the heading', 'digiconsent' ),
	'heading_color'     => __( 'Heading', 'digiconsent' ),
	'text_color'        => __( 'Text', 'digiconsent' ),
);

foreach ( $texts as $key => $label ) {
	$ui::color(
		array(
			'key'     => $key,
			'label'   => $label,
			'value'   => $settings[ $key ],
			'default' => $defaults[ $key ],
			'alpha'   => 'background_color' === $key,
		)
	);
}

$ui::section_close();

$ui::section_open( __( 'Buttons', 'digiconsent' ), __( 'Each button has a fill and a text color, and a second pair for when the pointer is over it.', 'digiconsent' ) );

$buttons = array(
	'reject'   => __( 'Reject', 'digiconsent' ),
	'settings' => __( 'Choose', 'digiconsent' ),
	'accept'   => __( 'Accept', 'digiconsent' ),
);

foreach ( $buttons as $button => $label ) {
	$colors = array();
	foreach (
		array(
			'_button_color'            => __( 'Fill', 'digiconsent' ),
			'_button_text_color'       => __( 'Text', 'digiconsent' ),
			'_button_hover_color'      => __( 'Fill on hover', 'digiconsent' ),
			'_button_hover_text_color' => __( 'Text on hover', 'digiconsent' ),
		) as $suffix => $caption
	) {
		$colors[] = array(
			'key'     => $button . $suffix,
			'caption' => $caption,
			'value'   => $settings[ $button . $suffix ],
			'default' => $defaults[ $button . $suffix ],
			'alpha'   => false === strpos( $suffix, 'text' ),
		);
	}

	$ui::color_grid(
		array(
			'id'     => 'digiconsent_' . $button . '_colors',
			'label'  => $label,
			'colors' => $colors,
		)
	);
}

$ui::section_close();

$ui::section_open( __( 'Shape', 'digiconsent' ) );

$ui::text(
	array(
		'key'         => 'border_radius',
		'label'       => __( 'Corner radius', 'digiconsent' ),
		'description' => __( 'One value for every corner, or four in the order top left, top right, bottom right, bottom left.', 'digiconsent' ),
		'value'       => $settings['border_radius'],
		'placeholder' => '12px',
		'attributes'  => array(
			'class'         => 'digiconsent-short-field',
			'data-css-feed' => 'radius',
		),
	)
);

$ui::toggle(
	array(
		'key'        => 'box_shadow',
		'label'      => __( 'Shadow', 'digiconsent' ),
		'checked'    => ! empty( $settings['box_shadow'] ),
		'attributes' => array( 'data-css-feed' => 'shadow' ),
	)
);

$ui::number(
	array(
		'key'         => 'overlay_opacity',
		'label'       => __( 'Darkness behind the banner', 'digiconsent' ),
		'description' => __( 'Used by the full screen layout only.', 'digiconsent' ),
		'value'       => $settings['overlay_opacity'],
		'min'         => 0,
		'max'         => 100,
		'step'        => 5,
		'unit'        => '%',
		'attributes'  => array( 'data-css-feed' => 'overlay' ),
	)
);

$ui::section_close();

$ui::section_open( __( 'Animation', 'digiconsent' ) );

$ui::select(
	array(
		'key'     => 'animation_type',
		'label'   => __( 'How the banner appears', 'digiconsent' ),
		'value'   => $settings['animation_type'],
		'options' => array(
			'slide' => __( 'Slide in', 'digiconsent' ),
			'fade'  => __( 'Fade in', 'digiconsent' ),
			'zoom'  => __( 'Zoom in', 'digiconsent' ),
			'none'  => __( 'No animation', 'digiconsent' ),
		),
	)
);

$ui::number(
	array(
		'key'   => 'animation_speed',
		'label' => __( 'Duration', 'digiconsent' ),
		'value' => $settings['animation_speed'],
		'min'   => 0,
		'max'   => 2000,
		'step'  => 50,
		'unit'  => 'ms',
		'show'  => array(
			'when'    => 'animation_type',
			'not'     => 'none',
			'visible' => 'none' !== $settings['animation_type'],
		),
	)
);

$ui::section_close();

$ui::section_open( __( 'Logo', 'digiconsent' ) );

$ui::toggle(
	array(
		'key'        => 'show_logo',
		'label'      => __( 'Show a logo on the banner', 'digiconsent' ),
		'checked'    => ! empty( $settings['show_logo'] ),
		'attributes' => array( 'data-css-feed' => 'logo' ),
	)
);

$logo_shown = array(
	'when'    => 'show_logo',
	'value'   => '1',
	'visible' => ! empty( $settings['show_logo'] ),
);

$ui::media(
	array(
		'key'     => 'logo_url',
		'label'   => __( 'Image', 'digiconsent' ),
		'value'   => $settings['logo_url'],
		'default' => $defaults['logo_url'],
		'show'    => $logo_shown,
	)
);

$ui::text(
	array(
		'key'         => 'logo_width',
		'label'       => __( 'Width', 'digiconsent' ),
		'description' => __( 'A length such as 100px or 6rem, or auto.', 'digiconsent' ),
		'value'       => $settings['logo_width'],
		'placeholder' => '100px',
		'attributes'  => array( 'class' => 'digiconsent-short-field' ),
		'show'        => $logo_shown,
	)
);

$ui::text(
	array(
		'key'         => 'logo_height',
		'label'       => __( 'Height', 'digiconsent' ),
		'description' => __( 'A length such as 64px, or auto to keep the proportions.', 'digiconsent' ),
		'value'       => $settings['logo_height'],
		'placeholder' => '64px',
		'attributes'  => array( 'class' => 'digiconsent-short-field' ),
		'show'        => $logo_shown,
	)
);

$ui::section_close();
