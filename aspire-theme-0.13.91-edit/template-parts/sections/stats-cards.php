<?php
/** Reference-style animated stats cards, populated from real Aspire records. @package Aspire_Lab */
declare( strict_types=1 );
if ( ! defined( 'ABSPATH' ) ) { exit; }
$stats = array_slice( aspire_lab_trust_facts(), 0, 3 );
if ( empty( $stats ) ) { return; }
$icons = array(
	'<rect x="3" y="4" width="18" height="18" rx="2.5"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>',
	'<path d="M3 10.5L12 3l9 7.5"/><path d="M5 9.5V21h14V9.5"/><path d="M9.5 21v-6h5v6"/>',
	'<circle cx="12" cy="12" r="9.5"/><line x1="12" y1="12" x2="12" y2="8"/><line x1="12" y1="12" x2="16" y2="12"/>',
);
?>
<div class="aspire-stats-reference__grid">
<?php foreach ( $stats as $i => $stat ) : ?>
	<article class="aspire-stats-reference__card">
		<span class="aspire-stats-reference__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><?php echo $icons[ $i % count( $icons ) ]; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG path. ?></svg></span>
		<div class="aspire-stats-reference__copy"><strong class="aspire-stats-reference__number" data-aspire-count="<?php echo esc_attr( (string) $stat['value'] ); ?>"><?php echo esc_html( (string) $stat['value'] ); ?></strong><span class="aspire-stats-reference__label"><?php echo esc_html( (string) $stat['label'] ); ?></span></div>
	</article>
<?php endforeach; ?>
</div>
