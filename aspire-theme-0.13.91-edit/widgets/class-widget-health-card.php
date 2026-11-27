<?php
/**
 * Widget — Aspire Health Card.
 *
 * The black flagship plate for the membership card. Everything is editable:
 * heading, intro, badge, three benefits (one per line), the product it sells, the
 * button label, the fine print and an optional artwork image.
 *
 * Without artwork the card is drawn in CSS, so the section never shows a broken
 * image — which was the owner's complaint about the package thumbnail.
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
 * Health card widget.
 */
final class Aspire_Lab_Widget_Health_Card extends Aspire_Lab_Widget_Base {

	public function get_name(): string {
		return 'aspire-health-card';
	}

	public function get_title(): string {
		return esc_html__( 'Aspire Health Card', 'aspire-lab' );
	}

	public function get_icon(): string {
		return 'eicon-price-table';
	}

	public function get_keywords(): array {
		return array( 'aspire', 'health card', 'membership', 'product' );
	}

	protected function register_controls(): void {
		$this->start_controls_section(
			'aspire_card_content',
			array(
				'label' => esc_html__( 'Health card', 'aspire-lab' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'heading',
			array(
				'label'       => esc_html__( 'Heading', 'aspire-lab' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => esc_html__( 'The Aspire Health Card', 'aspire-lab' ),
				'label_block' => true,
			)
		);

		$this->add_control(
			'intro',
			array(
				'label'   => esc_html__( 'Intro text', 'aspire-lab' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'rows'    => 3,
				'default' => '',
			)
		);

		$this->add_control(
			'badge',
			array(
				'label'   => esc_html__( 'Small label above the heading', 'aspire-lab' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Membership', 'aspire-lab' ),
			)
		);

		$this->add_control(
			'benefits',
			array(
				'label'       => esc_html__( 'What the card does (one per line)', 'aspire-lab' ),
				'type'        => \Elementor\Controls_Manager::TEXTAREA,
				'rows'        => 4,
				'default'     => "Member pricing on every test and profile\nCovers your household — one card, one rate\nWorks at every collection centre and on home visits",
				'label_block' => true,
			)
		);

		$this->add_control(
			'product_id',
			array(
				'label'       => esc_html__( 'Health Card product ID', 'aspire-lab' ),
				'type'        => \Elementor\Controls_Manager::NUMBER,
				'min'         => 0,
				'default'     => 0,
				'description' => esc_html__( 'Leave 0 to use the first product in the Health Cards category automatically.', 'aspire-lab' ),
			)
		);

		$this->add_control(
			'cta_label',
			array(
				'label'   => esc_html__( 'Button label', 'aspire-lab' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Get the card', 'aspire-lab' ),
			)
		);

		$this->add_control(
			'note',
			array(
				'label'   => esc_html__( 'Fine print', 'aspire-lab' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => '',
			)
		);

		$this->add_control(
			'image',
			array(
				'label'       => esc_html__( 'Card artwork (optional)', 'aspire-lab' ),
				'type'        => \Elementor\Controls_Manager::MEDIA,
				'description' => esc_html__( 'Upload your card image at 1.62:1 (e.g. 1000×620). Leave empty to use the built-in card design.', 'aspire-lab' ),
				'default'     => array( 'url' => '' ),
			)
		);

		$this->end_controls_section();
	}

	protected function render(): void {
		$settings = $this->get_settings_for_display();

		get_template_part(
			'template-parts/sections/health-card',
			null,
			array(
				'heading'    => (string) $this->value( $settings, 'heading', '' ),
				'intro'      => (string) $this->value( $settings, 'intro', '' ),
				'badge'      => (string) $this->value( $settings, 'badge', '' ),
				'benefits'   => (string) $this->value( $settings, 'benefits', '' ),
				'product_id' => (int) $this->value( $settings, 'product_id', 0 ),
				'cta_label'  => (string) $this->value( $settings, 'cta_label', '' ),
				'note'       => (string) $this->value( $settings, 'note', '' ),
				'image'      => $this->value( $settings, 'image', array( 'url' => '' ) ),
			)
		);
	}
}
