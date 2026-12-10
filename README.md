# Tameshk Flow for WordPress

Official WordPress & WooCommerce integration plugin for **[Tameshk Flow](https://tameshkflow.ir)** — automate workflows via webhooks, embed AI chat widgets, and publish Tameshk Flow forms directly inside your WordPress site.

## Features

- **WordPress & WooCommerce Webhook Automations**
  Automatically trigger Tameshk Flow workflows on site events:
  - **WordPress Core**: Post Published (`wp.post_published`), Post Updated (`wp.post_updated`), Comment Submitted (`wp.comment_created`), User Registered (`wp.user_registered`), User Logged In (`wp.user_login`).
  - **WooCommerce** *(automatically enabled when WooCommerce is active)*: New Order Created (`wc.order_created`), Order Status Changed (`wc.order_status_changed`), Product Created or Updated (`wc.product_saved`), Product Low Stock (`wc.low_stock`).
- **Smart Production & Test Webhook URLs**
  Paste either your Production (`/webhook/...`) or Test (`/webhook-test/...`) URL from Tameshk Flow — both endpoints are automatically resolved, and you can send a sample payload with one click using the **Test** button.
- **Secure Authentication & Custom Headers**
  Supports `None`, `Bearer Token`, and `Basic Auth` (with encrypted credential storage), plus custom HTTP headers and selectable HTTP methods (`POST`, `PUT`, `PATCH`, `GET`, `DELETE`).
- **Execution Logs & One-Click Retry**
  Inspect outgoing JSON payloads, HTTP response codes, execution duration, and response bodies, and retry failed deliveries directly from **Tameshk Flow → Execution Logs** with configurable automatic log retention.
- **Floating AI Chat Widget**
  Connect a floating chat bubble to your Tameshk Flow Chat Trigger with two modes:
  - **Embedded Chat**: Loads the Tameshk Flow hosted chat UI with automatic light/dark theme detection.
  - **Native Light Widget**: Renders a built-in customizable chat bubble and proxies messages through the WordPress REST endpoint (`/wp-json/tameshk-flow/v1/chat`) with rate limiting.
  - Supports display targeting across all pages, selected pages, or excluded pages.
- **Shortcodes for Inline Forms & Chat**
  - `[tameshkflow_form url="https://tameshkflow.ir/webhook/YOUR-TOKEN/form" height="620"]`
  - `[tameshkflow_chat url="https://tameshkflow.ir/webhook/YOUR-TOKEN/chat" height="540" theme="light"]`
- **WooCommerce HPOS Compatible**
  Declares compatibility with WooCommerce High-Performance Order Storage (`custom_order_tables`).

## Requirements

- WordPress **6.2** or higher
- PHP **8.0** or higher
- A [Tameshk Flow](https://tameshkflow.ir) cloud account or self-hosted Tameshk Flow instance
- WooCommerce *(optional, only required for WooCommerce triggers)*

## Installation

### From GitHub Releases (Recommended)
1. Download the latest `tameshk-flow.zip` from the [Releases](../../releases) page.
2. In your WordPress admin dashboard, go to **Plugins → Add New → Upload Plugin**.
3. Upload the `.zip` file, click **Install Now**, and activate the plugin.

### Manual Installation
1. Clone or download this repository into your WordPress plugins directory as `tameshk-flow`:
   ```bash
   cd wp-content/plugins
   git clone https://github.com/MehrshadDev/tameshk-flow-wordpress.git tameshk-flow
   ```
2. Activate **Tameshk Flow** from the **Plugins** screen in WordPress.

## Configuration

1. Open **Tameshk Flow → Settings** to set your Tameshk Flow App URL (defaults to `https://tameshkflow.ir`), request timeout, and log retention period.
2. Open **Tameshk Flow → Automations** to create webhook automations for WordPress or WooCommerce events.
3. Open **Tameshk Flow → Chat & Forms** to configure the floating AI chat widget or copy form/chat shortcodes.

## Project Structure

```text
tameshk-flow/
├── assets/             # Admin & frontend CSS/JS, SVG icons, and brand assets
├── includes/
│   ├── Admin/          # Admin pages, menu, assets, and form controllers
│   ├── Database/       # Custom tables schema and repositories
│   ├── Frontend/       # Chat widget, REST chat proxy, and shortcodes
│   ├── Integrations/   # WordPress Core and WooCommerce event hooks
│   └── Webhooks/       # Event registry and HTTP webhook dispatcher
├── languages/          # Translation files
├── templates/          # Admin and frontend view templates
├── tameshk-flow.php    # Plugin bootstrap file
├── uninstall.php       # Optional data cleanup on uninstall
└── readme.txt          # WordPress.org plugin directory readme
```

## Contributing

Contributions, bug reports, and pull requests are welcome! Feel free to open an issue or submit a PR.

## License

This project is licensed under the **GNU General Public License v2.0 or later** — see the [LICENSE](LICENSE) file for details.
