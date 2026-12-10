<?php

namespace TameshkFlow\Integrations;

use TameshkFlow\Webhooks\Dispatcher;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class WooCommerceEvents {

	private Dispatcher $dispatcher;
	private array $dispatched_orders = array();
	private array $dispatched_products = array();

	public function __construct( Dispatcher $dispatcher ) {
		$this->dispatcher = $dispatcher;
	}

	public function register(): void {
		if ( ! class_exists( 'WooCommerce' ) ) {
			return;
		}

		add_action( 'woocommerce_new_order', array( $this, 'on_order_created' ), 20, 2 );
		add_action( 'woocommerce_order_status_changed', array( $this, 'on_order_status_changed' ), 20, 4 );
		add_action( 'woocommerce_new_product', array( $this, 'on_product_saved' ), 20, 2 );
		add_action( 'woocommerce_update_product', array( $this, 'on_product_saved' ), 20, 2 );
		add_action( 'woocommerce_low_stock', array( $this, 'on_low_stock' ), 20, 1 );
	}

	public function on_order_created( int $order_id, mixed $order = null ): void {
		if ( isset( $this->dispatched_orders[ $order_id ] ) ) {
			return;
		}

		if ( ! is_object( $order ) && function_exists( 'wc_get_order' ) ) {
			$order = wc_get_order( $order_id );
		}

		if ( ! is_object( $order ) ) {
			return;
		}

		$status = method_exists( $order, 'get_status' ) ? (string) $order->get_status() : '';
		if ( in_array( $status, array( 'checkout-draft', 'auto-draft' ), true ) ) {
			return;
		}

		$this->dispatched_orders[ $order_id ] = true;

		$this->dispatcher->dispatch_event(
			'wc.order_created',
			array( 'order' => $this->format_order( $order ) )
		);
	}

	public function on_order_status_changed( int $order_id, string $old_status, string $new_status, mixed $order = null ): void {
		if ( ! is_object( $order ) && function_exists( 'wc_get_order' ) ) {
			$order = wc_get_order( $order_id );
		}

		if ( ! is_object( $order ) ) {
			return;
		}

		$status = method_exists( $order, 'get_status' ) ? (string) $order->get_status() : '';
		if ( in_array( $status, array( 'checkout-draft', 'auto-draft' ), true ) ) {
			return;
		}

		$formatted                    = $this->format_order( $order );
		$formatted['previous_status'] = $old_status;
		$formatted['status']          = $new_status;

		$this->dispatcher->dispatch_event(
			'wc.order_status_changed',
			array( 'order' => $formatted )
		);
	}

	public function on_product_saved( int $product_id, mixed $product = null ): void {
		if ( isset( $this->dispatched_products[ $product_id ] ) ) {
			return;
		}

		if ( ! is_object( $product ) && function_exists( 'wc_get_product' ) ) {
			$product = wc_get_product( $product_id );
		}

		if ( ! is_object( $product ) ) {
			return;
		}

		$this->dispatched_products[ $product_id ] = true;

		$this->dispatcher->dispatch_event(
			'wc.product_saved',
			array( 'product' => $this->format_product( $product ) )
		);
	}

	public function on_low_stock( mixed $product ): void {
		if ( ! is_object( $product ) ) {
			return;
		}

		$this->dispatcher->dispatch_event(
			'wc.low_stock',
			array( 'product' => $this->format_product( $product ) )
		);
	}

	private function format_order( object $order ): array {
		$items = array();

		if ( method_exists( $order, 'get_items' ) ) {
			foreach ( $order->get_items() as $item ) {
				if ( ! is_object( $item ) || ! method_exists( $item, 'get_name' ) ) {
					continue;
				}
				$items[] = array(
					'product_id' => method_exists( $item, 'get_product_id' ) ? (int) $item->get_product_id() : 0,
					'name'       => (string) $item->get_name(),
					'quantity'   => method_exists( $item, 'get_quantity' ) ? (int) $item->get_quantity() : 1,
					'total'      => method_exists( $item, 'get_total' ) ? (string) $item->get_total() : '0',
				);
			}
		}

		return array(
			'id'             => method_exists( $order, 'get_id' ) ? (int) $order->get_id() : 0,
			'number'         => method_exists( $order, 'get_order_number' ) ? (string) $order->get_order_number() : '',
			'status'         => method_exists( $order, 'get_status' ) ? (string) $order->get_status() : '',
			'currency'       => method_exists( $order, 'get_currency' ) ? (string) $order->get_currency() : '',
			'total'          => method_exists( $order, 'get_total' ) ? (string) $order->get_total() : '0',
			'payment_method' => method_exists( $order, 'get_payment_method' ) ? (string) $order->get_payment_method() : '',
			'customer_id'    => method_exists( $order, 'get_customer_id' ) ? (int) $order->get_customer_id() : 0,
			'billing'        => array(
				'first_name' => method_exists( $order, 'get_billing_first_name' ) ? (string) $order->get_billing_first_name() : '',
				'last_name'  => method_exists( $order, 'get_billing_last_name' ) ? (string) $order->get_billing_last_name() : '',
				'email'      => method_exists( $order, 'get_billing_email' ) ? (string) $order->get_billing_email() : '',
				'phone'      => method_exists( $order, 'get_billing_phone' ) ? (string) $order->get_billing_phone() : '',
				'city'       => method_exists( $order, 'get_billing_city' ) ? (string) $order->get_billing_city() : '',
				'address_1'  => method_exists( $order, 'get_billing_address_1' ) ? (string) $order->get_billing_address_1() : '',
			),
			'items'          => $items,
		);
	}

	private function format_product( object $product ): array {
		return array(
			'id'             => method_exists( $product, 'get_id' ) ? (int) $product->get_id() : 0,
			'name'           => method_exists( $product, 'get_name' ) ? (string) $product->get_name() : '',
			'sku'            => method_exists( $product, 'get_sku' ) ? (string) $product->get_sku() : '',
			'type'           => method_exists( $product, 'get_type' ) ? (string) $product->get_type() : '',
			'status'         => method_exists( $product, 'get_status' ) ? (string) $product->get_status() : '',
			'price'          => method_exists( $product, 'get_price' ) ? (string) $product->get_price() : '',
			'regular_price'  => method_exists( $product, 'get_regular_price' ) ? (string) $product->get_regular_price() : '',
			'sale_price'     => method_exists( $product, 'get_sale_price' ) ? (string) $product->get_sale_price() : '',
			'stock_status'   => method_exists( $product, 'get_stock_status' ) ? (string) $product->get_stock_status() : '',
			'stock_quantity' => method_exists( $product, 'get_stock_quantity' ) ? $product->get_stock_quantity() : null,
			'url'            => method_exists( $product, 'get_permalink' ) ? (string) $product->get_permalink() : '',
		);
	}
}
