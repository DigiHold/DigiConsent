<?php
/**
 * DigiConsent Review Notice
 *
 * Handles the admin notice asking users to leave a 5-star review after using the plugin for 15 days.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Manages review notice display and dismissal.
 */
class DigiConsent_Review_Notice {
	/**
	 * Singleton instance of the class.
	 *
	 * @var DigiConsent_Review_Notice|null
	 */
	private static $instance;

	/**
	 * Get singleton instance of the class.
	 *
	 * @return DigiConsent_Review_Notice Singleton instance.
	 */
	public static function instance() {
		if ( is_null( self::$instance ) ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor to initialize hooks.
	 */
	private function __construct() {
		// Set activation timestamp on plugin activation if not already set.
		if ( ! get_option( 'digiconsent_activation_timestamp' ) ) {
			update_option( 'digiconsent_activation_timestamp', time() );
		}

		add_action( 'admin_notices', array( $this, 'maybe_show_review_notice' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_scripts' ) );
		add_action( 'wp_ajax_digiconsent_dismiss_review_notice', array( $this, 'ajax_dismiss_review_notice' ) );
	}

	/**
	 * Maybe show the review notice based on plugin usage time and dismissal status.
	 */
	public function maybe_show_review_notice() {
		// Don't show on edit pages.
		$screen = get_current_screen();
		if ( $screen && in_array( $screen->base, array( 'post', 'post-new' ), true ) ) {
			return;
		}

		// Check if user has permanently dismissed the notice.
		if ( get_option( 'digiconsent_review_notice_dismissed' ) ) {
			return;
		}

		// Check if user has temporarily dismissed the notice.
		if ( get_transient( 'digiconsent_review_notice_dismissed_temporarily' ) ) {
			return;
		}

		// Get activation timestamp.
		$activation_timestamp = get_option( 'digiconsent_activation_timestamp' );

		// If no timestamp exists, set it now.
		if ( ! $activation_timestamp ) {
			$activation_timestamp = time();
			update_option( 'digiconsent_activation_timestamp', $activation_timestamp );
		}

		// Check if plugin has been active for at least 15 days.
		$fifteen_days = 15 * DAY_IN_SECONDS;
		if ( ( time() - $activation_timestamp ) < $fifteen_days ) {
			return;
		}

		// Display the review notice.
		?>
		<div class="notice digiconsent-review-notice">
			<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="80" height="80"><circle cx="256" cy="256" r="256" fill="#3ca47d"/><path d="M256.7687,138.9555c-.41-2.7673-2.511-5.0221-5.2783-5.432-11.3252-1.5886-22.8555.4612-33.0021,5.842l-37.9216,20.2419c-10.0953,5.3808-18.2434,13.8363-23.2654,24.1366l-18.8071,38.7415c-5.0221,10.3003-6.6619,21.9843-4.6633,33.2583l7.4306,42.4312c1.9986,11.3252,7.4818,21.6768,15.7323,29.6711l30.901,29.9273c8.2505,7.9943,18.7558,13.1188,30.0811,14.7074l42.5337,5.9957c11.3252,1.5886,22.8555-.4612,33.002-5.842l37.9216-20.2419c10.0954-5.3808,18.2434-13.8363,23.2654-24.1878l18.8071-38.6903c5.022-10.3003,6.6619-21.9843,4.6633-33.2583-.4612-2.716-2.716-4.7658-5.432-5.1758-26.3914-4.2021-47.5557-24.1366-53.5515-49.913-.9224-3.8947-4.0996-6.8669-8.0455-7.4818-27.98-4.4583-50.0668-26.6476-54.4226-54.7301h.0513ZM231.4022,198.6051c9.0567,0,16.3985,7.3419,16.3985,16.3985s-7.3419,16.3985-16.3985,16.3985-16.3985-7.3419-16.3985-16.3985,7.3419-16.3985,16.3985-16.3985ZM198.6051,296.9963c0-9.0567,7.3419-16.3985,16.3985-16.3985s16.3985,7.3419,16.3985,16.3985-7.3419,16.3985-16.3985,16.3985-16.3985-7.3419-16.3985-16.3985ZM313.3949,264.1993c9.0567,0,16.3985,7.3419,16.3985,16.3985s-7.3419,16.3985-16.3985,16.3985-16.3985-7.3419-16.3985-16.3985,7.3419-16.3985,16.3985-16.3985Z" fill="#fff"/></svg>
			<div class="digiconsent-review-content">
				<p class="digiconsent-review-text">
					<?php
					printf(
						/* translators: %1$s: Plugin review link */
						esc_html__( 'Do you like %2$sDigiConsent%3$s? Please consider leaving a 5-star review %4$s&#9733;&#9733;&#9733;&#9733;&#9733;%5$s on %6$sWordPress.org%7$s to help us spread the word!', 'digiconsent' ),
						'https://wordpress.org/support/plugin/digiconsent/reviews/#new-post',
						'<strong>',
						'</strong>',
						'<a href="https://wordpress.org/support/plugin/digiconsent/reviews/#new-post" target="_blank" rel="noopener noreferrer">',
						'</a>',
						'<a href="https://wordpress.org/support/plugin/digiconsent/reviews/#new-post" target="_blank" rel="noopener noreferrer">',
						'</a>'
					);
					?>
				</p>

				<p class="digiconsent-review-buttons">
					<a href="https://wordpress.org/support/plugin/digiconsent/reviews/#new-post" class="button digiconsent-leave-review" target="_blank">
						<?php esc_html_e( 'Leave a Review', 'digiconsent' ); ?>
					</a>
					<a href="#" class="button digiconsent-dismiss-review-notice" data-permanent="true">
						<?php esc_html_e( 'Already Done', 'digiconsent' ); ?>
					</a>
					<a href="#" class="button digiconsent-dismiss-review-notice digiconsent-later-review">
						<?php esc_html_e( 'Maybe Later', 'digiconsent' ); ?>
					</a>
				</p>
			</div>
		</div>
		<?php
	}

	/**
	 * Enqueue admin scripts and styles for the review notice.
	 */
	public function enqueue_admin_scripts() {
		// Enqueue CSS.
		wp_enqueue_style(
			'digiconsent-review-notice-css',
			DIGICONSENT_PLUGIN_URL . 'assets/css/review-notice.css',
			array(),
			DIGICONSENT_VERSION
		);

		// Enqueue JS.
		wp_enqueue_script(
			'digiconsent-review-notice-js',
			DIGICONSENT_PLUGIN_URL . 'assets/js/review-notice.js',
			array(),
			DIGICONSENT_VERSION,
			true
		);

		// Localize script with AJAX URL and nonce.
		wp_localize_script(
			'digiconsent-review-notice-js',
			'digiConsentReviewVars',
			array(
				'ajaxurl' => admin_url( 'admin-ajax.php' ),
				'nonce'   => wp_create_nonce( 'digiconsent_dismiss_review' ),
			)
		);
	}

	/**
	 * Handle AJAX request to dismiss the review notice.
	 */
	public function ajax_dismiss_review_notice() {
		// Verify nonce.
		if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'digiconsent_dismiss_review' ) ) {
			wp_send_json_error( 'Invalid nonce' );
		}

		$permanent = isset( $_POST['permanent'] ) && 'true' === $_POST['permanent'];

		if ( $permanent ) {
			// Permanently dismiss - sets option.
			update_option( 'digiconsent_review_notice_dismissed', true );
		} else {
			// Temporarily dismiss - reminds again after 30 days.
			set_transient( 'digiconsent_review_notice_dismissed_temporarily', true, 30 * DAY_IN_SECONDS );
		}

		wp_send_json_success();
	}
}
