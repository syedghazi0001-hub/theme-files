<?php
/**
 * Aspire Lab Theme 0.6.0 — bootstrap.
 *
 * This is the "both layers at once" build: the 0.3.0 Core data layer is
 * preserved unchanged, and the presentation layer is restored as real
 * Elementor Free documents (not raw PHP sections).
 *
 * Load order is deliberate:
 *   helpers → data layer → navigation/options → Elementor blueprints +
 *   installer → status screen → Woo bridge.
 *
 * Elementor widget class files are NEVER required here. They are required only
 * inside `elementor/widgets/register`, because a theme's functions.php runs
 * after `plugins_loaded` and Elementor's own classes may not exist yet.
 *
 * @package Aspire_Lab
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ASPIRE_LAB_THEME_VERSION', '0.14.30' );
define( 'ASPIRE_LAB_VERSION', ASPIRE_LAB_THEME_VERSION ); // 0.3.0 compatibility.
define( 'ASPIRE_LAB_PATH', get_template_directory() );
define( 'ASPIRE_LAB_URL', get_template_directory_uri() );

/**
 * Load a theme file once.
 *
 * @param string $relative Path relative to the theme root.
 */
function aspire_lab_require( string $relative ): void {
	$file = ASPIRE_LAB_PATH . '/' . ltrim( $relative, '/' );
	if ( is_file( $file ) ) {
		require_once $file;
	}
}

/* ---- Foundation + preserved 0.3.0 data layer (unchanged). ---- */
aspire_lab_require( 'inc/helpers.php' );
aspire_lab_require( 'inc/core-bridge.php' );
aspire_lab_require( 'inc/template-tags.php' );
aspire_lab_require( 'inc/data-branches.php' );
aspire_lab_require( 'inc/branch-map.php' );
aspire_lab_require( 'inc/google-reviews.php' );
aspire_lab_require( 'inc/post-types/aspire-branch.php' );
aspire_lab_require( 'inc/rest/branches.php' );
aspire_lab_require( 'inc/data-staff.php' );
aspire_lab_require( 'inc/data-instruments.php' );
aspire_lab_require( 'inc/data-licenses.php' );
aspire_lab_require( 'inc/data-clients-reviews.php' );
aspire_lab_require( 'inc/data-catalog.php' );
aspire_lab_require( 'inc/home-services-runtime.php' );

/* ---- Presentation layer. ---- */
aspire_lab_require( 'inc/navigation.php' );
aspire_lab_require( 'inc/theme-options.php' );
aspire_lab_require( 'inc/setup.php' );
aspire_lab_require( 'inc/search-cleanup.php' );
aspire_lab_require( 'inc/shell.php' );
aspire_lab_require( 'inc/elementor-blueprints.php' );
aspire_lab_require( 'inc/section-page.php' );
aspire_lab_require( 'inc/installer.php' );
aspire_lab_require( 'inc/status-screen.php' );
aspire_lab_require( 'inc/woo-compat.php' );
aspire_lab_require( 'inc/intake.php' );
aspire_lab_require( 'inc/checkout.php' );

/* ---- Elementor widget registration (files loaded inside the hook only). ---- */
aspire_lab_require( 'inc/elementor.php' );
add_filter('wp_resource_hints',static function(array $urls,string $relation_type):array{if('preconnect'===$relation_type){$urls[]='https://fonts.googleapis.com';$urls[]=array('href'=>'https://fonts.gstatic.com','crossorigin'=>'anonymous');}return $urls;},10,2);

add_filter( 'body_class', static function ( array $classes ): array {
	if ( is_page( 'services' ) ) {
		$classes[] = 'aspire-page-services';
	}
	if ( is_page( 'health-packages' ) ) {
		$classes[] = 'aspire-page-health-packages';
	}
	if ( is_page( 'health-cards' ) ) {
		$classes[] = 'aspire-page-health-cards';
	}
	if ( is_page( array( 'collection-centres', 'branches' ) ) ) {
		$classes[] = 'aspire-page-collection-centres';
	}
	if ( is_page( 'about-us' ) ) {
		$classes[] = 'aspire-about-page';
	}
	return $classes;
} );
