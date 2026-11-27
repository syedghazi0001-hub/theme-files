<?php
/**
 * Widget 2 — Aspire Masthead (logo + WhatsApp chip + search + cart).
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
 * Masthead widget.
 */
final class Aspire_Lab_Widget_Masthead extends Aspire_Lab_Widget_Base {

	public function get_name(): string {
		return 'aspire-masthead';
	}

	public function get_title(): string {
		return esc_html__( 'Aspire Masthead', 'aspire-lab' );
	}

	public function get_icon(): string {
		return 'eicon-site-logo';
	}

	public function get_keywords(): array {
		return array( 'aspire', 'masthead', 'logo', 'cart', 'header' );
	}

	protected function register_controls(): void {
		$this->start_controls_section(
			'aspire_masthead_content',
			array(
				'label' => esc_html__( 'Masthead', 'aspire-lab' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'logo',
			array(
				'label'   => esc_html__( 'Logo image', 'aspire-lab' ),
				'type'    => \Elementor\Controls_Manager::MEDIA,
				'default' => array(
					'id'  => 0,
					'url' => '',
				),
			)
		);

		$this->add_control(
			'brand_text',
			array(
				'label'       => esc_html__( 'Brand text', 'aspire-lab' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => '',
				'description' => esc_html__( 'Leave empty to use the site title.', 'aspire-lab' ),
			)
		);

		$this->add_control(
			'tagline',
			array(
				'label'   => esc_html__( 'Tagline', 'aspire-lab' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => '',
			)
		);

		$this->add_control(
			'phone_label',
			array(
				'label'       => esc_html__( 'Phone number (WhatsApp chip)', 'aspire-lab' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => '',
				'description' => esc_html__( 'Shown left of the search box. Leave empty to use the helpline from the Customizer.', 'aspire-lab' ),
			)
		);

		$this->add_control(
			'whatsapp_url',
			array(
				'label'       => esc_html__( 'WhatsApp link', 'aspire-lab' ),
				'type'        => \Elementor\Controls_Manager::URL,
				'default'     => array(
					'url'         => '',
					'is_external' => true,
					'nofollow'    => true,
				),
				'description' => esc_html__( 'Leave empty to build the wa.me link from the phone number, including the opening message.', 'aspire-lab' ),
			)
		);

		$this->add_control(
			'show_cart',
			array(
				'label'        => esc_html__( 'Show cart', 'aspire-lab' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
			)
		);

		$this->add_control(
			'show_account',
			array(
				'label'        => esc_html__( 'Show account icon', 'aspire-lab' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
			)
		);

		$this->end_controls_section();
	}

	protected function render(): void {
		$settings = $this->get_settings_for_display();

		$args = array(
			'logo'         => $this->value( $settings, 'logo', array() ),
			'brand_text'   => (string) $this->value( $settings, 'brand_text', '' ),
			'tagline'      => (string) $this->value( $settings, 'tagline', '' ),
			'phone_label'  => (string) $this->value( $settings, 'phone_label', '' ),
			'whatsapp_url' => $this->value( $settings, 'whatsapp_url', array( 'url' => '' ) ),
			'show_cart'    => (string) $this->value( $settings, 'show_cart', 'yes' ),
			'show_account' => (string) $this->value( $settings, 'show_account', 'yes' ),
		);

		echo '<div class="aspire-masthead-wrap">';
		get_template_part( 'template-parts/parts/masthead', null, $args );
		echo '</div>';
	}
}
