<?php
/** Remove the obsolete detached Search landing page; keep ordinary header search. @package Aspire_Lab */
declare( strict_types=1 );
if ( ! defined( 'ABSPATH' ) ) { exit; }
add_action( 'template_redirect', static function (): void {
	if ( function_exists( 'is_page' ) && is_page( array( 'search-results', 'search' ) ) ) {
		wp_safe_redirect( home_url( '/' ), 302 );
		exit;
	}
}, 1 );
