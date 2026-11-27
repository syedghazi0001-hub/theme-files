<?php
/**
 * Editorial panels — the About family (CEO, mission/vision, quality, careers,
 * technology, experts, accreditations).
 *
 * Content is read from the Aspire Core records wherever the record type exists
 * (staff, instruments, licences) and from the shipped editorial copy otherwise.
 * Every string is replaceable in Elementor through the Aspire Editorial Panels
 * widget; this part is the Elementor-free rendering of the same idea.
 *
 * @package Aspire_Lab
 *
 * @var array $args { panel, heading, intro }
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$args  = isset( $args ) && is_array( $args ) ? $args : array();
$panel = isset( $args['panel'] ) ? (string) $args['panel'] : 'all';

$sections = array(
	'ceo'     => array(
		'title' => __( "CEO's message", 'aspire-lab' ),
		'body'  => aspire_lab_default_editorial( 'ceo_message' ),
	),
	'mission' => array(
		'title' => __( 'Mission & Vision', 'aspire-lab' ),
		'body'  => aspire_lab_default_editorial( 'mission_text' ) . "\n\n" . aspire_lab_default_editorial( 'vision_text' ),
	),
	'quality' => array(
		'title' => __( 'Quality Policy', 'aspire-lab' ),
		'body'  => aspire_lab_default_editorial( 'quality_text' ),
	),
	'careers' => array(
		'title' => __( 'Careers', 'aspire-lab' ),
		'body'  => aspire_lab_default_editorial( 'careers_text' ),
	),
);

$records = array(
	'experts'  => array( 'staff', __( 'Our experts', 'aspire-lab' ) ),
	'tech'     => array( 'instruments', __( 'Our technology', 'aspire-lab' ) ),
	'accres'   => array( 'certificates', __( 'Accreditations', 'aspire-lab' ) ),
	'clients'  => array( 'clients', __( 'Happy clients', 'aspire-lab' ) ),
);

$keys = 'all' === $panel ? array_merge( array_keys( $sections ), array_keys( $records ) ) : array( $panel );

if ( empty( $keys ) ) {
	return;
}
?>
<section class="aspire-section aspire-panels-section">
	<div class="aspire-container">
		<div class="aspire-panels">
			<?php foreach ( $keys as $key ) : ?>
				<?php if ( isset( $sections[ $key ] ) ) : ?>
					<article class="aspire-panel">
						<h2 class="aspire-panel__title"><?php echo esc_html( (string) $sections[ $key ]['title'] ); ?></h2>
						<div class="aspire-panel__body">
							<?php foreach ( preg_split( '/\R{2,}/', (string) $sections[ $key ]['body'] ) as $paragraph ) : ?>
								<?php if ( '' !== trim( (string) $paragraph ) ) : ?>
									<p><?php echo esc_html( trim( (string) $paragraph ) ); ?></p>
								<?php endif; ?>
							<?php endforeach; ?>
						</div>
					</article>
				<?php endif; ?>

				<?php if ( isset( $records[ $key ] ) ) : ?>
					<?php
					$rows = (array) apply_filters( 'aspire_lab_records', array(), (string) $records[ $key ][0], 8 );
					if ( empty( $rows ) ) {
						continue;
					}
					?>
					<article class="aspire-panel aspire-panel--records">
						<h2 class="aspire-panel__title"><?php echo esc_html( (string) $records[ $key ][1] ); ?></h2>
						<ul class="aspire-panel__records">
							<?php foreach ( $rows as $row ) : ?>
								<?php if ( ! is_array( $row ) ) { continue; } ?>
								<li>
									<strong><?php echo esc_html( (string) ( $row['title'] ?? $row['name'] ?? '' ) ); ?></strong>
									<?php
									$note = (string) ( $row['designation'] ?? $row['specialization'] ?? $row['status'] ?? $row['city'] ?? $row['subheading'] ?? '' );
									if ( '' !== $note ) :
										?>
										<span><?php echo esc_html( $note ); ?></span>
									<?php endif; ?>
								</li>
							<?php endforeach; ?>
						</ul>
					</article>
				<?php endif; ?>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php
