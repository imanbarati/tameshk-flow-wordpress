<?php

use TameshkFlow\Icon;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$tameshkflow_current_page = (string) ( $tameshkflow_view['current_page'] ?? '' );
$tameshkflow_nav          = is_array( $tameshkflow_view['nav'] ?? null ) ? $tameshkflow_view['nav'] : array();
$tameshkflow_app_url      = (string) ( $tameshkflow_view['app_url'] ?? '' );
$tameshkflow_notice       = is_array( $tameshkflow_view['notice'] ?? null ) ? $tameshkflow_view['notice'] : null;
?>
<div class="tf-wrap">
    <div class="tf-shell">
        <header class="tf-topbar">
            <a class="tf-brand" href="<?php echo esc_url( admin_url( 'admin.php?page=tameshk-flow' ) ); ?>">
                <img src="<?php echo esc_url( TAMESHKFLOW_URL . 'assets/images/logo/svg/logo-lockup.svg' ); ?>" alt="<?php echo esc_attr__( 'FlowBridge', 'tameshk-flow' ); ?>" class="tf-brand-logo">
            </a>

            <nav class="tf-nav" aria-label="<?php echo esc_attr__( 'FlowBridge Navigation', 'tameshk-flow' ); ?>">
				<?php foreach ( $tameshkflow_nav as $tameshkflow_item ) : ?>
					<?php $tameshkflow_is_active = ( $tameshkflow_current_page === $tameshkflow_item['slug'] ); ?>
                    <a href="<?php echo esc_url( admin_url( 'admin.php?page=' . $tameshkflow_item['slug'] ) ); ?>" class="tf-nav-link <?php echo $tameshkflow_is_active ? 'is-active' : ''; ?>">
						<?php Icon::render( $tameshkflow_item['icon'], 17 ); ?>
                        <span><?php echo esc_html( $tameshkflow_item['label'] ); ?></span>
                    </a>
				<?php endforeach; ?>
            </nav>

            <?php if ( $tameshkflow_app_url !== '' ) : ?>
                <div class="tf-topbar-actions">
                    <a href="<?php echo esc_url( $tameshkflow_app_url ); ?>" target="_blank" rel="noopener noreferrer" class="tf-btn tf-btn-primary tf-btn-sm">
                        <span><?php echo esc_html__( 'Open Panel', 'tameshk-flow' ); ?></span>
                        <?php Icon::render( 'external-link', 15 ); ?>
                    </a>
                </div>
            <?php endif; ?>
        </header>

		<?php if ( is_array( $tameshkflow_notice ) && ! empty( $tameshkflow_notice['message'] ) ) : ?>
            <div class="tf-alert tf-alert-<?php echo esc_attr( $tameshkflow_notice['type'] ?? 'success' ); ?>" role="status" data-tf-alert>
				<?php Icon::render( ( $tameshkflow_notice['type'] ?? 'success' ) === 'error' ? 'bolt' : 'check', 18 ); ?>
                <span class="tf-alert-text"><?php echo esc_html( $tameshkflow_notice['message'] ); ?></span>
                <button type="button" class="tf-alert-close" data-tf-dismiss aria-label="<?php echo esc_attr__( 'Dismiss notice', 'tameshk-flow' ); ?>">
					<?php Icon::render( 'x', 16 ); ?>
                </button>
            </div>
		<?php endif; ?>

        <main class="tf-main">
