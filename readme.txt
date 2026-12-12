=== FlowBridge ===
Contributors: imanbarati
Tags: automation, webhook, ai chat, local ai, woocommerce
Requires at least: 6.2
Tested up to: 7.2
Requires PHP: 8.0
Stable tag: 1.1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

White-label WordPress automation bridge with local AI chat and OpenAI-compatible model connections.

== Description ==

FlowBridge connects WordPress and WooCommerce events to configurable webhooks and provides a floating AI chat widget. Native chat can connect directly to local model servers or any OpenAI-compatible Chat Completions endpoint.

= Local AI Compatibility =

* Ollama, LM Studio, LocalAI, llama.cpp server, vLLM, Jan, and compatible APIs.
* Configurable base URL and model ID.
* Optional API key, encrypted at rest.
* Native WordPress proxy; browser visitors never receive the model API key.
* No cloud account is required when using a local model.

= Automation Features =

* WordPress post, comment, registration and login triggers.
* WooCommerce order, product and low-stock triggers.
* Configurable webhook authentication and custom headers.
* Execution logs, retry controls, and scheduled cleanup.
* External webhook chat compatibility and form/chat shortcodes.
* WooCommerce HPOS compatibility.

= Local AI Setup =

1. Start an OpenAI-compatible local inference server.
2. In FlowBridge > Chat & Forms, enable the widget and select Native WordPress Light Widget.
3. Select Local / OpenAI-compatible AI server.
4. Set the server base URL and model ID. For Ollama, a common base URL is `http://127.0.0.1:11434/v1`.
5. Add an API key only if required by the server.

Important: the base URL must be reachable from the WordPress server. If WordPress runs in a container, localhost refers to that container, not the host machine. Do not expose unauthenticated model servers publicly.

= External Services =

In local AI mode, chat messages are sent by the WordPress server to the AI endpoint configured by the site administrator. The connection can remain on a private local network. In webhook or iframe modes, data is sent to the administrator-configured external endpoint.

= Installation =

1. Upload the plugin folder to /wp-content/plugins/ or install its ZIP.
2. Activate FlowBridge in the Plugins screen.
3. Open FlowBridge in the WordPress admin menu.

= Frequently Asked Questions =

= Do I need a cloud AI account? =

No. Use a local model server such as Ollama, LM Studio, LocalAI, llama.cpp, vLLM or Jan. An API key is only needed if the selected endpoint requires it.

= Does it work without WooCommerce? =

Yes. WordPress automations, local AI chat and shortcodes work without WooCommerce.

= What does localhost mean? =

It is the network namespace of the WordPress server. If your model server is on another machine or container, configure a reachable hostname or IP address.

= Does uninstalling remove my data? =

By default, settings and logs are preserved. The administrator can enable deletion in FlowBridge > Settings.

== Changelog ==

= 1.1.0 =
* White-label product rebrand to FlowBridge.
* Added OpenAI-compatible local AI chat connections.
* Added encrypted optional API key storage.
* Preserved legacy internal identifiers and webhook mode.
