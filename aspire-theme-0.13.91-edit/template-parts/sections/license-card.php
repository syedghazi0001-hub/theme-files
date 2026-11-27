<?php
/**
 * Licence / accreditation card from real license meta, including the
 * `_aspire_license_variables` label/value repeater.
 *
 * @package Aspire_Lab
 *
 * @var array $args [ 'license' => array ].
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$aspire_license = isset( $args['license'] ) && is_array( $args['license'] ) ? $args['license'] : array();
if ( empty( $aspire_license ) ) {
	return;
}

$aspire_facts = array();
if ( ! empty( $aspire_license['variables'] ) && is_array( $aspire_license['variables'] ) ) {
	foreach ( $aspire_license['variables'] as $aspire_pair ) {
		if ( ! is_array( $aspire_pair ) || '' === (string) $aspire_pair['label'] ) {
			continue;
		}
		$aspire_facts[ (string) $aspire_pair['label'] ] = (string) $aspire_pair['value'];
	}
}
?>
<li class="aspire-card aspire-card--license"><?php if ( ! empty( $aspire_license['pdf_url'] ) ) : ?><a class="aspire-license-card__pdf-link" href="<?php echo esc_url( (string) $aspire_license['pdf_url'] ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( sprintf( __( 'Open %s accreditation PDF', 'aspire-lab' ), (string) $aspire_license['title'] ) ); ?>"><?php endif; ?>
	<?php if ( '' !== (string) $aspire_license['image'] ) : ?>
		<img
			class="aspire-card__image"
			src="<?php echo esc_url( (string) $aspire_license['image'] ); ?>"
			alt="<?php echo esc_attr( (string) $aspire_license['image_alt'] ); ?>"
			loading="lazy"
			decoding="async"
		/>
	<?php else : ?>
		<span class="aspire-card__media-fallback" aria-hidden="true">
			<?php echo aspire_lab_icon( 'award', 28 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
		</span>
	<?php endif; ?>
	<div class="aspire-card__body">
		<h3 class="aspire-card__title"><?php echo esc_html( (string) $aspire_license['title'] ); ?></h3>
		<?php if ( '' !== (string) $aspire_license['description'] ) : ?>
			<p class="aspire-card__excerpt"><?php echo esc_html( aspire_lab_excerpt( (string) $aspire_license['description'], 30 ) ); ?></p>
		<?php endif; ?>
		<?php aspire_lab_fact_list( $aspire_facts, 'aspire-facts aspire-facts--card' ); ?>
	</div>
	<?php if ( ! empty( $aspire_license['pdf_url'] ) ) : ?></a><?php endif; ?>
</li>
