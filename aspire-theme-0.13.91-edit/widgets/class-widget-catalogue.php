<?php
/**
 * Widget 6 — Aspire Catalogue (tests / health cards / health packages).
 *
 * Reads real WooCommerce products through the preserved 0.3.0 data layer:
 *   tests    → Aspire_Lab_Data_Catalog::tests()
 *   cards    → Aspire_Lab_Data_Catalog::bucket( 'cards' )
 *   packages → Aspire_Lab_Data_Catalog::bucket( 'packages' )
 *
 * Cards and packages are excluded from the tests query at the SQL level, so a
 * card can never consume a test slot.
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
 * Catalogue widget.
 */
final class Aspire_Lab_Widget_Catalogue extends Aspire_Lab_Widget_Base {

	public function get_name(): string {
		return 'aspire-catalogue';
	}

	public function get_title(): string {
		return esc_html__( 'Aspire Catalogue', 'aspire-lab' );
	}

	public function get_icon(): string {
		return 'eicon-products';
	}

	public function get_keywords(): array {
		return array( 'aspire', 'tests', 'products', 'woocommerce', 'cards', 'packages' );
	}

	protected function register_controls(): void {
		$this->start_controls_section(
			'aspire_catalogue_content',
			array(
				'label' => esc_html__( 'Catalogue', 'aspire-lab' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'source',
			array(
				'label'   => esc_html__( 'Show', 'aspire-lab' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'tests',
				'options' => array(
					'tests'    => esc_html__( 'Lab services (excl. imaging)', 'aspire-lab' ),
					'imaging'  => esc_html__( 'Radiology & imaging', 'aspire-lab' ),
					'packages' => esc_html__( 'Health packages', 'aspire-lab' ),
					'cards'    => esc_html__( 'Health cards', 'aspire-lab' ),
					'all'      => esc_html__( 'Everything published', 'aspire-lab' ),
				),
			)
		);

		$this->add_control(
			'department',
			array(
				'label'       => esc_html__( 'Department slug (optional)', 'aspire-lab' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => '',
				'description' => esc_html__( 'Example: hematology. Leave empty for every department.', 'aspire-lab' ),
			)
		);

		$this->add_control(
			'limit',
			array(
				'label'   => esc_html__( 'Maximum products', 'aspire-lab' ),
				'type'    => \Elementor\Controls_Manager::NUMBER,
				'min'     => 1,
				'max'     => 96,
				'step'    => 1,
				'default' => 8,
			)
		);

		$this->add_control(
			'heading',
			array(
				'label'       => esc_html__( 'Heading', 'aspire-lab' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => '',
				'label_block' => true,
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
			'columns',
			array(
				'label'   => esc_html__( 'Columns', 'aspire-lab' ),
				'type'    => \Elementor\Controls_Manager::SLIDER,
				'default' => array( 'size' => 3 ),
				'range'   => array(
					'px' => array(
						'min'  => 1,
						'max'  => 4,
						'step' => 1,
					),
				),
			)
		);

		$this->add_control(
			'layout',
			array(
				'label'   => esc_html__( 'Layout', 'aspire-lab' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'grid',
				'options' => array(
					'grid'     => esc_html__( 'Grid', 'aspire-lab' ),
					'row'      => esc_html__( 'Horizontal row (scrolls sideways)', 'aspire-lab' ),
					'carousel' => esc_html__( 'Carousel', 'aspire-lab' ),
				),
			)
		);

		$this->add_control(
			'view_all_url',
			array(
				'label'   => esc_html__( '“View all” link', 'aspire-lab' ),
				'type'    => \Elementor\Controls_Manager::URL,
				'default' => array(
					'url'         => '',
					'is_external' => false,
					'nofollow'    => false,
				),
			)
		);

		$this->add_control(
			'show_filters',
			array(
				'label'        => esc_html__( 'Category filter bar', 'aspire-lab' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'description'  => esc_html__( 'Shows one chip per real product category, plus an “All services” chip.', 'aspire-lab' ),
			)
		);

		$this->add_control(
			'show_search',
			array(
				'label'        => esc_html__( 'Search box', 'aspire-lab' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'default'      => '',
				'return_value' => 'yes',
				'description'  => esc_html__( 'A search field above the list, for catalogue screens.', 'aspire-lab' ),
			)
		);

		$this->add_control(
			'filter_buckets',
			array(
				'label'        => esc_html__( 'Also list Health Packages / Health Cards as chips', 'aspire-lab' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'default'      => '',
				'return_value' => 'yes',
			)
		);

		$this->end_controls_section();
	}

	protected function render(): void {
		$settings = $this->get_settings_for_display();

		get_template_part(
			'template-parts/sections/catalogue',
			null,
			array(
				'heading'    => (string) $this->value( $settings, 'heading', '' ),
				'intro'      => (string) $this->value( $settings, 'intro', '' ),
				'source'     => (string) $this->value( $settings, 'source', 'tests' ),
				'department' => (string) $this->value( $settings, 'department', '' ),
				'limit'      => max( 1, min( 300, (int) $this->value( $settings, 'limit', 8 ) ) ),
				'columns'    => $this->slider_value( $settings, 'columns', 3 ),
				'layout'     => (string) $this->value( $settings, 'layout', 'grid' ),
				'view_all'   => $this->value( $settings, 'view_all_url', array( 'url' => '' ) ),
				'show_filters'  => (string) $this->value( $settings, 'show_filters', 'yes' ),
				'show_search'   => (string) $this->value( $settings, 'show_search', '' ),
				'filter_buckets' => (string) $this->value( $settings, 'filter_buckets', '' ),
			)
		);
	}
}
