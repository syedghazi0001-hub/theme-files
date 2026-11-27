<?php
/**
 * Record section — collection centres, staff, instruments, licences, clients,
 * reviews. Uses the preserved 0.3.0 data layer through the record filters, so a
 * section disappears on its own when the owner has not published that record
 * type yet.
 *
 * @package Aspire_Lab
 *
 * @var array $args { record_type, heading, intro, limit, layout, autoplay }
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$args        = isset( $args ) && is_array( $args ) ? $args : array();
$record_type = isset( $args['record_type'] ) ? (string) $args['record_type'] : 'branches';
$limit       = isset( $args['limit'] ) ? max( 1, min( 96, (int) $args['limit'] ) ) : 6;
$heading     = isset( $args['heading'] ) ? (string) $args['heading'] : '';
$intro       = isset( $args['intro'] ) ? (string) $args['intro'] : '';
$layout      = isset( $args['layout'] ) ? (string) $args['layout'] : 'grid';
// Only Home gets the moving branch shelf. Directory and other pages stay a grid.
if ( 'branches' === $record_type && ! is_front_page() ) { $layout = 'grid'; }
$autoplay    = isset( $args['autoplay'] ) && 'yes' === (string) $args['autoplay'];
$review_video_setting = isset( $args['review_video_url'] ) ? (string) $args['review_video_url'] : '';
$review_video_url = 'reviews' === $record_type ? esc_url_raw( '' !== $review_video_setting ? $review_video_setting : ( is_front_page() ? aspire_lab_option( 'aspire_lab_reviews_video_url', '' ) : '' ) ) : '';
$review_video_title = sanitize_text_field( isset( $args['review_video_title'] ) ? (string) $args['review_video_title'] : (string) aspire_lab_option( 'aspire_lab_reviews_video_title', __( 'A patient story', 'aspire-lab' ) ) );
$review_video_embed = '';
$review_video_file = false;
if ( '' !== $review_video_url ) {
	$video_host = strtolower( (string) wp_parse_url( $review_video_url, PHP_URL_HOST ) );
	$video_path = (string) wp_parse_url( $review_video_url, PHP_URL_PATH );
	if ( preg_match( '/\\.(mp4|webm|ogg)$/i', $video_path ) ) { $review_video_file = true; }
	if ( preg_match( '/(?:youtube\\.com|youtu\\.be)$/', $video_host ) ) {
		$video_id = '';
		if ( preg_match( '~youtu\\.be/([A-Za-z0-9_-]+)|youtube\\.com/(?:watch\\?(?:.*&)?v=|embed/|shorts/)([A-Za-z0-9_-]+)~', $review_video_url, $match ) ) { $video_id = ! empty( $match[1] ) ? $match[1] : ( $match[2] ?? '' ); }
		if ( '' !== $video_id ) { $review_video_embed = 'https://www.youtube-nocookie.com/embed/' . rawurlencode( $video_id ) . '?rel=0'; }
	} elseif ( false !== strpos( $video_host, 'vimeo.com' ) && preg_match( '~vimeo\\.com/(?:video/)?([0-9]+)~', $review_video_url, $match ) ) {
		$review_video_embed = 'https://player.vimeo.com/video/' . rawurlencode( $match[1] );
	}
}
$view_all    = isset( $args['view_all'] ) && is_scalar( $args['view_all'] ) ? aspire_lab_url( (string) $args['view_all'] ) : '';
if ( 'branches' === $record_type && '' === $view_all ) {
	$branch_archive = get_post_type_archive_link( 'aspire_branch' );
	$view_all       = is_string( $branch_archive ) ? $branch_archive : '';
}

$records = (array) apply_filters( 'aspire_lab_records', array(), $record_type, $limit );
$branch_fact_slots = 0;
if ( 'branches' === $record_type ) {
	foreach ( $records as $branch_row ) {
		if ( ! is_array( $branch_row ) ) { continue; }
		$slots = 0;
		foreach ( array( 'city', 'phone', 'timings' ) as $field ) { if ( '' !== trim( (string) ( $branch_row[ $field ] ?? '' ) ) ) { ++$slots; } }
		foreach ( (array) ( $branch_row['custom_fields'] ?? array() ) as $custom_row ) {
			if ( is_array( $custom_row ) && '' !== trim( (string) ( $custom_row['label'] ?? '' ) ) && '' !== trim( (string) ( $custom_row['value'] ?? '' ) ) ) { ++$slots; }
		}
		$branch_fact_slots = max( $branch_fact_slots, $slots );
	}
}

$anchor = isset( $args['anchor'] ) ? sanitize_title( (string) $args['anchor'] ) : '';
if ( 'reviews' === $record_type ) {
	get_template_part( 'template-parts/sections/google-reviews', null, array( 'heading' => $heading, 'intro' => $intro, 'anchor' => $anchor, 'video_url' => $review_video_url, 'video_embed' => $review_video_embed, 'video_title' => $review_video_title, 'video_file' => $review_video_file ) );
	return;
}

if ( empty( $records ) && '' === trim( $heading ) ) {
	return;
}

$templates = array(
	'branches'     => array( 'template-parts/sections/branch-card', 'branch' ),
	'staff'        => array( 'template-parts/sections/staff-card', 'member' ),
	'instruments'  => array( 'template-parts/sections/instrument-card', 'instrument' ),
	'certificates' => array( 'template-parts/sections/license-card', 'license' ),
	'clients'      => array( 'template-parts/sections/client-logo', 'client' ),
	'reviews'      => array( 'template-parts/sections/review-card', 'review' ),
);

$template = $templates[ $record_type ] ?? $templates['branches'];
// A stable id so Home tabs / nav can jump to this block.

/*
 * Empty handling, per type.
 *
 * An empty "Happy clients" or "Our experts" strip used to print a flat grey
 * sentence, which looked like a broken page. Each type now gets its own wording
 * and — where it makes sense — a real next step, so a page that has no records
 * yet still reads like a finished page. The moment a record is published in the
 * dashboard, the strip fills itself and this block disappears.
 */
$empty_copy = array(
	'clients'      => array(
		'message' => __( 'We are preparing this list. Our corporate and family clients will be shown here as the records are published.', 'aspire-lab' ),
		'cta'     => __( 'Ask about corporate testing', 'aspire-lab' ),
	),
	'staff'        => array(
		'message' => __( 'Our consultants and section heads are being added to this list. Every report is still reviewed by a qualified pathologist.', 'aspire-lab' ),
		'cta'     => __( 'Talk to our team', 'aspire-lab' ),
	),
	'reviews'      => array(
		'message' => __( 'Reviews appear here once they are published. Every patient who tests with us can leave one.', 'aspire-lab' ),
		'cta'     => __( 'Share your experience', 'aspire-lab' ),
	),
	'instruments'  => array(
		'message' => __( 'Our analyser list is being updated. Ask us for the current analyser behind any test.', 'aspire-lab' ),
		'cta'     => __( 'Ask about a test', 'aspire-lab' ),
	),
	'certificates' => array(
		'message' => __( 'Certificates and licences are being uploaded. Our collection centre can show them on request.', 'aspire-lab' ),
		'cta'     => __( 'Talk to us', 'aspire-lab' ),
	),
	'branches'     => array(
		'message' => __( 'Collection centre details are being added. Call us and we will guide you to the nearest one.', 'aspire-lab' ),
		'cta'     => __( 'Call the laboratory', 'aspire-lab' ),
	),
);
?>
<section class="aspire-section aspire-records aspire-records--<?php echo esc_attr( $record_type ); ?>"<?php echo '' !== $anchor ? ' id="' . esc_attr( $anchor ) . '"' : ''; ?>>
	<div class="aspire-container">
		<?php if ( '' !== trim( $heading ) || '' !== trim( $intro ) ) : ?>
			<div class="aspire-section__head">
				<?php aspire_lab_section_heading( aspire_lab_section_eyebrow( $record_type ), $heading, $intro ); ?>
				<?php if ( '' !== $view_all ) : ?><a class="aspire-link" href="<?php echo esc_url( $view_all ); ?>"><?php echo 'branches' === $record_type ? esc_html__( 'View all branches', 'aspire-lab' ) : esc_html__( 'View all', 'aspire-lab' ); ?></a><?php endif; ?>
			</div>
		<?php endif; ?>

		<?php if ( 'branches' === $record_type && is_front_page() && ! empty( $records ) ) : ?>
			<form class="aspire-branch-search" action="<?php echo esc_url( $view_all ); ?>" method="get" role="search">
				<label for="aspire-branch-query"><?php esc_html_e( 'Find a branch', 'aspire-lab' ); ?></label>
				<input id="aspire-branch-query" type="search" name="q" placeholder="<?php esc_attr_e( 'Search by branch or city…', 'aspire-lab' ); ?>" autocomplete="off" />
				<button type="submit" aria-label="<?php esc_attr_e( 'Search branches', 'aspire-lab' ); ?>"><?php echo aspire_lab_icon( 'search', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></button>
			</form>
		<?php endif; ?>
		<?php if ( empty( $records ) ) : ?>
			<?php
			$copy = $empty_copy[ $record_type ] ?? array(
				'message' => __( 'Nothing is published here yet.', 'aspire-lab' ),
				'cta'     => '',
			);
			?>
			<div class="aspire-empty aspire-empty--card" role="status">
				<p class="aspire-empty__text"><?php echo esc_html( $copy['message'] ); ?></p>
				<?php if ( '' !== $copy['cta'] ) : ?>
					<a class="aspire-link" href="<?php echo esc_url( '' !== aspire_lab_page_url( 'contact' ) ? aspire_lab_page_url( 'contact' ) : home_url( '/' ) ); ?>"><?php echo esc_html( $copy['cta'] ); ?></a>
				<?php endif; ?>
			</div>
		<?php elseif ( 'row' === $layout ) : ?>
			<div class="aspire-posts" data-aspire-row>
				<button class="aspire-posts__nav aspire-posts__nav--prev" type="button" data-aspire-row-prev aria-label="<?php esc_attr_e( 'Scroll back', 'aspire-lab' ); ?>">
					<?php echo aspire_lab_icon( 'chevron', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
				</button>
				<ul class="aspire-posts__row aspire-posts__row--records aspire-grid--<?php echo esc_attr( $record_type ); ?>" data-aspire-row-track>
					<?php foreach ( $records as $record ) : ?>
						<?php
						if ( is_array( $record ) ) {
							get_template_part( $template[0], null, array( $template[1] => $record, 'branch_fact_slots' => $branch_fact_slots ) );
						}
						?>
					<?php endforeach; ?>
				</ul>
				<button class="aspire-posts__nav aspire-posts__nav--next" type="button" data-aspire-row-next aria-label="<?php esc_attr_e( 'Scroll forward', 'aspire-lab' ); ?>">
					<?php echo aspire_lab_icon( 'chevron', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
				</button>
			</div>
		<?php elseif ( 'carousel' === $layout ) : ?>
			<?php if ( 'reviews' === $record_type && '' !== $review_video_url ) : ?><div class="aspire-review-media"><div class="aspire-review-media__quotes"><?php endif; ?>
			<?php aspire_lab_carousel_open( '' !== trim( $heading ) ? $heading : __( 'Records', 'aspire-lab' ), $autoplay ); ?>
			<ul class="aspire-carousel__track aspire-grid--<?php echo esc_attr( $record_type ); ?>" data-aspire-track>
				<?php foreach ( $records as $record ) : ?>
					<?php
					if ( is_array( $record ) ) {
						get_template_part( $template[0], null, array( $template[1] => $record, 'branch_fact_slots' => $branch_fact_slots ) );
					}
					?>
				<?php endforeach; ?>
			</ul>
			<?php aspire_lab_carousel_close(); ?>
			<?php if ( 'reviews' === $record_type && '' !== $review_video_url ) : ?></div>
				<aside class="aspire-review-media__video"><p class="aspire-review-media__eyebrow"><?php esc_html_e( 'WATCH A PATIENT STORY', 'aspire-lab' ); ?></p>
					<?php if ( '' !== $review_video_embed ) : ?>
						<div class="aspire-review-media__frame"><iframe src="<?php echo esc_url( $review_video_embed ); ?>" title="<?php echo esc_attr( $review_video_title ); ?>" loading="lazy" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen referrerpolicy="strict-origin-when-cross-origin"></iframe></div>
					<?php elseif ( $review_video_file ) : ?>
						<div class="aspire-review-media__frame"><video controls preload="metadata" playsinline><source src="<?php echo esc_url( $review_video_url ); ?>"></video></div>
					<?php else : $video_host_label = (string) wp_parse_url( $review_video_url, PHP_URL_HOST ); ?>
						<a class="aspire-review-media__external" href="<?php echo esc_url( $review_video_url ); ?>" target="_blank" rel="noopener noreferrer"><span class="aspire-review-media__play" aria-hidden="true">▶</span><strong><?php echo esc_html( $review_video_title ); ?></strong><span><?php echo esc_html( sprintf( __( 'Watch on %s', 'aspire-lab' ), $video_host_label ) ); ?> ↗</span></a>
					<?php endif; ?>
					<p class="aspire-review-media__caption"><?php echo esc_html( $review_video_title ); ?></p>
				</aside></div><?php endif; ?>
		<?php else : ?>
			<ul class="aspire-grid aspire-grid--<?php echo esc_attr( $record_type ); ?>">
				<?php foreach ( $records as $record ) : ?>
					<?php
					if ( is_array( $record ) ) {
						get_template_part( $template[0], null, array( $template[1] => $record, 'branch_fact_slots' => $branch_fact_slots ) );
					}
					?>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>
	<?php if ( 'reviews' === $record_type ) : ?>
		<div class="aspire-records__cta">
			<p class="aspire-records__cta-copy">
				<?php esc_html_e( 'Tested with us? Two lines from you help the next patient choose with confidence.', 'aspire-lab' ); ?>
			</p>
			<a class="aspire-btn aspire-btn--primary aspire-btn--sm" href="<?php echo esc_url( '' !== aspire_lab_page_url( 'contact' ) ? aspire_lab_page_url( 'contact' ) : home_url( '/' ) ); ?>">
				<?php esc_html_e( 'Share your experience', 'aspire-lab' ); ?>
			</a>
		</div>
	<?php endif; ?>
</section>
