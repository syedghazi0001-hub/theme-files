<?php
/**
 * Instrument / technology card from real instrument meta.
 *
 * @package Aspire_Lab
 *
 * @var array $args [ 'instrument' => array ].
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$aspire_instrument = isset( $args['instrument'] ) && is_array( $args['instrument'] ) ? $args['instrument'] : array();
if ( empty( $aspire_instrument ) ) {
	return;
}
?>
<li class="aspire-card aspire-card--instrument">
	<?php if ( '' !== (string) $aspire_instrument['image'] ) : ?>
		<img
			class="aspire-card__image"
			src="<?php echo esc_url( (string) $aspire_instrument['image'] ); ?>"
			alt="<?php echo esc_attr( (string) $aspire_instrument['image_alt'] ); ?>"
			loading="lazy"
			decoding="async"
		/>
	<?php endif; ?>
	<div class="aspire-card__body">
		<h3 class="aspire-card__title"><?php echo esc_html( (string) $aspire_instrument['highlighted'] ); ?></h3>
		<?php if ( '' !== (string) $aspire_instrument['subheading'] ) : ?>
			<p class="aspire-card__meta"><?php echo esc_html( (string) $aspire_instrument['subheading'] ); ?></p>
		<?php endif; ?>
		<?php if ( '' !== (string) $aspire_instrument['description'] ) : ?>
			<p class="aspire-card__excerpt"><?php echo esc_html( aspire_lab_excerpt( (string) $aspire_instrument['description'], 40 ) ); ?></p>
		<?php endif; ?>
	</div>
</li>
