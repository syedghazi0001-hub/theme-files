<?php
/** Live Google Places review carousel; no Aspire Core review records are changed. @package Aspire_Lab */
declare( strict_types=1 );
if ( ! defined( 'ABSPATH' ) ) { exit; }
$args = isset( $args ) && is_array( $args ) ? $args : array();
$heading = isset( $args['heading'] ) ? (string) $args['heading'] : __( 'Patient reviews', 'aspire-lab' );
$intro = ''; // Keep this section concise: title and actual reviews only.
$anchor = isset( $args['anchor'] ) ? sanitize_title( (string) $args['anchor'] ) : '';
$place_id = trim( (string) get_option( 'aspire_google_places_place_id', ASPIRE_GOOGLE_REVIEWS_PLACE_ID_DEFAULT ) );
if ( '' === $place_id ) { $place_id = ASPIRE_GOOGLE_REVIEWS_PLACE_ID_DEFAULT; }
$api_key = trim( (string) get_option( 'aspire_google_places_api_key', '' ) );
$google_url = ASPIRE_GOOGLE_REVIEWS_URL_DEFAULT;
$video_url = esc_url_raw( (string) ( $args['video_url'] ?? '' ) );
$video_embed = esc_url_raw( (string) ( $args['video_embed'] ?? '' ) );
$video_title = sanitize_text_field( (string) ( $args['video_title'] ?? __( 'A patient story', 'aspire-lab' ) ) );
$video_file = ! empty( $args['video_file'] );
$video_host = (string) wp_parse_url( $video_url, PHP_URL_HOST );
$script_path = ASPIRE_LAB_PATH . '/assets/js/google-reviews.js';
$script_url = ASPIRE_LAB_URL . '/assets/js/google-reviews.js';
wp_enqueue_script( 'aspire-google-reviews', $script_url, array(), (string) filemtime( $script_path ), true );
?>
<section class="aspire-section aspire-records aspire-records--reviews aspire-google-reviews"<?php echo '' !== $anchor ? ' id="' . esc_attr( $anchor ) . '"' : ''; ?> data-aspire-google-reviews data-place-id="<?php echo esc_attr( $place_id ); ?>" data-api-key="<?php echo esc_attr( $api_key ); ?>" data-google-url="<?php echo esc_url( $google_url ); ?>" aria-label="<?php esc_attr_e( 'Google patient reviews', 'aspire-lab' ); ?>">
	<div class="aspire-container">
		<?php if ( '' !== trim( $heading ) || '' !== trim( $intro ) ) : ?><div class="aspire-section__head"><?php aspire_lab_section_heading( '', $heading, $intro ); ?></div><?php endif; ?>
		<?php if ( '' !== $video_url ) : ?><div class="aspire-review-media"><div class="aspire-review-media__quotes"><?php endif; ?>
		<div class="aspire-google-reviews__panel">
			<div class="aspire-google-reviews__summary">
				<p class="aspire-google-reviews__eyebrow"><?php esc_html_e( 'GOOGLE BUSINESS PROFILE', 'aspire-lab' ); ?></p>
				<div class="aspire-google-reviews__rating"><strong data-google-rating>—</strong><span data-google-stars aria-label="Google rating"></span></div>
				<p class="aspire-google-reviews__count" data-google-count><?php esc_html_e( 'Loading latest reviews…', 'aspire-lab' ); ?></p>
				<img class="aspire-google-reviews__logo" src="https://www.gstatic.com/images/branding/googlelogo/1x/googlelogo_color_74x24dp.png" alt="Google" width="74" height="24" loading="lazy" decoding="async" />
				<a class="aspire-google-reviews__all" data-google-all href="<?php echo esc_url( $google_url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Read all reviews on Google', 'aspire-lab' ); ?> <span aria-hidden="true">↗</span></a>
			</div>
			<div class="aspire-google-reviews__rail" data-google-rail aria-live="polite">
				<p class="aspire-google-reviews__status" data-google-status><?php echo $api_key ? esc_html__( 'Connecting to Google…', 'aspire-lab' ) : esc_html__( 'Google review connection needs an API key.', 'aspire-lab' ); ?></p>
				<div class="aspire-google-reviews__cards" data-google-cards></div>
				<div class="aspire-google-reviews__controls" data-google-controls hidden><button type="button" data-google-prev aria-label="<?php esc_attr_e( 'Previous review', 'aspire-lab' ); ?>">←</button><span data-google-slide></span><button type="button" data-google-next aria-label="<?php esc_attr_e( 'Next review', 'aspire-lab' ); ?>">→</button></div>
			</div>
		</div>
		<p class="aspire-google-reviews__disclosure"><?php esc_html_e( 'Reviews are user-submitted on Google. Google may remove content that violates its policies.', 'aspire-lab' ); ?></p>
		<?php if ( '' !== $video_url ) : ?></div><aside class="aspire-review-media__video"><p class="aspire-review-media__eyebrow"><?php esc_html_e( 'WATCH A PATIENT STORY', 'aspire-lab' ); ?></p>
			<?php if ( '' !== $video_embed ) : ?><div class="aspire-review-media__frame"><iframe src="<?php echo esc_url( $video_embed ); ?>" title="<?php echo esc_attr( $video_title ); ?>" loading="lazy" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen referrerpolicy="strict-origin-when-cross-origin"></iframe></div>
			<?php elseif ( $video_file ) : ?><div class="aspire-review-media__frame"><video controls preload="metadata" playsinline><source src="<?php echo esc_url( $video_url ); ?>"></video></div>
			<?php else : ?><a class="aspire-review-media__external" href="<?php echo esc_url( $video_url ); ?>" target="_blank" rel="noopener noreferrer"><span class="aspire-review-media__play" aria-hidden="true">▶</span><strong><?php echo esc_html( $video_title ); ?></strong><span><?php echo esc_html( sprintf( __( 'Watch on %s', 'aspire-lab' ), $video_host ) ); ?> ↗</span></a><?php endif; ?>
			<p class="aspire-review-media__caption"><?php echo esc_html( $video_title ); ?></p></aside></div><?php endif; ?>
	</div>
</section>
