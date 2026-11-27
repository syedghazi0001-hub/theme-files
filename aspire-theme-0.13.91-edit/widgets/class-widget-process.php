<?php
/**
 * Widget — Aspire Process Band ("from sample to report").
 *
 * Wraps template-parts/sections/process.php so the owner can rewrite the heading,
 * the three steps (one per line, "Title | copy"), the note, the button and the
 * photo — without touching code.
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
 * Process band widget.
 */
final class Aspire_Lab_Widget_Process extends Aspire_Lab_Widget_Base {

	public function get_name(): string {
		return 'aspire-process';
	}

	public function get_title(): string {
		return esc_html__( 'Aspire Process Band', 'aspire-lab' );
	}

	public function get_icon(): string {
		return 'eicon-number-field';
	}

	public function get_keywords(): array {
		return array( 'aspire', 'process', 'steps', 'how it works', 'sample', 'report' );
	}

	protected function register_controls(): void {
		$this->start_controls_section(
			'aspire_process_content',
			array(
				'label' => esc_html__( 'Process band', 'aspire-lab' ),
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
			'intro',
			array(
				'label'       => esc_html__( 'Intro', 'aspire-lab' ),
				'type'        => \Elementor\Controls_Manager::TEXTAREA,
				'rows'        => 3,
				'default'     => '',
				'label_block' => true,
			)
		);

		$this->add_control(
			'steps',
			array(
				'label'       => esc_html__( 'Steps — one per line as "Title | description"', 'aspire-lab' ),
				'type'        => \Elementor\Controls_Manager::TEXTAREA,
				'rows'        => 6,
				'default'     => '',
				'label_block' => true,
				'description' => esc_html__( 'Leave empty to use the built-in three steps.', 'aspire-lab' ),
			)
		);

		$this->add_control(
			'note',
			array(
				'label'       => esc_html__( 'Small note under the steps', 'aspire-lab' ),
				'type'        => \Elementor\Controls_Manager::TEXTAREA,
				'rows'        => 2,
				'default'     => '',
				'label_block' => true,
			)
		);

		$this->add_control(
			'cta_label',
			array(
				'label'   => esc_html__( 'Button label', 'aspire-lab' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => '',
			)
		);

		$this->add_control(
			'cta_url',
			array(
				'label'       => esc_html__( 'Button link', 'aspire-lab' ),
				'type'        => \Elementor\Controls_Manager::URL,
				'default'     => array( 'url' => '' ),
				'label_block' => true,
			)
		);

		$this->add_control(
			'image',
			array(
				'label'   => esc_html__( 'Photo', 'aspire-lab' ),
				'type'    => \Elementor\Controls_Manager::MEDIA,
				'default' => array( 'url' => '' ),
			)
		);

		$this->end_controls_section();
	}

	protected function render(): void {
		$settings = $this->get_settings_for_display();

		$image = '';
		if ( ! empty( $settings['image']['url'] ) ) {
			$image = (string) $settings['image']['url'];
		}

		get_template_part(
			'template-parts/sections/process',
			null,
			array(
				'heading'   => (string) $this->value( $settings, 'heading', '' ),
				'intro'     => (string) $this->value( $settings, 'intro', '' ),
				'steps'     => (string) $this->value( $settings, 'steps', '' ),
				'note'      => (string) $this->value( $settings, 'note', '' ),
				'cta_label' => (string) $this->value( $settings, 'cta_label', '' ),
				'cta_url'   => (string) ( $settings['cta_url']['url'] ?? '' ),
				'image'     => '' !== $image ? array( 'url' => $image ) : array(),
			)
		);
	}
}
