<?php
/**
 * Widget — Aspire Ticker band (marquee).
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
 * Ticker widget.
 */
final class Aspire_Lab_Widget_Ticker extends Aspire_Lab_Widget_Base {

	public function get_name(): string {
		return 'aspire-ticker';
	}

	public function get_title(): string {
		return esc_html__( 'Aspire Ticker Band', 'aspire-lab' );
	}

	public function get_icon(): string {
		return 'eicon-marquee';
	}

	public function get_keywords(): array {
		return array( 'aspire', 'ticker', 'marquee', 'scrolling', 'band' );
	}

	protected function register_controls(): void {
		$this->start_controls_section(
			'aspire_ticker_content',
			array(
				'label' => esc_html__( 'Ticker band', 'aspire-lab' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'items',
			array(
				'label'       => esc_html__( 'Lines — one per line', 'aspire-lab' ),
				'type'        => \Elementor\Controls_Manager::TEXTAREA,
				'rows'        => 6,
				'default'     => '',
				'label_block' => true,
				'description' => esc_html__( 'Leave empty for the six built-in assurances.', 'aspire-lab' ),
			)
		);

		$this->add_control(
			'speed',
			array(
				'label'   => esc_html__( 'Loop length in seconds (bigger = slower)', 'aspire-lab' ),
				'type'    => \Elementor\Controls_Manager::NUMBER,
				'min'     => 12,
				'max'     => 90,
				'step'    => 2,
				'default' => 32,
			)
		);

		$this->add_control(
			'tone',
			array(
				'label'   => esc_html__( 'Style', 'aspire-lab' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'light',
				'options' => array(
					'light' => esc_html__( 'Light (white)', 'aspire-lab' ),
					'dark'  => esc_html__( 'Dark (black)', 'aspire-lab' ),
				),
			)
		);

		$this->end_controls_section();
	}

	protected function render(): void {
		$settings = $this->get_settings_for_display();

		get_template_part(
			'template-parts/sections/ticker',
			null,
			array(
				'items' => (string) $this->value( $settings, 'items', '' ),
				'speed' => (int) $this->value( $settings, 'speed', 32 ),
				'tone'  => (string) $this->value( $settings, 'tone', 'light' ),
			)
		);
	}
}
