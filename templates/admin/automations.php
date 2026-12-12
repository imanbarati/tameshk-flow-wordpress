<?php

use TameshkFlow\Icon;
use TameshkFlow\Webhooks\EventRegistry;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$tameshkflow_connections  = is_array( $tameshkflow_view['connections'] ?? null ) ? $tameshkflow_view['connections'] : array();
$tameshkflow_editing      = is_array( $tameshkflow_view['editing'] ?? null ) ? $tameshkflow_view['editing'] : null;
$tameshkflow_event_groups = is_array( $tameshkflow_view['event_groups'] ?? null ) ? $tameshkflow_view['event_groups'] : array();
$tameshkflow_has_wc       = ! empty( $tameshkflow_view['has_wc'] );

$tameshkflow_is_editing     = is_array( $tameshkflow_editing );
$tameshkflow_edit_id        = $tameshkflow_is_editing ? (int) $tameshkflow_editing['id'] : 0;
$tameshkflow_edit_name      = $tameshkflow_is_editing ? (string) $tameshkflow_editing['name'] : '';
$tameshkflow_edit_event     = $tameshkflow_is_editing ? (string) $tameshkflow_editing['event_key'] : 'wp.post_published';
$tameshkflow_edit_url       = $tameshkflow_is_editing ? (string) $tameshkflow_editing['webhook_url'] : '';
$tameshkflow_edit_method    = $tameshkflow_is_editing ? (string) $tameshkflow_editing['http_method'] : 'POST';
$tameshkflow_edit_auth_type = $tameshkflow_is_editing ? (string) $tameshkflow_editing['auth_type'] : 'none';
$tameshkflow_edit_auth_data = $tameshkflow_is_editing && is_array( $tameshkflow_editing['auth_data'] ?? null ) ? $tameshkflow_editing['auth_data'] : array();
$tameshkflow_edit_active    = $tameshkflow_is_editing ? ! empty( $tameshkflow_editing['is_active'] ) : true;

$tameshkflow_headers_lines = array();
if ( $tameshkflow_is_editing && is_array( $tameshkflow_editing['headers_parsed'] ?? null ) ) {
	foreach ( $tameshkflow_editing['headers_parsed'] as $tameshkflow_hk => $tameshkflow_hv ) {
		$tameshkflow_headers_lines[] = $tameshkflow_hk . ': ' . $tameshkflow_hv;
	}
}
$tameshkflow_edit_headers_text = implode( "\n", $tameshkflow_headers_lines );
?>
<div class="tf-page-header">
    <div>
        <h1 class="tf-page-title"><?php echo esc_html__( 'Webhook Automations', 'tameshk-flow' ); ?></h1>
        <p class="tf-page-subtitle"><?php echo esc_html__( 'Trigger your configured workflows automatically when WordPress or WooCommerce events occur.', 'tameshk-flow' ); ?></p>
    </div>
	<?php if ( $tameshkflow_is_editing ) : ?>
        <a href="<?php echo esc_url( admin_url( 'admin.php?page=tameshk-flow-automations' ) ); ?>" class="tf-btn tf-btn-secondary tf-btn-sm">
			<?php Icon::render( 'plus', 15 ); ?>
            <span><?php echo esc_html__( 'Create New Automation', 'tameshk-flow' ); ?></span>
        </a>
	<?php endif; ?>
</div>

<div class="tf-automations-layout">
    <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="tf-card tf-form">
        <input type="hidden" name="action" value="tameshkflow_save_connection">
        <input type="hidden" name="connection_id" value="<?php echo esc_attr( (string) $tameshkflow_edit_id ); ?>">
		<?php wp_nonce_field( 'tameshkflow_save_connection', 'tameshkflow_nonce' ); ?>

        <div class="tf-section-title">
			<?php Icon::render( $tameshkflow_is_editing ? 'edit' : 'plus', 18 ); ?>
            <h2><?php echo $tameshkflow_is_editing ? esc_html__( 'Edit Automation', 'tameshk-flow' ) : esc_html__( 'Add New Automation', 'tameshk-flow' ); ?></h2>
        </div>

        <div class="tf-field">
            <label for="tf_conn_name" class="tf-label"><?php echo esc_html__( 'Automation Name', 'tameshk-flow' ); ?></label>
            <input type="text" id="tf_conn_name" name="name" class="tf-input" value="<?php echo esc_attr( $tameshkflow_edit_name ); ?>" placeholder="<?php echo esc_attr__( 'e.g. Notify Telegram on New Order', 'tameshk-flow' ); ?>" required>
        </div>

        <div class="tf-field">
            <label for="tf_conn_event" class="tf-label"><?php echo esc_html__( 'WordPress / WooCommerce Event', 'tameshk-flow' ); ?></label>
            <select id="tf_conn_event" name="event_key" class="tf-select" required>
				<?php foreach ( $tameshkflow_event_groups as $tameshkflow_group_key => $tameshkflow_group ) : ?>
                    <optgroup label="<?php echo esc_attr( $tameshkflow_group['label'] ); ?>">
						<?php foreach ( $tameshkflow_group['events'] as $tameshkflow_event ) : ?>
                            <option value="<?php echo esc_attr( $tameshkflow_event['key'] ); ?>" <?php selected( $tameshkflow_edit_event, $tameshkflow_event['key'] ); ?> <?php disabled( ! empty( $tameshkflow_event['requires_wc'] ) && ! $tameshkflow_has_wc ); ?>>
								<?php
								echo esc_html( $tameshkflow_event['label'] );
								if ( ! empty( $tameshkflow_event['requires_wc'] ) && ! $tameshkflow_has_wc ) {
									echo ' ' . esc_html__( '(WooCommerce Required)', 'tameshk-flow' );
								}
								?>
                            </option>
						<?php endforeach; ?>
                    </optgroup>
				<?php endforeach; ?>
            </select>
        </div>

        <div class="tf-field">
            <label for="tf_conn_url" class="tf-label"><?php echo esc_html__( 'Webhook URL (Production or Test)', 'tameshk-flow' ); ?></label>
            <input type="url" id="tf_conn_url" name="webhook_url" class="tf-input tf-ltr" value="<?php echo esc_attr( $tameshkflow_edit_url ); ?>" placeholder="https://your-server.example/webhook/..." required>
            <p class="tf-help"><?php echo esc_html__( 'Paste a Production or Test webhook URL from your automation service. Both /webhook/ and /webhook-test/ endpoints are resolved automatically.', 'tameshk-flow' ); ?></p>
        </div>

        <div class="tf-field-row">
            <div class="tf-field">
                <label for="tf_conn_method" class="tf-label"><?php echo esc_html__( 'HTTP Method', 'tameshk-flow' ); ?></label>
                <select id="tf_conn_method" name="http_method" class="tf-select tf-ltr">
					<?php foreach ( array( 'POST', 'PUT', 'PATCH', 'GET', 'DELETE' ) as $tameshkflow_method ) : ?>
                        <option value="<?php echo esc_attr( $tameshkflow_method ); ?>" <?php selected( $tameshkflow_edit_method, $tameshkflow_method ); ?>><?php echo esc_html( $tameshkflow_method ); ?></option>
					<?php endforeach; ?>
                </select>
            </div>

            <div class="tf-field">
                <label for="tf_conn_auth_type" class="tf-label"><?php echo esc_html__( 'Authentication', 'tameshk-flow' ); ?></label>
                <select id="tf_conn_auth_type" name="auth_type" class="tf-select" data-tf-auth-select>
                    <option value="none" <?php selected( $tameshkflow_edit_auth_type, 'none' ); ?>><?php echo esc_html__( 'None', 'tameshk-flow' ); ?></option>
                    <option value="bearer" <?php selected( $tameshkflow_edit_auth_type, 'bearer' ); ?>><?php echo esc_html__( 'Bearer Token', 'tameshk-flow' ); ?></option>
                    <option value="basic" <?php selected( $tameshkflow_edit_auth_type, 'basic' ); ?>><?php echo esc_html__( 'Basic Auth', 'tameshk-flow' ); ?></option>
                </select>
            </div>
        </div>

        <div class="tf-field <?php echo $tameshkflow_edit_auth_type !== 'bearer' ? 'tf-hidden' : ''; ?>" data-tf-auth-panel="bearer">
            <label for="tf_bearer_token" class="tf-label"><?php echo esc_html__( 'Bearer Token', 'tameshk-flow' ); ?></label>
            <input type="password" id="tf_bearer_token" name="bearer_token" class="tf-input tf-ltr" value="" autocomplete="new-password" placeholder="<?php echo ! empty( $tameshkflow_edit_auth_data['token'] ) ? esc_attr__( 'Saved securely (leave empty to keep)', 'tameshk-flow' ) : esc_attr__( 'Enter Bearer Token', 'tameshk-flow' ); ?>">
        </div>

        <div class="tf-field-row <?php echo $tameshkflow_edit_auth_type !== 'basic' ? 'tf-hidden' : ''; ?>" data-tf-auth-panel="basic">
            <div class="tf-field">
                <label for="tf_basic_username" class="tf-label"><?php echo esc_html__( 'Basic Auth Username', 'tameshk-flow' ); ?></label>
                <input type="text" id="tf_basic_username" name="basic_username" class="tf-input tf-ltr" value="<?php echo esc_attr( (string) ( $tameshkflow_edit_auth_data['username'] ?? '' ) ); ?>">
            </div>
            <div class="tf-field">
                <label for="tf_basic_password" class="tf-label"><?php echo esc_html__( 'Basic Auth Password', 'tameshk-flow' ); ?></label>
                <input type="password" id="tf_basic_password" name="basic_password" class="tf-input tf-ltr" value="" autocomplete="new-password" placeholder="<?php echo ! empty( $tameshkflow_edit_auth_data['password'] ) ? esc_attr__( 'Saved securely (leave empty to keep)', 'tameshk-flow' ) : esc_attr__( 'Enter Password', 'tameshk-flow' ); ?>">
            </div>
        </div>

        <div class="tf-field">
            <label for="tf_custom_headers" class="tf-label"><?php echo esc_html__( 'Custom Headers (Optional)', 'tameshk-flow' ); ?></label>
            <textarea id="tf_custom_headers" name="custom_headers" rows="2" class="tf-textarea tf-ltr" placeholder="X-Custom-Header: value"><?php echo esc_textarea( $tameshkflow_edit_headers_text ); ?></textarea>
            <p class="tf-help"><?php echo esc_html__( 'One header per line in Key: Value format.', 'tameshk-flow' ); ?></p>
        </div>

        <div class="tf-field tf-field-toggle">
            <label class="tf-switch">
                <input type="checkbox" name="is_active" value="1" <?php checked( $tameshkflow_edit_active ); ?>>
                <span class="tf-switch-slider"></span>
            </label>
            <div>
                <strong><?php echo esc_html__( 'Active', 'tameshk-flow' ); ?></strong>
                <p class="tf-help"><?php echo esc_html__( 'Immediately listen for this event and send data to your configured webhook endpoint.', 'tameshk-flow' ); ?></p>
            </div>
        </div>

        <div class="tf-form-footer">
            <button type="submit" class="tf-btn tf-btn-primary">
				<?php Icon::render( 'check', 16 ); ?>
                <span><?php echo $tameshkflow_is_editing ? esc_html__( 'Update Automation', 'tameshk-flow' ) : esc_html__( 'Save Automation', 'tameshk-flow' ); ?></span>
            </button>
        </div>
    </form>

    <div class="tf-card tf-table-card">
        <div class="tf-section-title">
			<?php Icon::render( 'webhook', 18 ); ?>
            <h2><?php echo esc_html__( 'Configured Automations', 'tameshk-flow' ); ?></h2>
            <span class="tf-count-pill"><?php echo esc_html( (string) count( $tameshkflow_connections ) ); ?></span>
        </div>

		<?php if ( empty( $tameshkflow_connections ) ) : ?>
            <div class="tf-empty-state tf-empty-compact">
                <div class="tf-empty-icon"><?php Icon::render( 'plug-connected', 24 ); ?></div>
                <h3><?php echo esc_html__( 'No automations yet', 'tameshk-flow' ); ?></h3>
                <p><?php echo esc_html__( 'Create your first webhook connection to start automating WordPress.', 'tameshk-flow' ); ?></p>
            </div>
		<?php else : ?>
            <div class="tf-list">
				<?php foreach ( $tameshkflow_connections as $tameshkflow_conn ) : ?>
					<?php
					$tameshkflow_conn_id   = (int) $tameshkflow_conn['id'];
					$tameshkflow_is_on     = ! empty( $tameshkflow_conn['is_active'] );
					$tameshkflow_edit_link = wp_nonce_url(
						add_query_arg(
							array(
								'page' => 'tameshk-flow-automations',
								'edit' => $tameshkflow_conn_id,
							),
							admin_url( 'admin.php' )
						),
						'tameshkflow_edit_connection_' . $tameshkflow_conn_id,
						'_tf_nonce'
					);
					?>
                    <div class="tf-conn-item <?php echo $tameshkflow_is_on ? '' : 'is-paused'; ?>">
                        <div class="tf-conn-main">
                            <div class="tf-conn-head">
                                <strong class="tf-conn-name"><?php echo esc_html( (string) $tameshkflow_conn['name'] ); ?></strong>
                                <span class="tf-pill <?php echo $tameshkflow_is_on ? 'tf-pill-success' : 'tf-pill-muted'; ?>">
									<?php echo $tameshkflow_is_on ? esc_html__( 'Active', 'tameshk-flow' ) : esc_html__( 'Paused', 'tameshk-flow' ); ?>
								</span>
                                <span class="tf-pill tf-pill-rose"><?php echo esc_html( EventRegistry::label( (string) $tameshkflow_conn['event_key'] ) ); ?></span>
                            </div>
                            <div class="tf-conn-url tf-ltr">
                                <span class="tf-method-tag"><?php echo esc_html( (string) $tameshkflow_conn['http_method'] ); ?></span>
                                <code><?php echo esc_html( (string) $tameshkflow_conn['webhook_url'] ); ?></code>
                            </div>
                            <div class="tf-conn-meta">
								<?php
								$tameshkflow_auth_labels = array(
									'none'   => __( 'None', 'tameshk-flow' ),
									'bearer' => __( 'Bearer Token', 'tameshk-flow' ),
									'basic'  => __( 'Basic Auth', 'tameshk-flow' ),
								);
								$tameshkflow_auth_key    = (string) ( $tameshkflow_conn['auth_type'] ?? 'none' );
								$tameshkflow_auth_label  = $tameshkflow_auth_labels[ $tameshkflow_auth_key ] ?? strtoupper( $tameshkflow_auth_key );
								/* translators: %s: Authentication method label (None, Bearer Token, Basic Auth). */
								$tameshkflow_auth_text = sprintf( __( 'Auth: %s', 'tameshk-flow' ), $tameshkflow_auth_label );
								/* translators: %d: Total number of times this automation has fired. */
								$tameshkflow_triggers_text = sprintf( __( 'Triggers: %d', 'tameshk-flow' ), (int) $tameshkflow_conn['trigger_count'] );
								?>
                                <span><?php echo esc_html( $tameshkflow_auth_text ); ?></span>
                                <span><?php echo esc_html( $tameshkflow_triggers_text ); ?></span>
								<?php if ( ! empty( $tameshkflow_conn['last_triggered_at'] ) ) : ?>
									<?php
									/* translators: %s: UTC timestamp of the last trigger execution. */
									$tameshkflow_last_run_text = sprintf( __( 'Last run: %s UTC', 'tameshk-flow' ), (string) $tameshkflow_conn['last_triggered_at'] );
									?>
                                    <span><?php echo esc_html( $tameshkflow_last_run_text ); ?></span>
								<?php endif; ?>
                            </div>
                        </div>

                        <div class="tf-conn-actions">
                            <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
                                <input type="hidden" name="action" value="tameshkflow_test_connection">
                                <input type="hidden" name="connection_id" value="<?php echo esc_attr( (string) $tameshkflow_conn_id ); ?>">
								<?php wp_nonce_field( 'tameshkflow_test_connection', 'tameshkflow_nonce' ); ?>
                                <button type="submit" class="tf-btn tf-btn-secondary tf-btn-xs" title="<?php echo esc_attr__( 'Send Test Payload', 'tameshk-flow' ); ?>">
									<?php Icon::render( 'player-play', 14 ); ?>
                                    <span><?php echo esc_html__( 'Test', 'tameshk-flow' ); ?></span>
                                </button>
                            </form>

                            <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
                                <input type="hidden" name="action" value="tameshkflow_toggle_connection">
                                <input type="hidden" name="connection_id" value="<?php echo esc_attr( (string) $tameshkflow_conn_id ); ?>">
                                <input type="hidden" name="target_state" value="<?php echo $tameshkflow_is_on ? '0' : '1'; ?>">
								<?php wp_nonce_field( 'tameshkflow_toggle_connection', 'tameshkflow_nonce' ); ?>
                                <button type="submit" class="tf-btn tf-btn-secondary tf-btn-xs">
									<?php echo $tameshkflow_is_on ? esc_html__( 'Pause', 'tameshk-flow' ) : esc_html__( 'Enable', 'tameshk-flow' ); ?>
                                </button>
                            </form>

                            <a href="<?php echo esc_url( $tameshkflow_edit_link ); ?>" class="tf-btn tf-btn-secondary tf-btn-xs" title="<?php echo esc_attr__( 'Edit', 'tameshk-flow' ); ?>">
								<?php Icon::render( 'edit', 14 ); ?>
                            </a>

                            <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" data-tf-confirm="<?php echo esc_attr__( 'Delete this automation permanently?', 'tameshk-flow' ); ?>">
                                <input type="hidden" name="action" value="tameshkflow_delete_connection">
                                <input type="hidden" name="connection_id" value="<?php echo esc_attr( (string) $tameshkflow_conn_id ); ?>">
								<?php wp_nonce_field( 'tameshkflow_delete_connection', 'tameshkflow_nonce' ); ?>
                                <button type="submit" class="tf-btn tf-btn-danger-ghost tf-btn-xs" title="<?php echo esc_attr__( 'Delete', 'tameshk-flow' ); ?>">
									<?php Icon::render( 'trash', 14 ); ?>
                                </button>
                            </form>
                        </div>
                    </div>
				<?php endforeach; ?>
            </div>
		<?php endif; ?>
    </div>
</div>
