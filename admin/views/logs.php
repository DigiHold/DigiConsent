<?php
/**
 * Consent log: one row per answer, newest first.
 *
 * Variables from DigiConsent_Admin::render_logs_page(): $logs, $page, $total_logs, $total_pages.
 *
 * @package DigiConsent
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template included from a method: its variables are local.

$choices        = array(
	'accept'          => array( _x( 'Accepted', 'choice of one visitor', 'digiconsent' ), 'is-accept' ),
	'implicit_accept' => array( __( 'Accepted by browsing', 'digiconsent' ), 'is-accept' ),
	'reject'          => array( _x( 'Rejected', 'choice of one visitor', 'digiconsent' ), 'is-reject' ),
	'custom'          => array( __( 'Chose categories', 'digiconsent' ), '' ),
	'do_not_sell'     => array( __( 'Refused sale or sharing', 'digiconsent' ), 'is-reject' ),
);
$category_names = array(
	'necessary'  => __( 'Necessary', 'digiconsent' ),
	'analytics'  => __( 'Analytics', 'digiconsent' ),
	'marketing'  => __( 'Marketing', 'digiconsent' ),
	'functional' => __( 'Functional', 'digiconsent' ),
);
$format         = get_option( 'date_format' ) . ' ' . get_option( 'time_format' );
?>

<div class="wrap digiconsent-admin-wrap">
	<?php require DIGICONSENT_PLUGIN_DIR . 'admin/views/partials/header.php'; ?>

	<div class="digiconsent-sheet">
		<div class="digiconsent-sheet-body">
			<div class="digiconsent-list-head">
				<div>
					<h1><?php esc_html_e( 'Consent log', 'digiconsent' ); ?></h1>
					<p>
						<?php
						/* translators: %s: number of answers stored */
						echo esc_html( sprintf( _n( '%s answer kept as proof of consent.', '%s answers kept as proof of consent.', $total_logs, 'digiconsent' ), number_format_i18n( $total_logs ) ) );
						?>
					</p>
				</div>
			</div>

			<?php if ( $logs ) : ?>
				<div class="digiconsent-table-wrap">
					<table class="digiconsent-table">
						<thead>
							<tr>
								<th scope="col"><?php esc_html_e( 'Date', 'digiconsent' ); ?></th>
								<th scope="col"><?php esc_html_e( 'Choice', 'digiconsent' ); ?></th>
								<th scope="col"><?php esc_html_e( 'Categories accepted', 'digiconsent' ); ?></th>
								<th scope="col"><?php esc_html_e( 'Visitor', 'digiconsent' ); ?></th>
								<th scope="col"><?php esc_html_e( 'Address', 'digiconsent' ); ?></th>
								<th scope="col"><?php esc_html_e( 'Policy', 'digiconsent' ); ?></th>
							</tr>
						</thead>
						<tbody>
							<?php foreach ( $logs as $log ) : ?>
								<?php
								$log_data   = json_decode( $log->consent_data, true );
								$choice_key = isset( $log_data['action'] ) ? $log_data['action'] : '';
								$choice     = isset( $choices[ $choice_key ] ) ? $choices[ $choice_key ] : array( __( 'Unknown', 'digiconsent' ), '' );
								$accepted   = json_decode( $log->categories, true );
								$accepted   = is_array( $accepted ) ? array_keys( array_filter( $accepted ) ) : array();
								$labels     = array_map(
									static function ( $key ) use ( $category_names ) {
										return isset( $category_names[ $key ] ) ? $category_names[ $key ] : $key;
									},
									$accepted
								);
								$log_user   = $log->user_id ? get_userdata( (int) $log->user_id ) : false;
								?>
								<tr>
									<td><?php echo esc_html( mysql2date( $format, $log->created_at ) ); ?></td>
									<td>
										<span class="digiconsent-choice <?php echo esc_attr( $choice[1] ); ?>"><?php echo esc_html( $choice[0] ); ?></span>
										<?php if ( ! empty( $log_data['gpc'] ) ) : ?>
											<span class="digiconsent-gpc-mark" title="<?php esc_attr_e( 'The browser sent Global Privacy Control, so what sells or shares personal data stayed off.', 'digiconsent' ); ?>">GPC</span>
										<?php endif; ?>
									</td>
									<td><?php echo esc_html( $labels ? implode( ', ', $labels ) : '' ); ?></td>
									<td><?php echo esc_html( $log_user ? $log_user->display_name : __( 'Visitor', 'digiconsent' ) ); ?></td>
									<td class="digiconsent-mono"><?php echo esc_html( $log->ip_address ); ?></td>
									<td><?php echo esc_html( $log->policy_version ); ?></td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				</div>

				<?php if ( $total_pages > 1 ) : ?>
					<nav class="digiconsent-pagination" aria-label="<?php esc_attr_e( 'Pages of the log', 'digiconsent' ); ?>">
						<?php
						$page_links = paginate_links(
							array(
								'base'      => add_query_arg( 'paged', '%#%', admin_url( 'admin.php?page=digiconsent-logs' ) ),
								'format'    => '',
								'current'   => $page,
								'total'     => $total_pages,
								'type'      => 'array',
								'prev_next' => false,
							)
						);
						foreach ( (array) $page_links as $page_link ) {
							echo wp_kses_post( str_replace( 'current', 'is-current', $page_link ) );
						}
						?>
					</nav>
				<?php endif; ?>
			<?php else : ?>
				<p class="digiconsent-empty"><?php esc_html_e( 'No answer yet. Each choice a visitor makes on the banner shows here.', 'digiconsent' ); ?></p>
			<?php endif; ?>
		</div>
	</div>
</div>
