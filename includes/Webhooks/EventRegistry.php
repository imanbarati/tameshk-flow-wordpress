<?php

namespace TameshkFlow\Webhooks;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class EventRegistry {

	public static function all(): array {
		return array(
			'wp.post_published'       => array(
				'key'         => 'wp.post_published',
				'label'       => __( 'Post Published', 'tameshk-flow' ),
				'group'       => 'wordpress',
				'description' => __( 'Fires when a new post is published.', 'tameshk-flow' ),
				'requires_wc' => false,
			),
			'wp.post_updated'         => array(
				'key'         => 'wp.post_updated',
				'label'       => __( 'Post Updated', 'tameshk-flow' ),
				'group'       => 'wordpress',
				'description' => __( 'Fires when an already published post is updated.', 'tameshk-flow' ),
				'requires_wc' => false,
			),
			'wp.comment_created'      => array(
				'key'         => 'wp.comment_created',
				'label'       => __( 'Comment Submitted', 'tameshk-flow' ),
				'group'       => 'wordpress',
				'description' => __( 'Fires when a new comment is submitted on any post.', 'tameshk-flow' ),
				'requires_wc' => false,
			),
			'wp.user_registered'      => array(
				'key'         => 'wp.user_registered',
				'label'       => __( 'User Registered', 'tameshk-flow' ),
				'group'       => 'wordpress',
				'description' => __( 'Fires when a new user account is registered.', 'tameshk-flow' ),
				'requires_wc' => false,
			),
			'wp.user_login'           => array(
				'key'         => 'wp.user_login',
				'label'       => __( 'User Logged In', 'tameshk-flow' ),
				'group'       => 'wordpress',
				'description' => __( 'Fires whenever a user signs into WordPress.', 'tameshk-flow' ),
				'requires_wc' => false,
			),
			'wc.order_created'        => array(
				'key'         => 'wc.order_created',
				'label'       => __( 'New Order Created', 'tameshk-flow' ),
				'group'       => 'woocommerce',
				'description' => __( 'Fires when a new WooCommerce order is placed.', 'tameshk-flow' ),
				'requires_wc' => true,
			),
			'wc.order_status_changed' => array(
				'key'         => 'wc.order_status_changed',
				'label'       => __( 'Order Status Changed', 'tameshk-flow' ),
				'group'       => 'woocommerce',
				'description' => __( 'Fires when a WooCommerce order transitions to a new status.', 'tameshk-flow' ),
				'requires_wc' => true,
			),
			'wc.product_saved'        => array(
				'key'         => 'wc.product_saved',
				'label'       => __( 'Product Created or Updated', 'tameshk-flow' ),
				'group'       => 'woocommerce',
				'description' => __( 'Fires when a WooCommerce product is created or saved.', 'tameshk-flow' ),
				'requires_wc' => true,
			),
			'wc.low_stock'            => array(
				'key'         => 'wc.low_stock',
				'label'       => __( 'Product Low Stock', 'tameshk-flow' ),
				'group'       => 'woocommerce',
				'description' => __( 'Fires when a WooCommerce product reaches its low stock threshold.', 'tameshk-flow' ),
				'requires_wc' => true,
			),
		);
	}

	public static function grouped(): array {
		$groups = array(
			'wordpress'   => array(
				'label'  => __( 'WordPress Core', 'tameshk-flow' ),
				'events' => array(),
			),
			'woocommerce' => array(
				'label'  => __( 'WooCommerce', 'tameshk-flow' ),
				'events' => array(),
			),
		);

		foreach ( self::all() as $event ) {
			$groups[ $event['group'] ]['events'][] = $event;
		}

		return $groups;
	}

	public static function exists( string $key ): bool {
		return array_key_exists( $key, self::all() );
	}

	public static function label( string $key ): string {
		$all = self::all();

		return isset( $all[ $key ]['label'] ) ? (string) $all[ $key ]['label'] : $key;
	}

	public static function sample_payload( string $event_key ): array {
		$base = array(
			'event'        => $event_key,
			'is_test'      => true,
			'triggered_at' => gmdate( 'c' ),
			'site'         => array(
				'name' => get_bloginfo( 'name' ),
				'url'  => home_url(),
			),
		);

		$sample_data = match ( $event_key ) {
			'wp.post_published', 'wp.post_updated' => array(
				'post' => array(
					'id'           => 101,
					'title'        => 'Sample Blog Post',
					'slug'         => 'sample-blog-post',
					'status'       => 'publish',
					'type'         => 'post',
					'url'          => home_url( '/sample-blog-post/' ),
					'excerpt'      => 'This is a sample test payload sent from Tameshk Flow WordPress plugin.',
					'author_id'    => 1,
					'author_name'  => 'Admin',
					'categories'   => array( 'News' ),
					'published_at' => gmdate( 'c' ),
				),
			),
			'wp.comment_created' => array(
				'comment' => array(
					'id'           => 42,
					'post_id'      => 101,
					'post_title'   => 'Sample Blog Post',
					'author_name'  => 'Sample Visitor',
					'author_email' => 'visitor@example.com',
					'content'      => 'Great article! Testing Tameshk Flow webhook.',
					'status'       => 'approved',
					'created_at'   => gmdate( 'c' ),
				),
			),
			'wp.user_registered', 'wp.user_login' => array(
				'user' => array(
					'id'           => 15,
					'username'     => 'sample_user',
					'email'        => 'user@example.com',
					'display_name' => 'Sample User',
					'first_name'   => 'Sample',
					'last_name'    => 'User',
					'roles'        => array( 'subscriber' ),
				),
			),
			'wc.order_created', 'wc.order_status_changed' => array(
				'order' => array(
					'id'              => 1048,
					'number'          => '1048',
					'status'          => 'processing',
					'previous_status' => 'pending',
					'currency'        => 'IRT',
					'total'           => '450000',
					'payment_method'  => 'zarinpal',
					'billing'         => array(
						'first_name' => 'Ali',
						'last_name'  => 'Mohammadi',
						'email'      => 'customer@example.com',
						'phone'      => '09120000000',
						'city'       => 'Tehran',
					),
					'items'           => array(
						array(
							'product_id' => 25,
							'name'       => 'Sample Product',
							'quantity'   => 1,
							'total'      => '450000',
						),
					),
				),
			),
			'wc.product_saved', 'wc.low_stock' => array(
				'product' => array(
					'id'             => 25,
					'name'           => 'Sample Product',
					'sku'            => 'SKU-100',
					'price'          => '450000',
					'regular_price'  => '500000',
					'sale_price'     => '450000',
					'stock_status'   => 'instock',
					'stock_quantity' => 2,
					'url'            => home_url( '/product/sample-product/' ),
				),
			),
			default => array(
				'message' => 'Sample test event from Tameshk Flow WordPress plugin.',
			),
		};

		return array_merge( $base, $sample_data );
	}
}
