<?php
/**
 * Widget — Aspire Catalogue Tabs.
 *
 * Three buttons that jump a visitor to the three catalogue shelves on Home:
 * Lab tests, Health cards, Health packages. Pure anchors — they work with
 * JavaScript off, and Elementor owners can rename them at will.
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
 * Catalogue tabs widget.
 */
final class Aspire_Lab_Widget_Catalogue_Tabs extends Aspire_Lab_Widget_Base {

	public function get_name(): string {
		return 'aspire-catalogue-tabs';
	}

	public function get_title(): string {
		return esc_html__( 'Aspire Catalogue Tabs', 'aspire-lab' );
	}

	public function get_icon(): string {
		return 'eicon-tabs';
	}

	public function get_keywords(): array {
		return array( 'aspire', 'tabs', 'catalogue', 'jump', 'services' );
	}

	protected function register_controls(): void {
		$this->start_controls_section(
			'aspire_tabs_content',
			array(
				'label' => esc_html__( 'Catalogue tabs', 'aspire-lab' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'heading',
			array(
				'label'       => esc_html__( 'Heading', 'aspire-lab' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => esc_html__( 'What are you looking for?', 'aspire-lab' ),
				'label_block' => true,
			)
		);

		$items_repeater = new \Elementor\Repeater();
		$items_repeater->add_control( 'title', array( 'label' => esc_html__( 'Card title', 'aspire-lab' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '', 'label_block' => true ) );
		$items_repeater->add_control( 'desc', array( 'label' => esc_html__( 'Card description', 'aspire-lab' ), 'type' => \Elementor\Controls_Manager::TEXTAREA, 'default' => '', 'rows' => 2 ) );
		$items_repeater->add_control( 'anchor', array( 'label' => esc_html__( 'Section anchor (optional)', 'aspire-lab' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '' ) );
		$items_repeater->add_control( 'url', array( 'label' => esc_html__( 'Custom link (optional)', 'aspire-lab' ), 'type' => \Elementor\Controls_Manager::URL, 'default' => array( 'url' => '' ) ) );
		$items_repeater->add_control( 'class', array( 'label' => esc_html__( 'Icon / count type', 'aspire-lab' ), 'type' => \Elementor\Controls_Manager::SELECT, 'default' => 'tests', 'options' => array( 'tests' => 'Lab tests', 'cards' => 'Health cards', 'radiology' => 'Radiology', 'ultrasound' => 'Ultrasound', 'service' => 'Other service' ) ) );
		$this->add_control( 'items', array( 'label' => esc_html__( 'Catalogue cards', 'aspire-lab' ), 'type' => \Elementor\Controls_Manager::REPEATER, 'fields' => $items_repeater->get_controls(), 'title_field' => '{{{ title }}}', 'default' => array(
			array( 'title' => 'Lab tests', 'desc' => 'Browse tests and preparation details.', 'anchor' => 'lab-tests', 'class' => 'tests', 'url' => array( 'url' => '' ) ),
			array( 'title' => 'Health cards', 'desc' => 'Explore Aspire health card options.', 'anchor' => 'health-card', 'class' => 'cards', 'url' => array( 'url' => '' ) ),
			array( 'title' => 'Radiology', 'desc' => 'Explore radiology and diagnostic imaging services.', 'anchor' => 'radiology', 'class' => 'radiology', 'url' => array( 'url' => '' ) ),
			array( 'title' => 'Ultrasound', 'desc' => 'Browse ultrasound services and details.', 'anchor' => 'ultrasound', 'class' => 'ultrasound', 'url' => array( 'url' => '' ) ),
		) ) );

		$this->add_control(
			'intro',
			array(
				'label'   => esc_html__( 'Intro text', 'aspire-lab' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'rows'    => 2,
				'default' => '',
			)
		);

		$this->end_controls_section();
	}

	protected function render(): void {
		$settings = $this->get_settings_for_display();

		get_template_part(
			'template-parts/sections/catalogue-tabs',
			null,
			array(
				'heading' => (string) $this->value( $settings, 'heading', '' ),
				'intro'   => (string) $this->value( $settings, 'intro', '' ),
				'items'   => isset( $settings['items'] ) && is_array( $settings['items'] ) ? $settings['items'] : array(),
			)
		);
	}
}
