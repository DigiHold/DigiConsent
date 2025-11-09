<?php
/**
 * Design Settings Tab
 *
 * phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
 *
 * Local template variables don't need prefixing.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<div class="digiconsent-form-section">
	<h2><?php esc_html_e( 'Visual Design', 'digiconsent' ); ?></h2>
	<div class="digiconsent-form-wrapper">
		<div class="digiconsent-form-row">
			<label><?php esc_html_e( 'Background Color', 'digiconsent' ); ?></label>
			<div class="digiconsent-coloris-wrapper digicontent-no-flex">
				<div class="clr-field" style="color: <?php echo esc_attr( isset( $settings['background_color'] ) ? $settings['background_color'] : '#FFFFFF' ); ?>">
					<button type="button" aria-labelledby="clr-open-label"></button>
					<input type="text" name="digiconsent_settings[background_color]" value="<?php echo esc_attr( isset( $settings['background_color'] ) ? $settings['background_color'] : '#FFFFFF' ); ?>" class="digiconsent-color-picker" data-default-color="#FFFFFF" data-alpha-enabled="true" data-coloris />
				</div>
				<button type="button" class="digiconsent-coloris-reset" title="<?php esc_attr_e( 'Reset to default', 'digiconsent' ); ?>" style="display: none;">↺</button>
			</div>
		</div>

		<div class="digiconsent-form-row">
			<label><?php esc_html_e( 'Pre Heading Color', 'digiconsent' ); ?></label>
			<div class="digiconsent-coloris-wrapper digicontent-no-flex">
				<div class="clr-field" style="color: <?php echo esc_attr( isset( $settings['pre_heading_color'] ) ? $settings['pre_heading_color'] : '#52555A' ); ?>">
					<button type="button" aria-labelledby="clr-open-label"></button>
					<input type="text" name="digiconsent_settings[pre_heading_color]" value="<?php echo esc_attr( isset( $settings['pre_heading_color'] ) ? $settings['pre_heading_color'] : '#52555A' ); ?>" class="digiconsent-color-picker" data-default-color="#52555A" data-coloris />
				</div>
				<button type="button" class="digiconsent-coloris-reset" title="<?php esc_attr_e( 'Reset to default', 'digiconsent' ); ?>" style="display: none;">↺</button>
			</div>
		</div>

		<div class="digiconsent-form-row">
			<label><?php esc_html_e( 'Heading Color', 'digiconsent' ); ?></label>
			<div class="digiconsent-coloris-wrapper digicontent-no-flex">
				<div class="clr-field" style="color: <?php echo esc_attr( isset( $settings['heading_color'] ) ? $settings['heading_color'] : '#111827' ); ?>">
					<button type="button" aria-labelledby="clr-open-label"></button>
					<input type="text" name="digiconsent_settings[heading_color]" value="<?php echo esc_attr( isset( $settings['heading_color'] ) ? $settings['heading_color'] : '#111827' ); ?>" class="digiconsent-color-picker" data-default-color="#111827" data-coloris />
				</div>
				<button type="button" class="digiconsent-coloris-reset" title="<?php esc_attr_e( 'Reset to default', 'digiconsent' ); ?>" style="display: none;">↺</button>
			</div>
		</div>

		<div class="digiconsent-form-row">
			<label><?php esc_html_e( 'Text Color', 'digiconsent' ); ?></label>
			<div class="digiconsent-coloris-wrapper digicontent-no-flex">
				<div class="clr-field" style="color: <?php echo esc_attr( isset( $settings['text_color'] ) ? $settings['text_color'] : '#1F2937' ); ?>">
					<button type="button" aria-labelledby="clr-open-label"></button>
					<input type="text" name="digiconsent_settings[text_color]" value="<?php echo esc_attr( isset( $settings['text_color'] ) ? $settings['text_color'] : '#1F2937' ); ?>" class="digiconsent-color-picker" data-default-color="#1F2937" data-coloris />
				</div>
				<button type="button" class="digiconsent-coloris-reset" title="<?php esc_attr_e( 'Reset to default', 'digiconsent' ); ?>" style="display: none;">↺</button>
			</div>
		</div>

		<div class="digiconsent-form-row">
			<label><?php esc_html_e( 'Border Radius', 'digiconsent' ); ?></label>
			<div class="digiconsent-field-wrap">
				<input type="text" name="digiconsent_settings[border_radius]" value="<?php echo esc_attr( isset( $settings['border_radius'] ) ? $settings['border_radius'] : '12px' ); ?>" placeholder="12px 10px 12px 10px" class="regular-text" />
				<p class="description"><?php esc_html_e( 'top - left - bottom - right', 'digiconsent' ); ?></p>
			</div>
		</div>

		<div class="digiconsent-form-row digiconsent-toggle-wrapper">
			<div class="digiconsent-toggle-caption digicontent-no-flex">
				<label for="digiconsent_settings[box_shadow]"><?php esc_html_e( 'Box Shadow', 'digiconsent' ); ?></label>
			</div>
			<div class="digiconsent-field-wrap">
				<label class="digiconsent-toggle-switch">
					<input type="checkbox" id="digiconsent_settings[box_shadow]" name="digiconsent_settings[box_shadow]" value="1" <?php checked( isset( $settings['box_shadow'] ) ? $settings['box_shadow'] : true ); ?> />
					<span class="digiconsent-toggle-slider"></span>
				</label>
			</div>
		</div>

		<div class="digiconsent-form-row digiconsent-overlay-opacity-field<?php echo isset( $settings['layout'] ) && $settings['layout'] === 'fullscreen' ? ' digiconsent-field-visible' : ''; ?>" data-show-when="layout" data-show-value="fullscreen">
			<label><?php esc_html_e( 'Overlay Opacity (%)', 'digiconsent' ); ?></label>
			<div class="digiconsent-field-wrap">
				<input type="number" name="digiconsent_settings[overlay_opacity]" value="<?php echo esc_attr( isset( $settings['overlay_opacity'] ) ? $settings['overlay_opacity'] : '50' ); ?>" min="0" max="100" class="small-text" />
			</div>
		</div>
	</div>
</div>

<div class="digiconsent-form-section">
	<h2><?php esc_html_e( 'Button Styling', 'digiconsent' ); ?></h2>
	<div class="digiconsent-form-wrapper">

		<!-- Reject Button -->
		<div class="digiconsent-form-row">
			<label><?php esc_html_e( 'Reject Button', 'digiconsent' ); ?></label>
			<div class="digiconsent-button-color-tabs">
				<div class="digiconsent-color-tabs-nav">
					<button type="button" class="digiconsent-color-tab-btn active" data-target="reject-normal"><?php esc_html_e( 'Normal', 'digiconsent' ); ?></button>
					<button type="button" class="digiconsent-color-tab-btn" data-target="reject-hover"><?php esc_html_e( 'Hover', 'digiconsent' ); ?></button>
				</div>
				<div class="digiconsent-color-tabs-content">
					<div class="digiconsent-color-tab-pane active" data-pane="reject-normal">
						<div class="digiconsent-color-group">
							<div class="digiconsent-color-field">
								<label><?php esc_html_e( 'Background', 'digiconsent' ); ?></label>
								<div class="digiconsent-coloris-wrapper digicontent-no-flex">
									<div class="clr-field" style="color: <?php echo esc_attr( isset( $settings['reject_button_color'] ) ? $settings['reject_button_color'] : '#ffffff' ); ?>">
										<button type="button" aria-labelledby="clr-open-label"></button>
										<input type="text" name="digiconsent_settings[reject_button_color]" value="<?php echo esc_attr( isset( $settings['reject_button_color'] ) ? $settings['reject_button_color'] : '#ffffff' ); ?>" class="digiconsent-color-picker" data-default-color="#ffffff" data-alpha-enabled="true" data-coloris />
									</div>
									<button type="button" class="digiconsent-coloris-reset" title="<?php esc_attr_e( 'Reset to default', 'digiconsent' ); ?>" style="display: none;">↺</button>
								</div>
							</div>
							<div class="digiconsent-color-field">
								<label><?php esc_html_e( 'Text Color', 'digiconsent' ); ?></label>
								<div class="digiconsent-coloris-wrapper digicontent-no-flex">
									<div class="clr-field" style="color: <?php echo esc_attr( isset( $settings['reject_button_text_color'] ) ? $settings['reject_button_text_color'] : '#111827' ); ?>">
										<button type="button" aria-labelledby="clr-open-label"></button>
										<input type="text" name="digiconsent_settings[reject_button_text_color]" value="<?php echo esc_attr( isset( $settings['reject_button_text_color'] ) ? $settings['reject_button_text_color'] : '#111827' ); ?>" class="digiconsent-color-picker" data-default-color="#111827" data-coloris />
									</div>
									<button type="button" class="digiconsent-coloris-reset" title="<?php esc_attr_e( 'Reset to default', 'digiconsent' ); ?>" style="display: none;">↺</button>
								</div>
							</div>
						</div>
					</div>
					<div class="digiconsent-color-tab-pane" data-pane="reject-hover">
						<div class="digiconsent-color-group">
							<div class="digiconsent-color-field">
								<label><?php esc_html_e( 'Hover Background', 'digiconsent' ); ?></label>
								<div class="digiconsent-coloris-wrapper digicontent-no-flex">
									<div class="clr-field" style="color: <?php echo esc_attr( isset( $settings['reject_button_hover_color'] ) ? $settings['reject_button_hover_color'] : '#e9e9e9' ); ?>">
										<button type="button" aria-labelledby="clr-open-label"></button>
										<input type="text" name="digiconsent_settings[reject_button_hover_color]" value="<?php echo esc_attr( isset( $settings['reject_button_hover_color'] ) ? $settings['reject_button_hover_color'] : '#e9e9e9' ); ?>" class="digiconsent-color-picker" data-default-color="#e9e9e9" data-alpha-enabled="true" data-coloris />
									</div>
									<button type="button" class="digiconsent-coloris-reset" title="<?php esc_attr_e( 'Reset to default', 'digiconsent' ); ?>" style="display: none;">↺</button>
								</div>
							</div>
							<div class="digiconsent-color-field">
								<label><?php esc_html_e( 'Hover Text Color', 'digiconsent' ); ?></label>
								<div class="digiconsent-coloris-wrapper digicontent-no-flex">
									<div class="clr-field" style="color: <?php echo esc_attr( isset( $settings['reject_button_hover_text_color'] ) ? $settings['reject_button_hover_text_color'] : '#111827' ); ?>">
										<button type="button" aria-labelledby="clr-open-label"></button>
										<input type="text" name="digiconsent_settings[reject_button_hover_text_color]" value="<?php echo esc_attr( isset( $settings['reject_button_hover_text_color'] ) ? $settings['reject_button_hover_text_color'] : '#111827' ); ?>" class="digiconsent-color-picker" data-default-color="#111827" data-coloris />
									</div>
									<button type="button" class="digiconsent-coloris-reset" title="<?php esc_attr_e( 'Reset to default', 'digiconsent' ); ?>" style="display: none;">↺</button>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

		<!-- Settings Button -->
		<div class="digiconsent-form-row">
			<label><?php esc_html_e( 'Settings Button', 'digiconsent' ); ?></label>
			<div class="digiconsent-button-color-tabs">
				<div class="digiconsent-color-tabs-nav">
					<button type="button" class="digiconsent-color-tab-btn active" data-target="settings-normal"><?php esc_html_e( 'Normal', 'digiconsent' ); ?></button>
					<button type="button" class="digiconsent-color-tab-btn" data-target="settings-hover"><?php esc_html_e( 'Hover', 'digiconsent' ); ?></button>
				</div>
				<div class="digiconsent-color-tabs-content">
					<div class="digiconsent-color-tab-pane active" data-pane="settings-normal">
						<div class="digiconsent-color-group">
							<div class="digiconsent-color-field">
								<label><?php esc_html_e( 'Background', 'digiconsent' ); ?></label>
								<div class="digiconsent-coloris-wrapper digicontent-no-flex">
									<div class="clr-field" style="color: <?php echo esc_attr( isset( $settings['settings_button_color'] ) ? $settings['settings_button_color'] : '#ffffff' ); ?>">
										<button type="button" aria-labelledby="clr-open-label"></button>
										<input type="text" name="digiconsent_settings[settings_button_color]" value="<?php echo esc_attr( isset( $settings['settings_button_color'] ) ? $settings['settings_button_color'] : '#ffffff' ); ?>" class="digiconsent-color-picker" data-default-color="#ffffff" data-alpha-enabled="true" data-coloris />
									</div>
									<button type="button" class="digiconsent-coloris-reset" title="<?php esc_attr_e( 'Reset to default', 'digiconsent' ); ?>" style="display: none;">↺</button>
								</div>
							</div>
							<div class="digiconsent-color-field">
								<label><?php esc_html_e( 'Text Color', 'digiconsent' ); ?></label>
								<div class="digiconsent-coloris-wrapper digicontent-no-flex">
									<div class="clr-field" style="color: <?php echo esc_attr( isset( $settings['settings_button_text_color'] ) ? $settings['settings_button_text_color'] : '#111827' ); ?>">
										<button type="button" aria-labelledby="clr-open-label"></button>
										<input type="text" name="digiconsent_settings[settings_button_text_color]" value="<?php echo esc_attr( isset( $settings['settings_button_text_color'] ) ? $settings['settings_button_text_color'] : '#111827' ); ?>" class="digiconsent-color-picker" data-default-color="#111827" data-coloris />
									</div>
									<button type="button" class="digiconsent-coloris-reset" title="<?php esc_attr_e( 'Reset to default', 'digiconsent' ); ?>" style="display: none;">↺</button>
								</div>
							</div>
						</div>
					</div>
					<div class="digiconsent-color-tab-pane" data-pane="settings-hover">
						<div class="digiconsent-color-group">
							<div class="digiconsent-color-field">
								<label><?php esc_html_e( 'Hover Background', 'digiconsent' ); ?></label>
								<div class="digiconsent-coloris-wrapper digicontent-no-flex">
									<div class="clr-field" style="color: <?php echo esc_attr( isset( $settings['settings_button_hover_color'] ) ? $settings['settings_button_hover_color'] : '#e9e9e9' ); ?>">
										<button type="button" aria-labelledby="clr-open-label"></button>
										<input type="text" name="digiconsent_settings[settings_button_hover_color]" value="<?php echo esc_attr( isset( $settings['settings_button_hover_color'] ) ? $settings['settings_button_hover_color'] : '#e9e9e9' ); ?>" class="digiconsent-color-picker" data-default-color="#e9e9e9" data-alpha-enabled="true" data-coloris />
									</div>
									<button type="button" class="digiconsent-coloris-reset" title="<?php esc_attr_e( 'Reset to default', 'digiconsent' ); ?>" style="display: none;">↺</button>
								</div>
							</div>
							<div class="digiconsent-color-field">
								<label><?php esc_html_e( 'Hover Text Color', 'digiconsent' ); ?></label>
								<div class="digiconsent-coloris-wrapper digicontent-no-flex">
									<div class="clr-field" style="color: <?php echo esc_attr( isset( $settings['settings_button_hover_text_color'] ) ? $settings['settings_button_hover_text_color'] : '#111827' ); ?>">
										<button type="button" aria-labelledby="clr-open-label"></button>
										<input type="text" name="digiconsent_settings[settings_button_hover_text_color]" value="<?php echo esc_attr( isset( $settings['settings_button_hover_text_color'] ) ? $settings['settings_button_hover_text_color'] : '#111827' ); ?>" class="digiconsent-color-picker" data-default-color="#111827" data-coloris />
									</div>
									<button type="button" class="digiconsent-coloris-reset" title="<?php esc_attr_e( 'Reset to default', 'digiconsent' ); ?>" style="display: none;">↺</button>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

		<!-- Accept Button -->
		<div class="digiconsent-form-row">
			<label><?php esc_html_e( 'Accept Button', 'digiconsent' ); ?></label>
			<div class="digiconsent-button-color-tabs">
				<div class="digiconsent-color-tabs-nav">
					<button type="button" class="digiconsent-color-tab-btn active" data-target="accept-normal"><?php esc_html_e( 'Normal', 'digiconsent' ); ?></button>
					<button type="button" class="digiconsent-color-tab-btn" data-target="accept-hover"><?php esc_html_e( 'Hover', 'digiconsent' ); ?></button>
				</div>
				<div class="digiconsent-color-tabs-content">
					<div class="digiconsent-color-tab-pane active" data-pane="accept-normal">
						<div class="digiconsent-color-group">
							<div class="digiconsent-color-field">
								<label><?php esc_html_e( 'Background', 'digiconsent' ); ?></label>
								<div class="digiconsent-coloris-wrapper digicontent-no-flex">
									<div class="clr-field" style="color: <?php echo esc_attr( isset( $settings['accept_button_color'] ) ? $settings['accept_button_color'] : '#3ca47d' ); ?>">
										<button type="button" aria-labelledby="clr-open-label"></button>
										<input type="text" name="digiconsent_settings[accept_button_color]" value="<?php echo esc_attr( isset( $settings['accept_button_color'] ) ? $settings['accept_button_color'] : '#3ca47d' ); ?>" class="digiconsent-color-picker" data-default-color="#3ca47d" data-alpha-enabled="true" data-coloris />
									</div>
									<button type="button" class="digiconsent-coloris-reset" title="<?php esc_attr_e( 'Reset to default', 'digiconsent' ); ?>" style="display: none;">↺</button>
								</div>
							</div>
							<div class="digiconsent-color-field">
								<label><?php esc_html_e( 'Text Color', 'digiconsent' ); ?></label>
								<div class="digiconsent-coloris-wrapper digicontent-no-flex">
									<div class="clr-field" style="color: <?php echo esc_attr( isset( $settings['accept_button_text_color'] ) ? $settings['accept_button_text_color'] : '#FFFFFF' ); ?>">
										<button type="button" aria-labelledby="clr-open-label"></button>
										<input type="text" name="digiconsent_settings[accept_button_text_color]" value="<?php echo esc_attr( isset( $settings['accept_button_text_color'] ) ? $settings['accept_button_text_color'] : '#FFFFFF' ); ?>" class="digiconsent-color-picker" data-default-color="#FFFFFF" data-coloris />
									</div>
									<button type="button" class="digiconsent-coloris-reset" title="<?php esc_attr_e( 'Reset to default', 'digiconsent' ); ?>" style="display: none;">↺</button>
								</div>
							</div>
						</div>
					</div>
					<div class="digiconsent-color-tab-pane" data-pane="accept-hover">
						<div class="digiconsent-color-group">
							<div class="digiconsent-color-field">
								<label><?php esc_html_e( 'Hover Background', 'digiconsent' ); ?></label>
								<div class="digiconsent-coloris-wrapper digicontent-no-flex">
									<div class="clr-field" style="color: <?php echo esc_attr( isset( $settings['accept_button_hover_color'] ) ? $settings['accept_button_hover_color'] : '#64748b' ); ?>">
										<button type="button" aria-labelledby="clr-open-label"></button>
										<input type="text" name="digiconsent_settings[accept_button_hover_color]" value="<?php echo esc_attr( isset( $settings['accept_button_hover_color'] ) ? $settings['accept_button_hover_color'] : '#64748b' ); ?>" class="digiconsent-color-picker" data-default-color="#64748b" data-alpha-enabled="true" data-coloris />
									</div>
									<button type="button" class="digiconsent-coloris-reset" title="<?php esc_attr_e( 'Reset to default', 'digiconsent' ); ?>" style="display: none;">↺</button>
								</div>
							</div>
							<div class="digiconsent-color-field">
								<label><?php esc_html_e( 'Hover Text Color', 'digiconsent' ); ?></label>
								<div class="digiconsent-coloris-wrapper digicontent-no-flex">
									<div class="clr-field" style="color: <?php echo esc_attr( isset( $settings['accept_button_hover_text_color'] ) ? $settings['accept_button_hover_text_color'] : '#FFFFFF' ); ?>">
										<button type="button" aria-labelledby="clr-open-label"></button>
										<input type="text" name="digiconsent_settings[accept_button_hover_text_color]" value="<?php echo esc_attr( isset( $settings['accept_button_hover_text_color'] ) ? $settings['accept_button_hover_text_color'] : '#FFFFFF' ); ?>" class="digiconsent-color-picker" data-default-color="#FFFFFF" data-coloris />
									</div>
									<button type="button" class="digiconsent-coloris-reset" title="<?php esc_attr_e( 'Reset to default', 'digiconsent' ); ?>" style="display: none;">↺</button>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

	</div>
</div>

<div class="digiconsent-form-section">
	<h2><?php esc_html_e( 'Animation', 'digiconsent' ); ?></h2>
	<div class="digiconsent-form-wrapper">
		<div class="digiconsent-form-row">
			<label><?php esc_html_e( 'Animation Type', 'digiconsent' ); ?></label>
			<select name="digiconsent_settings[animation_type]">
				<option value="slide" <?php selected( isset( $settings['animation_type'] ) ? $settings['animation_type'] : 'slide', 'slide' ); ?>><?php esc_html_e( 'Slide', 'digiconsent' ); ?></option>
				<option value="fade" <?php selected( isset( $settings['animation_type'] ) ? $settings['animation_type'] : 'slide', 'fade' ); ?>><?php esc_html_e( 'Fade', 'digiconsent' ); ?></option>
				<option value="zoom" <?php selected( isset( $settings['animation_type'] ) ? $settings['animation_type'] : 'slide', 'zoom' ); ?>><?php esc_html_e( 'Zoom', 'digiconsent' ); ?></option>
				<option value="none" <?php selected( isset( $settings['animation_type'] ) ? $settings['animation_type'] : 'slide', 'none' ); ?>><?php esc_html_e( 'None', 'digiconsent' ); ?></option>
			</select>
		</div>

		<div class="digiconsent-form-row<?php echo ( ! isset( $settings['animation_type'] ) || $settings['animation_type'] !== 'none' ) ? ' digiconsent-field-visible' : ''; ?>" data-show-when="animation_type" data-show-value="none">
			<label><?php esc_html_e( 'Animation Speed (ms)', 'digiconsent' ); ?></label>
			<input type="number" name="digiconsent_settings[animation_speed]" value="<?php echo esc_attr( isset( $settings['animation_speed'] ) ? $settings['animation_speed'] : '400' ); ?>" min="0" max="2000" step="100" class="small-text" />
		</div>
	</div>
</div>

<div class="digiconsent-form-section">
	<h2><?php esc_html_e( 'Logo', 'digiconsent' ); ?></h2>
	<div class="digiconsent-form-wrapper">
		<div class="digiconsent-form-row digiconsent-toggle-wrapper">
			<div class="digiconsent-toggle-caption digicontent-no-flex">
				<label for="digiconsent_settings[show_logo]"><?php esc_html_e( 'Show Logo', 'digiconsent' ); ?></label>
			</div>
			<div class="digiconsent-field-wrap">
				<label class="digiconsent-toggle-switch">
					<input type="checkbox" id="digiconsent_settings[show_logo]" name="digiconsent_settings[show_logo]" value="1" <?php checked( isset( $settings['show_logo'] ) ? $settings['show_logo'] : true ); ?> />
					<span class="digiconsent-toggle-slider"></span>
				</label>
			</div>
		</div>

		<div class="digiconsent-form-row digiconsent-logo-upload-field<?php echo ( ! isset( $settings['show_logo'] ) || ! empty( $settings['show_logo'] ) ) ? ' digiconsent-field-visible' : ''; ?>" data-show-when="show_logo" data-show-value="1">
			<label><?php esc_html_e( 'Logo', 'digiconsent' ); ?></label>
			<div class="digiconsent-field-wrap">
				<div class="digiconsent-media-upload-wrapper">
					<?php
					$default_logo = DIGICONSENT_PLUGIN_URL . 'assets/images/cookies.svg';
					$logo_url = isset( $settings['logo_url'] ) && ! empty( $settings['logo_url'] ) ? $settings['logo_url'] : $default_logo;
					?>
					<input type="hidden" name="digiconsent_settings[logo_url]" id="digiconsent_logo_url" value="<?php echo esc_attr( $logo_url ); ?>" />
					<div class="digiconsent-media-preview" id="digiconsent_logo_preview">
						<img src="<?php echo esc_url( $logo_url ); ?>" alt="<?php esc_attr_e( 'Logo Preview', 'digiconsent' ); ?>" />
					</div>
					<div class="digiconsent-media-buttons">
						<button type="button" class="button digiconsent-upload-media-btn" data-target="digiconsent_logo_url" data-preview="digiconsent_logo_preview">
							<?php esc_html_e( 'Select Logo', 'digiconsent' ); ?>
						</button>
						<button type="button" class="button digiconsent-reset-media-btn" data-target="digiconsent_logo_url" data-preview="digiconsent_logo_preview" data-default="<?php echo esc_attr( $default_logo ); ?>">
							<?php esc_html_e( 'Reset to Default', 'digiconsent' ); ?>
						</button>
					</div>
				</div>
			</div>
		</div>

		<div class="digiconsent-form-row digiconsent-logo-width-field<?php echo ( ! isset( $settings['show_logo'] ) || ! empty( $settings['show_logo'] ) ) ? ' digiconsent-field-visible' : ''; ?>" data-show-when="show_logo" data-show-value="1">
			<label><?php esc_html_e( 'Logo Width', 'digiconsent' ); ?></label>
			<div class="digiconsent-field-wrap">
				<input type="text" name="digiconsent_settings[logo_width]" value="<?php echo esc_attr( isset( $settings['logo_width'] ) ? $settings['logo_width'] : '100px' ); ?>" placeholder="100px" class="regular-text" />
				<p class="description"><?php esc_html_e( 'Enter a value with unit (e.g., 100px, 10rem, 50%)', 'digiconsent' ); ?></p>
			</div>
		</div>

		<div class="digiconsent-form-row digiconsent-logo-height-field<?php echo ( ! isset( $settings['show_logo'] ) || ! empty( $settings['show_logo'] ) ) ? ' digiconsent-field-visible' : ''; ?>" data-show-when="show_logo" data-show-value="1">
			<label><?php esc_html_e( 'Logo Height', 'digiconsent' ); ?></label>
			<div class="digiconsent-field-wrap">
				<input type="text" name="digiconsent_settings[logo_height]" value="<?php echo esc_attr( isset( $settings['logo_height'] ) ? $settings['logo_height'] : '64px' ); ?>" placeholder="64px" class="regular-text" />
				<p class="description"><?php esc_html_e( 'Enter a value with unit (e.g., 64px, auto)', 'digiconsent' ); ?></p>
			</div>
		</div>
	</div>
</div>
