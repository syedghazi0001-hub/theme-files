<?php
/**
 * Shared base for the Aspire widgets.
 *
 * Having one base means the Elementor 4.4 array-default rule is applied in one
 * place instead of being repeated (and forgotten) in nine files.
 *
 * @package Aspire_Lab
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( '\Elementor\Widget_Base' ) ) {
	return;
}

/**
 * Base widget with small helpers.
 */
abstract class Aspire_Lab_Widget_Base extends \Elementor\Widget_Base {

	/** The single Elementor category this theme owns. */
	public function get_categories(): array {
		return array( 'aspire-lab' );
	}

	/** Theme stylesheet handle used by every Aspire widget. */
	public function get_style_depends(): array {
		return array( 'aspire-main' );
	}

	/** Script handle used by carousels and the nav. */
	public function get_script_depends(): array {
		return array( 'aspire-theme' );
	}

	/** @var array Settings injected by the theme shell renderer. */
	protected array $aspire_injected_settings = array();

	/** @var bool True while the theme shell (not Elementor) is rendering. */
	protected bool $aspire_standalone = false;

	/**
	 * Settings for display.
	 *
	 * IMPORTANT (fixed in 0.5.0): never forward a `null`/non-array value to
	 * Elementor's parent implementation. Elementor 4.4's
	 * `Controls_Stack::sanitize_settings()` is strictly typed `array $settings`,
	 * so passing null raised
	 * `Argument #1 ($settings) must be of type array, null given`.
	 *
	 * When the theme renders a widget outside the editor there is no Elementor
	 * document stack, so the injected settings are returned directly and the
	 * parent is never consulted.
	 *
	 * @param array|null $settings Optional settings.
	 * @return array
	 */
	public function get_settings_for_display( $settings = null ): array {
		if ( $this->aspire_standalone ) {
			return $this->aspire_injected_settings;
		}

		if ( ! empty( $this->aspire_injected_settings ) ) {
			return $this->aspire_injected_settings;
		}

		if ( ! is_array( $settings ) ) {
			// Nothing valid to delegate with: fall back to the last known array.
			$current = method_exists( $this, 'get_settings' ) ? $this->get_settings() : array();

			return is_array( $current ) ? $current : array();
		}

		$parent = parent::get_settings_for_display( $settings );

		return is_array( $parent ) ? $parent : array();
	}

	/**
	 * Public render entry point used by the theme shell.
	 *
	 * @param array $settings Settings for this render.
	 */
	public function aspire_output( array $settings = array() ): void {
		$this->aspire_injected_settings = $settings;
		$this->aspire_standalone         = true;

		try {
			$this->render();
		} catch ( \Throwable $exception ) {
			// A broken widget must never take down the whole site.
			if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
				printf(
					'<div class="aspire-empty">%s</div>',
					esc_html(
						sprintf(
							/* translators: 1: widget name, 2: error message. */
							__( 'Widget “%1$s” could not render: %2$s', 'aspire-lab' ),
							(string) $this->get_name(),
							$exception->getMessage()
						)
					)
				);
			}
		} finally {
			$this->aspire_standalone         = false;
			$this->aspire_injected_settings = array();
		}
	}

	/**
	 * Read a settings value with a typed fallback.
	 *
	 * @param array  $settings Settings array.
	 * @param string $key      Key.
	 * @param mixed  $default  Fallback.
	 * @return mixed
	 */
	protected function value( array $settings, string $key, mixed $default = '' ): mixed {
		return array_key_exists( $key, $settings ) ? $settings[ $key ] : $default;
	}

	/**
	 * Read a slider control as an integer.
	 *
	 * @param array  $settings Settings array.
	 * @param string $key      Key.
	 * @param int    $default  Fallback.
	 */
	protected function slider_value( array $settings, string $key, int $default ): int {
		$value = $this->value( $settings, $key, array( 'size' => $default ) );

		if ( is_array( $value ) && isset( $value['size'] ) ) {
			return (int) $value['size'];
		}

		return is_numeric( $value ) ? (int) $value : $default;
	}

	/**
	 * Read a URL control (array shape) as a string.
	 *
	 * @param array  $settings Settings array.
	 * @param string $key      Key.
	 */
	protected function url_value( array $settings, string $key ): string {
		return aspire_lab_url( $this->value( $settings, $key, array( 'url' => '' ) ) );
	}

	/**
	 * Print a safe heading (Elementor's own heading widget stays available too).
	 *
	 * @param string $text Heading text.
	 * @param string $tag  Tag.
	 */
	protected function maybe_heading( string $text, string $tag = 'h2' ): void {
		if ( '' === trim( $text ) ) {
			return;
		}

		$allowed = array( 'h1', 'h2', 'h3' );
		$tag     = in_array( $tag, $allowed, true ) ? $tag : 'h2';

		printf(
			'<%1$s class="aspire-section__title">%2$s</%1$s>',
			esc_html( $tag ),
			esc_html( $text )
		);
	}
}
