<?php
/** Register the fallback branch type only when Aspire Core is not available. @package Aspire_Lab */
declare( strict_types=1 );
if ( ! defined( 'ABSPATH' ) ) { exit; }
add_action( 'init', static function (): void {
	if ( ! post_type_exists( 'aspire_branch' ) ) {
		register_post_type( 'aspire_branch', array(
			'public' => false, 'show_ui' => true, 'show_in_rest' => true, 'supports' => array( 'title' ), 'menu_icon' => 'dashicons-location-alt',
			'labels' => array( 'name' => __( 'Aspire Branches', 'aspire-lab' ), 'singular_name' => __( 'Aspire Branch', 'aspire-lab' ) ),
		) );
	}
	$fields = array( '_aspire_branch_name' => 'string', '_aspire_city' => 'string', '_aspire_network_province' => 'string', '_aspire_network_type' => 'string', '_aspire_map_latitude' => 'number', '_aspire_map_longitude' => 'number', '_aspire_address' => 'string', '_aspire_branch_phone' => 'string', '_aspire_branch_timings' => 'string', '_aspire_directions_url' => 'string', '_aspire_map_active' => 'string', '_aspire_map_nudge_x' => 'integer', '_aspire_map_nudge_y' => 'integer' );
	foreach ( $fields as $key => $type ) {
		register_post_meta( 'aspire_branch', $key, array( 'show_in_rest' => true, 'single' => true, 'type' => $type, 'auth_callback' => static function (): bool { return current_user_can( 'edit_posts' ); } ) );
	}
} );
