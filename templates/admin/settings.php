<?php

use TameshkFlow\Icon;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$tameshkflow_settings = is_array( $tameshkflow_view['settings'] ?? null ) ? $tameshkflow_view['settings'] : array();
?>
<div class="tf-page-header">
	<div>
		<h1 class="tf-page-title"><?php echo esc_html__( 'General Settings', 'tameshk-flow' ); ?></h1>
		<p class="tf-page-subtitle"><?php echo esc_html__( 'Configure connection defaults, logging retention, and uninstall behavior.', 'tameshk-flow' ); ?></p>
	</div>
</div>

<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="tf-card tf-form tf-form-narrow">
	<input type="hidden" name="action" value="tameshkflow_save_settings">
	<?php wp_nonce_field( 'tameshkflow_save_settings', 'tameshkflow_nonce' ); ?>

	<div class="tf-field">
		<label for="tf_app_url" class="tf-label"><?php echo esc_html__( 'Tameshk Flow Instance URL', 'tameshk-flow' ); ?></label>
		<input type="url" id="tf_app_url" name="app_url" class="tf-input tf-ltr" value="<?php echo esc_attr( (string) ( $tameshkflow_settings['app_url'] ?? 'https://tameshkflow.ir' ) ); ?>" placeholder="https://tameshkflow.ir" required>
		<p class="tf-help"><?php echo esc_html__( 'Default cloud URL is https://tameshkflow.ir. Change only if you self-host Tameshk Flow.', 'tameshk-flow' ); ?></p>
	</div>

	<div class="tf-field-row">
		<div class="tf-field">
			<label for="tf_request_timeout" class="tf-label"><?php echo esc_html__( 'Webhook Timeout (Seconds)', 'tameshk-flow' ); ?></label>
			<input type="number" id="tf_request_timeout" name="request_timeout" class="tf-input tf-ltr" min="5" max="60" value="<?php echo esc_attr( (string) ( $tameshkflow_settings['request_timeout'] ?? 15 ) ); ?>" required>
			<p class="tf-help"><?php echo esc_html__( 'Allowed range: 5 to 60 seconds.', 'tameshk-flow' ); ?></p>
		</div>

		<div class="tf-field">
			<label for="tf_log_retention_days" class="tf-label"><?php echo esc_html__( 'Log Retention (Days)', 'tameshk-flow' ); ?></label>
			<input type="number" id="tf_log_retention_days" name="log_retention_days" class="tf-input tf-ltr" min="1" max="90" value="<?php echo esc_attr( (string) ( $tameshkflow_settings['log_retention_days'] ?? 14 ) ); ?>" required>
			<p class="tf-help"><?php echo esc_html__( 'Logs older than this will be pruned automatically daily.', 'tameshk-flow' ); ?></p>
		</div>
	</div>

	<div class="tf-field tf-field-toggle">
		<label class="tf-switch">
			<input type="checkbox" name="enable_logs" value="1" <?php checked( ! empty( $tameshkflow_settings['enable_logs'] ) ); ?>>
			<span class="tf-switch-slider"></span>
		</label>
		<div>
			<strong><?php echo esc_html__( 'Record execution logs', 'tameshk-flow' ); ?></strong>
			<p class="tf-help"><?php echo esc_html__( 'Save webhook request payloads, HTTP status codes, and responses for debugging.', 'tameshk-flow' ); ?></p>
		</div>
	</div>

	<div class="tf-field tf-field-toggle tf-danger-box">
		<label class="tf-switch">
			<input type="checkbox" name="delete_data_on_uninstall" value="1" <?php checked( ! empty( $tameshkflow_settings['delete_data_on_uninstall'] ) ); ?>>
			<span class="tf-switch-slider"></span>
		</label>
		<div>
			<strong><?php echo esc_html__( 'Delete all plugin data on uninstall', 'tameshk-flow' ); ?></strong>
			<p class="tf-help"><?php echo esc_html__( 'When enabled, uninstalling the plugin permanently removes all automations, logs, and settings.', 'tameshk-flow' ); ?></p>
		</div>
	</div>

	<div class="tf-form-footer">
		<button type="submit" class="tf-btn tf-btn-primary">
			<?php Icon::render( 'check', 17 ); ?>
			<span><?php echo esc_html__( 'Save Settings', 'tameshk-flow' ); ?></span>
		</button>
	</div>
</form>
