<?php
/** One-piece Elementor composition for Aspire catalogue pages. */
declare( strict_types=1 );
if ( ! defined( 'ABSPATH' ) ) { exit; }
require_once __DIR__ . '/class-widget-base.php';
if ( ! class_exists( '\Elementor\Widget_Base' ) ) { return; }

final class Aspire_Lab_Widget_Page_Composer extends Aspire_Lab_Widget_Base {
	public function get_name(): string { return 'aspire-page-composer'; }
	public function get_title(): string { return esc_html__( 'Aspire Page Composer', 'aspire-lab' ); }
	public function get_icon(): string { return 'eicon-post-content'; }
	public function get_keywords(): array { return array( 'aspire', 'page', 'catalogue', 'services', 'health cards', 'packages' ); }

	protected function register_controls(): void {
		$this->start_controls_section( 'aspire_composer_content', array( 'label' => esc_html__( 'Page content', 'aspire-lab' ), 'tab' => \Elementor\Controls_Manager::TAB_CONTENT ) );
		$this->add_control( 'eyebrow', array( 'label' => esc_html__( 'Banner label', 'aspire-lab' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Our Services' ) );
		$this->add_control( 'heading', array( 'label' => esc_html__( 'Main heading', 'aspire-lab' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '', 'label_block' => true ) );
		$this->add_control( 'lead', array( 'label' => esc_html__( 'Italic subheading', 'aspire-lab' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '', 'label_block' => true ) );
		$this->add_control( 'copy', array( 'label' => esc_html__( 'Paragraph', 'aspire-lab' ), 'type' => \Elementor\Controls_Manager::WYSIWYG, 'default' => '', 'show_label' => true ) );
		$this->add_control( 'hero_image', array( 'label' => esc_html__( 'Banner photograph', 'aspire-lab' ), 'type' => \Elementor\Controls_Manager::MEDIA, 'default' => array( 'url' => '' ) ) );
		$this->add_control( 'source', array( 'label' => esc_html__( 'Dynamic catalogue', 'aspire-lab' ), 'type' => \Elementor\Controls_Manager::SELECT, 'default' => 'tests', 'options' => array( 'tests' => esc_html__( 'Services / lab tests', 'aspire-lab' ), 'packages' => esc_html__( 'Health packages', 'aspire-lab' ), 'cards' => esc_html__( 'Health cards', 'aspire-lab' ) ) ) );
		$this->add_control( 'contact_heading', array( 'label' => esc_html__( 'Optional contact panel heading', 'aspire-lab' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '', 'label_block' => true ) );
		$this->end_controls_section();
		$this->start_controls_section( 'aspire_composer_style', array( 'label' => esc_html__( 'Hero appearance', 'aspire-lab' ), 'tab' => \Elementor\Controls_Manager::TAB_STYLE ) );
		$this->add_control( 'hero_height', array( 'label' => esc_html__( 'Hero height', 'aspire-lab' ), 'type' => \Elementor\Controls_Manager::SLIDER, 'size_units' => array( 'px' ), 'range' => array( 'px' => array( 'min' => 150, 'max' => 300, 'step' => 10 ) ), 'default' => array( 'unit' => 'px', 'size' => 180 ) ) );
		$this->end_controls_section();
	}

	protected function render(): void {
		$s = $this->get_settings_for_display();
		$source = (string) $this->value( $s, 'source', 'tests' );
		$image = $this->value( $s, 'hero_image', array() );
		$image_url = is_array( $image ) ? (string) ( $image['url'] ?? '' ) : '';
		if ( '' === $image_url ) { $image_url = ASPIRE_LAB_URL . '/assets/img/hero-1.jpg'; }
		$height = $this->slider_value( $s, 'hero_height', 180 );
		$eyebrow = (string) $this->value( $s, 'eyebrow', 'Our Services' );
		$heading = (string) $this->value( $s, 'heading', '' );
		$lead = (string) $this->value( $s, 'lead', '' );
		$copy = (string) $this->value( $s, 'copy', '' );
		printf( '<section class="aspire-page-composer" style="--aspire-composer-height:%dpx;--aspire-composer-image:url(%s)">', esc_attr( (string) $height ), esc_url( $image_url ) );
		echo '<div class="aspire-page-composer__hero"><div class="aspire-page-composer__content">';
		if ( '' !== $eyebrow ) { printf( '<h1 class="aspire-page-composer__eyebrow">%s</h1>', esc_html( $eyebrow ) ); }
		echo '</div></div><div class="aspire-page-composer__intro">';
		if ( '' !== $heading ) { printf( '<h2>%s</h2>', esc_html( $heading ) ); }
		if ( '' !== $lead ) { printf( '<p class="aspire-page-composer__lead"><em>%s</em></p>', esc_html( $lead ) ); }
		if ( '' !== trim( $copy ) ) { printf( '<div class="aspire-page-composer__copy">%s</div>', wp_kses_post( $copy ) ); }
		echo '</div><div class="aspire-page-composer__catalogue">';
		if ( class_exists( 'Aspire_Lab_Widget_Catalogue' ) ) {
			$catalogue = new Aspire_Lab_Widget_Catalogue();
			$catalogue->aspire_output( array( 'source' => $source, 'heading' => '', 'intro' => '', 'department' => '', 'limit' => 'tests' === $source ? 300 : 48, 'columns' => array( 'size' => 3 ), 'layout' => 'grid', 'show_filters' => 'tests' === $source ? 'yes' : '', 'show_search' => 'tests' === $source ? 'yes' : '', 'filter_buckets' => '', 'view_all_url' => array( 'url' => '' ) ) );
		}
		$contact_heading = trim( (string) $this->value( $s, 'contact_heading', '' ) );
		if ( '' !== $contact_heading && class_exists( 'Aspire_Lab_Widget_Contact_Info' ) ) {
			$contact = new Aspire_Lab_Widget_Contact_Info();
			$contact->aspire_output( array( 'heading' => $contact_heading ) );
		}
		echo '</div></section>';
	}
}
