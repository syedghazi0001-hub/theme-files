<?php
/**
 * Widget — Aspire Trust Strip (verified counts only).
 *
 * Every number comes from the real data layer through aspire_lab_trust_facts().
 * If a source has zero records its fact is omitted; if nothing is verified the
 * whole strip stays hidden, so the section can never show an invented statistic.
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
 * Trust strip widget.
 */
final class Aspire_Lab_Widget_Trust_Strip extends Aspire_Lab_Widget_Base {

	public function get_name(): string {
		return 'aspire-trust-strip';
	}

	public function get_title(): string {
		return esc_html__( 'Aspire Trust Strip', 'aspire-lab' );
	}

	public function get_icon(): string {
		return 'eicon-counter';
	}

	public function get_keywords(): array {
		return array( 'aspire', 'trust', 'stats', 'counters', 'numbers' );
	}

	protected function register_controls(): void {
		$this->start_controls_section(
			'aspire_trust_content',
			array(
				'label' => esc_html__( 'Trust strip', 'aspire-lab' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'source_note',
			array(
				'type'            => \Elementor\Controls_Manager::RAW_HTML,
				'raw'             => esc_html__( 'Numbers are counted from your live records: departments, active collection centres, accreditations, patient reviews and published tests. A count with no records is dropped automatically.', 'aspire-lab' ),
				'content_classes' => 'elementor-descriptor',
			)
		);

		$this->add_control(
			'limit',
			array(
				'label'   => esc_html__( 'Maximum facts', 'aspire-lab' ),
				'type'    => \Elementor\Controls_Manager::SLIDER,
				'default' => array( 'size' => 4 ),
				'range'   => array(
					'px' => array(
						'min'  => 1,
						'max'  => 6,
						'step' => 1,
					),
				),
			)
		);

		$this->end_controls_section();
	}

	protected function render(): void {
		get_template_part( 'template-parts/sections/trust' );
	}
}
