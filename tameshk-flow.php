<?php
/**
 * Plugin Name:       FlowBridge
 * Description:       White-label WordPress automation bridge with local AI chat and OpenAI-compatible model connections.
 * Version:           1.1.0
 * Requires at least: 6.2
 * Requires PHP:      8.0
 * Author:            FlowBridge
 * Author URI:        https://github.com/imanbarati/tameshk-flow-wordpress
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       tameshk-flow
 * Domain Path:       /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'TAMESHKFLOW_VERSION', '1.1.0' );
define( 'TAMESHKFLOW_DB_VERSION', '1.0.0' );
define( 'TAMESHKFLOW_FILE', __FILE__ );
define( 'TAMESHKFLOW_PATH', plugin_dir_path( __FILE__ ) );
define( 'TAMESHKFLOW_URL', plugin_dir_url( __FILE__ ) );
define( 'TAMESHKFLOW_BASENAME', plugin_basename( __FILE__ ) );

require_once TAMESHKFLOW_PATH . 'includes/Autoloader.php';

TameshkFlow\Autoloader::register();

register_activation_hook( TAMESHKFLOW_FILE, array( TameshkFlow\Activator::class, 'activate' ) );
register_deactivation_hook( TAMESHKFLOW_FILE, array( TameshkFlow\Deactivator::class, 'deactivate' ) );

add_action(
	'before_woocommerce_init',
	static function (): void {
		if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', TAMESHKFLOW_FILE, true );
		}
	}
);

add_action(
	'plugins_loaded',
	static function (): void {
		TameshkFlow\Plugin::instance()->init();
	}
);
