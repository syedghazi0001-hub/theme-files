<?php
/**
 * Happy client logo.
 *
 * @package Aspire_Lab
 *
 * @var array $args [ 'client' => array ].
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$aspire_client = isset( $args['client'] ) && is_array( $args['client'] ) ? $args['client'] : array();
if ( empty( $aspire_client ) ) {
	return;
}
?>
<li class="aspire-client">
	<?php if ( '' !== (string) $aspire_client['image'] ) : ?>
		<img
			src="<?php echo esc_url( (string) $aspire_client['image'] ); ?>"
			alt="<?php echo esc_attr( (string) $aspire_client['image_alt'] ); ?>"
			loading="lazy"
			decoding="async"
		/>
	<?php else : ?>
		<span><?php echo esc_html( (string) $aspire_client['name'] ); ?></span>
	<?php endif; ?>
</li>
