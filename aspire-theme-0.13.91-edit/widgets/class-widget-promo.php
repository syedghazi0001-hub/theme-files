<?php
/**
 * Widget — Aspire Promo Band.
 *
 * A single call-to-action band: "explore all services" plus the patient reports
 * portal. Both destinations are resolved from real pages/options, so the buttons
 * always go somewhere; if neither exists the band renders nothing.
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
 * Promo band widget.
 */
final class Aspire_Lab_Widget_Promo extends Aspire_Lab_Widget_Base {

	public function get_name(): string {
		return 'aspire-promo';
	}

	public function get_title(): string {
		return esc_html__( 'Aspire Promo Band', 'aspire-lab' );
	}

	public function get_icon(): string {
		return 'eicon-call-to-action';
	}

	public function get_keywords(): array {
		return array( 'aspire', 'cta', 'promo', 'banner', 'reports' );
	}

	protected function register_controls(): void {
		$this->start_controls_section(
			'aspire_promo_content',
			array(
				'label' => esc_html__( 'Promo band', 'aspire-lab' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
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
			'body',
			array(
				'label'       => esc_html__( 'Body', 'aspire-lab' ),
				'type'        => \Elementor\Controls_Manager::TEXTAREA,
				'rows'        => 3,
				'default'     => '',
				'label_block' => true,
			)
		);

		$this->add_control(
			'note',
			array(
				'label'       => esc_html__( 'Small note', 'aspire-lab' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => '',
				'label_block' => true,
			)
		);

		$this->end_controls_section();
	}

	protected function render(): void {
		$settings = $this->get_settings_for_display();

		get_template_part(
			'template-parts/sections/promo',
			null,
			array(
				'heading' => (string) $this->value( $settings, 'heading', '' ),
				'body'    => (string) $this->value( $settings, 'body', '' ),
				'note'    => (string) $this->value( $settings, 'note', '' ),
			)
		);
	}
}
