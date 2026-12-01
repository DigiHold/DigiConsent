<?php
/**
 * General Settings Tab
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<div class="digiconsent-form-section">
	<h2><?php esc_html_e( 'General Settings', 'digiconsent' ); ?></h2>
	<div class="digiconsent-form-wrapper">
		<div class="digiconsent-form-row">
			<label><?php esc_html_e( 'Banner Layout', 'digiconsent' ); ?></label>
			<div class="digiconsent-field-wrap digiconsent-layout-wrap">
				<div class="digiconsent-layout-options">
					<label class="digiconsent-layout-option">
						<input type="radio" name="digiconsent_settings[layout]" value="bottom" <?php checked( isset( $settings['layout'] ) ? $settings['layout'] : 'bottom', 'bottom' ); ?> />
						<span class="digiconsent-layout-preview" title="<?php esc_attr_e( 'Bottom Banner', 'digiconsent' ); ?>">
							<span class="digiconsent-layout-visual digiconsent-layout-visual-bottom">
								<span class="digiconsent-layout-banner"></span>
							</span>
						</span>
					</label>
					<label class="digiconsent-layout-option">
						<input type="radio" name="digiconsent_settings[layout]" value="top" <?php checked( isset( $settings['layout'] ) ? $settings['layout'] : 'bottom', 'top' ); ?> />
						<span class="digiconsent-layout-preview" title="<?php esc_attr_e( 'Top Banner', 'digiconsent' ); ?>">
							<span class="digiconsent-layout-visual digiconsent-layout-visual-top">
								<span class="digiconsent-layout-banner"></span>
							</span>
						</span>
					</label>
					<label class="digiconsent-layout-option">
						<input type="radio" name="digiconsent_settings[layout]" value="side" <?php checked( isset( $settings['layout'] ) ? $settings['layout'] : 'bottom', 'side' ); ?> />
						<span class="digiconsent-layout-preview" title="<?php esc_attr_e( 'Side Banner', 'digiconsent' ); ?>">
							<span class="digiconsent-layout-visual digiconsent-layout-visual-side">
								<span class="digiconsent-layout-banner"></span>
							</span>
						</span>
					</label>
					<label class="digiconsent-layout-option">
						<input type="radio" name="digiconsent_settings[layout]" value="fullscreen" <?php checked( isset( $settings['layout'] ) ? $settings['layout'] : 'bottom', 'fullscreen' ); ?> />
						<span class="digiconsent-layout-preview" title="<?php esc_attr_e( 'Full Screen', 'digiconsent' ); ?>">
							<span class="digiconsent-layout-visual digiconsent-layout-visual-fullscreen">
								<span class="digiconsent-layout-banner"></span>
							</span>
						</span>
					</label>
				</div>
			</div>
		</div>

		<div class="digiconsent-form-row digiconsent-banner-position-field<?php echo isset( $settings['layout'] ) && $settings['layout'] === 'side' ? ' digiconsent-field-visible' : ''; ?>" data-show-when="layout" data-show-value="side">
			<label><?php esc_html_e( 'Banner Position', 'digiconsent' ); ?></label>
			<div class="digiconsent-field-wrap digicontent-no-flex">
				<div class="digiconsent-button-group">
					<label class="digiconsent-button-group-option">
						<input type="radio" name="digiconsent_settings[position]" value="left" <?php checked( isset( $settings['position'] ) ? $settings['position'] : 'left', 'left' ); ?> />
						<span><?php esc_html_e( 'Left', 'digiconsent' ); ?></span>
					</label>
					<label class="digiconsent-button-group-option">
						<input type="radio" name="digiconsent_settings[position]" value="right" <?php checked( isset( $settings['position'] ) ? $settings['position'] : 'left', 'right' ); ?> />
						<span><?php esc_html_e( 'Right', 'digiconsent' ); ?></span>
					</label>
				</div>
			</div>
		</div>

		<div class="digiconsent-form-row">
			<label><?php esc_html_e( 'Consent Behavior', 'digiconsent' ); ?></label>
			<div class="digiconsent-field-wrap">
				<select name="digiconsent_settings[consent_behavior]" class="regular-text">
					<option value="opt-in" <?php selected( isset( $settings['consent_behavior'] ) ? $settings['consent_behavior'] : 'notice-only', 'opt-in' ); ?>><?php esc_html_e( 'Opt-in (Block cookies until consent)', 'digiconsent' ); ?></option>
					<option value="opt-out" <?php selected( isset( $settings['consent_behavior'] ) ? $settings['consent_behavior'] : 'notice-only', 'opt-out' ); ?>><?php esc_html_e( 'Opt-out (Allow cookies, user can reject)', 'digiconsent' ); ?></option>
					<option value="notice-only" <?php selected( isset( $settings['consent_behavior'] ) ? $settings['consent_behavior'] : 'notice-only', 'notice-only' ); ?>><?php esc_html_e( 'Notice only (Informational)', 'digiconsent' ); ?></option>
				</select>
				<p class="description"><?php esc_html_e( 'How cookies are handled before user interaction.', 'digiconsent' ); ?></p>
			</div>
		</div>

		<div class="digiconsent-form-row">
			<label><?php esc_html_e( 'Pre Heading Text', 'digiconsent' ); ?></label>
			<input type="text" name="digiconsent_settings[pre_heading_text]" value="<?php echo esc_attr( isset( $settings['pre_heading_text'] ) ? $settings['pre_heading_text'] : __( 'Hi there!', 'digiconsent' ) ); ?>" class="regular-text" />
		</div>

		<div class="digiconsent-form-row">
			<label><?php esc_html_e( 'Heading Text', 'digiconsent' ); ?></label>
			<input type="text" name="digiconsent_settings[heading_text]" value="<?php echo esc_attr( isset( $settings['heading_text'] ) ? $settings['heading_text'] : __( 'We\'re the cookies!', 'digiconsent' ) ); ?>" class="regular-text" />
		</div>

		<div class="digiconsent-form-row">
			<label><?php esc_html_e( 'Description Text', 'digiconsent' ); ?></label>
			<textarea name="digiconsent_settings[description_text]" rows="4" class="large-text"><?php echo esc_textarea( isset( $settings['description_text'] ) ? $settings['description_text'] : __( 'We need to know if we can keep you company during this visit. We are useful for making this site work.', 'digiconsent' ) ); ?></textarea>
		</div>

		<div class="digiconsent-form-row">
			<label><?php esc_html_e( 'Privacy Policy Page', 'digiconsent' ); ?></label>
			<?php
			// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_dropdown_pages() handles escaping internally
			wp_dropdown_pages(
				array(
					'name'             => 'digiconsent_settings[privacy_policy_page]',
					// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Sanitized with absint()
					'selected'         => isset( $settings['privacy_policy_page'] ) ? absint( $settings['privacy_policy_page'] ) : 0,
					// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- __() returns a translated string which is safe
					'show_option_none' => __( 'Select a page', 'digiconsent' ),
				)
			);
			?>
		</div>

		<div class="digiconsent-form-row<?php echo ( isset( $settings['privacy_policy_page'] ) && $settings['privacy_policy_page'] > 0 ) ? ' digiconsent-field-visible' : ''; ?>" data-show-when="privacy_policy_page">
			<label><?php esc_html_e( 'Privacy Policy Link Text', 'digiconsent' ); ?></label>
			<input type="text" name="digiconsent_settings[privacy_policy_text]" value="<?php echo esc_attr( isset( $settings['privacy_policy_text'] ) ? $settings['privacy_policy_text'] : __( 'Privacy Policy', 'digiconsent' ) ); ?>" class="regular-text" />
		</div>

		<div class="digiconsent-form-row">
			<label><?php esc_html_e( 'Consent Expiration (days)', 'digiconsent' ); ?></label>
			<div class="digiconsent-field-wrap">
				<input type="number" name="digiconsent_settings[consent_expiry]" value="<?php echo esc_attr( isset( $settings['consent_expiry'] ) ? $settings['consent_expiry'] : 365 ); ?>" min="1" max="3650" class="small-text" />
				<p class="description"><?php esc_html_e( 'How long user consent is valid before asking again.', 'digiconsent' ); ?></p>
			</div>
		</div>
	</div>
</div>

<div class="digiconsent-form-section">
	<h2><?php esc_html_e( 'Google Consent Mode v2', 'digiconsent' ); ?></h2>
	<div class="digiconsent-form-wrapper">
		<div class="digiconsent-form-row digiconsent-toggle-wrapper">
			<div class="digiconsent-toggle-caption digicontent-no-flex">
				<label for="digiconsent_settings[enable_gcm]"><?php esc_html_e( 'Enable GCM', 'digiconsent' ); ?></label>
			</div>
			<div class="digiconsent-field-wrap">
				<label class="digiconsent-toggle-switch">
					<input type="checkbox" id="digiconsent_settings[enable_gcm]" name="digiconsent_settings[enable_gcm]" value="1" <?php checked( isset( $settings['enable_gcm'] ) && $settings['enable_gcm'] ); ?> />
					<span class="digiconsent-toggle-slider"></span>
				</label>
				<p class="description"><?php esc_html_e( 'Integrate with Google Consent Mode v2 for Google Analytics, Ads, and other Google services.', 'digiconsent' ); ?></p>
			</div>
		</div>

		<div class="digiconsent-form-row<?php echo ( isset( $settings['enable_gcm'] ) && $settings['enable_gcm'] ) ? ' digiconsent-field-visible' : ''; ?>" data-show-when="enable_gcm" data-show-value="1">
			<label><?php esc_html_e( 'Default Consent State', 'digiconsent' ); ?></label>
			<div class="digiconsent-field-wrap">
				<div class="digicontent-no-flex">
					<div class="digiconsent-button-group">
						<label class="digiconsent-button-group-option">
							<input type="radio" name="digiconsent_settings[gcm_default_state]" value="denied" <?php checked( isset( $settings['gcm_default_state'] ) ? $settings['gcm_default_state'] : 'denied', 'denied' ); ?> />
							<span><?php esc_html_e( 'Denied', 'digiconsent' ); ?></span>
						</label>
						<label class="digiconsent-button-group-option">
							<input type="radio" name="digiconsent_settings[gcm_default_state]" value="granted" <?php checked( isset( $settings['gcm_default_state'] ) ? $settings['gcm_default_state'] : 'denied', 'granted' ); ?> />
							<span><?php esc_html_e( 'Granted', 'digiconsent' ); ?></span>
						</label>
					</div>
				</div>
				<p class="description"><?php esc_html_e( 'Default consent state before user interaction. Denied is recommended for GDPR compliance. This will be updated to "granted" when users accept cookies, or "denied" when users reject.', 'digiconsent' ); ?></p>
			</div>
		</div>
	</div>
</div>

<div class="digiconsent-form-section">
	<h2><?php esc_html_e( 'Button Settings', 'digiconsent' ); ?></h2>
	<div class="digiconsent-form-wrapper">
		<div class="digiconsent-form-row digiconsent-toggle-wrapper">
			<div class="digiconsent-toggle-caption digicontent-no-flex">
				<label for="digiconsent_settings[show_reject_button]"><?php esc_html_e( 'Show Reject Button', 'digiconsent' ); ?></label>
			</div>
			<div class="digiconsent-field-wrap">
				<label class="digiconsent-toggle-switch">
					<input type="checkbox" id="digiconsent_settings[show_reject_button]" name="digiconsent_settings[show_reject_button]" value="1" <?php checked( isset( $settings['show_reject_button'] ) ? $settings['show_reject_button'] : true ); ?> />
					<span class="digiconsent-toggle-slider"></span>
				</label>
			</div>
		</div>

		<div class="digiconsent-form-row<?php echo ( ! isset( $settings['show_reject_button'] ) || ! empty( $settings['show_reject_button'] ) ) ? ' digiconsent-field-visible' : ''; ?>" data-show-when="show_reject_button" data-show-value="1">
			<label><?php esc_html_e( 'Reject Button Text', 'digiconsent' ); ?></label>
			<input type="text" name="digiconsent_settings[reject_button_text]" value="<?php echo esc_attr( isset( $settings['reject_button_text'] ) ? $settings['reject_button_text'] : __( 'No Thanks', 'digiconsent' ) ); ?>" class="regular-text" />
		</div>

		<div class="digiconsent-form-row digiconsent-toggle-wrapper">
			<div class="digiconsent-toggle-caption digicontent-no-flex">
				<label for="digiconsent_settings[show_settings_button]"><?php esc_html_e( 'Show Settings Button', 'digiconsent' ); ?></label>
			</div>
			<div class="digiconsent-field-wrap">
				<label class="digiconsent-toggle-switch">
					<input type="checkbox" id="digiconsent_settings[show_settings_button]" name="digiconsent_settings[show_settings_button]" value="1" <?php checked( isset( $settings['show_settings_button'] ) ? $settings['show_settings_button'] : true ); ?> />
					<span class="digiconsent-toggle-slider"></span>
				</label>
			</div>
		</div>

		<div class="digiconsent-form-row<?php echo ( ! isset( $settings['show_settings_button'] ) || ! empty( $settings['show_settings_button'] ) ) ? ' digiconsent-field-visible' : ''; ?>" data-show-when="show_settings_button" data-show-value="1">
			<label><?php esc_html_e( 'Settings Button Text', 'digiconsent' ); ?></label>
			<input type="text" name="digiconsent_settings[settings_button_text]" value="<?php echo esc_attr( isset( $settings['settings_button_text'] ) ? $settings['settings_button_text'] : __( 'Let Me Choose', 'digiconsent' ) ); ?>" class="regular-text" />
		</div>

		<div class="digiconsent-form-row digiconsent-toggle-wrapper">
			<div class="digiconsent-toggle-caption digicontent-no-flex">
				<label for="digiconsent_settings[show_accept_button]"><?php esc_html_e( 'Show Accept Button', 'digiconsent' ); ?></label>
			</div>
			<div class="digiconsent-field-wrap">
				<label class="digiconsent-toggle-switch">
					<input type="checkbox" id="digiconsent_settings[show_accept_button]" name="digiconsent_settings[show_accept_button]" value="1" <?php checked( isset( $settings['show_accept_button'] ) ? $settings['show_accept_button'] : true ); ?> />
					<span class="digiconsent-toggle-slider"></span>
				</label>
			</div>
		</div>

		<div class="digiconsent-form-row<?php echo ( ! isset( $settings['show_accept_button'] ) || ! empty( $settings['show_accept_button'] ) ) ? ' digiconsent-field-visible' : ''; ?>" data-show-when="show_accept_button" data-show-value="1">
			<label><?php esc_html_e( 'Accept Button Text', 'digiconsent' ); ?></label>
			<input type="text" name="digiconsent_settings[accept_button_text]" value="<?php echo esc_attr( isset( $settings['accept_button_text'] ) ? $settings['accept_button_text'] : __( 'Ok For Me', 'digiconsent' ) ); ?>" class="regular-text" />
		</div>
	</div>
</div>

<div class="digiconsent-form-section">
	<h2><?php esc_html_e( 'Cookie Settings Panel', 'digiconsent' ); ?></h2>
	<div class="digiconsent-form-wrapper">
		<div class="digiconsent-form-row">
			<label><?php esc_html_e( 'Panel Title', 'digiconsent' ); ?></label>
			<input type="text" name="digiconsent_settings[cookie_settings_title]" value="<?php echo esc_attr( isset( $settings['cookie_settings_title'] ) ? $settings['cookie_settings_title'] : __( 'Cookie Settings', 'digiconsent' ) ); ?>" class="regular-text" />
		</div>

		<div class="digiconsent-form-row">
			<label><?php esc_html_e( 'Panel Description', 'digiconsent' ); ?></label>
			<textarea name="digiconsent_settings[cookie_settings_description]" rows="3" class="large-text"><?php echo esc_textarea( isset( $settings['cookie_settings_description'] ) ? $settings['cookie_settings_description'] : __( 'We use cookies to enhance your browsing experience. You can choose which cookies you want to accept.', 'digiconsent' ) ); ?></textarea>
		</div>
	</div>
</div>

<div class="digiconsent-form-section">
	<h2><?php esc_html_e( 'Shortcodes', 'digiconsent' ); ?></h2>
	<p class="description"><?php esc_html_e( 'Use these shortcodes to display cookie information on your Privacy Policy or Cookie Policy pages.', 'digiconsent' ); ?></p>

	<div class="digiconsent-shortcode-list">
		<div class="digiconsent-shortcode-item">
			<div class="digiconsent-shortcode-header">
				<h4><?php esc_html_e( 'Cookie List', 'digiconsent' ); ?></h4>
				<button type="button" class="button button-small digiconsent-copy-shortcode" data-shortcode='[digiconsent_cookie_list]'>
					<span class="dashicons dashicons-clipboard"></span>
					<?php esc_html_e( 'Copy', 'digiconsent' ); ?>
				</button>
			</div>
			<code class="digiconsent-shortcode-code">[digiconsent_cookie_list]</code>
			<p class="description"><?php esc_html_e( 'Displays all cookies grouped by category.', 'digiconsent' ); ?></p>
		</div>

		<div class="digiconsent-shortcode-item">
			<div class="digiconsent-shortcode-header">
				<h4><?php esc_html_e( 'Single Category', 'digiconsent' ); ?></h4>
				<button type="button" class="button button-small digiconsent-copy-shortcode" data-shortcode='[digiconsent_cookie_list category="analytics"]'>
					<span class="dashicons dashicons-clipboard"></span>
					<?php esc_html_e( 'Copy', 'digiconsent' ); ?>
				</button>
			</div>
			<code class="digiconsent-shortcode-code">[digiconsent_cookie_list category="analytics"]</code>
			<p class="description"><?php esc_html_e( 'Displays cookies for a specific category only. Options: necessary, analytics, marketing, functional.', 'digiconsent' ); ?></p>
		</div>

	</div>
</div>
