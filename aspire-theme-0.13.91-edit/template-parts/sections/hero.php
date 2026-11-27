<?php
/**
 * Hero — full-bleed photo slideshow with the stacked action rail.
 *
 * Structure follows the IDC reference the brief points at:
 *
 *   left   — eyebrow, headline, support line, search, primary CTAs
 *   right  — a stack of full-width pill buttons (one per real destination),
 *            each of which links somewhere that exists.
 *
 * The background is a slideshow of two or three photographs with a slow Ken
 * Burns motion (zoom in, then out). Everything is replaceable from Elementor:
 *
 *   - `slides`     a gallery control (the normal case)
 *   - `background` a single image or a video URL, kept for compatibility
 *   - `action_*`   the right-hand buttons
 *
 * With no configuration at all the theme's own lab photographs are used, so the
 * section is never empty and never a placeholder.
 *
 * @package Aspire_Lab
 *
 * @var array $args {
 *     heading, support, eyebrow, slides, background, video,
 *     cta_one_label, cta_one_url, cta_two_label, cta_two_url,
 *     actions (array of label/url + icon + tone)
 * }
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$args = isset( $args ) && is_array( $args ) ? $args : array();

$heading = isset( $args['heading'] ) && is_scalar( $args['heading'] ) ? trim( (string) $args['heading'] ) : '';
$support = isset( $args['support'] ) && is_scalar( $args['support'] ) ? trim( (string) $args['support'] ) : '';
$eyebrow = isset( $args['eyebrow'] ) && is_scalar( $args['eyebrow'] ) ? trim( (string) $args['eyebrow'] ) : '';

if ( '' === $heading ) {
	$heading = aspire_lab_option( 'aspire_lab_hero_heading', '' );
}
if ( '' === $heading ) {
	$heading = __( 'Reliable Results. Clearer Next Steps.', 'aspire-lab' );
}
if ( '' === $support ) {
	$support = aspire_lab_option( 'aspire_lab_hero_support', '' );
}
if ( '' === $support ) {
	$support = __( 'Explore Aspire Lahore Lab services, check the details for each test, and choose home sample collection only where it is available.', 'aspire-lab' );
}
if ( '' === $eyebrow ) {
	$eyebrow = __( 'Welcome to Aspire Lahore Lab', 'aspire-lab' );
}

/*
 * Slideshow images.
 *
 * `slides` wins, then a single `background`, then the shipped photographs. The
 * shipped files exist in every install, so the hero can never render blank.
 */
$slides = array();

if ( ! empty( $args['slides'] ) && is_array( $args['slides'] ) ) {
	foreach ( $args['slides'] as $slide ) {
		$media = aspire_lab_media( $slide );
		if ( '' !== (string) $media['url'] ) {
			$slides[] = (string) $media['url'];
		}
	}
}

$single = aspire_lab_media( $args['background'] ?? array() );
if ( empty( $slides ) && '' !== (string) $single['url'] ) {
	$slides[] = (string) $single['url'];
}

if ( empty( $slides ) ) {
	foreach ( array( 'hero-1.jpg' ) as $file ) {
		$path = ASPIRE_LAB_PATH . '/assets/img/' . $file;
		if ( file_exists( $path ) ) {
			$slides[] = ASPIRE_LAB_URL . '/assets/img/' . $file;
		}
	}
}

$slides = array_slice( array_values( array_unique( $slides ) ), 0, 4 );
$slide_editor = isset( $args['slide_editor'] ) && is_array( $args['slide_editor'] ) ? array_values( $args['slide_editor'] ) : array();
$copy_slides = array();
foreach ( $slides as $copy_index => &$slide_url ) {
	$slide_row = isset( $slide_editor[ $copy_index ] ) && is_array( $slide_editor[ $copy_index ] ) ? $slide_editor[ $copy_index ] : array();
	$slide_media = aspire_lab_media( $slide_row['image'] ?? array() );
	if ( '' !== (string) ( $slide_media['url'] ?? '' ) ) { $slide_url = (string) $slide_media['url']; }
	$copy_slides[] = array(
		'heading' => '' !== trim( (string) ( $slide_row['heading'] ?? '' ) ) ? trim( (string) $slide_row['heading'] ) : $heading,
		'support' => '' !== trim( (string) ( $slide_row['support'] ?? '' ) ) ? trim( (string) $slide_row['support'] ) : $support,
	);
}
unset( $slide_url );
if ( empty( $copy_slides ) ) { $copy_slides[] = array( 'heading' => $heading, 'support' => $support ); }
$video  = aspire_lab_url( $args['video'] ?? '' );

$one_label = isset( $args['cta_one_label'] ) && is_scalar( $args['cta_one_label'] ) ? trim( (string) $args['cta_one_label'] ) : '';
$one_url   = aspire_lab_url( $args['cta_one_url'] ?? '' );

// The hero has no search box any more: the search belongs to the header and to
// the catalogue screens. This keeps the photo clean and the buttons unmistakable.
$show_search = false;

/*
 * The right-hand stack. Every entry is a real destination: the WhatsApp line,
 * the reports portal, the home-collection guide and the two catalogue screens.
 * A blank URL drops the button rather than printing a dead link.
 */
$actions = array();

if ( ! empty( $args['actions'] ) && is_array( $args['actions'] ) ) {
	foreach ( $args['actions'] as $action ) {
		if ( ! is_array( $action ) ) {
			continue;
		}
		$label = isset( $action['label'] ) && is_scalar( $action['label'] ) ? trim( (string) $action['label'] ) : '';
		$url   = aspire_lab_url( $action['url'] ?? '' );
		if ( '' !== $label && '' !== $url ) {
			$actions[] = array( 'label' => $label, 'url' => $url, 'icon' => (string) ( $action['icon'] ?? 'check' ) );
		}
	}
}

if ( empty( $actions ) && 'yes' !== (string) ( $args['actions_controlled'] ?? '' ) ) {
	$reports  = aspire_lab_option( 'aspire_lab_reports_url', aspire_lab_default_reports_url() );
	$download = aspire_lab_option( 'aspire_lab_downloads_url', '' );
	$booking  = '' !== $one_url ? $one_url : aspire_lab_page_url( 'contact-us' );
	if ( '' === $booking ) {
		$booking = aspire_lab_page_url( 'contact' );
	}
	$cards  = aspire_lab_page_url( 'health-cards' );
	$pack   = aspire_lab_page_url( 'health-packages' );

	// The rail, top to bottom: reports first, then the appointment, then the two
	// product families, then downloads — the order the brief asked for.
	$candidates = array(
		array(
			'label' => __( 'Online Reports', 'aspire-lab' ),
			'url'   => $reports,
			'icon'  => 'report',
			'tone'  => 'primary',
		),
		array(
			'label' => __( 'Book Appointment', 'aspire-lab' ),
			'url'   => $booking,
			'icon'  => 'calendar',
			'tone'  => 'plain',
		),
		array(
			'label' => __( 'Home sample collection', 'aspire-lab' ),
			'url'   => $booking,
			'icon'  => 'sample',
			'tone'  => 'plain',
		),
		array(
			'label' => __( 'Health Cards', 'aspire-lab' ),
			'url'   => $cards,
			'icon'  => 'card',
			'tone'  => 'plain',
		),
		array(
			'label' => __( 'Health Packages', 'aspire-lab' ),
			'url'   => $pack,
			'icon'  => 'shield',
			'tone'  => 'plain',
		),
		array(
			'label' => __( 'Download Reports', 'aspire-lab' ),
			'url'   => $download,
			'icon'  => 'download',
			'tone'  => 'plain',
		),
	);

	foreach ( $candidates as $candidate ) {
		if ( '' !== (string) $candidate['url'] ) {
			$actions[] = $candidate;
		}
	}
}

$social = aspire_lab_social_links();

$departments = array_slice( Aspire_Lab_Data_Catalog::lab_departments(), 0, 4 );
?>
<section class="aspire-hero aspire-hero--show<?php echo '' === $video ? ' aspire-hero--slides' : ' aspire-hero--video'; ?>" data-aspire-hero>
	<div class="aspire-hero__stage" aria-hidden="true">
		<?php if ( '' !== $video ) : ?>
			<video class="aspire-hero__video" autoplay muted loop playsinline preload="metadata"
				<?php if ( ! empty( $slides[0] ) ) : ?>poster="<?php echo esc_url( (string) $slides[0] ); ?>"<?php endif; ?>>
				<source src="<?php echo esc_url( $video ); ?>" type="video/mp4" />
			</video>
		<?php else : ?>
			<?php foreach ( $slides as $index => $slide ) : ?>
				<span
					class="aspire-hero__slide<?php echo 0 === $index ? ' is-active' : ''; ?>"
					data-aspire-slide
					style="background-image:url('<?php echo esc_url( $slide ); ?>')"
				></span>
			<?php endforeach; ?>
		<?php endif; ?>
		<span class="aspire-hero__scrim"></span>
	</div>

	<div class="aspire-container aspire-hero__inner">
		<div class="aspire-hero__content">
			<p class="aspire-hero__eyebrow">
				<span aria-hidden="true">&#10003;</span>
				<?php foreach ( $copy_slides as $copy_index => $copy_slide ) : ?><span data-aspire-hero-copy="<?php echo esc_attr( (string) $copy_index ); ?>"<?php echo 0 === $copy_index ? '' : ' hidden'; ?>><?php echo esc_html( $eyebrow ); ?></span><?php endforeach; ?>
			</p>

			<h1 class="aspire-hero__title" data-aspire-copy-set>
				<?php foreach ( $copy_slides as $copy_index => $copy_slide ) : ?><span data-aspire-hero-copy="<?php echo esc_attr( (string) $copy_index ); ?>"<?php echo 0 === $copy_index ? '' : ' hidden'; ?>><?php echo wp_kses( aspire_lab_hero_title_html( (string) $copy_slide['heading'] ), array( 'em' => array() ) ); ?></span><?php endforeach; ?>
			</h1>
			<p class="aspire-hero__support"><?php foreach ( $copy_slides as $copy_index => $copy_slide ) : ?><span data-aspire-hero-copy="<?php echo esc_attr( (string) $copy_index ); ?>"<?php echo 0 === $copy_index ? '' : ' hidden'; ?>><?php echo esc_html( (string) $copy_slide['support'] ); ?></span><?php endforeach; ?></p>
			<?php $contact_url = aspire_lab_url( $args['contact_url'] ?? '' ); if ( '' === $contact_url ) { $contact_url = aspire_lab_page_url( 'contact-us' ); if ( '' === $contact_url ) { $contact_url = aspire_lab_page_url( 'contact' ); } } $contact_label = isset( $args['contact_label'] ) && is_scalar( $args['contact_label'] ) && '' !== trim( (string) $args['contact_label'] ) ? (string) $args['contact_label'] : __( 'Contact us', 'aspire-lab' ); ?>
			<?php if ( '' !== $contact_url ) : ?>
				<a class="aspire-hero__contact" href="<?php echo esc_url( $contact_url ); ?>">
					<span><?php echo esc_html( $contact_label ); ?></span>
					<span aria-hidden="true">&#8594;</span>
				</a>
			<?php endif; ?>



			<?php $aspire_has_social = array_filter( array_map( 'strval', (array) $social ) ); ?>
			<?php if ( ! empty( $aspire_has_social ) ) : ?>
				<ul class="aspire-hero__social">
					<?php foreach ( $aspire_has_social as $aspire_network => $aspire_link ) : ?>
						<li>
							<a href="<?php echo esc_url( (string) $aspire_link ); ?>" target="_blank" rel="noopener"
								aria-label="<?php echo esc_attr( ucfirst( (string) $aspire_network ) ); ?>">
								<?php echo aspire_lab_svg( (string) $aspire_network, 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>

		<?php if ( ! empty( $actions ) ) : ?>
			<?php
			/*
			 * The action rail: small, minimal, icon-first pills.
			 *
			 * The owner's note: "chhote-chhote buttons, jiske upar ek chhota sa icon
			 * ho" — short labels with a small icon above them, in a single compact
			 * grid, not five full-width bars. On a phone the grid becomes two
			 * columns and never taller than the heading.
			 */
			?>
			<nav class="aspire-hero__rail<?php echo 0 === count( $actions ) % 2 ? ' aspire-hero__rail--even' : ''; ?>" aria-label="<?php esc_attr_e( 'Quick actions', 'aspire-lab' ); ?>">
				<?php foreach ( $actions as $action ) : ?>
					<a class="aspire-hero__cta aspire-hero__cta--<?php echo esc_attr( (string) ( $action['tone'] ?? 'plain' ) ); ?>"
						href="<?php echo esc_url( (string) $action['url'] ); ?>"
						<?php echo 0 === strpos( (string) $action['url'], 'http' ) && 0 !== strpos( (string) $action['url'], home_url() ) ? 'target="_blank" rel="noopener"' : ''; ?>>
						<span class="aspire-hero__cta-icon"><?php echo aspire_lab_svg( (string) $action['icon'], 17 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></span>
						<span class="aspire-hero__cta-label"><?php echo esc_html( (string) $action['label'] ); ?></span>
					</a>
				<?php endforeach; ?>
			</nav>
		<?php endif; ?>
	</div>

	<?php if ( count( $slides ) > 1 && '' === $video ) : ?>
		<div class="aspire-hero__dots" role="tablist" aria-label="<?php esc_attr_e( 'Hero images', 'aspire-lab' ); ?>">
			<?php foreach ( $slides as $index => $slide ) : ?>
				<button type="button"
					class="<?php echo 0 === $index ? 'is-active' : ''; ?>"
					role="tab"
					data-aspire-hero-dot="<?php echo esc_attr( (string) $index ); ?>"
					aria-label="<?php echo esc_attr( sprintf( /* translators: %d: slide number. */ __( 'Show image %d', 'aspire-lab' ), $index + 1 ) ); ?>"
					<?php echo 0 === $index ? 'aria-selected="true"' : 'aria-selected="false"'; ?>></button>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
</section>

<?php
/*
 * The old floating catalogue strip is gone.
 *
 * The owner asked for it twice: it repeated every product as a thin chip row
 * ("patle-patle se cards") right under the hero, which duplicated the shelves and
 * pushed the real sections down. The hero now ends at the hero, and the Home page
 * opens with the Lab tests shelf instead — full cards, scrolling sideways.
 */
