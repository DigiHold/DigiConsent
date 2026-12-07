<?php
/**
 * Import and export tab: the settings as a file, and what happens to the data on uninstall.
 *
 * @package DigiConsent
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template included from a method: its variables are local.

$ui = 'DigiConsent_Admin_UI';

$ui::section_open( __( 'Settings file', 'digiconsent' ), __( 'Keep a copy of every setting, or move them to another site that runs DigiConsent.', 'digiconsent' ) );
?>
<div class="digiconsent-tool-row">
	<div>
		<h3><?php esc_html_e( 'Export', 'digiconsent' ); ?></h3>
		<p><?php esc_html_e( 'Downloads every setting of this site as one JSON file.', 'digiconsent' ); ?></p>
	</div>
	<div><button type="button" id="digiconsent-export-settings" class="digiconsent-button-secondary"><?php esc_html_e( 'Download the file', 'digiconsent' ); ?></button></div>
</div>
<div class="digiconsent-tool-row">
	<div>
		<h3><?php esc_html_e( 'Import', 'digiconsent' ); ?></h3>
		<p><?php esc_html_e( 'Replaces the settings of this site by those of the file. Export first to keep a copy.', 'digiconsent' ); ?></p>
		<p class="digiconsent-tool-status" role="status" data-import-status></p>
	</div>
	<div>
		<input type="file" id="digiconsent-import-file" accept=".json,application/json" hidden />
		<button type="button" id="digiconsent-import-settings" class="digiconsent-button-secondary"><?php esc_html_e( 'Choose a file', 'digiconsent' ); ?></button>
	</div>
</div>
<?php
$ui::section_close();

$ui::section_open( __( 'Uninstall', 'digiconsent' ) );

$ui::toggle(
	array(
		'key'         => 'delete_data_on_uninstall',
		'label'       => __( 'Delete everything when the plugin is deleted', 'digiconsent' ),
		'description' => __( 'The settings, the consent log and the statistics are removed for good. Leave it off to keep them for a later install.', 'digiconsent' ),
		'checked'     => ! empty( $settings['delete_data_on_uninstall'] ),
	)
);

$ui::section_close();
