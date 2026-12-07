<?php
/**
 * Cookie Banner Template
 *
 * Variables are extracted from $args in load_template() call.
 *
 * phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$layout          = isset( $settings['layout'] ) ? $settings['layout'] : 'bottom';
$position        = isset( $settings['position'] ) ? $settings['position'] : 'center';
$animation_type  = isset( $settings['animation_type'] ) ? $settings['animation_type'] : 'slide';
$pre_heading_text = isset( $settings['pre_heading_text'] ) ? $settings['pre_heading_text'] : __( 'Hi there!', 'digiconsent' );
$heading_text    = isset( $settings['heading_text'] ) ? $settings['heading_text'] : __( 'We\'re the cookies!', 'digiconsent' );
$description     = isset( $settings['description_text'] ) ? $settings['description_text'] : __( 'We need to know if we can keep you company during this visit. We are useful for making this site work.', 'digiconsent' );
$show_logo       = isset( $settings['show_logo'] ) ? $settings['show_logo'] : false;
$logo_url        = isset( $settings['logo_url'] ) ? $settings['logo_url'] : '';
$categories      = isset( $settings['cookie_categories'] ) ? $settings['cookie_categories'] : array();
$privacy_page_id = isset( $settings['privacy_policy_page'] ) ? absint( $settings['privacy_policy_page'] ) : 0;
// Multilingual sites (WPML, Polylang): link the privacy page in the current language when a translation exists.
$privacy_page_id = $privacy_page_id ? absint( apply_filters( 'wpml_object_id', $privacy_page_id, 'page', true ) ) : 0; // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Hook of WPML and Polylang.
$privacy_text    = isset( $settings['privacy_policy_text'] ) ? $settings['privacy_policy_text'] : __( 'Privacy Policy', 'digiconsent' );
$hero_media_type = isset( $settings['hero_media_type'] ) ? $settings['hero_media_type'] : '';
$hero_media_url  = isset( $settings['hero_media_url'] ) ? $settings['hero_media_url'] : '';
$hero_video_loop = isset( $settings['hero_video_loop'] ) ? $settings['hero_video_loop'] : true;
$hero_video_muted = isset( $settings['hero_video_muted'] ) ? $settings['hero_video_muted'] : true;
$hero_video_show_sound_button = isset( $settings['hero_video_show_sound_button'] ) ? $settings['hero_video_show_sound_button'] : true;

$layout_class = 'digiconsent-layout-' . $layout;
if ( 'side' === $layout ) {
	$layout_class .= ' digiconsent-position-' . $position;
	$layout_class .= ' digiconsent-align-' . $position;
}

$animation_class = 'none' !== $animation_type ? 'digiconsent-animation-' . $animation_type : '';
?>

<div id="digiconsent-cookie-banner" class="digiconsent-banner <?php echo esc_attr( $layout_class ); ?> <?php echo esc_attr( $animation_class ); ?><?php echo ( ! empty( $hero_media_url ) && ( 'image' === $hero_media_type || 'video' === $hero_media_type ) ) ? ' digiconsent-has-hero-media' : ''; ?>" role="dialog" aria-label="<?php esc_attr_e( 'Cookie Consent', 'digiconsent' ); ?>"<?php echo 'fullscreen' === $layout ? ' aria-modal="true"' : ''; ?>>
	<div class="digiconsent-banner-overlay"></div>
	<div class="digiconsent-banner-container">
		<div class="digiconsent-banner-inner">
			<?php if ( ! empty( $hero_media_url ) && ( 'image' === $hero_media_type || 'video' === $hero_media_type ) ) : ?>
				<div class="digiconsent-hero-media-wrapper">
					<?php if ( 'video' === $hero_media_type ) : ?>
						<video
							class="digiconsent-hero-video"
							src="<?php echo esc_url( $hero_media_url ); ?>"
							<?php
							if ( $hero_video_loop ) {
								echo 'loop ';
							}
							if ( $hero_video_muted ) {
								echo 'muted ';
							}
							?>
							playsinline
							autoplay
						></video>
						<?php if ( $hero_video_muted && $hero_video_show_sound_button ) : ?>
							<button type="button" class="digiconsent-video-sound-toggle" aria-label="<?php esc_attr_e( 'Toggle sound', 'digiconsent' ); ?>">
								<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none" class="digiconsent-sound-off-icon"><path d="M14.64 17.8257C14.5355 18.3206 14.1334 18.6661 13.5798 18.6661C13.1227 18.6661 12.7487 18.4666 12.3165 18.0594L7.67078 13.663C7.59597 13.5882 7.49625 13.5466 7.37158 13.5466H4.22177C2.89204 13.5466 2.11914 12.7737 2.11914 11.3692V7.34677C2.11914 6.68695 2.28771 6.16672 2.60482 5.80162L14.64 17.8257ZM14.6685 1.14691V12.5768L7.24933 5.16101H7.37158C7.49625 5.16101 7.59597 5.12778 7.67078 5.05298L12.3165 0.648249C12.7902 0.19946 13.106 0 13.5631 0C14.228 0 14.6685 0.515276 14.6685 1.14691Z" fill="white"></path><path d="M18.2422 19.7882C18.5165 20.0707 18.9736 20.0707 19.2478 19.7882C19.5221 19.5057 19.5221 19.0652 19.2478 18.7908L1.21338 0.76473C0.939113 0.490465 0.482028 0.482168 0.19946 0.76473C-0.0664865 1.03068 -0.0664865 1.49608 0.19946 1.76203L18.2422 19.7882Z" fill="white"></path></svg>
								<svg xmlns="http://www.w3.org/2000/svg" width="22" height="19" viewBox="0 0 22 19" fill="none" class="digiconsent-sound-on-icon" style="display: none;"><path d="M11.5055 18.6744C12.1538 18.6744 12.5943 18.2007 12.5943 17.5691V1.15524C12.5943 0.523618 12.1538 0.00834656 11.4889 0.00834656C11.0318 0.00834656 10.716 0.207806 10.2423 0.656591L5.59656 5.06133C5.52175 5.13611 5.42201 5.16937 5.29736 5.16937H2.14756C0.817827 5.16937 0.0449219 5.94227 0.0449219 7.3551V11.3775C0.0449219 12.7821 0.817827 13.555 2.14756 13.555H5.29736C5.42201 13.555 5.52175 13.5965 5.59656 13.6713L10.2423 18.0678C10.6744 18.475 11.0485 18.6744 11.5055 18.6744Z" fill="white"></path><path d="M15.0767 6.27852C15.4171 5.85358 16.0516 5.79319 16.3867 6.22231C17.8711 8.12279 17.8711 10.8772 16.3867 12.7777C16.0516 13.2068 15.4171 13.1464 15.0767 12.7215C14.7546 12.3194 14.8236 11.7401 15.1018 11.3065C15.8002 10.2183 15.8002 8.7817 15.1018 7.69348C14.8236 7.25992 14.7546 6.68058 15.0767 6.27852Z" fill="white"></path><path d="M18.5509 3.21057C18.9144 2.82506 19.5312 2.8231 19.8547 3.24274C22.6552 6.87518 22.6552 12.1248 19.8547 15.7573C19.5312 16.1769 18.9144 16.1749 18.5509 15.7894C18.2163 15.4346 18.2215 14.8835 18.5154 14.4943C20.7147 11.5821 20.7147 7.41787 18.5154 4.50569C18.2215 4.11654 18.2163 3.56536 18.5509 3.21057Z" fill="white"></path></svg>
							</button>
						<?php endif; ?>
					<?php else : ?>
						<img class="digiconsent-hero-image" src="<?php echo esc_url( $hero_media_url ); ?>" alt="<?php esc_attr_e( 'Banner hero', 'digiconsent' ); ?>" />
					<?php endif; ?>
					<?php if ( 'top' === $layout || 'bottom' === $layout ) : ?>
						<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 1440" class="digiconsent-hero-wave-side-divider" preserveAspectRatio="none"><path d="M282.8504,0C207.049,0,131.2476,0,55.4463,0-19.1012,201.0918-6.113,348.5675,22.1403,448.712c25.0286,88.7144,65.1904,151.4641,104.3454,322.0516,19.1734,83.5332,30.3542,159.1542,36.3946,206.9835,9.6002,76.0159,12.5374,131.8823,17.8376,236.8991,2.8432,56.3342,5.9907,133.2429,7.4802,225.3539,43.8862,0,87.7724,0,131.6587,0v-60c0-60,.0001-180,.0002-300,0-120,.0001-240,.0002-360,0-120,.0001-240,.0002-360,0-120,.0001-240,.0001-300V0s-37.0071,0-37.0071,0Z"/></svg>
					<?php endif; ?>
					<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320" class="digiconsent-hero-wave-divider" preserveAspectRatio="none"><path d="M0,288V91.3638C201.0919,26.9028,348.5676,38.1338,448.712,62.5644c88.7144,21.6422,151.4641,56.3701,322.0515,90.2275,83.5332,16.5793,159.1542,26.2473,206.9835,31.4705,76.0159,8.3013,131.8823,10.8411,236.8991,15.4242,56.3342,2.4585,133.2429,5.1802,225.3539,6.4682v113.8451H0v-32Z"></path></svg>
				</div>
			<?php endif; ?>
			<div class="digiconsent-banner-content">
				<div class="digiconsent-banner-title">
					<?php if ( ! empty( $pre_heading_text ) || ! empty( $heading_text ) ) : ?>
						<div class="digiconsent-banner-heading">
							<?php if ( ! empty( $pre_heading_text ) ) : ?>
								<span class="digiconsent-banner-pre-heading"><?php echo esc_html( $pre_heading_text ); ?></span>
							<?php endif; ?>
							<?php if ( ! empty( $heading_text ) ) : ?>
								<span class="digiconsent-banner-heading-text"><?php echo esc_html( $heading_text ); ?></span>
							<?php endif; ?>
						</div>
					<?php endif; ?>

					<?php if ( $show_logo && $logo_url ) : ?>
						<div class="digiconsent-banner-logo">
							<?php
							$logo_width  = isset( $settings['logo_width'] ) && ! empty( $settings['logo_width'] ) && 'auto' !== strtolower( $settings['logo_width'] ) ? $settings['logo_width'] : '';
							$logo_height = isset( $settings['logo_height'] ) && ! empty( $settings['logo_height'] ) && 'auto' !== strtolower( $settings['logo_height'] ) ? $settings['logo_height'] : '';
							?>
							<img src="<?php echo esc_url( $logo_url ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>"
								<?php
								if ( $logo_width ) {
									echo 'width="' . esc_attr( $logo_width ) . '" ';
								}
								if ( $logo_height ) {
									echo 'height="' . esc_attr( $logo_height ) . '" ';
								}
								?>
							/>
						</div>
					<?php endif; ?>
				</div>
				
				<?php if ( ! empty( $description ) ) : ?>
					<p>
						<?php echo wp_kses_post( $description ); ?>
						<?php if ( $privacy_page_id ) : ?>
							<a href="<?php echo esc_url( get_permalink( $privacy_page_id ) ); ?>" class="digiconsent-privacy-link" target="_blank"><?php echo esc_html( $privacy_text ); ?></a>
						<?php endif; ?>
					</p>
				<?php endif; ?>

				<?php if ( isset( $settings['show_policy_changelog'] ) && $settings['show_policy_changelog'] && ! empty( $settings['policy_changelog'] ) ) : ?>
					<div class="digiconsent-policy-changelog" data-requires-previous-consent="true" style="display: none;">
						<strong><?php esc_html_e( 'What\'s New:', 'digiconsent' ); ?></strong>
						<p><?php echo wp_kses_post( $settings['policy_changelog'] ); ?></p>
					</div>
				<?php endif; ?>
			</div>

			<?php if ( ( isset( $settings['show_reject_button'] ) && $settings['show_reject_button'] ) || ( isset( $settings['show_settings_button'] ) && $settings['show_settings_button'] ) || ( isset( $settings['show_accept_button'] ) && $settings['show_accept_button'] ) ) : ?>
				<div class="digiconsent-banner-actions">
					<?php if ( isset( $settings['show_reject_button'] ) && $settings['show_reject_button'] ) : ?>
						<button class="digiconsent-btn digiconsent-btn-reject" data-action="reject" aria-label="<?php echo esc_attr( isset( $settings['reject_button_text'] ) ? $settings['reject_button_text'] : __( 'No Thanks', 'digiconsent' ) ); ?>">
							<?php echo esc_html( isset( $settings['reject_button_text'] ) ? $settings['reject_button_text'] : __( 'No Thanks', 'digiconsent' ) ); ?>
						</button>
					<?php endif; ?>

					<?php if ( isset( $settings['show_settings_button'] ) && $settings['show_settings_button'] ) : ?>
						<button class="digiconsent-btn digiconsent-btn-settings" data-action="settings" aria-label="<?php echo esc_attr( isset( $settings['settings_button_text'] ) ? $settings['settings_button_text'] : __( 'Let Me Choose', 'digiconsent' ) ); ?>">
							<?php echo esc_html( isset( $settings['settings_button_text'] ) ? $settings['settings_button_text'] : __( 'Let Me Choose', 'digiconsent' ) ); ?>
						</button>
					<?php endif; ?>

					<?php if ( isset( $settings['show_accept_button'] ) && $settings['show_accept_button'] ) : ?>
						<button class="digiconsent-btn digiconsent-btn-accept" data-action="accept" aria-label="<?php echo esc_attr( isset( $settings['accept_button_text'] ) ? $settings['accept_button_text'] : __( 'Ok For Me', 'digiconsent' ) ); ?>">
							<?php echo esc_html( isset( $settings['accept_button_text'] ) ? $settings['accept_button_text'] : __( 'Ok For Me', 'digiconsent' ) ); ?>
						</button>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</div>
