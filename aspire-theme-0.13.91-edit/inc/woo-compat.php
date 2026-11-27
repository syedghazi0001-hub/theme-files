<?php
/**
 * WooCommerce bridge — presentation only.
 *
 * Hard scope limits: the theme never writes orders, never touches HPOS settings,
 * never replaces the cart/checkout or the Checkout block. It only styles native
 * Woo output and keeps the header cart counter fresh.
 *
 * @package Aspire_Lab
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Replace WooCommerce's wrappers with the theme container.
 */
function aspire_lab_woo_wrappers(): void {
	remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
	remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
	remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
}
add_action( 'init', 'aspire_lab_woo_wrappers' );

/**
 * Open the theme wrapper.
 */
function aspire_lab_woo_wrapper_start(): void {
	echo '<div class="aspire-container aspire-woo">';
}
add_action( 'woocommerce_before_main_content', 'aspire_lab_woo_wrapper_start', 5 );

/**
 * Close the theme wrapper.
 */
function aspire_lab_woo_wrapper_end(): void {
	echo '</div>';
}
add_action( 'woocommerce_after_main_content', 'aspire_lab_woo_wrapper_end', 50 );

/**
 * Keep the masthead cart counter in sync with WooCommerce's fragment API.
 *
 * @param array<string,string> $fragments Fragments.
 * @return array<string,string>
 */
function aspire_lab_cart_fragment( array $fragments ): array {
	$count = 0;
	if ( function_exists( 'WC' ) && WC()->cart instanceof WC_Cart ) {
		$count = (int) WC()->cart->get_cart_contents_count();
	}

	$fragments['[data-aspire-cart-count]'] = sprintf(
		'<span class="aspire-masthead__count" data-aspire-cart-count>%d</span>',
		$count
	);

	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'aspire_lab_cart_fragment' );

/**
 * Show verified clinical facts + Home Sampling state on the single product page.
 *
 * The value comes from Aspire_WC_Fields::is_home_sampling_eligible(); the theme
 * never derives eligibility itself and never writes the meta.
 */
function aspire_lab_single_product_facts(): void {
	global $product;

	if ( ! $product instanceof WC_Product ) {
		return;
	}

	$facts = Aspire_Lab_Data_Catalog::product_facts( $product );
	if ( ! empty( $facts ) ) {
		aspire_lab_fact_list( $facts, 'aspire-facts aspire-facts--product' );
	}

	aspire_lab_home_sampling_badge( $product );
}
add_action( 'woocommerce_single_product_summary', 'aspire_lab_single_product_facts', 25 );
