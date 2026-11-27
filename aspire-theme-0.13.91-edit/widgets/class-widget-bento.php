<?php
/**
 * Widget — Aspire Bento grid.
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
 * Bento widget.
 */
final class Aspire_Lab_Widget_Bento extends Aspire_Lab_Widget_Base {

	public function get_name(): string {
		return 'aspire-bento';
	}

	public function get_title(): string {
		return esc_html__( 'Aspire Bento Grid', 'aspire-lab' );
	}

	public function get_icon(): string {
		return 'eicon-grid';
	}

	public function get_keywords(): array {
		return array( 'aspire', 'bento', 'grid', 'tiles', 'why' );
	}

	protected function register_controls(): void {
		$this->start_controls_section(
			'aspire_bento_content',
			array(
				'label' => esc_html__( 'Bento grid', 'aspire-lab' ),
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
			'tiles',
			array(
				'label'       => esc_html__( 'Tiles — one per line: "Title | copy | lg/wide/sm"', 'aspire-lab' ),
				'type'        => \Elementor\Controls_Manager::TEXTAREA,
				'rows'        => 6,
				'default'     => '',
				'label_block' => true,
				'description' => esc_html__( 'Leave empty to use the supplied editable tile copy.', 'aspire-lab' ),
			)
		);

		$this->add_control(
			'cta_label',
			array(
				'label'   => esc_html__( 'Link label', 'aspire-lab' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => '',
			)
		);

		$this->add_control(
			'cta_url',
			array(
				'label'       => esc_html__( 'Link URL', 'aspire-lab' ),
				'type'        => \Elementor\Controls_Manager::URL,
				'default'     => array( 'url' => '' ),
				'label_block' => true,
			)
		);

		$this->end_controls_section();
	}

	protected function render(): void {
		$settings = $this->get_settings_for_display();

		get_template_part(
			'template-parts/sections/bento',
			null,
			array(
				'heading'   => (string) $this->value( $settings, 'heading', '' ),
				'intro'     => (string) $this->value( $settings, 'intro', '' ),
				'tiles'     => (string) $this->value( $settings, 'tiles', '' ),
				'cta_label' => (string) $this->value( $settings, 'cta_label', '' ),
				'cta_url'   => (string) ( $settings['cta_url']['url'] ?? '' ),
			)
		);
	}
}
