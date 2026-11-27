<?php
/**
 * Page template.
 *
 * Three states, in this order:
 *  1. Elementor is rendering the document → `the_content()` prints it, the editor
 *     owns everything.
 *  2. The page is one of the theme's documents but Elementor did not render it →
 *     its blueprint sections are printed with the same template parts the widgets
 *     use. This is why no page can open "empty" any more.
 *  3. An ordinary page → normal content.
 *
 * @package Aspire_Lab
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

// A compact moving lab-assurance ribbon is used on inner pages only; keep Home unchanged.
if ( ! is_front_page() ) {
	get_template_part( 'template-parts/sections/ticker', null, array( 'tone' => 'light', 'speed' => 28, 'items' => "Care begins with listening\nClear guidance at every step\nThoughtful support for patients and families\nHere to help you find the right next step" ) );
}

while ( have_posts() ) :
	the_post();

	$aspire_id      = (int) get_the_ID();
	$aspire_doc     = (string) get_post_meta( $aspire_id, '_aspire_lab_document', true );
	$aspire_content = (string) get_post_field( 'post_content', $aspire_id );

	ob_start();
	the_content();
	$aspire_rendered = trim( (string) ob_get_clean() );
	// CEO Message uses the supplied reference as a page-specific fail-safe. If an
	// older saved Elementor document is still present, render the reference now;
	// once the native HTML widget is saved, its .al-master-ceo marker takes over.
	$aspire_is_ceo_page = is_page( 'ceo-message' ) || 'ceo_message' === $aspire_doc;
	if ( $aspire_is_ceo_page && false === strpos( $aspire_rendered, 'al-master-ceo' ) ) {
		$aspire_ceo_html = (string) file_get_contents( ASPIRE_LAB_PATH . '/assets/ceo-message-reference.html' );
		$aspire_ceo_profile = get_option( 'aspire_core_ceo', array() );
		$aspire_ceo_profile = is_array( $aspire_ceo_profile ) ? $aspire_ceo_profile : array();
		$aspire_ceo_image_id = absint( $aspire_ceo_profile['image_id'] ?? 0 );
		$aspire_ceo_image_url = $aspire_ceo_image_id ? (string) wp_get_attachment_image_url( $aspire_ceo_image_id, 'full' ) : '';
		$aspire_rendered = str_replace( 'YOUR_CEO_IMAGE_URL_HERE', esc_url( $aspire_ceo_image_url ), $aspire_ceo_html );
	}
	// Refresh the Mission page from the maintained theme copy so every install gets the richer slides.
	if ( is_page( 'our-mission-vision' ) ) {
		ob_start();
		get_template_part( 'template-parts/sections/mission' );
		$aspire_rendered = trim( (string) ob_get_clean() );
	}
	// Add a fallback map only when the rendered Home content does not already contain the network-map section.
	if ( is_front_page() && '' !== $aspire_rendered && false === strpos( $aspire_rendered, 'data-aspire-network-map' ) && false === strpos( $aspire_rendered, 'data-aspire-branch-map' ) ) {
		ob_start();
		get_template_part( 'template-parts/sections/branch-map', null, array( 'heading' => __( 'Care across Pakistan', 'aspire-lab' ) ) );
		$aspire_rendered .= (string) ob_get_clean();
	}
	?>
	<article id="post-<?php echo esc_attr( (string) $aspire_id ); ?>" <?php post_class( 'aspire-page' ); ?>>
		<?php
		// Do not print WordPress's plain blue/default page title. Theme/Elementor
		// documents own their designed headings; ordinary pages keep their content.
		?>
		<div class="aspire-page__content">
			<?php
			// Some installs have an old/custom Elementor Why page whose saved data
			// does not include the shared carousel. Ensure it appears just below the
			// page's H1 without discarding the owner's existing content.
			$aspire_why_fallback = '';
			if ( is_page( array( 'why-choose-us', 'about-us' ) ) && false === strpos( $aspire_rendered, 'aspire-why-slider' ) && false === strpos( $aspire_rendered, 'aspire-why-feature' ) && false === strpos( $aspire_rendered, 'aspire-feature' ) ) {
				ob_start();
				get_template_part( 'template-parts/sections/bento' );
				$aspire_why_fallback = (string) ob_get_clean();
			}
			if ( '' !== $aspire_why_fallback ) {
				$aspire_inserted = false;
				$aspire_rendered = (string) preg_replace_callback( '/(<h1\b[^>]*>.*?<\/h1>)/is', static function ( $match ) use ( &$aspire_inserted, $aspire_why_fallback ) { if ( $aspire_inserted ) { return $match[0]; } $aspire_inserted = true; return $match[0] . $aspire_why_fallback; }, $aspire_rendered, 1 );
				if ( ! $aspire_inserted ) { $aspire_rendered = $aspire_why_fallback . $aspire_rendered; }
			}
			// Replace a legacy static Mission & Vision panel with the new animated
			// two-slide card. On its dedicated page, insert it under the H1 if absent.
			$aspire_has_mission_text = false !== stripos( wp_strip_all_tags( $aspire_rendered ), 'Mission & Vision' );
			$aspire_mission_fallback = '';
			if ( $aspire_has_mission_text && false === strpos( $aspire_rendered, 'aspire-mission-slider' ) ) {
				ob_start();
				get_template_part( 'template-parts/sections/mission' );
				$aspire_mission_fallback = (string) ob_get_clean();
			}
			if ( '' !== $aspire_mission_fallback && $aspire_has_mission_text ) {
				$aspire_replaced_mission = false;
				$aspire_rendered = (string) preg_replace_callback( '/<article\b[^>]*>.*?<\/article>/is', static function ( $match ) use ( &$aspire_replaced_mission, $aspire_mission_fallback ) { if ( $aspire_replaced_mission || false === stripos( wp_strip_all_tags( $match[0] ), 'Mission & Vision' ) ) { return $match[0]; } $aspire_replaced_mission = true; return $aspire_mission_fallback; }, $aspire_rendered );
				if ( ! $aspire_replaced_mission && is_page( 'our-mission-vision' ) ) { $aspire_rendered = $aspire_mission_fallback . $aspire_rendered; }
			} elseif ( '' !== $aspire_mission_fallback ) {
				$aspire_inserted = false;
				$aspire_rendered = (string) preg_replace_callback( '/(<h1\b[^>]*>.*?<\/h1>)/is', static function ( $match ) use ( &$aspire_inserted, $aspire_mission_fallback ) { if ( $aspire_inserted ) { return $match[0]; } $aspire_inserted = true; return $match[0] . $aspire_mission_fallback; }, $aspire_rendered, 1 );
				if ( ! $aspire_inserted ) { $aspire_rendered = $aspire_mission_fallback . $aspire_rendered; }
			}
			if ( '' === $aspire_rendered && is_front_page() ) {
				// Elementor can contain an empty/legacy Home document after upgrades.
				// Keep the full homepage visible while the installer repairs its widget tree.
				aspire_lab_render_document_sections( 'home' );
			} elseif ( '' !== $aspire_rendered ) {
				echo $aspire_rendered; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- the_content() output.
			} elseif ( is_page( array( 'services', 'health-cards', 'health-packages' ) ) ) {
				$aspire_composer_key = is_page( 'services' ) ? 'services' : ( is_page( 'health-cards' ) ? 'health_cards' : 'health_packages' );
				aspire_lab_render_document_sections( $aspire_composer_key );
			} elseif ( '' !== $aspire_doc ) {
				aspire_lab_render_document_sections( $aspire_doc );
			} elseif ( '' !== trim( $aspire_content ) ) {
				echo '<div class="aspire-container aspire-prose">';
				echo wp_kses_post( wpautop( $aspire_content ) );
				echo '</div>';
			} else {
				echo '<div class="aspire-container">';
				aspire_lab_empty_state( __( 'This page has no content yet. Edit it in Elementor or add text here.', 'aspire-lab' ) );
				echo '</div>';
			}
			?>
		</div>
	</article>
	<?php
endwhile;

get_footer();
