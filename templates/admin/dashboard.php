<?php

use TameshkFlow\Icon;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$tameshkflow_settings    = is_array( $tameshkflow_view['settings'] ?? null ) ? $tameshkflow_view['settings'] : array();
$tameshkflow_stats       = is_array( $tameshkflow_view['stats'] ?? null ) ? $tameshkflow_view['stats'] : array();
$tameshkflow_has_wc      = ! empty( $tameshkflow_view['has_wc'] );
$tameshkflow_chat_active = ! empty( $tameshkflow_settings['chat_enabled'] ) && ! empty( $tameshkflow_settings['chat_webhook_url'] );
?>
<section class="tf-hero">
	<div class="tf-hero-content">
		<span class="tf-badge"><?php echo esc_html__( 'WordPress Automation Bridge', 'tameshk-flow' ); ?></span>
		<h1 class="tf-hero-title">
			<?php echo esc_html__( 'Automate your site,', 'tameshk-flow' ); ?>
			<span class="tf-accent"><?php echo esc_html__( 'simpler than ever', 'tameshk-flow' ); ?></span>
		</h1>
		<p class="tf-hero-desc">
			<?php echo esc_html__( 'Send WordPress and WooCommerce events to Tameshk Flow workflows in real time, embed your AI chat assistant, and publish forms effortlessly.', 'tameshk-flow' ); ?>
		</p>
		<div class="tf-hero-actions">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tameshk-flow-automations' ) ); ?>" class="tf-btn tf-btn-primary">
				<?php Icon::render( 'plus', 17 ); ?>
				<span><?php echo esc_html__( 'Manage Automations', 'tameshk-flow' ); ?></span>
			</a>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=tameshk-flow-widgets' ) ); ?>" class="tf-btn tf-btn-secondary">
				<?php Icon::render( 'message-circle', 17 ); ?>
				<span><?php echo esc_html__( 'Configure AI Chat', 'tameshk-flow' ); ?></span>
			</a>
		</div>
	</div>
</section>

<section class="tf-stats-grid">
	<div class="tf-stat-card">
		<div class="tf-stat-icon tf-icon-rose"><?php Icon::render( 'webhook', 20 ); ?></div>
		<div class="tf-stat-body">
			<span class="tf-stat-label"><?php echo esc_html__( 'Active Automations', 'tameshk-flow' ); ?></span>
			<strong class="tf-stat-value"><?php echo esc_html( number_format_i18n( $tameshkflow_stats['active_connections'] ?? 0 ) ); ?></strong>
			<?php
			/* translators: %d: Total number of configured automations. */
			$tameshkflow_total_sub = sprintf( __( 'of %d total', 'tameshk-flow' ), (int) ( $tameshkflow_stats['total_connections'] ?? 0 ) );
			?>
			<span class="tf-stat-sub"><?php echo esc_html( $tameshkflow_total_sub ); ?></span>
		</div>
	</div>

	<div class="tf-stat-card">
		<div class="tf-stat-icon tf-icon-sky"><?php Icon::render( 'bolt', 20 ); ?></div>
		<div class="tf-stat-body">
			<span class="tf-stat-label"><?php echo esc_html__( 'Total Executions', 'tameshk-flow' ); ?></span>
			<strong class="tf-stat-value"><?php echo esc_html( number_format_i18n( $tameshkflow_stats['total_runs'] ?? 0 ) ); ?></strong>
			<?php
			/* translators: %d: Number of successful webhook executions. */
			$tameshkflow_success_sub = sprintf( __( '%d succeeded', 'tameshk-flow' ), (int) ( $tameshkflow_stats['success_runs'] ?? 0 ) );
			?>
			<span class="tf-stat-sub"><?php echo esc_html( $tameshkflow_success_sub ); ?></span>
		</div>
	</div>

	<div class="tf-stat-card">
		<div class="tf-stat-icon tf-icon-emerald"><?php Icon::render( 'message-circle', 20 ); ?></div>
		<div class="tf-stat-body">
			<span class="tf-stat-label"><?php echo esc_html__( 'AI Chat Widget', 'tameshk-flow' ); ?></span>
			<strong class="tf-stat-value tf-stat-status <?php echo $tameshkflow_chat_active ? 'is-on' : 'is-off'; ?>">
				<?php echo $tameshkflow_chat_active ? esc_html__( 'Active', 'tameshk-flow' ) : esc_html__( 'Inactive', 'tameshk-flow' ); ?>
			</strong>
			<span class="tf-stat-sub"><?php echo esc_html__( 'Floating assistant', 'tameshk-flow' ); ?></span>
		</div>
	</div>

	<div class="tf-stat-card">
		<div class="tf-stat-icon tf-icon-amber"><?php Icon::render( 'shopping-cart', 20 ); ?></div>
		<div class="tf-stat-body">
			<span class="tf-stat-label"><?php echo esc_html__( 'WooCommerce', 'tameshk-flow' ); ?></span>
			<strong class="tf-stat-value tf-stat-status <?php echo $tameshkflow_has_wc ? 'is-on' : 'is-off'; ?>">
				<?php echo $tameshkflow_has_wc ? esc_html__( 'Detected', 'tameshk-flow' ) : esc_html__( 'Not Installed', 'tameshk-flow' ); ?>
			</strong>
			<span class="tf-stat-sub"><?php echo esc_html__( 'Store event triggers', 'tameshk-flow' ); ?></span>
		</div>
	</div>
</section>

<section class="tf-cards-grid">
	<div class="tf-card">
		<div class="tf-card-head">
			<span class="tf-card-icon"><?php Icon::render( 'plug-connected', 20 ); ?></span>
			<h2><?php echo esc_html__( 'Webhook Automations', 'tameshk-flow' ); ?></h2>
		</div>
		<p class="tf-card-text">
			<?php echo esc_html__( 'Trigger your Tameshk Flow workflows whenever a post is published, a user registers, a comment is submitted, or a WooCommerce order changes status.', 'tameshk-flow' ); ?>
		</p>
		<a href="<?php echo esc_url( admin_url( 'admin.php?page=tameshk-flow-automations' ) ); ?>" class="tf-link">
			<span><?php echo esc_html__( 'Go to Automations', 'tameshk-flow' ); ?></span>
		</a>
	</div>

	<div class="tf-card">
		<div class="tf-card-head">
			<span class="tf-card-icon"><?php Icon::render( 'message-circle', 20 ); ?></span>
			<h2><?php echo esc_html__( 'AI Chat & Form Embeds', 'tameshk-flow' ); ?></h2>
		</div>
		<p class="tf-card-text">
			<?php echo esc_html__( 'Connect your Tameshk Flow Chat Trigger directly as a floating site widget, or embed Chat and Form triggers anywhere with shortcodes.', 'tameshk-flow' ); ?>
		</p>
		<a href="<?php echo esc_url( admin_url( 'admin.php?page=tameshk-flow-widgets' ) ); ?>" class="tf-link">
			<span><?php echo esc_html__( 'Open Chat & Forms', 'tameshk-flow' ); ?></span>
		</a>
	</div>

	<div class="tf-card">
		<div class="tf-card-head">
			<span class="tf-card-icon"><?php Icon::render( 'history', 20 ); ?></span>
			<h2><?php echo esc_html__( 'Execution Logs', 'tameshk-flow' ); ?></h2>
		</div>
		<p class="tf-card-text">
			<?php echo esc_html__( 'Inspect webhook payloads, HTTP status codes, response bodies, and retry failed deliveries with one click.', 'tameshk-flow' ); ?>
		</p>
		<a href="<?php echo esc_url( admin_url( 'admin.php?page=tameshk-flow-logs' ) ); ?>" class="tf-link">
			<span><?php echo esc_html__( 'View Logs', 'tameshk-flow' ); ?></span>
		</a>
	</div>
</section>
