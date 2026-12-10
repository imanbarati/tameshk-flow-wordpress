<?php

use TameshkFlow\Icon;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$tameshkflow_is_embed = ( $tameshkflow_widget['mode'] ?? 'embed' ) === 'embed';
?>
<div class="tf-chat-root tf-chat-pos-<?php echo esc_attr( $tameshkflow_widget['position'] ); ?>" data-tf-chat-root>
    <section class="tf-chat-panel <?php echo $tameshkflow_is_embed ? 'tf-chat-panel-embed' : ''; ?>" id="tf-chat-panel" aria-label="<?php echo esc_attr( $tameshkflow_widget['title'] ); ?>" aria-hidden="true">
		<?php if ( $tameshkflow_is_embed ) : ?>
            <div class="tf-chat-embed-bar">
				<span class="tf-chat-embed-brand">
					<img src="<?php echo esc_url( TAMESHKFLOW_URL . 'assets/images/logo/svg/logo-mark.svg' ); ?>" alt="" width="18" height="18">
					<span><?php echo esc_html( $tameshkflow_widget['title'] ); ?></span>
				</span>
                <button type="button" class="tf-chat-embed-close" data-tf-chat-close aria-label="<?php echo esc_attr__( 'Close chat', 'tameshk-flow' ); ?>">
					<?php Icon::render( 'x', 17 ); ?>
                </button>
            </div>
            <div class="tf-chat-iframe-wrap" data-tf-iframe-wrap>
                <div class="tf-chat-loader" aria-hidden="false">
                    <span class="tf-chat-spinner"></span>
                </div>
                <iframe class="tf-chat-iframe" data-tf-embed-src="<?php echo esc_url( $tameshkflow_widget['embed_url'] ); ?>" title="<?php echo esc_attr( $tameshkflow_widget['title'] ); ?>" referrerpolicy="strict-origin-when-cross-origin" allow="clipboard-write"></iframe>
            </div>
        <?php else : ?>
            <header class="tf-chat-header">
                <div class="tf-chat-header-info">
					<span class="tf-chat-avatar">
						<img src="<?php echo esc_url( TAMESHKFLOW_URL . 'assets/images/logo/svg/logo-mark.svg' ); ?>" alt="" width="22" height="22">
					</span>
                    <div class="tf-chat-titles">
                        <strong class="tf-chat-title"><?php echo esc_html( $tameshkflow_widget['title'] ); ?></strong>
                        <span class="tf-chat-subtitle"><?php echo esc_html( $tameshkflow_widget['subtitle'] ); ?></span>
                    </div>
                </div>
                <div class="tf-chat-header-actions">
                    <button type="button" class="tf-chat-icon-btn" data-tf-chat-reset aria-label="<?php echo esc_attr__( 'Start new conversation', 'tameshk-flow' ); ?>" title="<?php echo esc_attr__( 'New Chat', 'tameshk-flow' ); ?>">
						<?php Icon::render( 'refresh', 17 ); ?>
                    </button>
                    <button type="button" class="tf-chat-icon-btn" data-tf-chat-close aria-label="<?php echo esc_attr__( 'Close chat', 'tameshk-flow' ); ?>">
						<?php Icon::render( 'x', 18 ); ?>
                    </button>
                </div>
            </header>

            <div class="tf-chat-messages" data-tf-chat-messages aria-live="polite"></div>

            <form class="tf-chat-form" data-tf-chat-form>
                <input type="text" class="tf-chat-input" data-tf-chat-input placeholder="<?php echo esc_attr( $tameshkflow_widget['placeholder'] ); ?>" autocomplete="off" maxlength="4000" required>
                <button type="submit" class="tf-chat-send" data-tf-chat-send aria-label="<?php echo esc_attr__( 'Send message', 'tameshk-flow' ); ?>">
					<?php Icon::render( 'send', 18 ); ?>
                </button>
            </form>
		<?php endif; ?>
    </section>

    <button type="button" class="tf-chat-launcher" data-tf-chat-toggle aria-controls="tf-chat-panel" aria-expanded="false" aria-label="<?php echo esc_attr( $tameshkflow_widget['title'] ); ?>">
        <span class="tf-chat-launcher-open"><?php Icon::render( 'message-circle', 24 ); ?></span>
        <span class="tf-chat-launcher-close"><?php Icon::render( 'x', 22 ); ?></span>
    </button>
</div>
