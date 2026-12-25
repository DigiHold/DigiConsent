<?php
/**
 * Settings screen: the tabs in a side list, the form of the current tab beside it.
 *
 * Variables from DigiConsent_Admin::render_settings_page(): $settings, $active_tab, $tab_groups, $tab_file.
 *
 * @package DigiConsent
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template included from a method: its variables are local.

$is_category = in_array( $active_tab, DigiConsent_Admin::CATEGORIES, true );
?>

<div class="wrap digiconsent-admin-wrap">
	<?php require DIGICONSENT_PLUGIN_DIR . 'admin/views/partials/header.php'; ?>

	<?php if ( isset( $_GET['updated'] ) && 'true' === $_GET['updated'] ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Only shows a notice. ?>
		<div class="digiconsent-notice" role="status"><p><?php esc_html_e( 'The settings of this tab are saved.', 'digiconsent' ); ?></p></div>
	<?php endif; ?>

	<?php settings_errors( 'digiconsent_settings' ); ?>

	<?php require DIGICONSENT_PLUGIN_DIR . 'admin/views/partials/optin.php'; ?>

	<div class="digiconsent-sheet digiconsent-settings">
		<div class="digiconsent-settings-select">
			<select aria-label="<?php esc_attr_e( 'Settings tab', 'digiconsent' ); ?>" data-tab-select>
				<?php foreach ( $tab_groups as $group ) : ?>
					<optgroup label="<?php echo esc_attr( $group['title'] ); ?>">
						<?php foreach ( $group['tabs'] as $tab_id => $tab_label ) : ?>
							<option value="<?php echo esc_url( admin_url( 'admin.php?page=digiconsent-settings&tab=' . $tab_id ) ); ?>" <?php selected( $active_tab, $tab_id ); ?>><?php echo esc_html( $tab_label ); ?></option>
						<?php endforeach; ?>
					</optgroup>
				<?php endforeach; ?>
			</select>
		</div>

		<nav class="digiconsent-settings-nav" aria-label="<?php esc_attr_e( 'Settings tabs', 'digiconsent' ); ?>">
			<?php foreach ( $tab_groups as $group ) : ?>
				<h2><?php echo esc_html( $group['title'] ); ?></h2>
				<ul>
					<?php foreach ( $group['tabs'] as $tab_id => $tab_label ) : ?>
						<li><a href="<?php echo esc_url( admin_url( 'admin.php?page=digiconsent-settings&tab=' . $tab_id ) ); ?>" <?php echo $active_tab === $tab_id ? 'class="is-current" aria-current="page"' : ''; ?>><?php echo esc_html( $tab_label ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			<?php endforeach; ?>

			<?php if ( ! defined( 'DIGICONSENT_PRO_VERSION' ) && ! get_user_meta( get_current_user_id(), 'digiconsent_hide_upgrade', true ) ) : ?>
				<aside class="digiconsent-upgrade" aria-label="<?php esc_attr_e( 'DigiConsent Pro', 'digiconsent' ); ?>">
					<p class="digiconsent-upgrade-title"><?php esc_html_e( 'DigiConsent Pro', 'digiconsent' ); ?></p>
					<p><?php esc_html_e( 'For sites with visitors from several countries.', 'digiconsent' ); ?></p>
					<p class="digiconsent-upgrade-price"><?php esc_html_e( 'In DigiBundle with 11 other Pro plugins, from $129 a year, with a full refund within 30 days.', 'digiconsent' ); ?></p>
					<a class="digiconsent-button" href="https://digihold.me/pricing/?utm_source=digiconsent&amp;utm_medium=settings" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'See DigiBundle', 'digiconsent' ); ?></a>
					<a class="digiconsent-upgrade-hide" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=digiconsent_hide_upgrade' ), 'digiconsent_hide_upgrade' ) ); ?>"><?php esc_html_e( 'Hide this box', 'digiconsent' ); ?></a>
				</aside>
			<?php endif; ?>
		</nav>

		<form method="post" action="<?php echo $is_category ? esc_url( admin_url( 'admin-post.php' ) ) : 'options.php'; ?>" class="digiconsent-form" data-digiconsent-form>
			<?php
			if ( $is_category ) {
				wp_nonce_field( 'digiconsent_save_category_settings', 'digiconsent_category_nonce' );
				printf( '<input type="hidden" name="action" value="digiconsent_save_category_settings" /><input type="hidden" name="category" value="%s" />', esc_attr( $active_tab ) );
				$category      = $active_tab;
				$category_data = isset( $settings['cookie_categories'][ $category ] ) ? $settings['cookie_categories'][ $category ] : array();
			} else {
				settings_fields( 'digiconsent_settings' );
				printf( '<input type="hidden" name="digiconsent_settings[_tab]" value="%s" />', esc_attr( $active_tab ) );
			}

			require $tab_file;
			?>

			<div class="digiconsent-form-actions">
				<span class="digiconsent-save-status" role="status" data-save-status><?php esc_html_e( 'All changes are saved', 'digiconsent' ); ?></span>
				<button type="submit" class="digiconsent-button" data-save-button><?php esc_html_e( 'Save settings', 'digiconsent' ); ?></button>
			</div>
		</form>
	</div>
</div>
