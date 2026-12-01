<?php
/**
 * DigiConsent Consent Logs View
 *
 * phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
 *
 * Local template variables don't need prefixing.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<div class="wrap digiconsent-admin-wrap">
	<?php require_once DIGICONSENT_PLUGIN_DIR . 'admin/views/partials/header.php'; ?>

	<div class="digiconsent-admin-content">
		<div class="digiconsent-tabs">
			<div class="digiconsent-tab-content">
			<?php if ( ! empty( $logs ) ) : ?>
				<table class="digiconsent-logs-table">
					<thead>
						<tr>
							<th><?php esc_html_e( 'ID', 'digiconsent' ); ?></th>
							<th><?php esc_html_e( 'User ID', 'digiconsent' ); ?></th>
							<th><?php esc_html_e( 'IP Address', 'digiconsent' ); ?></th>
							<th><?php esc_html_e( 'Action', 'digiconsent' ); ?></th>
							<th><?php esc_html_e( 'Categories', 'digiconsent' ); ?></th>
							<th><?php esc_html_e( 'Policy Version', 'digiconsent' ); ?></th>
							<th><?php esc_html_e( 'Date', 'digiconsent' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( $logs as $log ) : ?>
							<?php
							$consent_data  = json_decode( $log->consent_data, true );
							$consent_action = isset( $consent_data['action'] ) ? $consent_data['action'] : 'unknown';
							$action_class  = '';
							$action_label  = '';

							switch ( $consent_action ) {
								case 'accept':
									$action_class = 'digiconsent-action-accept';
									$action_label = __( 'Accepted', 'digiconsent' );
									break;
								case 'reject':
									$action_class = 'digiconsent-action-reject';
									$action_label = __( 'Rejected', 'digiconsent' );
									break;
								case 'custom':
									$action_class = 'digiconsent-action-custom';
									$action_label = __( 'Custom', 'digiconsent' );
									break;
								case 'implicit_accept':
									$action_class = 'digiconsent-action-accept';
									$action_label = __( 'Implicit Accept', 'digiconsent' );
									break;
								default:
									$action_class = 'digiconsent-action-unknown';
									$action_label = __( 'Unknown', 'digiconsent' );
									break;
							}
							?>
							<tr>
								<td><?php echo esc_html( $log->id ); ?></td>
								<td><?php echo esc_html( $log->user_id ? $log->user_id : 'Guest' ); ?></td>
								<td><?php echo esc_html( $log->ip_address ); ?></td>
								<td><span class="digiconsent-action-badge <?php echo esc_attr( $action_class ); ?>"><?php echo esc_html( $action_label ); ?></span></td>
								<td>
									<?php
									$categories = json_decode( $log->categories, true );
									if ( is_array( $categories ) ) {
										$enabled = array_keys( array_filter( $categories ) );
										echo esc_html( implode( ', ', $enabled ) );
									}
									?>
								</td>
								<td><?php echo esc_html( $log->policy_version ); ?></td>
								<td><?php echo esc_html( $log->created_at ); ?></td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>

				<?php if ( $total_pages > 1 ) : ?>
					<div class="digiconsent-pagination">
						<?php
						for ( $i = 1; $i <= $total_pages; $i++ ) {
							if ( $i === $page ) {
								echo '<span class="current">' . esc_html( $i ) . '</span>';
							} else {
								echo '<a href="?page=digiconsent-logs&paged=' . esc_attr( $i ) . '">' . esc_html( $i ) . '</a>';
							}
						}
						?>
					</div>
				<?php endif; ?>
			<?php else : ?>
				<p><?php esc_html_e( 'No consent logs found.', 'digiconsent' ); ?></p>
			<?php endif; ?>
		</div>
	</div>
	</div>
</div>
