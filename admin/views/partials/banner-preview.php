<?php
/**
 * The banner as visitors get it: a frame that shows the page of DigiConsent_Admin::banner_preview(),
 * loaded again by admin.js while the fields change.
 *
 * @package DigiConsent
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template included from a method: its variables are local.

$preview_url = add_query_arg(
	array(
		'action'                    => 'digiconsent_banner_preview',
		'digiconsent_preview_nonce' => wp_create_nonce( 'digiconsent_banner_preview' ),
	),
	admin_url( 'admin-post.php' )
);
?>
<div class="digiconsent-preview">
	<div class="digiconsent-preview-head">
		<span><?php esc_html_e( 'Preview of your banner', 'digiconsent' ); ?></span>
		<?php if ( 'design' === $active_tab ) : ?>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=digiconsent-settings&tab=general' ) ); ?>"><?php esc_html_e( 'Texts and buttons are set in General', 'digiconsent' ); ?></a>
		<?php else : ?>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=digiconsent-settings&tab=design' ) ); ?>"><?php esc_html_e( 'Colors are set in Design', 'digiconsent' ); ?></a>
		<?php endif; ?>
	</div>
	<iframe class="digiconsent-preview-frame" name="digiconsent-preview-frame" src="<?php echo esc_url( $preview_url ); ?>" title="<?php esc_attr_e( 'Preview of your banner', 'digiconsent' ); ?>" tabindex="-1" data-preview-frame data-preview-url="<?php echo esc_url( $preview_url ); ?>"></iframe>
</div>
