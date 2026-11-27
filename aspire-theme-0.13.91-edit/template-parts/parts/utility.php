<?php
/**
 * Utility strip — the thin row that sits above the masthead.
 *
 * One single left-aligned line, in exactly this order:
 *
 *   pin address  |  clock hours  · 24/7 line  · mail email  |  PATIENT REPORTS  · socials
 *
 * It is deliberately ONE list, not three floating groups: the reference keeps
 * every item on the same baseline, left to right, so the row never wraps into
 * three ragged halves on a laptop.
 *
 * Every value comes from the Customizer (Appearance → Customize → Aspire Shell)
 * with a real fallback; an item disappears when it has no value, so the strip is
 * never half-empty and never a dead link. The phone number is NOT here on
 * purpose — it lives in the masthead chip below.
 *
 * @package Aspire_Lab
 *
 * @var array $args { address, hours, emergency, email, reports_label, reports_url, social }
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$args = isset( $args ) && is_array( $args ) ? $args : array();

$value = static function ( string $key, string $option, string $default ): string {
	$raw = isset( $args[ $key ] ) && is_scalar( $args[ $key ] ) ? trim( (string) $args[ $key ] ) : '';
	if ( '' !== $raw ) {
		return $raw;
	}
	return aspire_lab_option( $option, $default );
};

$address   = $value( 'address', 'aspire_lab_contact_address', aspire_lab_default_address() );
$hours     = $value( 'hours', 'aspire_lab_utility_hours', aspire_lab_default_hours() );
$emergency = $value( 'emergency', 'aspire_lab_utility_emergency', aspire_lab_default_emergency() );
$email     = $value( 'email', 'aspire_lab_email', aspire_lab_default_email() );
$reports   = $value( 'reports_label', 'aspire_lab_reports_label', __( 'Patient reports', 'aspire-lab' ) );

$reports_url = aspire_lab_url( $args['reports_url'] ?? '' );
if ( '' === $reports_url ) {
	$reports_url = aspire_lab_option( 'aspire_lab_reports_url', aspire_lab_default_reports_url() );
}

$social = isset( $args['social'] ) && is_array( $args['social'] ) && ! empty( $args['social'] )
	? $args['social']
	: aspire_lab_social_links();
?>
<div class="aspire-utility">
	<div class="aspire-container aspire-utility__inner">
		<ul class="aspire-utility__list">
			<?php if ( '' !== $address ) : ?>
				<li class="aspire-utility__item">
					<?php echo aspire_lab_svg( 'pin', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
					<span><?php echo esc_html( $address ); ?></span>
				</li>
			<?php endif; ?>

			<?php if ( '' !== $hours ) : ?>
				<li class="aspire-utility__item aspire-utility__item--hours">
					<?php echo aspire_lab_svg( 'clock', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
					<span><?php echo esc_html( $hours ); ?></span>
				</li>
			<?php endif; ?>

			<?php if ( '' !== $emergency ) : ?>
				<li class="aspire-utility__item aspire-utility__item--hot">
					<span><?php echo esc_html( $emergency ); ?></span>
				</li>
			<?php endif; ?>

			<?php if ( '' !== $email ) : ?>
				<li class="aspire-utility__item">
					<?php echo aspire_lab_svg( 'mail', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
					<a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a>
				</li>
			<?php endif; ?>

			<?php if ( '' !== $reports_url ) : ?>
				<li class="aspire-utility__item aspire-utility__item--reports">
					<a class="aspire-utility__reports" href="<?php echo esc_url( $reports_url ); ?>" target="_blank" rel="noopener">
						<?php echo aspire_lab_svg( 'report', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
						<span><?php echo esc_html( strtoupper( $reports ) ); ?></span>
					</a>
				</li>
			<?php endif; ?>

			<?php foreach ( $social as $network => $link ) : ?>
				<?php if ( '' === trim( (string) $link ) ) { continue; } ?>
				<li class="aspire-utility__item aspire-utility__item--social">
					<a class="aspire-utility__social" href="<?php echo esc_url( (string) $link ); ?>" target="_blank" rel="noopener"
						aria-label="<?php echo esc_attr( ucfirst( (string) $network ) ); ?>">
						<?php echo aspire_lab_svg( (string) $network, 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</div>
