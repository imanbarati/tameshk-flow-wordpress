<?php

use TameshkFlow\Icon;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$tameshkflow_settings       = is_array( $tameshkflow_view['settings'] ?? null ) ? $tameshkflow_view['settings'] : array();
$tameshkflow_pages          = is_array( $tameshkflow_view['pages'] ?? null ) ? $tameshkflow_view['pages'] : array();
$tameshkflow_selected_pages = is_array( $tameshkflow_settings['chat_page_ids'] ?? null ) ? $tameshkflow_settings['chat_page_ids'] : array();
$tameshkflow_display_mode   = (string) ( $tameshkflow_settings['chat_display_mode'] ?? 'all' );
$tameshkflow_widget_mode    = (string) ( $tameshkflow_settings['chat_widget_mode'] ?? 'embed' );
$tameshkflow_chat_theme     = (string) ( $tameshkflow_settings['chat_theme'] ?? 'auto' );
$tameshkflow_chat_enabled   = ! empty( $tameshkflow_settings['chat_enabled'] );
?>
<div class="tf-page-header">
    <div>
        <h1 class="tf-page-title"><?php echo esc_html__( 'AI Chat Widget & Shortcodes', 'tameshk-flow' ); ?></h1>
        <p class="tf-page-subtitle"><?php echo esc_html__( 'Connect local AI runtimes or any OpenAI-compatible endpoint, with optional external webhook workflows.', 'tameshk-flow' ); ?></p>
    </div>
</div>

<div class="tf-two-col">
    <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="tf-card tf-form">
        <input type="hidden" name="action" value="tameshkflow_save_widgets">
		<?php wp_nonce_field( 'tameshkflow_save_widgets', 'tameshkflow_nonce' ); ?>

        <div class="tf-section-title">
			<?php Icon::render( 'message-circle', 19 ); ?>
            <h2><?php echo esc_html__( 'Floating AI Chat Widget', 'tameshk-flow' ); ?></h2>
        </div>

        <div class="tf-field tf-field-toggle">
            <label class="tf-switch">
                <input type="checkbox" id="tf_chat_enabled" name="chat_enabled" value="1" <?php checked( $tameshkflow_chat_enabled ); ?> data-tf-require-target="tf_chat_base_url">
                <span class="tf-switch-slider"></span>
            </label>
            <div>
                <strong><?php echo esc_html__( 'Enable floating chat widget', 'tameshk-flow' ); ?></strong>
                <p class="tf-help"><?php echo esc_html__( 'Display your chosen AI assistant in the corner of your site. Requests are routed through your WordPress server.', 'tameshk-flow' ); ?></p>
            </div>
        </div>

        <div class="tf-field">
            <label for="tf_chat_provider" class="tf-label"><?php echo esc_html__( 'AI Connection', 'tameshk-flow' ); ?></label>
            <select id="tf_chat_provider" name="chat_provider" class="tf-select" data-tf-provider-select>
                <option value="local_openai" <?php selected( (string) ( $tameshkflow_settings['chat_provider'] ?? 'local_openai' ), 'local_openai' ); ?>><?php echo esc_html__( 'Local / OpenAI-compatible AI server', 'tameshk-flow' ); ?></option>
                <option value="webhook" <?php selected( (string) ( $tameshkflow_settings['chat_provider'] ?? 'webhook' ), 'webhook' ); ?>><?php echo esc_html__( 'External webhook (legacy)', 'tameshk-flow' ); ?></option>
            </select>
            <p class="tf-help"><?php echo esc_html__( 'Supports Ollama, LM Studio, LocalAI, llama.cpp server, vLLM, Jan and compatible APIs.', 'tameshk-flow' ); ?></p>
        </div>

        <div data-tf-provider-panel="local_openai">
            <div class="tf-field">
                <label for="tf_chat_base_url" class="tf-label"><?php echo esc_html__( 'AI Server Base URL', 'tameshk-flow' ); ?></label>
                <input type="url" id="tf_chat_base_url" name="chat_base_url" class="tf-input tf-ltr" value="<?php echo esc_attr( (string) ( $tameshkflow_settings['chat_base_url'] ?? 'http://127.0.0.1:11434/v1' ) ); ?>" placeholder="http://127.0.0.1:11434/v1">
                <p class="tf-help"><?php echo esc_html__( 'Ollama default: http://127.0.0.1:11434/v1. Use the address reachable from the WordPress server.', 'tameshk-flow' ); ?></p>
            </div>
            <div class="tf-field-row">
                <div class="tf-field">
                    <label for="tf_chat_model" class="tf-label"><?php echo esc_html__( 'Model ID', 'tameshk-flow' ); ?></label>
                    <input type="text" id="tf_chat_model" name="chat_model" class="tf-input tf-ltr" value="<?php echo esc_attr( (string) ( $tameshkflow_settings['chat_model'] ?? 'llama3.2' ) ); ?>" placeholder="llama3.2">
                </div>
                <div class="tf-field">
                    <label for="tf_chat_api_key" class="tf-label"><?php echo esc_html__( 'API Key (optional)', 'tameshk-flow' ); ?></label>
                    <input type="password" id="tf_chat_api_key" name="chat_api_key" class="tf-input tf-ltr" value="" autocomplete="new-password" placeholder="Leave blank to keep saved key">
                    <p class="tf-help"><?php echo esc_html__( 'Encrypted at rest. Leave blank to keep the current key.', 'tameshk-flow' ); ?></p>
                </div>
            </div>
        </div>

        <div class="tf-field" data-tf-provider-panel="webhook">
            <label for="tf_chat_webhook_url" class="tf-label">
				<?php echo esc_html__( 'Chat Webhook URL', 'tameshk-flow' ); ?>
                <span class="tf-req-mark <?php echo $tameshkflow_chat_enabled ? '' : 'tf-hidden'; ?>" data-tf-req-indicator="tf_chat_webhook_url">*</span>
            </label>
            <input type="url" id="tf_chat_webhook_url" name="chat_webhook_url" class="tf-input tf-ltr" value="<?php echo esc_attr( (string) ( $tameshkflow_settings['chat_webhook_url'] ?? '' ) ); ?>" placeholder="https://tameshkflow.ir/webhook/YOUR-TOKEN/chat" <?php echo $tameshkflow_chat_enabled ? 'required' : ''; ?>>
            <p class="tf-help"><?php echo esc_html__( 'Compatibility mode for external workflow platforms that expose a chat webhook.', 'tameshk-flow' ); ?></p>
        </div>

        <div class="tf-field">
            <label for="tf_chat_widget_mode" class="tf-label"><?php echo esc_html__( 'Widget Display Mode', 'tameshk-flow' ); ?></label>
            <select id="tf_chat_widget_mode" name="chat_widget_mode" class="tf-select" data-tf-mode-select>
                <option value="embed" <?php selected( $tameshkflow_widget_mode, 'embed' ); ?>><?php echo esc_html__( 'External embedded chat (iframe)', 'tameshk-flow' ); ?></option>
                <option value="native" <?php selected( $tameshkflow_widget_mode, 'native' ); ?>><?php echo esc_html__( 'Native WordPress Light Widget (Proxy API)', 'tameshk-flow' ); ?></option>
            </select>
            <p class="tf-help"><?php echo esc_html__( 'Embedded mode loads the configured public chat page. Local AI connections use the native widget.', 'tameshk-flow' ); ?></p>
        </div>

        <div class="tf-field <?php echo $tameshkflow_widget_mode !== 'embed' ? 'tf-hidden' : ''; ?>" data-tf-mode-panel="embed">
            <label for="tf_chat_theme" class="tf-label"><?php echo esc_html__( 'Chat Theme', 'tameshk-flow' ); ?></label>
            <select id="tf_chat_theme" name="chat_theme" class="tf-select">
                <option value="auto" <?php selected( $tameshkflow_chat_theme, 'auto' ); ?>><?php echo esc_html__( 'Match Website Theme (Auto)', 'tameshk-flow' ); ?></option>
                <option value="light" <?php selected( $tameshkflow_chat_theme, 'light' ); ?>><?php echo esc_html__( 'Light Mode', 'tameshk-flow' ); ?></option>
                <option value="dark" <?php selected( $tameshkflow_chat_theme, 'dark' ); ?>><?php echo esc_html__( 'Dark Mode', 'tameshk-flow' ); ?></option>
            </select>
        </div>

        <div class="tf-native-fields <?php echo $tameshkflow_widget_mode !== 'native' ? 'tf-hidden' : ''; ?>" data-tf-mode-panel="native">
            <div class="tf-field-row">
                <div class="tf-field">
                    <label for="tf_chat_title" class="tf-label"><?php echo esc_html__( 'Widget Title', 'tameshk-flow' ); ?></label>
                    <input type="text" id="tf_chat_title" name="chat_title" class="tf-input" value="<?php echo esc_attr( (string) ( $tameshkflow_settings['chat_title'] ?? '' ) ); ?>" placeholder="<?php echo esc_attr__( 'AI Assistant', 'tameshk-flow' ); ?>">
                </div>

                <div class="tf-field">
                    <label for="tf_chat_subtitle" class="tf-label"><?php echo esc_html__( 'Subtitle', 'tameshk-flow' ); ?></label>
                    <input type="text" id="tf_chat_subtitle" name="chat_subtitle" class="tf-input" value="<?php echo esc_attr( (string) ( $tameshkflow_settings['chat_subtitle'] ?? '' ) ); ?>" placeholder="<?php echo esc_attr__( 'Online and ready to help', 'tameshk-flow' ); ?>">
                </div>
            </div>

            <div class="tf-field">
                <label for="tf_chat_welcome_message" class="tf-label"><?php echo esc_html__( 'Welcome Message', 'tameshk-flow' ); ?></label>
                <textarea id="tf_chat_welcome_message" name="chat_welcome_message" rows="3" class="tf-textarea" placeholder="<?php echo esc_attr__( 'Hello! How can I help you today?', 'tameshk-flow' ); ?>"><?php echo esc_textarea( (string) ( $tameshkflow_settings['chat_welcome_message'] ?? '' ) ); ?></textarea>
            </div>

            <div class="tf-field">
                <label for="tf_chat_placeholder" class="tf-label"><?php echo esc_html__( 'Input Placeholder', 'tameshk-flow' ); ?></label>
                <input type="text" id="tf_chat_placeholder" name="chat_placeholder" class="tf-input" value="<?php echo esc_attr( (string) ( $tameshkflow_settings['chat_placeholder'] ?? '' ) ); ?>" placeholder="<?php echo esc_attr__( 'Type your message...', 'tameshk-flow' ); ?>">
            </div>
        </div>

        <div class="tf-field-row">
            <div class="tf-field">
                <label for="tf_chat_primary_color" class="tf-label"><?php echo esc_html__( 'Launcher Color', 'tameshk-flow' ); ?></label>
                <div class="tf-color-row">
                    <input type="color" id="tf_chat_primary_color" name="chat_primary_color" class="tf-color-input" value="<?php echo esc_attr( (string) ( $tameshkflow_settings['chat_primary_color'] ?? '#E11D48' ) ); ?>">
                    <span class="tf-color-hex tf-ltr" data-tf-color-preview><?php echo esc_html( (string) ( $tameshkflow_settings['chat_primary_color'] ?? '#E11D48' ) ); ?></span>
                </div>
            </div>

            <div class="tf-field">
                <label for="tf_chat_position" class="tf-label"><?php echo esc_html__( 'Bubble Position', 'tameshk-flow' ); ?></label>
                <select id="tf_chat_position" name="chat_position" class="tf-select">
                    <option value="right" <?php selected( (string) ( $tameshkflow_settings['chat_position'] ?? 'right' ), 'right' ); ?>><?php echo esc_html__( 'Bottom Right', 'tameshk-flow' ); ?></option>
                    <option value="left" <?php selected( (string) ( $tameshkflow_settings['chat_position'] ?? 'right' ), 'left' ); ?>><?php echo esc_html__( 'Bottom Left', 'tameshk-flow' ); ?></option>
                </select>
            </div>
        </div>

        <div class="tf-field">
            <label for="tf_chat_display_mode" class="tf-label"><?php echo esc_html__( 'Visibility', 'tameshk-flow' ); ?></label>
            <select id="tf_chat_display_mode" name="chat_display_mode" class="tf-select" data-tf-toggle-target="tf-pages-wrap">
                <option value="all" <?php selected( $tameshkflow_display_mode, 'all' ); ?>><?php echo esc_html__( 'All Pages', 'tameshk-flow' ); ?></option>
                <option value="selected" <?php selected( $tameshkflow_display_mode, 'selected' ); ?>><?php echo esc_html__( 'Only Selected Pages', 'tameshk-flow' ); ?></option>
                <option value="exclude" <?php selected( $tameshkflow_display_mode, 'exclude' ); ?>><?php echo esc_html__( 'Exclude Selected Pages', 'tameshk-flow' ); ?></option>
            </select>
        </div>

        <div class="tf-field <?php echo $tameshkflow_display_mode === 'all' ? 'tf-hidden' : ''; ?>" id="tf-pages-wrap">
            <label for="tf_chat_page_ids" class="tf-label"><?php echo esc_html__( 'Select Pages', 'tameshk-flow' ); ?></label>
            <select id="tf_chat_page_ids" name="chat_page_ids[]" class="tf-select tf-multiselect" multiple size="5">
				<?php foreach ( $tameshkflow_pages as $tameshkflow_page ) : ?>
                    <option value="<?php echo esc_attr( (string) $tameshkflow_page->ID ); ?>" <?php selected( in_array( (int) $tameshkflow_page->ID, $tameshkflow_selected_pages, true ) ); ?>>
						<?php echo esc_html( $tameshkflow_page->post_title ); ?>
                    </option>
				<?php endforeach; ?>
            </select>
        </div>

        <div class="tf-form-footer">
            <button type="submit" class="tf-btn tf-btn-primary">
				<?php Icon::render( 'check', 17 ); ?>
                <span><?php echo esc_html__( 'Save Widget Settings', 'tameshk-flow' ); ?></span>
            </button>
        </div>
    </form>

    <aside class="tf-stack">
        <div class="tf-card">
            <div class="tf-section-title">
				<?php Icon::render( 'clipboard-list', 19 ); ?>
                <h2><?php echo esc_html__( 'Form Embed Shortcode', 'tameshk-flow' ); ?></h2>
            </div>
            <p class="tf-card-text">
				<?php echo esc_html__( 'Embed any external form endpoint inside pages or posts using this shortcode:', 'tameshk-flow' ); ?>
            </p>
            <div class="tf-code-box">
                <code class="tf-ltr" id="tf-sc-form">[tameshkflow_form url="https://your-server.example/webhook/TOKEN/form" height="620"]</code>
                <button type="button" class="tf-btn tf-btn-secondary tf-btn-xs" data-tf-copy="#tf-sc-form">
					<?php Icon::render( 'copy', 15 ); ?>
                    <span><?php echo esc_html__( 'Copy', 'tameshk-flow' ); ?></span>
                </button>
            </div>
        </div>

        <div class="tf-card">
            <div class="tf-section-title">
				<?php Icon::render( 'message-circle', 19 ); ?>
                <h2><?php echo esc_html__( 'Inline Chat Shortcode', 'tameshk-flow' ); ?></h2>
            </div>
            <p class="tf-card-text">
				<?php echo esc_html__( 'Place an inline AI chat box directly inside any page content:', 'tameshk-flow' ); ?>
            </p>
            <div class="tf-code-box">
                <code class="tf-ltr" id="tf-sc-chat">[tameshkflow_chat url="https://your-server.example/webhook/TOKEN/chat" height="540"]</code>
                <button type="button" class="tf-btn tf-btn-secondary tf-btn-xs" data-tf-copy="#tf-sc-chat">
					<?php Icon::render( 'copy', 15 ); ?>
                    <span><?php echo esc_html__( 'Copy', 'tameshk-flow' ); ?></span>
                </button>
            </div>
            <p class="tf-help">
				<?php echo esc_html__( 'If you omit the url attribute, the default Chat URL saved on the left will be used automatically.', 'tameshk-flow' ); ?>
            </p>
        </div>
    </aside>
</div>
