<?php
/**
 * Catalogue search + category switch.
 *
 * Sits above the section's own grid on the catalogue screens (All services,
 * department pages, Health Cards, Health Packages) so a visitor can either type
 * what they need or jump straight to a category.
 *
 * The form is a plain GET form to the shop/search results — no AJAX, nothing to
 * break, and it keeps working with a keyboard only.
 *
 * @package Aspire_Lab
 *
 * @var array $args { department }
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$args       = isset( $args ) && is_array( $args ) ? $args : array();
$department = isset( $args['department'] ) ? sanitize_title( (string) $args['department'] ) : '';

$single_services_page = is_page( 'services' );
$action = $single_services_page ? aspire_lab_services_url() : ( function_exists( 'wc_get_page_permalink' ) ? (string) wc_get_page_permalink( 'shop' ) : '' );
if ( '' === $action ) {
	$action = home_url( '/' );
}

$input_id = wp_unique_id( 'aspire-cat-search-' );
$current_search = $single_services_page && isset( $_GET['aspire_search'] ) && is_string( $_GET['aspire_search'] ) ? sanitize_text_field( wp_unslash( $_GET['aspire_search'] ) ) : get_search_query();
?>
<form class="aspire-catsearch" role="search" method="get" action="<?php echo esc_url( $action ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $input_id ); ?>">
		<?php echo esc_html( $single_services_page ? __( 'Search lab tests and services', 'aspire-lab' ) : __( 'Search tests, packages and cards', 'aspire-lab' ) ); ?>
	</label>
	<span class="aspire-catsearch__icon"><?php echo aspire_lab_svg( 'search', 17 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></span>
	<input id="<?php echo esc_attr( $input_id ); ?>" type="search" name="<?php echo $single_services_page ? 'aspire_search' : 's'; ?>"
		value="<?php echo esc_attr( $current_search ); ?>"
		placeholder="<?php echo esc_attr( $single_services_page ? __( 'Search a lab test…', 'aspire-lab' ) : __( 'Search a test, a package or a card…', 'aspire-lab' ) ); ?>" />
	<?php if ( $single_services_page ) : ?>
		<?php if ( '' !== $department ) : ?><input type="hidden" name="aspire_category" value="<?php echo esc_attr( $department ); ?>" /><?php endif; ?>
	<?php else : ?>
		<input type="hidden" name="post_type" value="product" />
		<?php if ( '' !== $department ) : ?><input type="hidden" name="product_cat" value="<?php echo esc_attr( $department ); ?>" /><?php endif; ?>
	<?php endif; ?>
	<button type="submit" class="aspire-btn aspire-btn--sm"><?php esc_html_e( 'Search', 'aspire-lab' ); ?></button>
</form>
