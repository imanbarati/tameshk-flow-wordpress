<?php

use TameshkFlow\Icon;
use TameshkFlow\Webhooks\EventRegistry;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$tameshkflow_logs        = is_array( $tameshkflow_view['logs'] ?? null ) ? $tameshkflow_view['logs'] : array();
$tameshkflow_total       = (int) ( $tameshkflow_view['total'] ?? 0 );
$tameshkflow_paged       = (int) ( $tameshkflow_view['paged'] ?? 1 );
$tameshkflow_total_pages = (int) ( $tameshkflow_view['total_pages'] ?? 1 );
$tameshkflow_status      = (string) ( $tameshkflow_view['status'] ?? '' );
$tameshkflow_detail_log  = is_array( $tameshkflow_view['detail_log'] ?? null ) ? $tameshkflow_view['detail_log'] : null;
$tameshkflow_logs_nonce  = (string) ( $tameshkflow_view['logs_nonce'] ?? '' );

$tameshkflow_logs_base_url = add_query_arg(
	array(
		'page'      => 'tameshk-flow-logs',
		'_tf_nonce' => $tameshkflow_logs_nonce,
	),
	admin_url( 'admin.php' )
);
?>
<div class="tf-page-header">
    <div>
        <h1 class="tf-page-title"><?php echo esc_html__( 'Execution Logs', 'tameshk-flow' ); ?></h1>
        <p class="tf-page-subtitle"><?php echo esc_html__( 'Inspect outgoing webhook payloads, HTTP status codes, responses, and retry failed deliveries.', 'tameshk-flow' ); ?></p>
    </div>

    <div class="tf-header-controls">
        <div class="tf-filter-pills">
            <a href="<?php echo esc_url( $tameshkflow_logs_base_url ); ?>" class="tf-filter-pill <?php echo $tameshkflow_status === '' ? 'is-active' : ''; ?>"><?php echo esc_html__( 'All', 'tameshk-flow' ); ?></a>
            <a href="<?php echo esc_url( add_query_arg( 'status', 'success', $tameshkflow_logs_base_url ) ); ?>" class="tf-filter-pill <?php echo $tameshkflow_status === 'success' ? 'is-active' : ''; ?>"><?php echo esc_html__( 'Success', 'tameshk-flow' ); ?></a>
            <a href="<?php echo esc_url( add_query_arg( 'status', 'failed', $tameshkflow_logs_base_url ) ); ?>" class="tf-filter-pill <?php echo $tameshkflow_status === 'failed' ? 'is-active' : ''; ?>"><?php echo esc_html__( 'Failed', 'tameshk-flow' ); ?></a>
        </div>

		<?php if ( $tameshkflow_total > 0 ) : ?>
            <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" data-tf-confirm="<?php echo esc_attr__( 'Clear all execution logs permanently?', 'tameshk-flow' ); ?>">
                <input type="hidden" name="action" value="tameshkflow_clear_logs">
				<?php wp_nonce_field( 'tameshkflow_clear_logs', 'tameshkflow_nonce' ); ?>
                <button type="submit" class="tf-btn tf-btn-secondary tf-btn-sm">
					<?php Icon::render( 'trash', 15 ); ?>
                    <span><?php echo esc_html__( 'Clear All', 'tameshk-flow' ); ?></span>
                </button>
            </form>
		<?php endif; ?>
    </div>
</div>

<?php if ( is_array( $tameshkflow_detail_log ) ) : ?>
	<?php
	$tameshkflow_pretty_payload = (string) $tameshkflow_detail_log['request_payload'];
	$tameshkflow_decoded_req    = json_decode( $tameshkflow_pretty_payload, true );
	if ( is_array( $tameshkflow_decoded_req ) ) {
		$tameshkflow_pretty_payload = (string) wp_json_encode( $tameshkflow_decoded_req, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );
	}
	/* translators: %d: Numeric log record ID. */
	$tameshkflow_log_heading = sprintf( __( 'Log #%d Details', 'tameshk-flow' ), (int) $tameshkflow_detail_log['id'] );
	/* translators: %d: HTTP status code returned by the remote server. */
	$tameshkflow_response_heading = sprintf( __( 'Response Body (HTTP %d)', 'tameshk-flow' ), (int) $tameshkflow_detail_log['response_code'] );
	?>
    <div class="tf-card tf-log-detail">
        <div class="tf-log-detail-head">
            <div>
                <h2><?php echo esc_html( $tameshkflow_log_heading ); ?></h2>
                <span class="tf-conn-url tf-ltr">
					<span class="tf-method-tag"><?php echo esc_html( (string) $tameshkflow_detail_log['http_method'] ); ?></span>
					<code><?php echo esc_html( (string) $tameshkflow_detail_log['request_url'] ); ?></code>
				</span>
            </div>
            <a href="<?php echo esc_url( add_query_arg( array( 'status' => $tameshkflow_status, 'paged' => $tameshkflow_paged ), $tameshkflow_logs_base_url ) ); ?>" class="tf-btn tf-btn-secondary tf-btn-xs">
				<?php Icon::render( 'x', 14 ); ?>
                <span><?php echo esc_html__( 'Close', 'tameshk-flow' ); ?></span>
            </a>
        </div>

		<?php if ( ! empty( $tameshkflow_detail_log['error_message'] ) ) : ?>
            <div class="tf-alert tf-alert-error">
				<?php Icon::render( 'x', 16 ); ?>
                <span><?php echo esc_html( (string) $tameshkflow_detail_log['error_message'] ); ?></span>
            </div>
		<?php endif; ?>

        <div class="tf-field-row">
            <div>
                <span class="tf-label"><?php echo esc_html__( 'Request Payload', 'tameshk-flow' ); ?></span>
                <pre class="tf-pre tf-ltr"><?php echo esc_html( $tameshkflow_pretty_payload !== '' ? $tameshkflow_pretty_payload : '{}' ); ?></pre>
            </div>
            <div>
                <span class="tf-label"><?php echo esc_html( $tameshkflow_response_heading ); ?></span>
                <pre class="tf-pre tf-ltr"><?php echo esc_html( (string) ( $tameshkflow_detail_log['response_body'] !== '' ? $tameshkflow_detail_log['response_body'] : __( '(Empty response)', 'tameshk-flow' ) ) ); ?></pre>
            </div>
        </div>
    </div>
<?php endif; ?>

<div class="tf-card tf-table-card">
	<?php if ( empty( $tameshkflow_logs ) ) : ?>
        <div class="tf-empty-state">
            <div class="tf-empty-icon"><?php Icon::render( 'history', 26 ); ?></div>
            <h2><?php echo esc_html__( 'No executions logged yet', 'tameshk-flow' ); ?></h2>
            <p><?php echo esc_html__( 'Run a test webhook from Automations or trigger an event on your site to see logs here.', 'tameshk-flow' ); ?></p>
        </div>
	<?php else : ?>
        <div class="tf-table-scroll">
            <table class="tf-table">
                <thead>
                <tr>
                    <th><?php echo esc_html__( 'Status', 'tameshk-flow' ); ?></th>
                    <th><?php echo esc_html__( 'Automation & Event', 'tameshk-flow' ); ?></th>
                    <th><?php echo esc_html__( 'HTTP / Duration', 'tameshk-flow' ); ?></th>
                    <th><?php echo esc_html__( 'Time (UTC)', 'tameshk-flow' ); ?></th>
                    <th><?php echo esc_html__( 'Actions', 'tameshk-flow' ); ?></th>
                </tr>
                </thead>
                <tbody>
				<?php foreach ( $tameshkflow_logs as $tameshkflow_log ) : ?>
					<?php
					$tameshkflow_log_id     = (int) $tameshkflow_log['id'];
					$tameshkflow_is_success = ( $tameshkflow_log['status'] ?? '' ) === 'success';
					$tameshkflow_view_url   = add_query_arg(
						array(
							'status' => $tameshkflow_status,
							'paged'  => $tameshkflow_paged,
							'view'   => $tameshkflow_log_id,
						),
						$tameshkflow_logs_base_url
					);
					?>
                    <tr>
                        <td>
								<span class="tf-pill <?php echo $tameshkflow_is_success ? 'tf-pill-success' : 'tf-pill-error'; ?>">
									<?php echo $tameshkflow_is_success ? esc_html__( 'Success', 'tameshk-flow' ) : esc_html__( 'Failed', 'tameshk-flow' ); ?>
								</span>
							<?php if ( ! empty( $tameshkflow_log['is_test'] ) ) : ?>
                                <span class="tf-pill tf-pill-muted"><?php echo esc_html__( 'Test', 'tameshk-flow' ); ?></span>
							<?php endif; ?>
                        </td>
                        <td>
                            <strong><?php echo esc_html( (string) $tameshkflow_log['connection_name'] ); ?></strong>
                            <div class="tf-table-sub"><?php echo esc_html( EventRegistry::label( (string) $tameshkflow_log['event_key'] ) ); ?></div>
                        </td>
                        <td class="tf-ltr">
                            <span class="tf-method-tag"><?php echo esc_html( (string) $tameshkflow_log['http_method'] ); ?></span>
                            <span class="tf-http-code"><?php echo esc_html( (string) $tameshkflow_log['response_code'] ); ?></span>
                            <?php
                               /* translators: %d: Request duration in milliseconds. */
                               $tameshkflow_duration_text = sprintf( __( '%d ms', 'tameshk-flow' ), (int) $tameshkflow_log['duration_ms'] );
                            ?>
                            <span class="tf-duration"><?php echo esc_html( $tameshkflow_duration_text ); ?></span>
                        </td>
                        <td class="tf-ltr tf-table-time"><?php echo esc_html( (string) $tameshkflow_log['created_at'] ); ?></td>
                        <td>
                            <div class="tf-row-actions">
                                <a href="<?php echo esc_url( $tameshkflow_view_url ); ?>" class="tf-btn tf-btn-secondary tf-btn-xs">
									<?php echo esc_html__( 'Inspect', 'tameshk-flow' ); ?>
                                </a>

                                <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
                                    <input type="hidden" name="action" value="tameshkflow_retry_log">
                                    <input type="hidden" name="log_id" value="<?php echo esc_attr( (string) $tameshkflow_log_id ); ?>">
									<?php wp_nonce_field( 'tameshkflow_retry_log', 'tameshkflow_nonce' ); ?>
                                    <button type="submit" class="tf-btn tf-btn-secondary tf-btn-xs" title="<?php echo esc_attr__( 'Retry Delivery', 'tameshk-flow' ); ?>">
										<?php Icon::render( 'refresh', 14 ); ?>
                                    </button>
                                </form>

                                <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
                                    <input type="hidden" name="action" value="tameshkflow_delete_log">
                                    <input type="hidden" name="log_id" value="<?php echo esc_attr( (string) $tameshkflow_log_id ); ?>">
									<?php wp_nonce_field( 'tameshkflow_delete_log', 'tameshkflow_nonce' ); ?>
                                    <button type="submit" class="tf-btn tf-btn-danger-ghost tf-btn-xs" title="<?php echo esc_attr__( 'Delete Log', 'tameshk-flow' ); ?>">
										<?php Icon::render( 'trash', 14 ); ?>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
				<?php endforeach; ?>
                </tbody>
            </table>
        </div>

		<?php if ( $tameshkflow_total_pages > 1 ) : ?>
            <div class="tf-pagination">
				<?php if ( $tameshkflow_paged > 1 ) : ?>
                    <a href="<?php echo esc_url( add_query_arg( array( 'status' => $tameshkflow_status, 'paged' => $tameshkflow_paged - 1 ), $tameshkflow_logs_base_url ) ); ?>" class="tf-btn tf-btn-secondary tf-btn-xs">
						<?php echo esc_html__( 'Previous', 'tameshk-flow' ); ?>
                    </a>
				<?php endif; ?>
				<?php
				/* translators: 1: Current page number, 2: Total number of pages. */
				$tameshkflow_page_info = sprintf( __( 'Page %1$d of %2$d', 'tameshk-flow' ), $tameshkflow_paged, $tameshkflow_total_pages );
				?>
                <span class="tf-page-info"><?php echo esc_html( $tameshkflow_page_info ); ?></span>
				<?php if ( $tameshkflow_paged < $tameshkflow_total_pages ) : ?>
                    <a href="<?php echo esc_url( add_query_arg( array( 'status' => $tameshkflow_status, 'paged' => $tameshkflow_paged + 1 ), $tameshkflow_logs_base_url ) ); ?>" class="tf-btn tf-btn-secondary tf-btn-xs">
						<?php echo esc_html__( 'Next', 'tameshk-flow' ); ?>
                    </a>
				<?php endif; ?>
            </div>
		<?php endif; ?>
	<?php endif; ?>
</div>
