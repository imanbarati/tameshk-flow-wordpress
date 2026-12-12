# FlowBridge

**A white-label WordPress and WooCommerce automation bridge with local AI chat.**

FlowBridge connects WordPress and WooCommerce events to configurable webhooks and adds an embeddable AI chat widget. Local AI chat uses the OpenAI-compatible Chat Completions API, so no vendor account or cloud AI subscription is required.

## Local AI providers

Compatible with:
- Ollama (OpenAI-compatible endpoint, commonly `http://127.0.0.1:11434/v1`)
- LM Studio
- LocalAI
- llama.cpp server
- vLLM
- Jan
- Any server implementing `POST /v1/chat/completions`

Configure **FlowBridge → Chat & Forms**:
1. Enable the floating widget and choose **Native WordPress Light Widget**.
2. Select **Local / OpenAI-compatible AI server**.
3. Enter the base URL reachable from the WordPress server.
4. Enter the exact model ID exposed by that server.
5. Add an API key only if your server requires one. The key is encrypted before it is stored.
6. Save and test the chat on the front end.

**Networking note:** `127.0.0.1` means the machine or container running WordPress. If WordPress and the model server run on different machines or containers, use a reachable LAN hostname/IP and ensure the server is bound to an interface WordPress can access. Do not expose an unauthenticated model server to the public internet.

## Other features

- WordPress events: published/updated posts, comments, user registration and login.
- WooCommerce events: order creation/status changes, product saves and low stock.
- Configurable webhook authentication, headers, methods, execution logs and retry.
- External webhook chat compatibility for existing workflows.
- Form and inline chat shortcodes.
- WooCommerce HPOS compatibility and Persian/English translation support.

## Requirements

- WordPress 6.2+
- PHP 8.0+
- WooCommerce is optional; only store triggers require it.
- A local AI server is optional; any OpenAI-compatible endpoint can be used.

## Installation

Install the plugin ZIP from GitHub Releases or copy the plugin directory to `wp-content/plugins/`, then activate **FlowBridge** in WordPress.

## Compatibility

This white-label fork retains legacy internal WordPress option names, text domain, REST route and shortcode identifiers so existing installations and embeds can be migrated without changing stored data. The visible product name and brand are FlowBridge.

## License

GPL-2.0-or-later. See [LICENSE](LICENSE).
