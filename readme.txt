=== Tameshk Flow ===
Contributors: mehrshadhassankhani
Tags: automation, webhook, ai chat, workflow, woocommerce
Requires at least: 6.2
Tested up to: 7.2
Requires PHP: 8.0
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Connect WordPress and WooCommerce events to Tameshk Flow webhooks, embed AI chat widgets, and publish Tameshk Flow forms.

== Description ==

Tameshk Flow for WordPress bridges your WordPress and WooCommerce site with your Tameshk Flow cloud or self-hosted workflows.

= Key Features =

* **WordPress & WooCommerce Webhook Automations**: Automatically trigger Tameshk Flow workflows when posts are published or updated, comments are submitted, users register or log in, WooCommerce orders are created or change status, products are updated, or stock runs low.
* **Smart Test & Production URLs**: Paste either your Production (`/webhook/...`) or Test (`/webhook-test/...`) URL from Tameshk Flow and send sample test payloads with one click.
* **Secure Authentication**: Supports None, Bearer Token, and Basic Auth with encrypted credential storage.
* **Execution Logs & Retry**: Inspect outgoing JSON payloads, HTTP status codes, response bodies, and retry failed webhook deliveries directly from WordPress.
* **Floating AI Chat Widget**: Add a responsive floating chat bubble connected to your Tameshk Flow "On Chat Message" trigger, supporting both Embedded Chat (with automatic light/dark website theme matching) and Native Light Widget modes.
* **Shortcodes for Forms & Inline Chat**: Embed Tameshk Flow forms with `[tameshkflow_form]` and inline chat interfaces with `[tameshkflow_chat]`.

= External Services =

This plugin connects to the Tameshk Flow workflow automation platform (`https://tameshkflow.ir`, or a self-hosted Tameshk Flow instance configured by the site administrator) to execute user-configured automations, chat widgets, and embedded forms.

Data transmitted to Tameshk Flow:

* **Webhook Automations**: When an enabled WordPress or WooCommerce event occurs (or when an administrator clicks "Send Test"), the plugin sends a JSON payload containing the relevant event details (such as post, comment, user, order, or product data) to the webhook URL configured by the site administrator.
* **AI Chat Widget**: When a visitor sends a message in the floating chat widget (Native mode), the visitor's message and a temporary browser session identifier are forwarded to the configured Tameshk Flow Chat Webhook URL to generate a reply. In Embedded mode or when using `[tameshkflow_chat]` / `[tameshkflow_form]`, the visitor's browser loads the public Tameshk Flow chat or form URL inside an iframe.

Service legal documents:

* Terms of Service: https://tameshkflow.ir/terms
* Privacy Policy: https://tameshkflow.ir/privacy

== Installation ==

1. Upload the `tameshk-flow` folder to `/wp-content/plugins/` or install the plugin via the WordPress Plugins screen.
2. Activate the plugin through the **Plugins** screen in WordPress.
3. Navigate to **Tameshk Flow** in your WordPress admin menu to configure Webhook Automations, the AI Chat Widget, or General Settings.

== Frequently Asked Questions ==

= Do I need a Tameshk Flow account? =

Yes. You need an active workflow with a Webhook Trigger, Chat Trigger, or Form Trigger on Tameshk Flow (`https://tameshkflow.ir`) or your own self-hosted Tameshk Flow instance.

= Does it work without WooCommerce? =

Yes. All WordPress core triggers, the AI Chat Widget, and Form/Chat shortcodes work without WooCommerce. WooCommerce triggers are automatically enabled when WooCommerce is active.

= How do I embed a form or chat inside a page? =

Use `[tameshkflow_form url="https://tameshkflow.ir/webhook/YOUR-TOKEN/form" height="620"]` for forms, or `[tameshkflow_chat url="https://tameshkflow.ir/webhook/YOUR-TOKEN/chat" height="540"]` for inline chat.

= Does uninstalling remove my data? =

By default, your automations and settings are preserved on uninstall. You can enable **Delete all plugin data on uninstall** in **Tameshk Flow > Settings** to remove all plugin tables and options upon deletion.

== Changelog ==

= 1.0.0 =
* Initial release with WordPress and WooCommerce webhook automations, encrypted webhook auth, execution logs with retry, floating AI chat widget (Embedded and Native modes), and Form/Chat shortcodes.
