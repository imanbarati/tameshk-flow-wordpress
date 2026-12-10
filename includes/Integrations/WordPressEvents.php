<?php

namespace TameshkFlow\Integrations;

use TameshkFlow\Webhooks\Dispatcher;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class WordPressEvents {

	private Dispatcher $dispatcher;
	private array $dispatched_published = array();

	public function __construct( Dispatcher $dispatcher ) {
		$this->dispatcher = $dispatcher;
	}

	public function register(): void {
		add_action( 'transition_post_status', array( $this, 'on_post_published' ), 10, 3 );
		add_action( 'post_updated', array( $this, 'on_post_updated' ), 10, 3 );
		add_action( 'comment_post', array( $this, 'on_comment_created' ), 10, 3 );
		add_action( 'user_register', array( $this, 'on_user_registered' ), 10, 1 );
		add_action( 'wp_login', array( $this, 'on_user_login' ), 10, 2 );
	}

	public function on_post_published( string $new_status, string $old_status, \WP_Post $post ): void {
		if ( $new_status !== 'publish' || $old_status === 'publish' ) {
			return;
		}

		if ( $post->post_type !== 'post' || wp_is_post_revision( $post->ID ) || wp_is_post_autosave( $post->ID ) ) {
			return;
		}

		$this->dispatched_published[ $post->ID ] = true;
		$this->dispatcher->dispatch_event( 'wp.post_published', array( 'post' => $this->format_post( $post ) ) );
	}

	public function on_post_updated( int $post_id, \WP_Post $post_after, \WP_Post $post_before ): void {
		if ( isset( $this->dispatched_published[ $post_id ] ) ) {
			return;
		}

		if ( $post_after->post_type !== 'post' || $post_after->post_status !== 'publish' || $post_before->post_status !== 'publish' ) {
			return;
		}

		if ( wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) {
			return;
		}

		$this->dispatcher->dispatch_event( 'wp.post_updated', array( 'post' => $this->format_post( $post_after ) ) );
	}

	public function on_comment_created( int $comment_id, int|string $comment_approved, array $commentdata ): void {
		$comment = get_comment( $comment_id );

		if ( ! $comment instanceof \WP_Comment ) {
			return;
		}

		$status = match ( (string) $comment_approved ) {
			'1'    => 'approved',
			'0'    => 'pending',
			'spam' => 'spam',
			default => (string) $comment_approved,
		};

		$post_obj   = get_post( (int) $comment->comment_post_ID );
		$post_title = $post_obj instanceof \WP_Post ? (string) $post_obj->post_title : get_the_title( (int) $comment->comment_post_ID );

		$this->dispatcher->dispatch_event(
			'wp.comment_created',
			array(
				'comment' => array(
					'id'           => (int) $comment->comment_ID,
					'post_id'      => (int) $comment->comment_post_ID,
					'post_title'   => $post_title,
					'author_name'  => (string) $comment->comment_author,
					'author_email' => (string) $comment->comment_author_email,
					'author_url'   => (string) $comment->comment_author_url,
					'content'      => (string) $comment->comment_content,
					'status'       => $status,
					'created_at'   => (string) $comment->comment_date_gmt,
				),
			)
		);
	}

	public function on_user_registered( int $user_id ): void {
		$user = get_userdata( $user_id );

		if ( ! $user instanceof \WP_User ) {
			return;
		}

		$this->dispatcher->dispatch_event( 'wp.user_registered', array( 'user' => $this->format_user( $user ) ) );
	}

	public function on_user_login( string $user_login, \WP_User $user ): void {
		$this->dispatcher->dispatch_event( 'wp.user_login', array( 'user' => $this->format_user( $user ) ) );
	}

	private function format_post( \WP_Post $post ): array {
		$author     = get_userdata( (int) $post->post_author );
		$categories = wp_get_post_categories( $post->ID, array( 'fields' => 'names' ) );
		$tags       = wp_get_post_tags( $post->ID, array( 'fields' => 'names' ) );

		return array(
			'id'           => (int) $post->ID,
			'title'        => (string) $post->post_title,
			'slug'         => (string) $post->post_name,
			'status'       => (string) $post->post_status,
			'type'         => (string) $post->post_type,
			'url'          => (string) get_permalink( $post->ID ),
			'excerpt'      => wp_strip_all_tags( get_the_excerpt( $post ) ),
			'author_id'    => (int) $post->post_author,
			'author_name'  => $author instanceof \WP_User ? (string) $author->display_name : '',
			'categories'   => is_array( $categories ) ? $categories : array(),
			'tags'         => is_array( $tags ) ? $tags : array(),
			'published_at' => (string) $post->post_date_gmt,
			'modified_at'  => (string) $post->post_modified_gmt,
		);
	}

	private function format_user( \WP_User $user ): array {
		return array(
			'id'           => (int) $user->ID,
			'username'     => (string) $user->user_login,
			'email'        => (string) $user->user_email,
			'display_name' => (string) $user->display_name,
			'first_name'   => (string) $user->first_name,
			'last_name'    => (string) $user->last_name,
			'roles'        => array_values( (array) $user->roles ),
		);
	}
}
