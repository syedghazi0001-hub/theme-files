<?php
/** Home impact panel with real counters from Aspire's published records. @package Aspire_Lab */
declare( strict_types=1 );
if ( ! defined( 'ABSPATH' ) ) { exit; }
$aspire_facts = array_slice( aspire_lab_trust_facts(), 0, 4 );
if ( empty( $aspire_facts ) ) { return; }
?>
<section class="aspire-trust aspire-impact" aria-label="<?php esc_attr_e( 'Aspire impact in numbers', 'aspire-lab' ); ?>">
	<div class="aspire-container aspire-impact__layout">
		<div class="aspire-impact__story">
			<p class="aspire-impact__eyebrow"><span></span><?php esc_html_e( 'ASPIRE LAB · VERIFIED NETWORK', 'aspire-lab' ); ?></p>
			<h2><?php esc_html_e( 'Our Impact in Numbers', 'aspire-lab' ); ?></h2>
			<p class="aspire-impact__lead"><?php esc_html_e( 'A growing diagnostic network, built around accurate testing and care that is closer to home.', 'aspire-lab' ); ?></p>
			<p class="aspire-impact__note"><?php esc_html_e( 'A clear snapshot of the active Aspire network and published records.', 'aspire-lab' ); ?></p>
		</div>
		<div class="aspire-impact__stats" aria-label="<?php esc_attr_e( 'Verified Aspire statistics', 'aspire-lab' ); ?>">
			<?php foreach ( $aspire_facts as $index => $stat ) : ?>
				<article class="aspire-impact__card aspire-impact__card--<?php echo esc_attr( (string) ( $index + 1 ) ); ?>">
					<span class="aspire-impact__card-index" aria-hidden="true">0<?php echo esc_html( (string) ( $index + 1 ) ); ?></span>
					<strong class="aspire-impact__number" data-aspire-count="<?php echo esc_attr( (string) $stat['value'] ); ?>"><?php echo esc_html( (string) $stat['value'] ); ?></strong>
					<span class="aspire-impact__label"><?php echo esc_html( (string) $stat['label'] ); ?></span>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
