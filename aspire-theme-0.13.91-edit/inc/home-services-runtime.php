<?php
/** Front-end bridges for Elementor Home documents which were already saved before the service rail update. @package Aspire_Lab */
declare( strict_types=1 );
if ( ! defined( 'ABSPATH' ) ) { exit; }

/** Render a current category rail for the front-end compatibility swap. */
function aspire_lab_home_services_runtime_source(): void {
	if ( ! is_front_page() || is_admin() || isset( $_GET['elementor-preview'] ) ) { return; }
	if ( class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance->editor ) && \Elementor\Plugin::$instance->editor->is_edit_mode() ) { return; }
	if ( empty( Aspire_Lab_Data_Catalog::lab_departments() ) ) { return; }
	echo '<div class="aspire-home-services-source" hidden aria-hidden="true">';
	get_template_part( 'template-parts/sections/rail', null, array(
		'heading'      => __( 'Our Services', 'aspire-lab' ),
		'intro'        => __( 'Explore our laboratory departments and the tests available in each service.', 'aspire-lab' ),
		'limit'        => 24,
		'layout'       => 'rail',
		'show_filters' => 'yes',
	) );
	echo '</div>';
}
add_action( 'wp_footer', 'aspire_lab_home_services_runtime_source', 5 );
