<?php
/**
 * Theme supports, menus, assets, body classes.
 *
 * @package Aspire_Lab
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Theme setup.
 */
function aspire_lab_setup(): void {
	load_theme_textdomain( 'aspire-lab', ASPIRE_LAB_PATH . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );

	// WooCommerce: keep native cart/checkout/HPOS. Templates only.
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	register_nav_menus(
		array(
			// Aspire Core's [aspire_main_menu] shortcode renders this location.
			'primary' => __( 'Primary Menu (optional — theme builds nav from real data)', 'aspire-lab' ),
			'footer'  => __( 'Footer Menu', 'aspire-lab' ),
		)
	);
}
add_action( 'after_setup_theme', 'aspire_lab_setup' );

/**
 * Content width for oEmbeds.
 */
function aspire_lab_content_width(): void {
	$GLOBALS['content_width'] = 1280;
}
add_action( 'after_setup_theme', 'aspire_lab_content_width', 0 );

/**
 * Front-end assets.
 */
function aspire_lab_enqueue_assets(): void {
	wp_enqueue_style( 'aspire-lab-style', get_stylesheet_uri(), array(), ASPIRE_LAB_THEME_VERSION );
	// Fonts are self-hosted (no Google Fonts request, no CDN, works offline).
	wp_enqueue_style( 'aspire-fonts', ASPIRE_LAB_URL . '/assets/css/fonts.css', array(), ASPIRE_LAB_THEME_VERSION );
	wp_enqueue_style( 'aspire-main', ASPIRE_LAB_URL . '/assets/css/main.css', array( 'aspire-lab-style', 'aspire-fonts' ), ASPIRE_LAB_THEME_VERSION );

	// Header rebuilt from the owner's supplied design (0.9.0).
	wp_enqueue_style( 'aspire-header', ASPIRE_LAB_URL . '/assets/css/header.css', array( 'aspire-main' ), ASPIRE_LAB_THEME_VERSION );

	/*
	 * Responsive hardening layer — loaded LAST on purpose.
	 *
	 * It has to come after WooCommerce's own stylesheet and after Elementor's, so
	 * that the global "nothing is wider than the screen / every form is one
	 * column on a phone" rules win. Rather than editing every single rule in
	 * main.css and hoping no plugin overrides it, the guarantees live here once
	 * and apply to every screen at every size.
	 */
	$aspire_deps = array( 'aspire-main' );

	foreach ( array( 'woocommerce-general', 'woocommerce-layout', 'woocommerce-smallscreen', 'elementor-frontend', 'elementor-icons' ) as $aspire_handle ) {
		if ( wp_style_is( $aspire_handle, 'registered' ) || wp_style_is( $aspire_handle, 'enqueued' ) ) {
			$aspire_deps[] = $aspire_handle;
		}
	}

	$aspire_deps[] = 'aspire-header';

	wp_enqueue_style( 'aspire-responsive', ASPIRE_LAB_URL . '/assets/css/responsive.css', $aspire_deps, ASPIRE_LAB_THEME_VERSION );
	wp_enqueue_style( 'aspire-carousel-layout', ASPIRE_LAB_URL . '/assets/css/carousel-layout.css', array( 'aspire-responsive' ), ASPIRE_LAB_THEME_VERSION );
	wp_enqueue_style( 'aspire-carousel-premium', ASPIRE_LAB_URL . '/assets/css/carousel-premium.css', array( 'aspire-carousel-layout' ), ASPIRE_LAB_THEME_VERSION );
	wp_enqueue_style( 'aspire-branch-map-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700;800&family=JetBrains+Mono:wght@500&family=Space+Grotesk:wght@500;600;700&display=swap', array(), null );
	wp_enqueue_style( 'aspire-branch-map', ASPIRE_LAB_URL . '/assets/css/branch-map.css', array( 'aspire-carousel-premium', 'aspire-branch-map-fonts' ), (string) filemtime( ASPIRE_LAB_PATH . '/assets/css/branch-map.css' ) );
	wp_enqueue_script( 'aspire-branch-map', ASPIRE_LAB_URL . '/assets/js/branch-map.js', array(), (string) filemtime( ASPIRE_LAB_PATH . '/assets/js/branch-map.js' ), array( 'in_footer' => true, 'strategy' => 'defer' ) );

	$aspire_theme_dependencies = array();
	if ( is_front_page() || is_page( array( 'why-choose-us', 'about-us' ) ) ) {
		// GSAP core is self-hosted; use it only on the pages with the feature/process sliders.
		wp_enqueue_script( 'aspire-gsap', ASPIRE_LAB_URL . '/assets/vendor/gsap/dist/gsap.min.js', array(), '3.15.1', true );
		$aspire_theme_dependencies[] = 'aspire-gsap';
		// Locally embedded image fallback makes the Why carousel photos resilient to theme URL/rewrite problems.
		wp_enqueue_script( 'aspire-why-images', ASPIRE_LAB_URL . '/assets/js/aspire-why-images.js', array(), (string) filemtime( ASPIRE_LAB_PATH . '/assets/js/aspire-why-images.js' ), true );
		$aspire_theme_dependencies[] = 'aspire-why-images';
	}
	wp_enqueue_script(
		'aspire-theme',
		ASPIRE_LAB_URL . '/assets/js/theme.js',
		$aspire_theme_dependencies,
		ASPIRE_LAB_THEME_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'aspire_lab_enqueue_assets' );

/**
 * Body classes describing the real binding state.
 *
 * @param string[] $classes Existing classes.
 * @return string[]
 */
function aspire_lab_body_classes( array $classes ): array {
	$classes[] = Aspire_Lab_Core_Bridge::core_active() ? 'aspire-core-active' : 'aspire-core-missing';
	$classes[] = 'aspire-theme-' . str_replace( '.', '-', ASPIRE_LAB_THEME_VERSION );

	if ( function_exists( 'is_woocommerce' ) && is_woocommerce() ) {
		$classes[] = 'aspire-woo-active';
	}

	return $classes;
}
add_filter( 'body_class', 'aspire_lab_body_classes' );

/**
 * Add a `no-js`/`js` marker so progressive enhancement is honest.
 */
function aspire_lab_js_marker(): void {
	echo "<script>document.documentElement.classList.replace('no-js','js');</script>\n";
}
add_action( 'wp_head', 'aspire_lab_js_marker', 1 );

/** Keep global search public and useful: index visible site content but never media files or private uploads. */
function aspire_lab_search_public_scope( WP_Query $query ): void {
	if ( is_admin() || ! $query->is_main_query() || ! $query->is_search() ) { return; }
	$search = trim( (string) $query->get( 's' ) );
	if ( '' === $search ) { $query->set( 'post__in', array( 0 ) ); return; }
	$post_types = get_post_types( array( 'public' => true ), 'names' );
	foreach ( array( 'attachment', 'product', 'revision', 'nav_menu_item' ) as $excluded_type ) { unset( $post_types[ $excluded_type ] ); }
	$query->set( 'post_type', array_values( $post_types ) );
	$query->set( 'post_status', 'publish' );
	$query->set( 'posts_per_page', 12 );
	$query->set( 'ignore_sticky_posts', true );
}
add_action( 'pre_get_posts', 'aspire_lab_search_public_scope' );
