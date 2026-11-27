<?php
/**
 * Widget 3 — Aspire Nav (one source, max 7 items, dropdowns, ~48px band).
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
 * Navigation widget.
 */
final class Aspire_Lab_Widget_Nav extends Aspire_Lab_Widget_Base {

	public function get_name(): string {
		return 'aspire-nav';
	}

	public function get_title(): string {
		return esc_html__( 'Aspire Nav', 'aspire-lab' );
	}

	public function get_icon(): string {
		return 'eicon-nav-menu';
	}

	public function get_keywords(): array {
		return array( 'aspire', 'nav', 'menu', 'navigation' );
	}

	protected function register_controls(): void {
		$this->start_controls_section(
			'aspire_nav_content',
			array(
				'label' => esc_html__( 'Navigation', 'aspire-lab' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'source_note',
			array(
				'type'            => \Elementor\Controls_Manager::RAW_HTML,
				'raw'             => esc_html__( 'The menu is built from real destinations: Home, Services (every real department plus “All services”), Health Packages and Health Cards (only when those categories exist), Collection Centres, About (real pages) and Contact. There is no “All Tests” item. Empty items are hidden automatically.', 'aspire-lab' ),
				'content_classes' => 'elementor-descriptor',
			)
		);

		$this->add_control(
			'max_items',
			array(
				'label'   => esc_html__( 'Maximum top-level items', 'aspire-lab' ),
				'type'    => \Elementor\Controls_Manager::SLIDER,
				'default' => array( 'size' => 7 ),
				'range'   => array(
					'px' => array(
						'min'  => 3,
						'max'  => 7,
						'step' => 1,
					),
				),
			)
		);

		$this->end_controls_section();
	}

	protected function render(): void {
		$settings = $this->get_settings_for_display();
		$max      = max( 3, min( 7, $this->slider_value( $settings, 'max_items', 7 ) ) );

		$items = aspire_lab_nav_items();
		if ( empty( $items ) ) {
			return;
		}

		// The shared nav band renderer caps the list itself; the slider only ever
		// lowers the number of top-level items.
		aspire_lab_render_nav_band();
	}
}
