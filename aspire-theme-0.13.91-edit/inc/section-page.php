<?php
/**
 * Elementor-free section screens.
 *
 * A page the theme created (marked `_aspire_lab_document`) renders its blueprint
 * sections as plain template parts when Elementor is not rendering the document —
 * whether that is because Elementor is off, because the document was never built
 * in the editor, or because something in the editor stack failed.
 *
 * This is the safety net for "I open a page and only the footer shows":
 *  - Elementor renders the page normally when the document exists → the editor
 *    stays fully in charge.
 *  - Otherwise the same sections the widgets use are rendered here, so content is
 *    never missing.
 *  - Both paths call the same template parts, so the design cannot drift.
 *
 * @package Aspire_Lab
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Render the one-piece Elementor catalogue page when the widget stack is unavailable. */
function aspire_lab_render_page_composer_fallback( array $settings ): void {
	$image = is_array( $settings['hero_image'] ?? null ) ? (string) ( $settings['hero_image']['url'] ?? '' ) : '';
	$source = sanitize_key( (string) ( $settings['source'] ?? 'tests' ) );
	$heading = (string) ( $settings['heading'] ?? '' );
	$eyebrow = (string) ( $settings['eyebrow'] ?? '' );
	$lead = (string) ( $settings['lead'] ?? '' );
	$copy = (string) ( $settings['copy'] ?? '' );
	$height = isset( $settings['hero_height']['size'] ) ? max( 150, min( 300, (int) $settings['hero_height']['size'] ) ) : 180;
	printf( '<section class="aspire-page-composer" style="--aspire-composer-height:%dpx;--aspire-composer-image:url(%s)"><div class="aspire-page-composer__hero"><div class="aspire-page-composer__content">', $height, esc_url( $image ) );
	if ( '' !== $eyebrow ) { printf( '<h1 class="aspire-page-composer__eyebrow">%s</h1>', esc_html( $eyebrow ) ); }
	echo '</div></div><div class="aspire-page-composer__intro">';
	if ( '' !== $heading ) { printf( '<h2>%s</h2>', esc_html( $heading ) ); }
	if ( '' !== $lead ) { printf( '<p class="aspire-page-composer__lead"><em>%s</em></p>', esc_html( $lead ) ); }
	if ( '' !== $copy ) { printf( '<div class="aspire-page-composer__copy">%s</div>', wp_kses_post( $copy ) ); }
	echo '</div><div class="aspire-page-composer__catalogue">';
	aspire_lab_render_section( 'catalogue', array( 'source' => $source, 'heading' => '', 'intro' => '', 'department' => '', 'limit' => 'tests' === $source ? 300 : 48, 'columns' => 3, 'layout' => 'grid', 'show_filters' => 'tests' === $source ? 'yes' : '', 'show_search' => 'tests' === $source ? 'yes' : '', 'scope' => 'all' ) );
	if ( ! empty( $settings['contact_heading'] ) ) { aspire_lab_render_section( 'contact', array( 'heading' => (string) $settings['contact_heading'] ) ); }
	echo '</div></section>';
}

/**
 * Render the blueprint sections of a theme-created page as plain parts.
 *
 * @param string $key Blueprint key (stored in `_aspire_lab_document`).
 */
function aspire_lab_render_document_sections( string $key ): void {
	$blueprints = aspire_lab_blueprints();

	if ( ! isset( $blueprints[ $key ]['elements'] ) || ! is_array( $blueprints[ $key ]['elements'] ) ) {
		return;
	}

	foreach ( $blueprints[ $key ]['elements'] as $container ) {
		if ( ! is_array( $container ) ) { continue; }
		if ( 'widget' === ( $container['elType'] ?? '' ) && 'aspire-page-composer' === ( $container['widgetType'] ?? '' ) ) {
			aspire_lab_render_page_composer_fallback( is_array( $container['settings'] ?? null ) ? $container['settings'] : array() );
			continue;
		}
		if ( empty( $container['elements'] ) ) { continue; }

		foreach ( (array) $container['elements'] as $element ) {
			if ( ! is_array( $element ) ) { continue; }
			if ( 'widget' === ( $element['elType'] ?? '' ) && 'aspire-page-composer' === ( $element['widgetType'] ?? '' ) ) {
				aspire_lab_render_page_composer_fallback( is_array( $element['settings'] ?? null ) ? $element['settings'] : array() );
				continue;
			}

			// Plain Elementor core widgets (heading / text-editor) are printed as
			// theme markup so they look like the rest of the page.
			if ( 'widget' === ( $element['elType'] ?? '' ) && in_array( (string) ( $element['widgetType'] ?? '' ), array( 'heading', 'text-editor' ), true ) ) {
				aspire_lab_render_core_widget( $element );
				continue;
			}

			$section = aspire_lab_section_for_widget( $element );
			if ( '' !== $section ) {
				aspire_lab_render_section( $section, aspire_lab_settings_to_args( $element ) );
			}
		}
	}
}

/**
 * Map a registered Aspire widget name back to its template part.
 *
 * @param array $element Elementor element.
 */
function aspire_lab_section_for_widget( array $element ): string {
	$map = array(
		'aspire-hero'            => 'hero',
		'aspire-trust-strip'     => 'trust',
		'aspire-category-rail'   => 'rail',
		'aspire-catalogue'       => 'catalogue',
		'aspire-promo'           => 'promo',
		'aspire-record-grid'     => 'records',
		'aspire-contact-info'    => 'contact',
		'aspire-editorial-panels' => 'panels',
		'aspire-catalogue-tabs'  => 'catalogue-tabs',
		'aspire-bento'           => 'bento',
		'aspire-process'         => 'process',
		'aspire-ticker'          => 'ticker',
		'aspire-branch-map'     => 'branch-map',
		'aspire-health-card'     => 'health-card',
	);

	$widget = (string) ( $element['widgetType'] ?? '' );

	return isset( $map[ $widget ] ) ? $map[ $widget ] : '';
}

/**
 * Widget settings → template-part args (arrays flattened where the part needs a
 * scalar, e.g. the columns slider).
 *
 * @param array $element Elementor element.
 * @return array<string,mixed>
 */
function aspire_lab_settings_to_args( array $element ): array {
	$settings = isset( $element['settings'] ) && is_array( $element['settings'] ) ? $element['settings'] : array();
	$args     = array();

	foreach ( $settings as $key => $value ) {
		if ( is_array( $value ) && isset( $value['size'] ) ) {
			$args[ $key ] = (int) $value['size'];
			continue;
		}
		if ( is_array( $value ) && isset( $value['url'] ) ) {
			$args[ $key ] = (string) $value['url'];
			continue;
		}
		if ( is_scalar( $value ) || is_array( $value ) ) {
			$args[ $key ] = $value;
		}
	}

	return $args;
}

/**
 * Print an Elementor core heading / text-editor element as theme markup.
 *
 * @param array $element Elementor element.
 */
function aspire_lab_render_core_widget( array $element ): void {
	$settings = isset( $element['settings'] ) && is_array( $element['settings'] ) ? $element['settings'] : array();
	$widget   = (string) ( $element['widgetType'] ?? '' );

	if ( 'heading' === $widget ) {
		$title = isset( $settings['title'] ) ? trim( (string) $settings['title'] ) : '';
		if ( '' === $title ) {
			return;
		}
		$tag = isset( $settings['header_size'] ) ? (string) $settings['header_size'] : 'h2';
		$tag = in_array( $tag, array( 'h1', 'h2', 'h3' ), true ) ? $tag : 'h2';
		?>
		<section class="aspire-section aspire-section--title">
			<div class="aspire-container">
				<p class="aspire-eyebrow"><?php echo esc_html( aspire_lab_site_name() ); ?></p>
				<<?php echo esc_attr( $tag ); ?> class="aspire-page__title"><?php echo esc_html( $title ); ?></<?php echo esc_attr( $tag ); ?>>
			</div>
		</section>
		<?php
		return;
	}

	$html = isset( $settings['editor'] ) ? (string) $settings['editor'] : '';
	if ( '' === trim( $html ) ) {
		return;
	}
	?>
	<section class="aspire-section aspire-section--copy">
		<div class="aspire-container">
			<div class="aspire-prose"><?php echo wp_kses_post( $html ); ?></div>
		</div>
	</section>
	<?php
}

/**
 * Which blueprint key belongs to a given page?
 *
 * Order: the marker the installer wrote, then the slug, then "is this the front
 * page". This means a Home page the owner built themselves is still recognised,
 * so the never-empty guard also covers pages the installer skipped.
 *
 * @param int $page_id Page ID.
 */
function aspire_lab_document_key_for_page( int $page_id ): string {
	if ( $page_id <= 0 ) {
		return '';
	}

	$key = (string) get_post_meta( $page_id, '_aspire_lab_document', true );
	if ( '' !== $key && 'yes' !== $key ) {
		return $key;
	}

	$slug = (string) get_post_field( 'post_name', $page_id );
	$map  = array(
		'home'               => 'home',
		'services'           => 'services',
		'departments'        => 'department',
		'health-packages'    => 'health_packages',
		'health-cards'       => 'health_cards',
		'collection-centres' => 'collection_centres',
		'about-us'           => 'about',
		'about'              => 'about',
		'contact'            => 'contact',
		'contact-us'         => 'contact',
	);

	if ( 'yes' === $key ) {
		// Marker without a key (older installs).
		return isset( $map[ $slug ] ) ? $map[ $slug ] : '';
	}

	if ( isset( $map[ $slug ] ) ) {
		return $map[ $slug ];
	}

	$front = (int) get_option( 'page_on_front' );
	if ( $front > 0 && $front === $page_id ) {
		return 'home';
	}

	return '';
}

/**
 * Does this rendered markup actually show something?
 *
 * Elementor can return a tree of containers with no output at all; that reads as
 * a blank page even though the content string is not literally empty.
 *
 * @param string $html Rendered content.
 */
function aspire_lab_rendered_has_content( string $html ): bool {
	if ( '' === trim( $html ) ) {
		return false;
	}

	if ( false !== strpos( $html, 'aspire-section' ) || false !== strpos( $html, 'woocommerce' ) ) {
		return true;
	}

	$text = trim( (string) preg_replace( '/\s+/', ' ', wp_strip_all_tags( $html ) ) );

	return mb_strlen( $text ) >= 40;
}

/**
 * Never-empty guard.
 *
 * The theme's own documents are rendered by Elementor (full-width template). If
 * the editor stack returns nothing — an unbuilt document, a stale widget, a
 * failed render — the page falls back to the same sections the widgets use. The
 * design is identical because both paths print the same template parts.
 *
 * @param string $content Rendered content.
 * @return string
 */
function aspire_lab_document_content_guard( string $content ): string {
	if ( is_admin() || is_feed() || ! is_singular() ) {
		return $content;
	}

	// Never interfere with the Elementor editor or its live preview: the editor
	// must always show the document exactly as stored.
	if ( isset( $_GET['elementor-preview'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only check.
		return $content;
	}
	if ( class_exists( '\Elementor\Plugin' ) ) {
		$elementor = \Elementor\Plugin::instance();
		if ( isset( $elementor->editor ) && $elementor->editor->is_edit_mode() ) {
			return $content;
		}
		if ( isset( $elementor->preview ) && $elementor->preview->is_preview_mode() ) {
			return $content;
		}
	}

	$page_id = (int) get_the_ID();
	if ( $page_id <= 0 ) {
		return $content;
	}

	$key = aspire_lab_document_key_for_page( $page_id );
	if ( '' === $key ) {
		return $content;
	}

	if ( aspire_lab_rendered_has_content( $content ) ) {
		return $content;
	}

	ob_start();
	aspire_lab_render_document_sections( $key );
	$fallback = trim( (string) ob_get_clean() );

	// No sections for this document: leave the page exactly as it was.
	if ( '' === $fallback ) {
		return $content;
	}

	return $fallback;
}
add_filter( 'the_content', 'aspire_lab_document_content_guard', 99 );
