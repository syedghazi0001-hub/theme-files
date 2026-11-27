<?php
/**
 * Promo band — the join / explore strip that sits under the catalogue.
 *
 * Both buttons point at real screens: the Services hub and the patient reports
 * portal. Nothing here is a placeholder, and the band hides itself when neither
 * destination exists.
 *
 * @package Aspire_Lab
 *
 * @var array $args { heading, body, note }
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$args    = isset( $args ) && is_array( $args ) ? $args : array();
$heading = isset( $args['heading'] ) && '' !== trim( (string) $args['heading'] )
	? (string) $args['heading']
	: __( 'Every result, one place', 'aspire-lab' );
$body    = isset( $args['body'] ) && '' !== trim( (string) $args['body'] )
	? (string) $args['body']
	: __( 'Open the category that matches your test to see preparation, reporting time and home-sampling status. Reports are published to the patient portal the moment they are released.', 'aspire-lab' );
$note    = isset( $args['note'] ) ? (string) $args['note'] : '';

$services = aspire_lab_all_services_url();
$reports  = aspire_lab_option( 'aspire_lab_reports_url', aspire_lab_default_reports_url() );

if ( '' === $services && '' === $reports ) {
	return;
}
?>
<section class="aspire-section aspire-promo-section">
	<div class="aspire-container">
		<div class="aspire-promo">
			<div class="aspire-promo__copy">
				<p class="aspire-eyebrow"><?php esc_html_e( 'Get started', 'aspire-lab' ); ?></p>
				<h2 class="aspire-promo__title"><?php echo esc_html( $heading ); ?></h2>
				<p class="aspire-promo__body"><?php echo esc_html( $body ); ?></p>
				<?php if ( '' !== $note ) : ?>
					<p class="aspire-promo__note"><?php echo esc_html( $note ); ?></p>
				<?php endif; ?>
				<p class="aspire-promo__actions">
					<?php if ( '' !== $services ) : ?>
						<a class="aspire-btn" href="<?php echo esc_url( $services ); ?>"><?php esc_html_e( 'Explore all services', 'aspire-lab' ); ?></a>
					<?php endif; ?>
					<?php if ( '' !== $reports ) : ?>
						<a class="aspire-btn aspire-btn--dark" href="<?php echo esc_url( $reports ); ?>" target="_blank" rel="noopener">
							<?php echo aspire_lab_svg( 'report', 17 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
							<?php esc_html_e( 'Patient reports', 'aspire-lab' ); ?>
						</a>
					<?php endif; ?>
				</p>
			</div>
			<div class="aspire-promo__art" aria-hidden="true">
				<span class="aspire-promo__ring aspire-promo__ring--one"></span>
				<span class="aspire-promo__ring aspire-promo__ring--two"></span>
				<span class="aspire-promo__chip"><?php echo aspire_lab_svg( 'shield', 26 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></span>
			</div>
		</div>
	</div>
</section>
