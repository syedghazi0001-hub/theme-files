<?php
/** From sample to report — image-matched step carousel, copy left and photo right. @package Aspire_Lab */
declare( strict_types=1 );
if ( ! defined( 'ABSPATH' ) ) { exit; }
?>
<section class="aspire-section aspire-process-slider" id="how-it-works">
	<header class="aspire-container aspire-process-slider__intro"><p class="aspire-section__eyebrow"><span></span><?php esc_html_e( 'HOW IT WORKS', 'aspire-lab' ); ?></p><h2><?php esc_html_e( 'From sample to report', 'aspire-lab' ); ?></h2></header>
	<div class="aspire-container aspire-process-slider__container"><?php echo aspire_lab_process_slider_markup(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped translated content and local images. ?></div>
	<div class="aspire-container aspire-process-slider__action"><a class="aspire-btn aspire-btn--glass" href="<?php echo esc_url( aspire_lab_all_services_url() ); ?>"><?php esc_html_e( 'Browse lab tests', 'aspire-lab' ); ?><span aria-hidden="true">↗</span></a></div>
</section>
