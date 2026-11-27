<?php
/**
 * Patient review card from real review meta.
 *
 * @package Aspire_Lab
 *
 * @var array $args [ 'review' => array ].
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$aspire_review = isset( $args['review'] ) && is_array( $args['review'] ) ? $args['review'] : array();
if ( empty( $aspire_review ) || '' === (string) $aspire_review['text'] ) {
	return;
}
?>
<li class="aspire-card aspire-card--review">
	<div class="aspire-card__body">
		<?php echo wp_kses_post( aspire_lab_stars( (int) $aspire_review['rating'] ) ); ?>
		<blockquote class="aspire-card__quote">
			<?php echo wp_kses_post( wpautop( (string) $aspire_review['text'] ) ); ?>
		</blockquote>
		<footer class="aspire-card__attribution">
			<?php if ( '' !== (string) $aspire_review['image'] ) : ?>
				<img
					class="aspire-card__avatar aspire-card__avatar--sm"
					src="<?php echo esc_url( (string) $aspire_review['image'] ); ?>"
					alt="<?php echo esc_attr( (string) $aspire_review['image_alt'] ); ?>"
					loading="lazy"
					decoding="async"
				/>
			<?php endif; ?>
			<span><?php echo esc_html( (string) $aspire_review['name'] ); ?></span>
		</footer>
	</div>
</li>
