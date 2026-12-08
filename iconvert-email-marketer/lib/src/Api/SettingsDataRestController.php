<?php

namespace IconvertEmailMarketer\Api;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * REST controller for the settings data post type ( icem-settings-data ).
 *
 * The settings post is published, and the core posts controller lets anyone read published posts, so the sending
 * settings ( from email, SMTP host / username, encrypted provider keys ) were public. Reading requires the same
 * capability as editing.
 */
class SettingsDataRestController extends \WP_REST_Posts_Controller {

	public function get_items_permissions_check( $request ) {
		if ( ! $this->currentUserCanAccessSettings() ) {
			return $this->forbiddenError();
		}

		return parent::get_items_permissions_check( $request );
	}

	public function get_item_permissions_check( $request ) {
		if ( ! $this->currentUserCanAccessSettings() ) {
			return $this->forbiddenError();
		}

		return parent::get_item_permissions_check( $request );
	}

	private function currentUserCanAccessSettings() {
		$post_type = get_post_type_object( $this->post_type );

		return $post_type && current_user_can( $post_type->cap->edit_posts );
	}

	private function forbiddenError() {
		return new \WP_Error(
			'rest_forbidden',
			__( 'Sorry, you are not allowed to view these settings.', 'iconvert-email-marketer' ),
			array( 'status' => rest_authorization_required_code() )
		);
	}
}
