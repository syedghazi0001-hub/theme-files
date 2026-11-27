<?php
/**
 * Widget 1 — Aspire Utility Strip (max 3 items, ~32px).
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
 * Utility strip widget.
 */
final class Aspire_Lab_Widget_Utility_Strip extends Aspire_Lab_Widget_Base {

	public function get_name(): string {
		return 'aspire-utility-strip';
	}

	public function get_title(): string {
		return esc_html__( 'Aspire Utility Strip', 'aspire-lab' );
	}

	public function get_icon(): string {
		return 'eicon-top-bar';
	}

	public function get_keywords(): array {
		return array( 'aspire', 'utility', 'phone', 'reports', 'top bar' );
	}

	protected function register_controls(): void {
		$this->start_controls_section(
			'aspire_utility_content',
			array(
				'label' => esc_html__( 'Utility strip', 'aspire-lab' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'phone_label',
			array(
				'label'       => esc_html__( 'Phone label', 'aspire-lab' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => '',
				'description' => esc_html__( 'Leave empty to use the number from Appearance → Customize → Aspire Shell.', 'aspire-lab' ),
			)
		);

		$this->add_control(
			'phone_url',
			array(
				'label'   => esc_html__( 'Phone link', 'aspire-lab' ),
				'type'    => \Elementor\Controls_Manager::URL,
				'default' => array(
					'url'         => '',
					'is_external' => false,
					'nofollow'    => false,
				),
			)
		);

		$this->add_control(
			'show_centres',
			array(
				'label'        => esc_html__( 'Show collection centres', 'aspire-lab' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
			)
		);

		$this->add_control(
			'reports_label',
			array(
				'label'   => esc_html__( 'Reports label', 'aspire-lab' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => '',
			)
		);

		$this->add_control(
			'reports_url',
			array(
				'label'   => esc_html__( 'Reports link', 'aspire-lab' ),
				'type'    => \Elementor\Controls_Manager::URL,
				'default' => array(
					'url'         => '',
					'is_external' => true,
					'nofollow'    => true,
				),
			)
		);

		$this->end_controls_section();
	}

	protected function render(): void {
		$settings = $this->get_settings_for_display();

		// The widget renders the SAME template part the theme shell uses, so the
		// markup and behaviour can never drift apart.
		$args = array(
			'phone_label'   => (string) $this->value( $settings, 'phone_label', '' ),
			'phone_url'     => $this->value( $settings, 'phone_url', array( 'url' => '' ) ),
			'show_centres'  => (string) $this->value( $settings, 'show_centres', 'yes' ),
			'reports_label' => (string) $this->value( $settings, 'reports_label', '' ),
			'reports_url'   => $this->value( $settings, 'reports_url', array( 'url' => '' ) ),
		);

		ob_start();
		get_template_part( 'template-parts/parts/utility', null, $args );
		$html = (string) ob_get_clean();

		if ( '' === trim( $html ) && $this->is_editor_preview() ) {
			echo '<div class="aspire-empty">' . esc_html__( 'Utility strip: add a phone number or a reports URL to show this row.', 'aspire-lab' ) . '</div>';
			return;
		}

		echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside the template part.
	}

	/**
	 * Is this render happening inside the Elementor editor/preview?
	 */
	private function is_editor_preview(): bool {
		if ( ! class_exists( '\Elementor\Plugin' ) || ! isset( \Elementor\Plugin::$instance ) ) {
			return false;
		}

		$plugin = \Elementor\Plugin::$instance;

		return ( isset( $plugin->editor ) && method_exists( $plugin->editor, 'is_edit_mode' ) && $plugin->editor->is_edit_mode() )
			|| ( isset( $plugin->preview ) && method_exists( $plugin->preview, 'is_preview_mode' ) && $plugin->preview->is_preview_mode() );
	}
}
