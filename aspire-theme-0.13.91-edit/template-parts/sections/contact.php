<?php
/**
 * Contact / CTA block.
 *
 * Reads the Customizer contact values and any values set on the widget. A row is
 * only printed when it actually has a value, so the dark panel never shows an
 * empty label.
 *
 * @package Aspire_Lab
 *
 * @var array $args { heading, intro, address, phone, email, hours, button_label, button_url, button_two_label, button_two_url }
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$args    = isset( $args ) && is_array( $args ) ? $args : array();
$heading = isset( $args['heading'] ) && '' !== trim( (string) $args['heading'] ) ? (string) $args['heading'] : __( 'Talk to us', 'aspire-lab' );
$intro   = isset( $args['intro'] ) ? (string) $args['intro'] : '';
$address = isset( $args['address'] ) ? (string) $args['address'] : '';
$phone   = isset( $args['phone'] ) ? (string) $args['phone'] : '';
$email   = isset( $args['email'] ) ? (string) $args['email'] : '';
$hours   = isset( $args['hours'] ) ? (string) $args['hours'] : '';
$label   = isset( $args['button_label'] ) ? (string) $args['button_label'] : '';
$url     = aspire_lab_url( $args['button_url'] ?? '' );

if ( '' === $address ) {
	$address = aspire_lab_option( 'aspire_lab_contact_address', '' );
}
if ( '' === $phone ) {
	$phone = aspire_lab_option( 'aspire_lab_contact_phone', aspire_lab_option( 'aspire_lab_helpline', aspire_lab_default_helpline() ) );
}
if ( '' === $email ) {
	$email = aspire_lab_option( 'aspire_lab_contact_email', aspire_lab_option( 'aspire_lab_email', '' ) );
}
if ( '' === $hours ) {
	$hours = aspire_lab_option( 'aspire_lab_contact_hours', '' );
}

// Nothing typed into the Customizer yet? Fall back to the first active
// collection centre, which is real Core data rather than a placeholder.
if ( '' === $address || '' === $hours || '' === $phone ) {
	$centres = Aspire_Lab_Data_Branches::active( 1 );
	$first   = isset( $centres[0] ) && is_array( $centres[0] ) ? $centres[0] : array();

	if ( '' === $address && '' !== (string) ( $first['address'] ?? '' ) ) {
		$address = (string) $first['address'];
	}
	if ( '' === $hours && '' !== (string) ( $first['timings'] ?? '' ) ) {
		$hours = (string) $first['timings'];
	}
	if ( '' === $phone && '' !== (string) ( $first['phone'] ?? '' ) ) {
		$phone = (string) $first['phone'];
	}
}
if ( '' === $intro ) {
	$intro = __( 'Our team answers calls for bookings, home visits and report queries every day.', 'aspire-lab' );
}

$rows = array();
if ( '' !== $address ) {
	$rows[] = array( 'label' => __( 'Address', 'aspire-lab' ), 'icon' => 'pin', 'value' => $address, 'url' => '' );
}
if ( '' !== $phone ) {
	$rows[] = array( 'label' => __( 'Phone', 'aspire-lab' ), 'icon' => 'phone', 'value' => $phone, 'url' => aspire_lab_tel_href( $phone ) );
}
if ( '' !== $email ) {
	$rows[] = array( 'label' => __( 'Email', 'aspire-lab' ), 'icon' => 'mail', 'value' => $email, 'url' => 'mailto:' . $email );
}
if ( '' !== $hours ) {
	$rows[] = array( 'label' => __( 'Hours', 'aspire-lab' ), 'icon' => 'clock', 'value' => $hours, 'url' => '' );
}

// Primary CTA: an explicit URL wins, otherwise the contact page.
if ( '' === $url ) {
	$url = aspire_lab_page_url( 'contact-us' );
	if ( '' === $url ) {
		$url = aspire_lab_page_url( 'contact' );
	}
}
if ( '' === $label ) {
	$label = __( 'Contact us', 'aspire-lab' );
}

$reports = aspire_lab_option( 'aspire_lab_reports_url', aspire_lab_default_reports_url() );

if ( empty( $rows ) && '' === $url ) {
	return;
}
?>
<section class="aspire-section aspire-contact-section">
	<div class="aspire-container">
		<div class="aspire-contact">
			<div class="aspire-contact__inner">
				<div>
					<p class="aspire-eyebrow"><?php esc_html_e( 'Contact', 'aspire-lab' ); ?></p>
					<h2 class="aspire-section__title"><?php echo esc_html( $heading ); ?></h2>
					<p><?php echo esc_html( $intro ); ?></p>

					<p class="aspire-contact__cta">
						<?php if ( '' !== $url ) : ?>
							<a class="aspire-btn" href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $label ); ?></a>
						<?php endif; ?>
						<?php if ( '' !== $reports ) : ?>
							<a class="aspire-btn aspire-btn--ghost" href="<?php echo esc_url( $reports ); ?>" target="_blank" rel="noopener">
								<?php echo aspire_lab_svg( 'report', 17 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
								<?php esc_html_e( 'Patient reports', 'aspire-lab' ); ?>
							</a>
						<?php endif; ?>
					</p>
				</div>

				<?php if ( ! empty( $rows ) ) : ?>
					<ul class="aspire-contact__list">
						<?php foreach ( $rows as $row ) : ?>
							<li class="aspire-contact__item">
								<?php echo aspire_lab_svg( (string) $row['icon'], 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
								<span>
									<span class="aspire-contact__label"><?php echo esc_html( (string) $row['label'] ); ?></span>
									<?php if ( '' !== (string) $row['url'] ) : ?>
										<a href="<?php echo esc_url( (string) $row['url'] ); ?>"><?php echo esc_html( (string) $row['value'] ); ?></a>
									<?php else : ?>
										<span><?php echo esc_html( (string) $row['value'] ); ?></span>
									<?php endif; ?>
								</span>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
