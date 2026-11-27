<?php
/**
 * Widget 7 — Aspire Record Grid (branches / staff / instruments / licences /
 * clients / reviews), using the preserved 0.3.0 data providers.
 *
 * Inactive branches are excluded by the data layer itself; reviews with no text
 * and clients with neither logo nor name are skipped there too, so this widget
 * never has to invent a placeholder.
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
 * Record grid widget.
 */
final class Aspire_Lab_Widget_Record_Grid extends Aspire_Lab_Widget_Base {

	public function get_name(): string {
		return 'aspire-record-grid';
	}

	public function get_title(): string {
		return esc_html__( 'Aspire Record Grid', 'aspire-lab' );
	}

	public function get_icon(): string {
		return 'eicon-gallery-grid';
	}

	public function get_keywords(): array {
		return array( 'aspire', 'branches', 'staff', 'reviews', 'instruments', 'accreditations', 'clients' );
	}

	protected function register_controls(): void {
		$this->start_controls_section(
			'aspire_grid_content',
			array(
				'label' => esc_html__( 'Records', 'aspire-lab' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'record_type',
			array(
				'label'   => esc_html__( 'Record type', 'aspire-lab' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'branches',
				'options' => array(
					'branches'     => esc_html__( 'Collection centres', 'aspire-lab' ),
					'staff'        => esc_html__( 'Staff & doctors', 'aspire-lab' ),
					'instruments'  => esc_html__( 'Instruments / technology', 'aspire-lab' ),
					'certificates' => esc_html__( 'Licences & accreditations', 'aspire-lab' ),
					'clients'      => esc_html__( 'Happy clients', 'aspire-lab' ),
					'reviews'      => esc_html__( 'Patient reviews', 'aspire-lab' ),
				),
			)
		);

		$this->add_control(
			'limit',
			array(
				'label'   => esc_html__( 'Maximum records', 'aspire-lab' ),
				'type'    => \Elementor\Controls_Manager::NUMBER,
				'min'     => 1,
				'max'     => 48,
				'step'    => 1,
				'default' => 6,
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
				'label'   => esc_html__( 'Intro text', 'aspire-lab' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'rows'    => 2,
				'default' => '',
			)
		);

		$this->add_control(
			'layout',
			array(
				'label'   => esc_html__( 'Layout', 'aspire-lab' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'grid',
				'options' => array(
					'grid'     => esc_html__( 'Grid', 'aspire-lab' ),
					'carousel' => esc_html__( 'Carousel', 'aspire-lab' ),
				),
			)
		);

		$this->add_control(
			'review_video_url',
			array(
				'label' => esc_html__( 'Patient video / social link', 'aspire-lab' ),
				'type' => \Elementor\Controls_Manager::URL,
				'placeholder' => 'https://',
				'description' => esc_html__( 'YouTube and Vimeo links embed here; other social video links open in a new tab.', 'aspire-lab' ),
				'condition' => array( 'record_type' => 'reviews' ),
			)
		);

		$this->add_control(
			'review_video_title',
			array(
				'label' => esc_html__( 'Video title', 'aspire-lab' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'A patient story', 'aspire-lab' ),
				'condition' => array( 'record_type' => 'reviews' ),
			)
		);

		$this->add_control(
			'review_marquee',
			array(
				'label' => esc_html__( 'Auto-scroll reviews', 'aspire-lab' ),
				'type' => \Elementor\Controls_Manager::SWITCHER,
				'default' => 'yes',
				'return_value' => 'yes',
				'condition' => array( 'record_type' => 'reviews', 'layout' => 'carousel' ),
			)
		);

		$this->add_control(
			'autoplay',
			array(
				'label'        => esc_html__( 'Carousel auto-advance', 'aspire-lab' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'default'      => '',
				'return_value' => 'yes',
			)
		);

		$this->end_controls_section();
	}

	protected function render(): void {
		$settings = $this->get_settings_for_display();
		$review_video = $this->value( $settings, 'review_video_url', '' );
		if ( is_array( $review_video ) ) { $review_video = (string) ( $review_video['url'] ?? '' ); }
		$record_type = (string) $this->value( $settings, 'record_type', 'branches' );
		$layout = (string) $this->value( $settings, 'layout', 'grid' );
		if ( 'reviews' === $record_type && '' !== trim( (string) $review_video ) ) { $layout = 'carousel'; }

		get_template_part(
			'template-parts/sections/records',
			null,
			array(
				'record_type' => $record_type,
				'heading'     => (string) $this->value( $settings, 'heading', '' ),
				'intro'       => (string) $this->value( $settings, 'intro', '' ),
				'limit'       => max( 1, min( 48, (int) $this->value( $settings, 'limit', 6 ) ) ),
				'layout'      => $layout,
				'autoplay'    => 'reviews' === (string) $this->value( $settings, 'record_type', 'branches' ) && 'yes' === (string) $this->value( $settings, 'review_marquee', 'yes' ) ? 'yes' : (string) $this->value( $settings, 'autoplay', '' ),
				'review_video_url' => esc_url_raw( (string) $review_video ),
				'review_video_title' => sanitize_text_field( (string) $this->value( $settings, 'review_video_title', __( 'A patient story', 'aspire-lab' ) ) ),
			)
		);
	}
}
