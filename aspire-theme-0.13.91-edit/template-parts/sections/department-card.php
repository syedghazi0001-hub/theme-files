<?php
/** Standard-size service/deparment tile from a real product_cat term. @package Aspire_Lab */
declare( strict_types=1 );
if ( ! defined( 'ABSPATH' ) ) { exit; }
$department = isset( $args['department'] ) && is_array( $args['department'] ) ? $args['department'] : array();
if ( empty( $department ) ) { return; }
$name = (string) ( $department['name'] ?? '' );
$url = (string) ( $department['url'] ?? '' );
$desc = trim( (string) ( $department['description'] ?? '' ) );
$image_id = absint( $department['image'] ?? 0 );
$duplicate = ! empty( $args['duplicate'] );
$icon = ! empty( $department['is_imaging'] ) ? 'sample' : 'microscope';
?>
<li class="aspire-card aspire-card--department<?php echo $image_id ? ' has-department-image' : ''; ?>">
	<a class="aspire-department-card__link" href="<?php echo esc_url( '' !== $url ? $url : home_url( '/' ) ); ?>"<?php echo $duplicate ? ' tabindex="-1"' : ''; ?>>
		<span class="aspire-department-card__media">
			<?php if ( $image_id ) : ?>
				<?php echo wp_get_attachment_image( $image_id, 'large', false, array( 'class' => 'aspire-department-card__image', 'loading' => 'lazy', 'decoding' => 'async', 'alt' => $name ) ); ?>
			<?php else : ?>
				<span class="aspire-card__icon aspire-department-card__placeholder" aria-hidden="true"><?php echo aspire_lab_svg( $icon, 38 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></span>
			<?php endif; ?>
		</span>
		<span class="aspire-card__body aspire-department-card__body">
			<span class="aspire-card__title"><?php echo esc_html( $name ); ?></span>
			<?php if ( '' !== $desc ) : ?>
				<span class="aspire-card__excerpt aspire-department-card__excerpt"><?php echo esc_html( aspire_lab_excerpt( $desc, 24 ) ); ?></span>
			<?php else : ?>
				<span class="aspire-card__excerpt aspire-department-card__excerpt is-empty" aria-hidden="true"></span>
			<?php endif; ?>
			<span class="aspire-department-card__button"><?php esc_html_e( 'See details', 'aspire-lab' ); ?><span aria-hidden="true">→</span></span>
		</span>
	</a>
</li>
