<?php
/**
 * Floating WhatsApp button.
 *
 * Always on screen, on every page — but never in the way: it starts bottom-right,
 * it can be dragged anywhere on the screen with a mouse or a finger, and the spot
 * the visitor leaves it in is remembered in localStorage so it does not jump back
 * on the next page.
 *
 * Accessibility:
 *  - it is a real <a href="https://wa.me/…">, so it works with JavaScript off;
 *  - the drag handle only activates after a small movement, so a plain click still
 *    opens WhatsApp;
 *  - it never traps keyboard focus (arrow keys move it when focused);
 *  - it is hidden while the booking sheet is open.
 *
 * @package Aspire_Lab
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$aspire_wa = aspire_lab_whatsapp_url();
if ( '' === $aspire_wa ) {
	return;
}

$aspire_number = aspire_lab_whatsapp_number();
$aspire_label  = __( 'Chat on WhatsApp', 'aspire-lab' );
?>
<a class="aspire-fab"
	href="<?php echo esc_url( $aspire_wa ); ?>"
	target="_blank"
	rel="noopener"
	data-aspire-fab
	aria-label="<?php echo esc_attr( $aspire_label ); ?>">
	<span class="aspire-fab__pulse" aria-hidden="true"></span>
	<span class="aspire-fab__icon">
		<?php echo aspire_lab_svg( 'whatsapp', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
	</span>
	<span class="aspire-fab__text">
		<span class="aspire-fab__label"><?php echo esc_html( $aspire_label ); ?></span>
		<?php if ( '' !== $aspire_number ) : ?>
			<span class="aspire-fab__number"><?php echo esc_html( $aspire_number ); ?></span>
		<?php endif; ?>
	</span>
</a>
