<?php
/**
 * Widget 4 — Aspire Hero (heading, 1 support line, 2 CTAs max, search).
 *
 * The Home Sampling CTA is deliberately absent: the journey is not connected in
 * Core 0.10.4, so the hero links to real destinations only.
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
 * Hero widget.
 */
final class Aspire_Lab_Widget_Hero extends Aspire_Lab_Widget_Base {

	public function get_name(): string {
		return 'aspire-hero';
	}

	public function get_title(): string {
		return esc_html__( 'Aspire Hero', 'aspire-lab' );
	}

	public function get_icon(): string {
		return 'eicon-image-rollover';
	}

	public function get_keywords(): array {
		return array( 'aspire', 'hero', 'banner', 'search', 'heading' );
	}

	protected function register_controls(): void {
		$this->start_controls_section(
			'aspire_hero_content',
			array(
				'label' => esc_html__( 'Hero', 'aspire-lab' ),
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
				'description' => esc_html__( 'Leave empty to use the Customizer value, then the site name.', 'aspire-lab' ),
			)
		);

		$this->add_control(
			'eyebrow',
			array(
				'label'       => esc_html__( 'Eyebrow label', 'aspire-lab' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => '',
				'label_block' => true,
				'description' => esc_html__( 'Small label above the headline. Empty = “Trusted diagnostics”.', 'aspire-lab' ),
			)
		);

		$this->add_control(
			'support',
			array(
				'label'       => esc_html__( 'Support line', 'aspire-lab' ),
				'type'        => \Elementor\Controls_Manager::TEXTAREA,
				'rows'        => 2,
				'default'     => '',
				'label_block' => true,
			)
		);

		$this->add_control(
			'slides',
			array(
				'label'       => esc_html__( 'Slideshow images', 'aspire-lab' ),
				'type'        => \Elementor\Controls_Manager::GALLERY,
				'default'     => array(),
				'description' => esc_html__( 'Two or three photographs work best. Leave empty to use the lab photographs that ship with the theme. Each slide slowly zooms in and out.', 'aspire-lab' ),
			)
		);

		$slide_text_repeater = new \Elementor\Repeater();
		$slide_text_repeater->add_control( 'image', array( 'label' => esc_html__( 'Slide image', 'aspire-lab' ), 'type' => \Elementor\Controls_Manager::MEDIA, 'default' => array( 'id' => 0, 'url' => '' ) ) );
		$slide_text_repeater->add_control( 'heading', array( 'label' => esc_html__( 'Slide heading', 'aspire-lab' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '', 'label_block' => true ) );
		$slide_text_repeater->add_control( 'support', array( 'label' => esc_html__( 'Slide supporting text', 'aspire-lab' ), 'type' => \Elementor\Controls_Manager::TEXTAREA, 'rows' => 2, 'default' => '' ) );
		$this->add_control( 'slide_editor', array(
			'label' => esc_html__( 'Three editable slides (image and text)', 'aspire-lab' ),
			'type' => \Elementor\Controls_Manager::REPEATER,
			'fields' => $slide_text_repeater->get_controls(),
			'title_field' => '{{{ heading }}}',
			'default' => array( array( 'heading' => '', 'support' => '' ), array( 'heading' => '', 'support' => '' ), array( 'heading' => '', 'support' => '' ) ),
			'description' => esc_html__( 'Each of these three rows can set its own image, heading and supporting text. If an image is left blank, the matching Gallery image above is used. Keep the row order aligned with the Gallery.', 'aspire-lab' ),
		) );

		$this->add_control(
			'video',
			array(
				'label'       => esc_html__( 'Background video URL (optional)', 'aspire-lab' ),
				'type'        => \Elementor\Controls_Manager::URL,
				'default'     => array(
					'url'         => '',
					'is_external' => true,
					'nofollow'    => true,
				),
				'description' => esc_html__( 'An MP4 replaces the slideshow when set. The first slideshow image is used as the poster.', 'aspire-lab' ),
			)
		);

		$this->add_control(
			'background',
			array(
				'label'       => esc_html__( 'Single background image', 'aspire-lab' ),
				'type'        => \Elementor\Controls_Manager::MEDIA,
				'default'     => array(
					'id'  => 0,
					'url' => '',
				),
				'description' => esc_html__( 'Used only when the slideshow above is empty.', 'aspire-lab' ),
			)
		);

		$this->add_control(
			'cta_one_label',
			array(
				'label'   => esc_html__( 'Button 1 label', 'aspire-lab' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => '',
			)
		);

		$this->add_control(
			'cta_one_url',
			array(
				'label'   => esc_html__( 'Button 1 link', 'aspire-lab' ),
				'type'    => \Elementor\Controls_Manager::URL,
				'default' => array(
					'url'         => '',
					'is_external' => false,
					'nofollow'    => false,
				),
			)
		);

		$this->add_control(
			'cta_two_label',
			array(
				'label'   => esc_html__( 'Button 2 label', 'aspire-lab' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => '',
			)
		);

		$this->add_control(
			'cta_two_url',
			array(
				'label'   => esc_html__( 'Button 2 link', 'aspire-lab' ),
				'type'    => \Elementor\Controls_Manager::URL,
				'default' => array(
					'url'         => '',
					'is_external' => false,
					'nofollow'    => false,
				),
			)
		);

		$action_repeater = new \Elementor\Repeater();
		$action_repeater->add_control( 'label', array( 'label' => esc_html__( 'Button label', 'aspire-lab' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '', 'label_block' => true ) );
		$action_repeater->add_control( 'url', array( 'label' => esc_html__( 'Button link', 'aspire-lab' ), 'type' => \Elementor\Controls_Manager::URL, 'default' => array( 'url' => '' ) ) );
		$action_repeater->add_control( 'icon', array( 'label' => esc_html__( 'Icon name', 'aspire-lab' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'check' ) );
		$action_repeater->add_control( 'tone', array( 'label' => esc_html__( 'Button style', 'aspire-lab' ), 'type' => \Elementor\Controls_Manager::SELECT, 'default' => 'plain', 'options' => array( 'plain' => 'Plain', 'primary' => 'Primary', 'sample' => 'Sample' ) ) );
		$this->add_control( 'actions_controlled', array( 'label' => esc_html__( 'Use custom quick-action buttons', 'aspire-lab' ), 'type' => \Elementor\Controls_Manager::SWITCHER, 'default' => '', 'return_value' => 'yes' ) );
		$this->add_control( 'actions', array( 'label' => esc_html__( 'Quick-action buttons', 'aspire-lab' ), 'type' => \Elementor\Controls_Manager::REPEATER, 'fields' => $action_repeater->get_controls(), 'title_field' => '{{{ label }}}', 'default' => array() ) );
		$this->add_control( 'contact_label', array( 'label' => esc_html__( 'Contact button label', 'aspire-lab' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '' ) );
		$this->add_control( 'contact_url', array( 'label' => esc_html__( 'Contact button URL', 'aspire-lab' ), 'type' => \Elementor\Controls_Manager::URL, 'default' => array( 'url' => '' ) ) );

		$this->add_control(
			'show_search',
			array(
				'label'        => esc_html__( 'Show test search', 'aspire-lab' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
			)
		);

		$this->end_controls_section();
	}

	protected function render(): void {
		$settings = $this->get_settings_for_display();

		get_template_part(
			'template-parts/sections/hero',
			null,
			array(
				'heading'       => (string) $this->value( $settings, 'heading', '' ),
				'support'       => (string) $this->value( $settings, 'support', '' ),
				'eyebrow'       => (string) $this->value( $settings, 'eyebrow', '' ),
				'slides'        => $this->value( $settings, 'slides', array() ),
				'slide_editor'  => isset( $settings['slide_editor'] ) && is_array( $settings['slide_editor'] ) ? $settings['slide_editor'] : array(),
				'video'         => $this->value( $settings, 'video', array( 'url' => '' ) ),
				'background'    => $this->value( $settings, 'background', array() ),
				'cta_one_label' => (string) $this->value( $settings, 'cta_one_label', '' ),
				'cta_one_url'   => $this->value( $settings, 'cta_one_url', array( 'url' => '' ) ),
				'cta_two_label' => (string) $this->value( $settings, 'cta_two_label', '' ),
				'cta_two_url'   => $this->value( $settings, 'cta_two_url', array( 'url' => '' ) ),
				'actions_controlled' => (string) $this->value( $settings, 'actions_controlled', '' ),
				'actions'       => isset( $settings['actions'] ) && is_array( $settings['actions'] ) ? $settings['actions'] : array(),
				'contact_label' => (string) $this->value( $settings, 'contact_label', '' ),
				'contact_url'   => $this->value( $settings, 'contact_url', array( 'url' => '' ) ),
				'show_search'   => (string) $this->value( $settings, 'show_search', 'yes' ),
			)
		);
	}
}
