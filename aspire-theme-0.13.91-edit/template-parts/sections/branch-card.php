<?php
/** Uniform-dimension collection-centre card; optional record fields reserve matching rows. @package Aspire_Lab */
declare( strict_types=1 );
if ( ! defined( 'ABSPATH' ) ) { exit; }
$branch = isset( $args['branch'] ) && is_array( $args['branch'] ) ? $args['branch'] : array();
if ( empty( $branch ) ) { return; }
$title = (string) ( $branch['title'] ?? '' );
$city = (string) ( $branch['city'] ?? '' );
$address = (string) ( $branch['address'] ?? '' );
$phone = (string) ( $branch['phone'] ?? '' );
$timings = (string) ( $branch['timings'] ?? '' );
$maps = (string) ( $branch['maps_link'] ?? '' );
$image = (string) ( $branch['image'] ?? '' );
$facts = array();
if ( '' !== $city ) { $facts[ __( 'City', 'aspire-lab' ) ] = $city; }
if ( '' !== $phone ) { $facts[ __( 'Phone', 'aspire-lab' ) ] = $phone; }
if ( '' !== $timings ) { $facts[ __( 'Timings', 'aspire-lab' ) ] = $timings; }
$custom_fields = isset( $branch['custom_fields'] ) && is_array( $branch['custom_fields'] ) ? $branch['custom_fields'] : array();
foreach ( $custom_fields as $custom_field ) {
	if ( is_array( $custom_field ) && '' !== trim( (string) ( $custom_field['label'] ?? '' ) ) && '' !== trim( (string) ( $custom_field['value'] ?? '' ) ) ) {
		$facts[ sanitize_text_field( (string) $custom_field['label'] ) ] = (string) $custom_field['value'];
	}
}
$fact_slots = max( count( $facts ), (int) ( $args['branch_fact_slots'] ?? 0 ), 1 );
?>
<li class="aspire-card aspire-card--branch" style="--branch-fact-slots:<?php echo esc_attr( (string) $fact_slots ); ?>;--branch-card-height:<?php echo esc_attr( (string) ( 160 + 22 * $fact_slots ) ); ?>px">
	<div class="aspire-card__media aspire-card__media--branch<?php echo '' === $image ? ' aspire-card__media--branch-empty' : ''; ?>">
		<?php if ( '' !== $image ) : ?>
			<img src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( (string) ( $branch['image_alt'] ?? '' ) ); ?>" loading="lazy" decoding="async" />
		<?php else : ?>
			<?php echo aspire_lab_icon( 'building', 34 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
		<?php endif; ?>
	</div>
	<div class="aspire-card__body aspire-card__body--branch">
		<h3 class="aspire-card__title"><?php echo esc_html( $title ); ?></h3>
		<?php if ( '' !== $address ) : ?>
			<p class="aspire-card__excerpt aspire-card__excerpt--address"><?php echo aspire_lab_icon( 'pin', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html( $address ); ?></span></p>
		<?php else : ?>
			<p class="aspire-card__excerpt aspire-card__excerpt--address is-empty" aria-hidden="true"></p>
		<?php endif; ?>
		<dl class="aspire-facts aspire-facts--card" style="--branch-fact-slots:<?php echo esc_attr( (string) $fact_slots ); ?>">
			<?php foreach ( $facts as $label => $value ) : ?><div class="aspire-facts__row"><dt><?php echo esc_html( (string) $label ); ?></dt><dd><?php echo esc_html( (string) $value ); ?></dd></div><?php endforeach; ?>
			<?php for ( $slot = count( $facts ); $slot < $fact_slots; $slot++ ) : ?><div class="aspire-facts__row is-empty" aria-hidden="true"><dt></dt><dd></dd></div><?php endfor; ?>
		</dl>
		<?php if ( '' !== $maps ) : ?>
			<a class="aspire-button aspire-button--sm aspire-button--ghost" href="<?php echo esc_url( $maps ); ?>" target="_blank" rel="noopener noreferrer"><?php echo aspire_lab_icon( 'map', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Open in Maps', 'aspire-lab' ); ?></a>
		<?php else : ?>
			<span class="aspire-button aspire-button--sm aspire-button--ghost is-empty" aria-hidden="true"><?php echo aspire_lab_icon( 'map', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Open in Maps', 'aspire-lab' ); ?></span>
		<?php endif; ?>
	</div>
</li>
