<?php
/** WooCommerce catalogue archive: keep the All Services/View All route lab-tests only. */
declare( strict_types=1 );
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
$department = '';
$source = 'tests';
if ( function_exists( 'is_product_category' ) && is_product_category() ) {
	$term = get_queried_object();
	if ( $term instanceof WP_Term ) {
		$department = $term->slug;
		$bucket = aspire_lab_bucket_for_name( (string) $term->name );
		if ( in_array( $bucket, array( 'packages', 'cards' ), true ) ) {
			$source = $bucket;
			$department = '';
		}
	}
}
$heading = '' !== $department ? single_term_title( '', false ) : ( 'packages' === $source ? __( 'Health packages', 'aspire-lab' ) : ( 'cards' === $source ? __( 'Health cards', 'aspire-lab' ) : __( 'Lab tests', 'aspire-lab' ) ) );
$intro = 'packages' === $source || 'cards' === $source
	? __( 'Browse the current Aspire catalogue and open an item to see its details.', 'aspire-lab' )
	: __( 'Browse lab tests with available sample, fasting and report details. Health packages and Health Cards have their own pages.', 'aspire-lab' );
aspire_lab_render_section( 'catalogue', array(
	'heading' => $heading,
	'intro' => $intro,
	'source' => $source, 'department' => $department, 'limit' => 96, 'columns' => 3,
	'layout' => 'grid', 'show_filters' => 'yes', 'show_search' => 'yes',
) );
get_footer();
