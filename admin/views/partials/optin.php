<?php
/**
 * Email offer of the settings screen: the full card after the first save, the small one after a first "No thanks".
 *
 * @package DigiConsent
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template included from a method: its variables are local.

$optin_step = DigiConsent_Admin::optin_step();

if ( ! $optin_step ) {
	return;
}
?>

<section class="digiconsent-sheet digiconsent-optin<?php echo 'second' === $optin_step ? ' is-small' : ''; ?>" aria-labelledby="digiconsent-optin-title" data-optin>
	<h2 id="digiconsent-optin-title"><?php esc_html_e( 'Want 4 tests to check your cookie banner?', 'digiconsent' ); ?></h2>
	<p class="description"><?php esc_html_e( 'Get the free PDF guide "Check that your cookie banner does its job" by email. You\'ll also get the DigiHold newsletter, the new articles of the blog every Friday and one email when a Digi plugin ships a new version.', 'digiconsent' ); ?></p>

	<form class="digiconsent-optin-form" novalidate data-optin-form>
		<label class="screen-reader-text" for="digiconsent-optin-email"><?php esc_html_e( 'Email address', 'digiconsent' ); ?></label>
		<input type="email" id="digiconsent-optin-email" name="email" value="<?php echo esc_attr( get_option( 'admin_email' ) ); ?>" autocomplete="email" />
		<label class="digiconsent-optin-consent">
			<input type="checkbox" data-optin-consent />
			<?php esc_html_e( 'Yes, send the guide to this address', 'digiconsent' ); ?>
		</label>
		<div class="digiconsent-optin-actions">
			<button type="submit" class="digiconsent-button" disabled data-optin-send><?php esc_html_e( 'Email me the PDF', 'digiconsent' ); ?></button>
			<button type="button" class="digiconsent-link-button" data-optin-decline><?php esc_html_e( 'No thanks', 'digiconsent' ); ?></button>
		</div>
	</form>

	<p class="digiconsent-optin-status" role="status" data-optin-status></p>
	<p class="digiconsent-optin-privacy">
		<?php esc_html_e( 'Only this address and the name of this plugin go to digihold.me, nothing about your site, and every email has a link to stop it.', 'digiconsent' ); ?>
		<a href="https://digihold.me/privacy-policy/" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Privacy policy', 'digiconsent' ); ?></a>
	</p>
</section>
