<?php
/**
 * Marquee — the floating catalogue panel under the hero.
 *
 * The rows are real published products, so the strip changes automatically when
 * the catalogue changes. Each chip prints its CATEGORY above the item name, so a
 * Health Card or a Health Package is never mistaken for a lab test, and the flow
 * runs tests → Health Cards → Health Packages. Every chip links to its own
 * product page; "Explore all" goes to the filter screen.
 *
 * @package Aspire_Lab
 *
 * @var array $args { rows, heading, explore_url, explore_label, reverse }
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$args        = isset( $args ) && is_array( $args ) ? $args : array();
$rows        = isset( $args['rows'] ) && is_array( $args['rows'] ) ? $args['rows'] : array();
$heading     = isset( $args['heading'] ) ? (string) $args['heading'] : __( 'In the catalogue right now', 'aspire-lab' );
$explore_url = aspire_lab_url( $args['explore_url'] ?? '' );
$explore     = isset( $args['explore_label'] ) ? (string) $args['explore_label'] : __( 'Explore all services', 'aspire-lab' );
$reverse     = ! empty( $args['reverse'] );

if ( empty( $rows ) ) {
	return;
}

if ( '' === $explore_url ) {
	$explore_url = aspire_lab_services_url();
}

// The track is duplicated once so the CSS loop is seamless.
$loop = array_merge( $rows, $rows );
?>
<section class="aspire-marquee" aria-label="<?php esc_attr_e( 'Catalogue highlights', 'aspire-lab' ); ?>">
	<div class="aspire-container">
		<div class="aspire-marquee__head">
			<p><?php echo esc_html( $heading ); ?></p>
			<?php if ( '' !== $explore_url ) : ?>
				<a class="aspire-link" href="<?php echo esc_url( $explore_url ); ?>"><?php echo esc_html( $explore ); ?></a>
			<?php endif; ?>
		</div>
	</div>
	<div class="aspire-marquee__viewport">
		<div class="aspire-marquee__track"<?php echo $reverse ? ' style="animation-direction:reverse"' : ''; ?>>
			<?php foreach ( $loop as $row ) : ?>
				<?php $aspire_kind = isset( $row['kind'] ) ? (string) $row['kind'] : 'test'; ?>
				<a class="aspire-marquee__item aspire-marquee__item--<?php echo esc_attr( $aspire_kind ); ?>" href="<?php echo esc_url( (string) $row['url'] ); ?>">
					<?php if ( '' !== (string) ( $row['category'] ?? '' ) ) : ?>
						<span class="aspire-marquee__cat"><?php echo esc_html( (string) $row['category'] ); ?></span>
					<?php endif; ?>
					<span class="aspire-marquee__name">
						<?php echo esc_html( (string) $row['name'] ); ?>
						<?php if ( '' !== (string) $row['tag'] ) : ?>
							<i><?php echo esc_html( (string) $row['tag'] ); ?></i>
						<?php endif; ?>
					</span>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
