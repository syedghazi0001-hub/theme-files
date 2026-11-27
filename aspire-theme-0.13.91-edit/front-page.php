<?php
/**
 * Front page.
 *
 *  1. A static front page exists (the installer creates the Home document) →
 *     `page.php` renders it. Elementor owns the page when it renders the
 *     document; otherwise the same blueprint sections are printed with the plain
 *     template parts, so the Home page is never empty.
 *  2. No static front page → the shared block list renders directly.
 *
 * Both paths use `aspire_lab_home_blocks()`, so the design cannot drift and the
 * page can never come out blank.
 *
 * @package Aspire_Lab
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$aspire_front_id = (int) get_option( 'page_on_front' );

if ( $aspire_front_id > 0 && 'page' === get_option( 'show_on_front' ) ) {
	include locate_template( 'page.php' );
	return;
}

get_header();
?>
<div class="aspire-home">
	<?php
	foreach ( aspire_lab_home_blocks() as $aspire_block ) {
		$aspire_section = isset( $aspire_block['section'] ) ? (string) $aspire_block['section'] : '';
		$aspire_args    = isset( $aspire_block['args'] ) && is_array( $aspire_block['args'] ) ? $aspire_block['args'] : array();

		if ( 'catalogue' === $aspire_section && ! isset( $aspire_args['view_all'] ) ) {
			// Keep each shelf's View all action aligned with its own directory.
			// Tests go to the all-tests shop; packages/cards stay in their own family.
			$aspire_args['view_all'] = 'packages' === ( $aspire_args['source'] ?? '' )
				? aspire_lab_page_url( 'health-packages' )
				: ( 'cards' === ( $aspire_args['source'] ?? '' ) ? aspire_lab_page_url( 'health-cards' ) : aspire_lab_all_services_url() );
		}

		aspire_lab_render_section( $aspire_section, $aspire_args );
	}
	?>
</div>
<?php
get_footer();
