<?php
/**
 * Shortcodes Class
 *
 * Handles all shortcodes for DigiConsent plugin.
 *
 * @package DigiConsent
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Shortcodes handler class.
 */
class DigiConsent_Shortcodes {

	/**
	 * Singleton instance.
	 *
	 * @var DigiConsent_Shortcodes|null
	 */
	private static $instance = null;

	/**
	 * Get singleton instance.
	 *
	 * @return DigiConsent_Shortcodes
	 */
	public static function get_instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor.
	 */
	private function __construct() {
		add_shortcode( 'digiconsent_cookie_list', array( $this, 'render_cookie_list' ) );
		add_shortcode( 'digiconsent_do_not_sell', array( $this, 'render_do_not_sell' ) );
		$this->register_do_not_sell_block();
	}

	/**
	 * The Do Not Sell or Share link: [digiconsent_do_not_sell text="..."].
	 *
	 * @param array|string $atts Shortcode attributes.
	 * @return string
	 */
	public function render_do_not_sell( $atts ) {
		$atts = shortcode_atts( array( 'text' => '' ), $atts, 'digiconsent_do_not_sell' );

		return DigiConsent::dns_link( sanitize_text_field( $atts['text'] ) );
	}

	/**
	 * The Do Not Sell or Share block, rendered by PHP so it always opens the panel of the current settings.
	 */
	private function register_do_not_sell_block() {
		wp_register_script(
			'digiconsent-block-do-not-sell',
			DIGICONSENT_PLUGIN_URL . 'assets/js/block-do-not-sell.js',
			array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-i18n' ),
			DIGICONSENT_VERSION,
			true
		);
		wp_set_script_translations( 'digiconsent-block-do-not-sell', 'digiconsent', DIGICONSENT_PLUGIN_DIR . 'languages' );

		// The editor shows the link text of the settings until the block gets its own.
		add_action(
			'enqueue_block_editor_assets',
			static function () {
				wp_add_inline_script( 'digiconsent-block-do-not-sell', 'window.digiconsentBlock = ' . wp_json_encode( array( 'text' => DigiConsent::dns_link_text() ) ) . ';', 'before' );
			}
		);

		register_block_type(
			DIGICONSENT_PLUGIN_DIR . 'blocks/do-not-sell',
			array(
				'render_callback' => static function ( $attributes ) {
					$text = isset( $attributes['text'] ) ? wp_strip_all_tags( $attributes['text'] ) : '';
					return '<p ' . get_block_wrapper_attributes() . '>' . DigiConsent::dns_link( $text ) . '</p>';
				},
			)
		);
	}

	/**
	 * Render cookie list shortcode.
	 *
	 * @param array $atts Shortcode attributes.
	 * @return string HTML output.
	 */
	public function render_cookie_list( $atts ) {
		$atts = shortcode_atts(
			array(
				'category'      => '',      // Specific category or empty for all.
				'show_provider' => 'true',
				'show_expiry'   => 'true',
				'class'         => '',
			),
			$atts,
			'digiconsent_cookie_list'
		);

		// Convert string booleans.
		$show_provider = filter_var( $atts['show_provider'], FILTER_VALIDATE_BOOLEAN );
		$show_expiry   = filter_var( $atts['show_expiry'], FILTER_VALIDATE_BOOLEAN );

		$settings   = DigiConsent::translate_default_texts( DigiConsent::get_cached_settings() );
		$categories = isset( $settings['cookie_categories'] ) ? $settings['cookie_categories'] : array();

		// Filter to specific category if requested.
		if ( ! empty( $atts['category'] ) ) {
			$requested_category = sanitize_key( $atts['category'] );
			if ( isset( $categories[ $requested_category ] ) ) {
				$categories = array( $requested_category => $categories[ $requested_category ] );
			} else {
				return '';
			}
		}

		$custom_class = ! empty( $atts['class'] ) ? ' ' . sanitize_html_class( $atts['class'] ) : '';

		ob_start();
		$this->render_table_layout( $categories, $show_provider, $show_expiry, $custom_class );
		return ob_get_clean();
	}

	/**
	 * Render table layout for cookie list.
	 *
	 * @param array  $categories    Cookie categories.
	 * @param bool   $show_provider Whether to show provider column.
	 * @param bool   $show_expiry   Whether to show expiry column.
	 * @param string $custom_class  Custom CSS class.
	 */
	private function render_table_layout( $categories, $show_provider, $show_expiry, $custom_class ) {
		$category_order = array( 'necessary', 'analytics', 'marketing', 'functional' );
		?>
		<div class="digiconsent-cookie-list digiconsent-cookie-list-table<?php echo esc_attr( $custom_class ); ?>">
			<?php
			foreach ( $category_order as $category_key ) {
				if ( ! isset( $categories[ $category_key ] ) ) {
					continue;
				}

				$category_data = $categories[ $category_key ];
				$is_enabled    = isset( $category_data['enabled'] ) ? $category_data['enabled'] : true;

				// Skip disabled categories (except necessary).
				if ( ! $is_enabled && 'necessary' !== $category_key ) {
					continue;
				}

				$cookies = DigiConsent_Cookie_Database::get_active_cookies( $category_key, $category_data );

				/**
				 * Filter to add custom cookies to shortcode output.
				 *
				 * @param array  $cookies       Current cookies array.
				 * @param string $category_key  Category key.
				 * @param array  $category_data Category settings.
				 */
				$cookies = apply_filters( 'digiconsent_shortcode_cookies', $cookies, $category_key, $category_data );

				if ( empty( $cookies ) ) {
					continue;
				}

				$category_name = isset( $category_data['name'] ) ? $category_data['name'] : ucfirst( $category_key );
				?>
				<div class="digiconsent-cookie-category">
					<h3 class="digiconsent-cookie-category-title"><?php echo esc_html( $category_name ); ?></h3>
					<?php if ( ! empty( $category_data['description'] ) ) : ?>
						<p class="digiconsent-cookie-category-desc"><?php echo wp_kses_post( $category_data['description'] ); ?></p>
					<?php endif; ?>

					<div class="digiconsent-cookie-table-wrapper">
						<table class="digiconsent-cookie-table">
							<thead>
								<tr>
									<th class="digiconsent-col-name"><?php esc_html_e( 'Cookie', 'digiconsent' ); ?></th>
									<?php if ( $show_provider ) : ?>
										<th class="digiconsent-col-provider"><?php esc_html_e( 'Provider', 'digiconsent' ); ?></th>
									<?php endif; ?>
									<th class="digiconsent-col-purpose"><?php esc_html_e( 'Purpose', 'digiconsent' ); ?></th>
									<?php if ( $show_expiry ) : ?>
										<th class="digiconsent-col-expiry"><?php esc_html_e( 'Expiry', 'digiconsent' ); ?></th>
									<?php endif; ?>
								</tr>
							</thead>
							<tbody>
								<?php foreach ( $cookies as $cookie ) : ?>
									<tr>
										<td class="digiconsent-col-name" data-label="<?php esc_attr_e( 'Cookie', 'digiconsent' ); ?>">
											<code><?php echo esc_html( $cookie['name'] ); ?></code>
										</td>
										<?php if ( $show_provider ) : ?>
											<td class="digiconsent-col-provider" data-label="<?php esc_attr_e( 'Provider', 'digiconsent' ); ?>">
												<?php echo esc_html( $cookie['provider'] ); ?>
											</td>
										<?php endif; ?>
										<td class="digiconsent-col-purpose" data-label="<?php esc_attr_e( 'Purpose', 'digiconsent' ); ?>">
											<?php echo esc_html( $cookie['purpose'] ); ?>
										</td>
										<?php if ( $show_expiry ) : ?>
											<td class="digiconsent-col-expiry" data-label="<?php esc_attr_e( 'Expiry', 'digiconsent' ); ?>">
												<?php echo esc_html( $cookie['expiry'] ); ?>
											</td>
										<?php endif; ?>
									</tr>
								<?php endforeach; ?>
							</tbody>
						</table>
					</div>
				</div>
				<?php
			}
			?>
		</div>
		<?php
	}
}
