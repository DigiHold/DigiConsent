<?php
/**
 * Promo Cards Partial
 *
 * phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
 *
 * Local template variables don't need prefixing.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$is_pro_active = defined( 'DIGICONSENT_PRO_VERSION' ) || class_exists( 'DigiConsent_Pro' );
?>

<?php if ( ! $is_pro_active ) : ?>
	<!-- DigiConsent Pro Promo -->
	<div class="digiconsent-admin-section digiconsent-promo-section">
		<div class="digiconsent-promo-badge">
			<div class="digiconsent-promo-badge-inner">
				<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512" width="14" height="14" fill="currentColor"><path d="M309.5-18.9c-4.1-8-12.4-13.1-21.4-13.1s-17.3 5.1-21.4 13.1L193.1 125.3 33.2 150.7c-8.9 1.4-16.3 7.7-19.1 16.3s-.5 18 5.8 24.4l114.4 114.5-25.2 159.9c-1.4 8.9 2.3 17.9 9.6 23.2s16.9 6.1 25 2L288.1 417.6 432.4 491c8 4.1 17.7 3.3 25-2s11-14.2 9.6-23.2L441.7 305.9 556.1 191.4c6.4-6.4 8.6-15.8 5.8-24.4s-10.1-14.9-19.1-16.3L383 125.3 309.5-18.9z"/></svg>
				<span><?php esc_html_e( 'Pro Features', 'digiconsent' ); ?></span>
			</div>
		</div>

		<h3 class="digiconsent-promo-title"><?php esc_html_e( 'Unlock DigiConsent Pro', 'digiconsent' ); ?></h3>
		<p class="digiconsent-promo-subtitle"><?php esc_html_e( 'Advanced features for professionals who demand more control', 'digiconsent' ); ?></p>

		<div class="digiconsent-promo-features">
			<div class="digiconsent-promo-feature">
				<svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
					<circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"/>
					<path d="M8 12L11 15L16 9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
				</svg>
				<span><?php esc_html_e( 'Geo-Location Targeting (EU, Countries, US States)', 'digiconsent' ); ?></span>
			</div>
			<div class="digiconsent-promo-feature">
				<svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
					<circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"/>
					<path d="M8 12L11 15L16 9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
				</svg>
				<span><?php esc_html_e( 'Different Banner Configurations Per Country/Region', 'digiconsent' ); ?></span>
			</div>
			<div class="digiconsent-promo-feature">
				<svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
					<circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"/>
					<path d="M8 12L11 15L16 9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
				</svg>
				<span><?php esc_html_e( 'Advanced Behavior Controls & Display Triggers', 'digiconsent' ); ?></span>
			</div>
			<div class="digiconsent-promo-feature">
				<svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
					<circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"/>
					<path d="M8 12L11 15L16 9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
				</svg>
				<span><?php esc_html_e( 'iFrame Blocker for YouTube, Vimeo & Maps', 'digiconsent' ); ?></span>
			</div>
			<div class="digiconsent-promo-feature">
				<svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
					<circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"/>
					<path d="M8 12L11 15L16 9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
				</svg>
				<span><?php esc_html_e( 'Geographic distribution reports and insights', 'digiconsent' ); ?></span>
			</div>
		</div>

		<div class="digiconsent-promo-actions">
			<a href="https://digihold.me/pricing/" target="_blank" class="digiconsent-button digiconsent-button-primary">
				<span><?php esc_html_e( 'Upgrade to Pro', 'digiconsent' ); ?></span>
				<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="1em" height="1em" fill="currentColor"><path d="M505 273c9.4-9.4 9.4-24.6 0-33.9L369 103c-9.4-9.4-24.6-9.4-33.9 0s-9.4 24.6 0 33.9l95 95L24 232c-13.3 0-24 10.7-24 24s10.7 24 24 24l406.1 0-95 95c-9.4 9.4-9.4 24.6 0 33.9s24.6 9.4 33.9 0L505 273z"/></svg>
			</a>
		</div>
	</div>
<?php endif; ?>

<!-- Resources Section -->
<div class="digiconsent-admin-section digiconsent-resources-section">
	<div class="digiconsent-section-header">
		<h2><?php esc_html_e( 'Resources', 'digiconsent' ); ?></h2>
	</div>

	<div class="digiconsent-resources-container">
		<div class="digiconsent-resource-card">
			<div class="digiconsent-resource-title">
				<div class="digiconsent-resource-icon">
					<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" width="24" height="24" fill="#3ca47d"><path d="M0 64C0 28.7 28.7 0 64 0L400 0c26.5 0 48 21.5 48 48l0 320c0 20.9-13.4 38.7-32 45.3l0 66.7 16 0c8.8 0 16 7.2 16 16s-7.2 16-16 16L64 512c-35.3 0-64-28.7-64-64l0 0 0-384zM64 416c-17.7 0-32 14.3-32 32s14.3 32 32 32l320 0 0-64-320 0zM32 392.6c9.4-5.4 20.3-8.6 32-8.6l336 0c8.8 0 16-7.2 16-16l0-320c0-8.8-7.2-16-16-16L64 32C46.3 32 32 46.3 32 64l0 328.6zM144 128l192 0c8.8 0 16 7.2 16 16s-7.2 16-16 16l-192 0c-8.8 0-16-7.2-16-16s7.2-16 16-16zm0 96l192 0c8.8 0 16 7.2 16 16s-7.2 16-16 16l-192 0c-8.8 0-16-7.2-16-16s7.2-16 16-16z"/></svg>
				</div>
				<h3><?php esc_html_e( 'Documentation', 'digiconsent' ); ?></h3>
			</div>
			<div class="digiconsent-resource-content">
				<p><?php esc_html_e( 'Step-by-step guides to help you get the most out of DigiConsent.', 'digiconsent' ); ?></p>
				<div class="digiconsent-link-wrapper">
					<a href="https://digihold.me/docs/digiconsent/" target="_blank" class="digiconsent-link">
						<span><?php esc_html_e( 'View Documentation', 'digiconsent' ); ?></span>
						<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="1em" height="1em"><path d="M505 273c9.4-9.4 9.4-24.6 0-33.9L369 103c-9.4-9.4-24.6-9.4-33.9 0s-9.4 24.6 0 33.9l95 95L24 232c-13.3 0-24 10.7-24 24s10.7 24 24 24l406.1 0-95 95c-9.4 9.4-9.4 24.6 0 33.9s24.6 9.4 33.9 0L505 273z"/></svg>
					</a>
				</div>
			</div>
		</div>

		<div class="digiconsent-resource-card">
			<div class="digiconsent-resource-title">
				<div class="digiconsent-resource-icon">
					<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="24" height="24" fill="#3ca47d"><path d="M32 256C32 132.3 132.3 32 256 32s224 100.3 224 224l0 144.1c0 26.5-21.5 48-48 48l-82.7-.1c-6.6-18.6-24.4-32-45.3-32l-64 0c-26.5 0-48 21.5-48 48s21.5 48 48 48l64 0c20.9 0 38.7-13.4 45.3-32l82.7 .1c44.2 0 80.1-35.8 80.1-80L512 256C512 114.6 397.4 0 256 0S0 114.6 0 256l0 48c0 8.8 7.2 16 16 16s16-7.2 16-16l0-48zM320 464c0 8.8-7.2 16-16 16l-64 0c-8.8 0-16-7.2-16-16s7.2-16 16-16l64 0c8.8 0 16 7.2 16 16zM144 224l16 0 0 128-16 0c-26.5 0-48-21.5-48-48l0-32c0-26.5 21.5-48 48-48zM64 272l0 32c0 44.2 35.8 80 80 80l16 0c17.7 0 32-14.3 32-32l0-128c0-17.7-14.3-32-32-32l-16 0c-44.2 0-80 35.8-80 80zm288-48l16 0c26.5 0 48 21.5 48 48l0 32c0 26.5-21.5 48-48 48l-16 0 0-128zm16-32l-16 0c-17.7 0-32 14.3-32 32l0 128c0 17.7 14.3 32 32 32l16 0c44.2 0 80-35.8 80-80l0-32c0-44.2-35.8-80-80-80z"/></svg>
				</div>
				<h3><?php esc_html_e( 'Expert Support', 'digiconsent' ); ?></h3>
			</div>
			<div class="digiconsent-resource-content">
				<p><?php esc_html_e( 'Get help from our support team and community.', 'digiconsent' ); ?></p>
				<div class="digiconsent-link-wrapper">
					<a href="https://digihold.me/contact/" target="_blank" class="digiconsent-link">
						<span><?php esc_html_e( 'Get Support', 'digiconsent' ); ?></span>
						<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="1em" height="1em"><path d="M505 273c9.4-9.4 9.4-24.6 0-33.9L369 103c-9.4-9.4-24.6-9.4-33.9 0s-9.4 24.6 0 33.9l95 95L24 232c-13.3 0-24 10.7-24 24s10.7 24 24 24l406.1 0-95 95c-9.4 9.4-9.4 24.6 0 33.9s24.6 9.4 33.9 0L505 273z"/></svg>
					</a>
				</div>
			</div>
		</div>

		<div class="digiconsent-resource-card">
			<div class="digiconsent-resource-title">
				<div class="digiconsent-resource-icon">
					<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512" width="24" height="24" fill="#3ca47d"><path d="M226.5 168.8L287.9 42.3l61.4 126.5c4.6 9.5 13.6 16.1 24.1 17.7l137.4 20.3-99.8 98.8c-7.4 7.3-10.8 17.8-9 28.1l23.5 139.5L303 407.7c-9.4-5-20.7-5-30.2 0L150.2 473.2l23.5-139.5c1.7-10.3-1.6-20.7-9-28.1L65 206.8l137.4-20.3c10.5-1.5 19.5-8.2 24.1-17.7zM424.9 509.1c8.1 4.3 17.9 3.7 25.3-1.7s11.2-14.5 9.7-23.5L433.6 328.4 544.8 218.2c6.5-6.4 8.7-15.9 5.9-24.5s-10.3-14.9-19.3-16.3L378.1 154.8 309.5 13.5C305.5 5.2 297.1 0 287.9 0s-17.6 5.2-21.6 13.5L197.7 154.8 44.5 177.5c-9 1.3-16.5 7.6-19.3 16.3s-.5 18.1 5.9 24.5L142.2 328.4 116 483.9c-1.5 9 2.2 18.1 9.7 23.5s17.3 6 25.3 1.7l137-73.2 137 73.2z"/></svg>
				</div>
				<h3><?php esc_html_e( 'Leave a Review', 'digiconsent' ); ?></h3>
			</div>
			<div class="digiconsent-resource-content">
				<p><?php esc_html_e( 'Enjoying DigiConsent? Show your support by leaving a review.', 'digiconsent' ); ?></p>
				<div class="digiconsent-link-wrapper">
					<a href="https://wordpress.org/support/plugin/digiconsent/reviews/#new-post" target="_blank" class="digiconsent-link">
						<span><?php esc_html_e( 'Write a Review', 'digiconsent' ); ?></span>
						<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="1em" height="1em"><path d="M505 273c9.4-9.4 9.4-24.6 0-33.9L369 103c-9.4-9.4-24.6-9.4-33.9 0s-9.4 24.6 0 33.9l95 95L24 232c-13.3 0-24 10.7-24 24s10.7 24 24 24l406.1 0-95 95c-9.4 9.4-9.4 24.6 0 33.9s24.6 9.4 33.9 0L505 273z"/></svg>
					</a>
				</div>
			</div>
		</div>

		<div class="digiconsent-resource-card">
			<div class="digiconsent-resource-title">
				<div class="digiconsent-resource-icon">
					<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" width="24" height="24" fill="#3ca47d"><path d="M80 299.3V512H196V299.3h86.5l18-97.8H196V166.9c0-51.7 20.3-71.5 72.7-71.5c16.3 0 29.4 .4 37 1.2V7.9C291.4 4 256.4 0 236.2 0C129.3 0 80 50.5 80 159.4v42.1H14v97.8H80z"/></svg>
				</div>
				<h3><?php esc_html_e( 'Community', 'digiconsent' ); ?></h3>
			</div>
			<div class="digiconsent-resource-content">
				<p><?php esc_html_e( 'Join our community and connect with other users.', 'digiconsent' ); ?></p>
				<div class="digiconsent-link-wrapper">
					<a href="https://www.facebook.com/groups/digihold" target="_blank" class="digiconsent-link">
						<span><?php esc_html_e( 'Join Community', 'digiconsent' ); ?></span>
						<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="1em" height="1em"><path d="M505 273c9.4-9.4 9.4-24.6 0-33.9L369 103c-9.4-9.4-24.6-9.4-33.9 0s-9.4 24.6 0 33.9l95 95L24 232c-13.3 0-24 10.7-24 24s10.7 24 24 24l406.1 0-95 95c-9.4 9.4-9.4 24.6 0 33.9s24.6 9.4 33.9 0L505 273z"/></svg>
					</a>
				</div>
			</div>
		</div>
	</div>
</div>
