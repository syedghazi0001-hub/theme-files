<?php
/**
 * Elementor Free integration.
 *
 * Rules enforced here (each one used to be a real fatal/dud in earlier builds):
 *  1. Hooks are registered at theme load; widget CLASS FILES are required only
 *     inside `elementor/widgets/register`, when Elementor's classes exist.
 *  2. Every URL / SLIDER / MEDIA / REPEATER control default is an ARRAY
 *     (`array('url'=>'')`, `array('size'=>n)`, `array()`), because Elementor 4.4
 *     throws `array_merge(): Argument #2 must be of type array` otherwise.
 *  3. Elementor Free only. No Pro widget, no Pro dependency.
 *
 * @package Aspire_Lab
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The Aspire widgets: class => file.
 *
 * @return array<string,string>
 */
function aspire_lab_widget_map(): array {
	return array(
		'Aspire_Lab_Widget_Utility_Strip'   => 'widgets/class-widget-utility-strip.php',
		'Aspire_Lab_Widget_Masthead'        => 'widgets/class-widget-masthead.php',
		'Aspire_Lab_Widget_Nav'             => 'widgets/class-widget-nav.php',
		'Aspire_Lab_Widget_Hero'            => 'widgets/class-widget-hero.php',
		'Aspire_Lab_Widget_Category_Rail'   => 'widgets/class-widget-category-rail.php',
		'Aspire_Lab_Widget_Catalogue'       => 'widgets/class-widget-catalogue.php',
		'Aspire_Lab_Widget_Record_Grid'     => 'widgets/class-widget-record-grid.php',
		'Aspire_Lab_Widget_Branch_Map'      => 'widgets/class-widget-branch-map.php',
		'Aspire_Lab_Widget_Editorial_Panels' => 'widgets/class-widget-editorial-panels.php',
		'Aspire_Lab_Widget_Contact_Info'    => 'widgets/class-widget-contact-info.php',
		'Aspire_Lab_Widget_Trust_Strip'     => 'widgets/class-widget-trust-strip.php',
		'Aspire_Lab_Widget_Promo'           => 'widgets/class-widget-promo.php',
		'Aspire_Lab_Widget_Process'         => 'widgets/class-widget-process.php',
		'Aspire_Lab_Widget_Ticker'          => 'widgets/class-widget-ticker.php',
		'Aspire_Lab_Widget_Bento'           => 'widgets/class-widget-bento.php',
		'Aspire_Lab_Widget_Catalogue_Tabs'  => 'widgets/class-widget-catalogue-tabs.php',
		'Aspire_Lab_Widget_Health_Card'     => 'widgets/class-widget-health-card.php',
		'Aspire_Lab_Widget_Page_Composer'   => 'widgets/class-widget-page-composer.php',
	);
}

/**
 * One Aspire-owned Elementor category.
 *
 * @param mixed $elements_manager Elementor elements manager.
 */
function aspire_lab_register_elementor_category( $elements_manager ): void {
	if ( ! is_object( $elements_manager ) || ! method_exists( $elements_manager, 'add_category' ) ) {
		return;
	}

	$elements_manager->add_category(
		'aspire-lab',
		array(
			'title' => esc_html__( 'Aspire Lab', 'aspire-lab' ),
			'icon'  => 'eicon-star',
		)
	);
}
add_action( 'elementor/elements/categories_registered', 'aspire_lab_register_elementor_category' );

/**
 * Register the widgets (class files required only here).
 *
 * @param mixed $widgets_manager Elementor widgets manager.
 */
function aspire_lab_register_elementor_widgets( $widgets_manager ): void {
	if ( ! class_exists( '\Elementor\Widget_Base' ) || ! is_object( $widgets_manager ) || ! method_exists( $widgets_manager, 'register' ) ) {
		return;
	}

	foreach ( aspire_lab_widget_map() as $class_name => $relative_path ) {
		$file = ASPIRE_LAB_PATH . '/' . $relative_path;
		if ( ! is_file( $file ) ) {
			continue;
		}

		require_once $file;

		if ( ! class_exists( $class_name, false ) ) {
			continue;
		}

		try {
			$widgets_manager->register( new $class_name() );
		} catch ( \Throwable $exception ) {
			// One broken widget must never take down the editor.
			continue;
		}
	}
}
add_action( 'elementor/widgets/register', 'aspire_lab_register_elementor_widgets' );

/**
 * Theme CSS in the Elementor editor and preview so widgets look right while
 * editing (the widget preview must match the front end).
 */
function aspire_lab_elementor_styles(): void {
	wp_enqueue_style( 'aspire-main', ASPIRE_LAB_URL . '/assets/css/main.css', array(), ASPIRE_LAB_THEME_VERSION );
	wp_enqueue_style( 'aspire-header', ASPIRE_LAB_URL . '/assets/css/header.css', array( 'aspire-main' ), ASPIRE_LAB_THEME_VERSION );
	wp_enqueue_style( 'aspire-responsive', ASPIRE_LAB_URL . '/assets/css/responsive.css', array( 'aspire-header' ), ASPIRE_LAB_THEME_VERSION );
	wp_enqueue_style( 'aspire-carousel-layout', ASPIRE_LAB_URL . '/assets/css/carousel-layout.css', array( 'aspire-responsive' ), ASPIRE_LAB_THEME_VERSION );
	wp_enqueue_style( 'aspire-carousel-premium', ASPIRE_LAB_URL . '/assets/css/carousel-premium.css', array( 'aspire-carousel-layout' ), ASPIRE_LAB_THEME_VERSION );
	wp_enqueue_style( 'aspire-branch-map-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700;800&family=JetBrains+Mono:wght@500&family=Space+Grotesk:wght@500;600;700&display=swap', array(), null );
	wp_enqueue_style( 'aspire-branch-map', ASPIRE_LAB_URL . '/assets/css/branch-map.css', array( 'aspire-carousel-premium', 'aspire-branch-map-fonts' ), (string) filemtime( ASPIRE_LAB_PATH . '/assets/css/branch-map.css' ) );
	wp_enqueue_script( 'aspire-theme', ASPIRE_LAB_URL . '/assets/js/theme.js', array(), ASPIRE_LAB_THEME_VERSION, true );
}
add_action( 'elementor/editor/after_enqueue_styles', 'aspire_lab_elementor_styles' );
add_action( 'elementor/preview/enqueue_styles', 'aspire_lab_elementor_styles' );

/**
 * Report Elementor state for the status screen.
 */
function aspire_lab_elementor_state(): string {
	if ( ! class_exists( '\Elementor\Plugin' ) ) {
		return __( 'Not active — documents render as plain content', 'aspire-lab' );
	}

	$version = defined( 'ELEMENTOR_VERSION' ) ? (string) ELEMENTOR_VERSION : '';
	$pro     = defined( 'ELEMENTOR_PRO_VERSION' );

	return sprintf(
		/* translators: 1: Elementor version, 2: Pro state. */
		__( 'Active %1$s, Pro %2$s', 'aspire-lab' ),
		'' !== $version ? $version : __( '(unknown)', 'aspire-lab' ),
		$pro ? __( 'detected (not required)', 'aspire-lab' ) : __( 'not installed (correct)', 'aspire-lab' )
	);
}
