<?php
/**
 * Widget 5 — Aspire Category Rail (real product_cat departments).
 *
 * Carousel with arrows and a real Pause/Play control; auto-advance is disabled
 * entirely when the visitor prefers reduced motion.
 *
 * @package Aspire_Lab
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-widget-base.php';

if ( ! class_exists( '\Elementor\Widget_Base' ) ) {
	return;
}

/**
 * Category rail widget.
 */
final class Aspire_Lab_Widget_Category_Rail extends Aspire_Lab_Widget_Base {

	public function get_name(): string {
		return 'aspire-category-rail';
	}

	public function get_title(): string {
		return esc_html__( 'Aspire Category Rail', 'aspire-lab' );
	}

	public function get_icon(): string {
		return 'eicon-slider-push';
	}

	public function get_keywords(): array {
		return array( 'aspire', 'departments', 'categories', 'rail', 'carousel' );
	}

	protected function register_controls(): void {
		$this->start_controls_section(
			'aspire_rail_content',
			array(
				'label' => esc_html__( 'Departments rail', 'aspire-lab' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'heading',
			array(
				'label'   => esc_html__( 'Heading', 'aspire-lab' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => __( 'Departments', 'aspire-lab' ),
			)
		);

		$this->add_control(
			'intro',
			array(
				'label'   => esc_html__( 'Intro text', 'aspire-lab' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'rows'    => 2,
				'default' => '',
			)
		);

		$this->add_control(
			'limit',
			array(
				'label'   => esc_html__( 'Maximum departments', 'aspire-lab' ),
				'type'    => \Elementor\Controls_Manager::NUMBER,
				'min'     => 1,
				'max'     => 24,
				'step'    => 1,
				'default' => 12,
			)
		);

		$this->add_control(
			'layout',
			array(
				'label'   => esc_html__( 'Layout', 'aspire-lab' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'rail',
				'options' => array(
					'rail' => esc_html__( 'Scrolling rail', 'aspire-lab' ),
					'marquee' => esc_html__( 'Continuous marquee', 'aspire-lab' ),
					'grid' => esc_html__( 'Grid', 'aspire-lab' ),
				),
			)
		);

		$this->add_control(
			'autoplay',
			array(
				'label'        => esc_html__( 'Auto-advance', 'aspire-lab' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'default'      => '',
				'return_value' => 'yes',
				'description'  => esc_html__( 'Always disabled for visitors who prefer reduced motion.', 'aspire-lab' ),
			)
		);

		$this->add_control(
			'side_image',
			array(
				'label' => esc_html__( 'Left-side services image', 'aspire-lab' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
				'default' => array( 'url' => ASPIRE_LAB_URL . '/assets/img/aspire-services-illustration.jpg' ),
			)
		);
		$this->add_control(
			'side_image_alt',
			array(
				'label' => esc_html__( 'Image alternative text', 'aspire-lab' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Patient receiving a clinical blood test', 'aspire-lab' ),
			)
		);

		$this->add_control(
			'show_filters',
			array(
				'label'        => esc_html__( 'Show “Filter all services” link', 'aspire-lab' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'default'      => '',
				'return_value' => 'yes',
			)
		);

		$this->end_controls_section();
	}

	protected function render(): void {
		$settings = $this->get_settings_for_display();
		$side_image = $this->value( $settings, 'side_image', array() );
		$side_image = is_array( $side_image ) ? $side_image : array( 'url' => (string) $side_image );

		get_template_part(
			'template-parts/sections/rail',
			null,
			array(
				'heading'  => (string) $this->value( $settings, 'heading', __( 'Departments', 'aspire-lab' ) ),
				'intro'    => (string) $this->value( $settings, 'intro', '' ),
				'limit'    => max( 1, min( 24, (int) $this->value( $settings, 'limit', 12 ) ) ),
				'layout'   => (string) $this->value( $settings, 'layout', 'rail' ),
				'autoplay' => (string) $this->value( $settings, 'autoplay', '' ),
				'show_filters' => (string) $this->value( $settings, 'show_filters', '' ),
				'side_image_id' => absint( $side_image['id'] ?? 0 ),
				'side_image_url' => esc_url_raw( (string) ( $side_image['url'] ?? '' ) ),
				'side_image_alt' => sanitize_text_field( (string) $this->value( $settings, 'side_image_alt', __( 'Patient receiving a clinical blood test', 'aspire-lab' ) ) ),
			)
		);
	}
}
