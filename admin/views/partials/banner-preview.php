<?php
/**
 * The banner as visitors get it, small, redrawn by admin.js while the fields of General and Design change.
 *
 * @package DigiConsent
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template included from a method: its variables are local.

$preview_texts = DigiConsent::translate_default_texts( $settings );
$preview_style = array(
	'bg'            => $settings['background_color'],
	'pre'           => $settings['pre_heading_color'],
	'heading'       => $settings['heading_color'],
	'text'          => $settings['text_color'],
	'radius'        => $settings['border_radius'],
	'shadow'        => ! empty( $settings['box_shadow'] ),
	'overlay'       => (int) $settings['overlay_opacity'],
	'accept-bg'     => $settings['accept_button_color'],
	'accept-text'   => $settings['accept_button_text_color'],
	'reject-bg'     => $settings['reject_button_color'],
	'reject-text'   => $settings['reject_button_text_color'],
	'settings-bg'   => $settings['settings_button_color'],
	'settings-text' => $settings['settings_button_text_color'],
);
$buttons       = array(
	'reject'   => array( ! empty( $settings['show_reject_button'] ), $preview_texts['reject_button_text'] ),
	'settings' => array( ! empty( $settings['show_settings_button'] ), $preview_texts['settings_button_text'] ),
	'accept'   => array( ! empty( $settings['show_accept_button'] ), $preview_texts['accept_button_text'] ),
);
?>
<div class="digiconsent-preview" aria-hidden="true">
	<div class="digiconsent-preview-head">
		<span><?php esc_html_e( 'Preview of your banner', 'digiconsent' ); ?></span>
		<?php if ( 'design' === $active_tab ) : ?>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=digiconsent-settings&tab=general' ) ); ?>" tabindex="-1"><?php esc_html_e( 'Texts and buttons are set in General', 'digiconsent' ); ?></a>
		<?php else : ?>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=digiconsent-settings&tab=design' ) ); ?>" tabindex="-1"><?php esc_html_e( 'Colors are set in Design', 'digiconsent' ); ?></a>
		<?php endif; ?>
	</div>
	<div class="digiconsent-preview-page" data-preview-page data-layout="<?php echo esc_attr( $settings['layout'] ); ?>" data-position="<?php echo esc_attr( $settings['position'] ); ?>" data-style="<?php echo esc_attr( wp_json_encode( $preview_style ) ); ?>">
		<div class="digiconsent-preview-banner">
			<img src="<?php echo esc_url( $settings['logo_url'] ); ?>" alt="" data-preview="logo" <?php echo ( empty( $settings['show_logo'] ) || empty( $settings['logo_url'] ) ) ? 'hidden' : ''; ?> />
			<div>
				<small data-preview="pre_heading" <?php echo '' === $preview_texts['pre_heading_text'] ? 'hidden' : ''; ?>><?php echo esc_html( $preview_texts['pre_heading_text'] ); ?></small>
				<strong data-preview="heading"><?php echo esc_html( $preview_texts['heading_text'] ); ?></strong>
				<p><span data-preview="message"><?php echo esc_html( $preview_texts['description_text'] ); ?></span> <u data-preview="privacy" <?php echo empty( $settings['privacy_policy_page'] ) ? 'hidden' : ''; ?>><?php echo esc_html( $preview_texts['privacy_policy_text'] ); ?></u></p>
			</div>
			<div>
				<?php foreach ( $buttons as $button => $state ) : ?>
					<b data-preview="<?php echo esc_attr( $button ); ?>" <?php echo $state[0] ? '' : 'hidden'; ?>><?php echo esc_html( $state[1] ); ?></b>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</div>
