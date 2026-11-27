<?php
/**
 * Widget 9 — Aspire Contact Info (Elementor editable, real helpline default).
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
 * Contact info widget.
 */
final class Aspire_Lab_Widget_Contact_Info extends Aspire_Lab_Widget_Base {

	public function get_name(): string {
		return 'aspire-contact-info';
	}

	public function get_title(): string {
		return esc_html__( 'Aspire Contact Info', 'aspire-lab' );
	}

	public function get_icon(): string {
		return 'eicon-phone';
	}

	public function get_keywords(): array {
		return array( 'aspire', 'contact', 'phone', 'email', 'hours', 'address' );
	}

	protected function register_controls(): void {
		$this->start_controls_section(
			'aspire_contact_content',
			array(
				'label' => esc_html__( 'Contact', 'aspire-lab' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'heading',
			array(
				'label'   => esc_html__( 'Heading', 'aspire-lab' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => __( 'Talk to us', 'aspire-lab' ),
			)
		);

		$this->add_control(
			'intro',
			array(
				'label'   => esc_html__( 'Intro line', 'aspire-lab' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'rows'    => 2,
				'default' => '',
			)
		);

		$this->add_control(
			'address',
			array(
				'label'       => esc_html__( 'Address', 'aspire-lab' ),
				'type'        => \Elementor\Controls_Manager::TEXTAREA,
				'rows'        => 3,
				'default'     => '',
				'description' => esc_html__( 'Leave empty to use the Customizer value (Appearance → Customize → Aspire Contact).', 'aspire-lab' ),
			)
		);

		$this->add_control(
			'phone',
			array(
				'label'   => esc_html__( 'Phone', 'aspire-lab' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => '',
			)
		);

		$this->add_control(
			'email',
			array(
				'label'   => esc_html__( 'Email', 'aspire-lab' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => '',
			)
		);

		$this->add_control(
			'hours',
			array(
				'label'   => esc_html__( 'Working hours', 'aspire-lab' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => '',
			)
		);

		$this->add_control(
			'button_label',
			array(
				'label'   => esc_html__( 'Button label', 'aspire-lab' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => '',
			)
		);

		$this->add_control(
			'button_url',
			array(
				'label'   => esc_html__( 'Button link', 'aspire-lab' ),
				'type'    => \Elementor\Controls_Manager::URL,
				'default' => array(
					'url'         => '',
					'is_external' => false,
					'nofollow'    => false,
				),
			)
		);

		$this->end_controls_section();
	}

	protected function render(): void {
		$settings = $this->get_settings_for_display();

		get_template_part(
			'template-parts/sections/contact',
			null,
			array(
				'heading'      => (string) $this->value( $settings, 'heading', __( 'Talk to us', 'aspire-lab' ) ),
				'intro'        => (string) $this->value( $settings, 'intro', '' ),
				'address'      => (string) $this->value( $settings, 'address', '' ),
				'phone'        => (string) $this->value( $settings, 'phone', '' ),
				'email'        => (string) $this->value( $settings, 'email', '' ),
				'hours'        => (string) $this->value( $settings, 'hours', '' ),
				'button_label' => (string) $this->value( $settings, 'button_label', '' ),
				'button_url'   => $this->value( $settings, 'button_url', array( 'url' => '' ) ),
			)
		);
	}
}
