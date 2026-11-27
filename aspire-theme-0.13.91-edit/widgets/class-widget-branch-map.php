<?php
/** Elementor wrapper for the interactive Aspire network map. */
declare( strict_types=1 );
if ( ! defined( 'ABSPATH' ) ) { exit; }
require_once __DIR__ . '/class-widget-base.php';
if ( ! class_exists( '\Elementor\Widget_Base' ) ) { return; }
final class Aspire_Lab_Widget_Branch_Map extends Aspire_Lab_Widget_Base {
	public function get_name(): string { return 'aspire-branch-map'; }
	public function get_title(): string { return esc_html__( 'Aspire Branch Map', 'aspire-lab' ); }
	public function get_icon(): string { return 'eicon-google-maps'; }
	public function get_keywords(): array { return array( 'aspire', 'map', 'branches', 'locations' ); }
	public function get_style_depends(): array { return array( 'aspire-main', 'aspire-branch-map' ); }
	public function get_script_depends(): array { return array( 'aspire-theme', 'aspire-branch-map' ); }
	protected function register_controls(): void {
		$this->start_controls_section( 'aspire_map_content', array( 'label' => esc_html__( 'Branch map', 'aspire-lab' ), 'tab' => \Elementor\Controls_Manager::TAB_CONTENT ) );
		$this->add_control( 'heading', array( 'label' => esc_html__( 'Heading', 'aspire-lab' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => esc_html__( 'Our Pakistan Network', 'aspire-lab' ), 'label_block' => true ) );
		$this->add_control( 'anchor', array( 'label' => esc_html__( 'Section anchor', 'aspire-lab' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'aspire-branches-map' ) );
		$this->end_controls_section();
	}
	protected function render(): void {
		$settings = $this->get_settings_for_display();
		get_template_part( 'template-parts/sections/branch-map', null, array(
			'heading' => sanitize_text_field( (string) $this->value( $settings, 'heading', __( 'Our Pakistan Network', 'aspire-lab' ) ) ),
			'anchor' => sanitize_title( (string) $this->value( $settings, 'anchor', 'aspire-branches-map' ) ),
		) );
	}
}
