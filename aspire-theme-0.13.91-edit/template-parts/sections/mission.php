<?php
/** Mission & Vision carousel and values — authored SVG, no raster additions. @package Aspire_Lab */
declare( strict_types=1 );
if ( ! defined( 'ABSPATH' ) ) { exit; }
$slides = array(
	array(
		'eyebrow' => __( 'OUR MISSION', 'aspire-lab' ),
		'title'   => __( 'Care with accuracy and trust', 'aspire-lab' ),
		'mantra'  => __( 'Every sample deserves care. Every result deserves clarity.', 'aspire-lab' ),
		'copy'    => aspire_lab_default_editorial( 'mission_text' ),
		'art'     => 'mission-slide-1.svg',
	),
	array(
		'eyebrow' => __( 'OUR VISION', 'aspire-lab' ),
		'title'   => __( 'Healthier communities, brighter futures', 'aspire-lab' ),
		'mantra'  => __( 'Make access simpler. Make every interaction more human.', 'aspire-lab' ),
		'copy'    => aspire_lab_default_editorial( 'vision_text' ),
		'art'     => 'mission-slide-2.svg',
	),
);
$principles = array(
	array( __( 'Careful by design', 'aspire-lab' ), __( 'Thoughtful preparation, careful handling and a commitment to improving each step.', 'aspire-lab' ), '✳' ),
	array( __( 'Clear at every step', 'aspire-lab' ), __( 'Useful information before a test and understandable guidance about what follows.', 'aspire-lab' ), '↗' ),
	array( __( 'Human in every interaction', 'aspire-lab' ), __( 'Respectful service for patients, families and the professionals who support them.', 'aspire-lab' ), '♡' ),
);
?>
<section class="aspire-section aspire-process-slider aspire-mission-slider" id="aspire-mission-vision">
	<div class="aspire-container aspire-process-slider__intro aspire-mission-slider__intro">
		<p class="aspire-section__eyebrow"><span></span><?php esc_html_e( 'ASPIRE PURPOSE', 'aspire-lab' ); ?></p>
		<h2><?php esc_html_e( 'Mission & Vision', 'aspire-lab' ); ?></h2>
		<p class="aspire-mission-slider__lead"><?php esc_html_e( 'A clear purpose guides how we care for people, support clinicians and keep improving our laboratory services.', 'aspire-lab' ); ?></p>
	</div>
	<div class="aspire-container aspire-process-slider__stage aspire-mission-slider__stage">
		<?php foreach ( $slides as $i => $slide ) : ?>
			<div class="aspire-process-slider__slide aspire-mission-slider__slide<?php echo 0 === $i ? ' is-active' : ''; ?>">
				<div class="aspire-process-slider__copy aspire-mission-slider__copy">
					<p class="aspire-mission-slider__eyebrow"><?php echo esc_html( $slide['eyebrow'] ); ?></p>
					<h3><?php echo esc_html( $slide['title'] ); ?></h3>
					<p class="aspire-mission-slider__mantra"><?php echo esc_html( $slide['mantra'] ); ?></p>
					<p><?php echo esc_html( $slide['copy'] ); ?></p>
				</div>
				<div class="aspire-process-slider__art aspire-mission-slider__art" aria-hidden="true">
					<?php
					$art = ASPIRE_LAB_PATH . '/assets/img/' . $slide['art'];
					if ( is_file( $art ) ) {
						echo file_get_contents( $art ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- bundled, authored SVG.
					}
					?>
				</div>
			</div>
		<?php endforeach; ?>
		<div class="aspire-process-slider__dots aspire-mission-slider__dots" role="tablist" aria-label="<?php esc_attr_e( 'Mission and vision slides', 'aspire-lab' ); ?>">
			<?php foreach ( $slides as $i => $slide ) : ?>
				<button type="button" class="aspire-process-dot aspire-mission-dot<?php echo 0 === $i ? ' is-active' : ''; ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Show %s slide', 'aspire-lab' ), strtolower( $slide['eyebrow'] ) ) ); ?>" aria-selected="<?php echo 0 === $i ? 'true' : 'false'; ?>"></button>
			<?php endforeach; ?>
		</div>
	</div>
	<div class="aspire-container aspire-mission-principles" aria-label="<?php esc_attr_e( 'Our guiding principles', 'aspire-lab' ); ?>">
		<?php foreach ( $principles as $index => $principle ) : ?>
			<article class="aspire-mission-principle">
				<span class="aspire-mission-principle__mark" aria-hidden="true"><?php echo esc_html( $principle[2] ); ?></span>
				<div><p class="aspire-mission-principle__index"><?php echo esc_html( sprintf( __( 'PRINCIPLE %02d', 'aspire-lab' ), $index + 1 ) ); ?></p>
				<h3><?php echo esc_html( $principle[0] ); ?></h3><p><?php echo esc_html( $principle[1] ); ?></p></div>
			</article>
		<?php endforeach; ?>
	</div>
</section>
