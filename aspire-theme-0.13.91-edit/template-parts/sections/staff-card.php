<?php
/**
 * Staff / expert card from real staff meta.
 *
 * @package Aspire_Lab
 *
 * @var array $args [ 'member' => array ].
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$aspire_member = isset( $args['member'] ) && is_array( $args['member'] ) ? $args['member'] : array();
if ( empty( $aspire_member ) ) {
	return;
}
?>
<li class="aspire-card aspire-card--person">
	<?php if ( '' !== (string) $aspire_member['image'] ) : ?>
		<img
			class="aspire-card__avatar"
			src="<?php echo esc_url( (string) $aspire_member['image'] ); ?>"
			alt="<?php echo esc_attr( (string) $aspire_member['image_alt'] ); ?>"
			loading="lazy"
			decoding="async"
		/>
	<?php endif; ?>
	<div class="aspire-card__body">
		<h3 class="aspire-card__title"><?php echo esc_html( (string) $aspire_member['name'] ); ?></h3>
		<?php if ( '' !== (string) $aspire_member['designation'] ) : ?>
			<p class="aspire-card__meta"><?php echo esc_html( (string) $aspire_member['designation'] ); ?></p>
		<?php endif; ?>
		<?php if ( '' !== (string) $aspire_member['specialization'] ) : ?>
			<p class="aspire-card__excerpt"><?php echo esc_html( (string) $aspire_member['specialization'] ); ?></p>
		<?php endif; ?>
		<?php if ( '' !== (string) $aspire_member['description'] ) : ?>
			<div class="aspire-card__rich"><?php echo wp_kses_post( wpautop( (string) $aspire_member['description'] ) ); ?></div>
		<?php endif; ?>
	</div>
</li>
