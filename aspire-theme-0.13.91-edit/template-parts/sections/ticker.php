<?php
/**
 * Performance ticker — the marquee band.
 *
 * A slow, seamless, edge-to-edge strip of the laboratory's real assurances
 * (accreditations, turnaround, home sampling). It replaces a static row of
 * badges: the movement is what makes the band read as "alive" without a single
 * image or a single library.
 *
 * Implementation notes
 * --------------------
 *  - Pure CSS animation: the track is the item list duplicated once and moved by
 *    exactly -50%, which loops seamlessly. No JavaScript at all, so it cannot
 *    break, and it costs nothing on a phone.
 *  - It pauses on hover and when reduced motion is requested.
 *  - The duplicated half is `aria-hidden` so a screen reader reads each line once.
 *  - Elementor: every line is a control (one per line), and the whole band can be
 *    turned off from the widget.
 *
 * @package Aspire_Lab
 *
 * @var array $args { heading, items (one per line), speed, tone }
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$args = isset( $args ) && is_array( $args ) ? $args : array();
$trim = static function ( $value ): string {
	return is_scalar( $value ) ? trim( (string) $value ) : '';
};

$items = array();
$raw   = $trim( $args['items'] ?? '' );
foreach ( preg_split( '/\r\n|\r|\n/', $raw ) as $line ) {
	$line = trim( (string) $line );
	if ( '' !== $line ) {
		$items[] = $line;
	}
}
if ( empty( $items ) ) {
	$items = array(
		__( 'NADCAP accredited laboratory', 'aspire-lab' ),
		__( 'Reports released in 24 hours', 'aspire-lab' ),
		__( 'Home sample collection across Lahore', 'aspire-lab' ),
		__( 'Every report reviewed by a consultant', 'aspire-lab' ),
		__( 'Same-day collection at every centre', 'aspire-lab' ),
		__( 'Results on the patient portal, confirmed on WhatsApp', 'aspire-lab' ),
	);
}

$speed = absint( $args['speed'] ?? 0 );
$speed = $speed > 0 ? max( 12, min( 90, $speed ) ) : 32;
$tone  = 'dark' === $trim( $args['tone'] ) ? 'dark' : 'light';
?>
<section class="aspire-ticker aspire-ticker--<?php echo esc_attr( $tone ); ?>"
	style="--aspire-ticker-duration: <?php echo esc_attr( (string) $speed ); ?>s"
	aria-label="<?php esc_attr_e( 'Laboratory assurances', 'aspire-lab' ); ?>">
	<div class="aspire-ticker__viewport">
		<ul class="aspire-ticker__track">
			<?php foreach ( $items as $item ) : ?>
				<li class="aspire-ticker__item">
					<span class="aspire-ticker__dot" aria-hidden="true"></span>
					<?php echo esc_html( $item ); ?>
				</li>
			<?php endforeach; ?>
		</ul>
		<ul class="aspire-ticker__track" aria-hidden="true">
			<?php foreach ( $items as $item ) : ?>
				<li class="aspire-ticker__item">
					<span class="aspire-ticker__dot" aria-hidden="true"></span>
					<?php echo esc_html( $item ); ?>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
