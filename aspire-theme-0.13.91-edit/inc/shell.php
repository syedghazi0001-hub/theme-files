<?php
/**
 * Theme shell renderer.
 *
 * 0.5.0 fix: the header must never depend on Elementor. Previously the shell
 * instantiated Elementor widgets and called their render path, which crashed on
 * the owner's site with
 *   `Elementor\Controls_Stack::sanitize_settings(): Argument #1 ($settings) must
 *    be of type array, null given`.
 *
 * Now the shell renders plain template parts. Those same parts are what the
 * widgets render, so there is still exactly ONE implementation of the markup, but
 * the shell cannot crash because of Elementor's internal control stack.
 *
 * @package Aspire_Lab
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Render the utility strip.
 *
 * @param array $args Overrides.
 */
function aspire_lab_render_utility( array $args = array() ): void {
	get_template_part( 'template-parts/parts/utility', null, $args );
}

/**
 * Render the masthead.
 *
 * @param array $args Overrides.
 */
function aspire_lab_render_masthead( array $args = array() ): void {
	get_template_part( 'template-parts/parts/masthead', null, $args );
}

/**
 * Render the nav band.
 *
 * @param array $args Overrides.
 */
function aspire_lab_render_nav_band( array $args = array() ): void {
	echo '<div class="aspire-navband">';
	aspire_lab_render_nav(
		array(
			'class' => isset( $args['class'] ) ? (string) $args['class'] : 'aspire-nav aspire-nav--band',
			'inner' => 'aspire-container aspire-container--nav',
		)
	);
	echo '</div>';
}

/**
 * Render the complete header shell: utility row, masthead row, nav band.
 *
 * No Elementor dependency at all.
 */
function aspire_lab_render_shell_header(): void {
	/*
	 * Elementor override (0.8.3).
	 *
	 * The owner asked to edit the header in Elementor. Elementor's own Theme
	 * Builder cannot replace a header that the theme prints as a template part,
	 * so the theme checks for a saved Elementor template first:
	 *
	 *   1. Customizer → Aspire Shell → "Header template ID" (a number), OR
	 *   2. the `aspire_lab_header_template_id` filter, OR
	 *   3. an Elementor Theme Builder "header" template, if Elementor Pro set one.
	 *
	 * When one is found it is rendered INSTEAD of the built-in three rows, so the
	 * owner can rebuild the header with any Elementor widgets. When nothing is
	 * set — or Elementor is not active — the built-in header prints exactly as
	 * before. Nothing breaks either way.
	 */
	$template_id = absint( get_option( 'aspire_core_header_template_id', 0 ) );
	if ( 0 === $template_id ) { $template_id = absint( aspire_lab_option( 'aspire_lab_header_template', '' ) ); }
	$template_id = absint( apply_filters( 'aspire_lab_header_template_id', $template_id ) );

	if ( $template_id > 0 && ( function_exists( 'elementor_theme_do_location' ) || class_exists( '\Elementor\Plugin' ) ) ) {
		$rendered = false;

		// Elementor Pro's Theme Builder location (keeps its own conditions).
		if ( function_exists( 'elementor_theme_do_location' ) ) {
			ob_start();
			$rendered = (bool) elementor_theme_do_location( 'header' );
			$markup   = (string) ob_get_clean();
			if ( $rendered && '' !== trim( $markup ) ) {
				echo $markup; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Elementor output.
				return;
			}
		}

		// A saved Elementor template rendered by ID.
		$markup = (string) \Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $template_id );
		if ( '' !== trim( $markup ) ) {
			echo '<div class="aspire-shell aspire-shell--elementor">' . $markup . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Elementor output.
			return;
		}
	}

	/*
	 * 0.9.0: the built-in header is now template-parts/parts/site-header.php — the
	 * three-row design the owner supplied (top bar · logo row · red nav band).
	 * The old utility/masthead/nav parts are kept only for the elementor widgets,
	 * so nothing else that references them breaks.
	 */
	get_template_part( 'template-parts/parts/site-header' );
}

/**
 * Render a Home section by slug using a plain template part.
 *
 * @param string $section Section slug.
 * @param array  $args    Optional arguments.
 */
function aspire_lab_render_section( string $section, array $args = array() ): void {
	get_template_part( 'template-parts/sections/' . sanitize_file_name( $section ), null, $args );
}
