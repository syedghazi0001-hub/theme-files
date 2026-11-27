<?php
/**
 * Catalogue section — real WooCommerce products, split by category.
 *
 * `source` decides which slice of the catalogue is shown:
 *   tests     — every published product that is not a card, a package or imaging
 *   packages  — the Health Packages category
 *   cards     — the Health Cards category
 *   imaging   — the radiology / imaging categories
 *   all       — everything published
 *
 * `department` narrows the slice to one real `product_cat` slug, and
 * `show_filters` adds the category filter bar so a visitor can re-cut the list
 * in place instead of hunting through the nav.
 *
 * @package Aspire_Lab
 *
 * @var array $args {
 *     heading, intro, source, department, limit, columns, layout,
 *     view_all, show_filters, filter_buckets, empty_message
 * }
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$args       = isset( $args ) && is_array( $args ) ? $args : array();
$source     = isset( $args['source'] ) ? (string) $args['source'] : 'tests';
$single_services_page = is_page( 'services' );
// Imaging stays available through the catalogue controls; do not add separate
// Radiology and Ultrasound shelves below the Home shortcuts.
if ( is_front_page() && 'imaging' === $source && in_array( (string) ( $args['department'] ?? '' ), array( 'radiology', 'ultrasound' ), true ) ) { return; }
$department = isset( $args['department'] ) ? sanitize_title( (string) $args['department'] ) : '';
$search = isset( $args['search'] ) ? sanitize_text_field( (string) $args['search'] ) : ( function_exists( 'get_search_query' ) ? sanitize_text_field( (string) get_search_query() ) : '' );
if ( $single_services_page ) {
	$department = isset( $_GET['aspire_category'] ) && is_string( $_GET['aspire_category'] ) ? sanitize_title( wp_unslash( $_GET['aspire_category'] ) ) : '';
	$search = isset( $_GET['aspire_search'] ) && is_string( $_GET['aspire_search'] ) ? sanitize_text_field( wp_unslash( $_GET['aspire_search'] ) ) : '';
}
$limit      = isset( $args['limit'] ) ? max( 1, min( 300, (int) $args['limit'] ) ) : 8;
$heading    = isset( $args['heading'] ) ? (string) $args['heading'] : '';
$intro      = isset( $args['intro'] ) ? (string) $args['intro'] : '';
if ( $single_services_page ) { $heading = ''; $intro = ''; }
$columns    = isset( $args['columns'] ) ? max( 1, min( 4, (int) $args['columns'] ) ) : 3;
$layout     = isset( $args['layout'] ) ? (string) $args['layout'] : 'grid';
$scope      = isset( $args['scope'] ) ? (string) $args['scope'] : 'lab';
$show_search = ! empty( $args['show_search'] ) && 'no' !== (string) $args['show_search'];
$view_all   = aspire_lab_url( $args['view_all'] ?? '' );
$filters    = ! isset( $args['show_filters'] ) || 'yes' === (string) $args['show_filters'];
if ( $single_services_page ) { $source = 'tests'; $layout = 'grid'; $scope = 'all'; $limit = 300; $show_search = true; $filters = true; }
$f_buckets  = ! empty( $args['filter_buckets'] );
$empty_msg  = isset( $args['empty_message'] ) ? (string) $args['empty_message'] : '';
// A stable id so the Home tabs can jump straight to this shelf.
$anchor     = isset( $args['anchor'] ) ? sanitize_title( (string) $args['anchor'] ) : '';

switch ( $source ) {
	case 'cards':
		$products = Aspire_Lab_Data_Catalog::bucket( 'cards', $limit );
		break;
	case 'packages':
		$products = Aspire_Lab_Data_Catalog::bucket( 'packages', $limit );
		break;
	case 'imaging':
		$products = Aspire_Lab_Data_Catalog::tests( $limit, $department, $search, 'imaging' );
		break;
	case 'all':
		$products = Aspire_Lab_Data_Catalog::products( array( 'limit' => $limit ) );
		break;
	default:
		$products = Aspire_Lab_Data_Catalog::tests( $limit, $department, $search, $scope );
		break;
}

// A section with no products, no heading and no filters has nothing to say.
if ( empty( $products ) && '' === trim( $heading ) && ! $filters ) {
	return;
}

// The filter bar belongs to the section that owns the whole category list. Cards
// and packages are single-category screens, so they never show department chips.
$filters = $filters && in_array( $source, array( 'tests', 'imaging', 'all' ), true );
$chips   = $filters ? aspire_lab_filter_chips( $department, $f_buckets ) : array();
?>
<section class="aspire-section aspire-catalogue aspire-catalogue--<?php echo esc_attr( $source ); ?>"<?php
	$aspire_id = '' !== $anchor ? $anchor : ( '' !== $department ? 'department-' . $department : '' );
	echo '' !== $aspire_id ? ' id="' . esc_attr( $aspire_id ) . '"' : '';
	?>>
	<div class="aspire-container">
		<?php if ( '' !== trim( $heading ) || '' !== trim( $intro ) || '' !== $view_all ) : ?>
			<div class="aspire-section__head">
				<?php aspire_lab_section_heading( aspire_lab_section_eyebrow( $source ), $heading, $intro ); ?>
				<?php if ( '' !== $view_all ) : ?>
					<a class="aspire-link" href="<?php echo esc_url( $view_all ); ?>"><?php esc_html_e( 'View all', 'aspire-lab' ); ?></a>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<?php if ( $show_search || ! empty( $chips ) ) : ?>
			<div class="aspire-catbar">
				<?php if ( $show_search ) : ?>
					<?php get_template_part( 'template-parts/sections/catalogue-search', null, array( 'department' => $department ) ); ?>
				<?php endif; ?>

				<?php if ( ! empty( $chips ) ) : ?>
					<nav class="aspire-filters" aria-label="<?php esc_attr_e( 'Filter by category', 'aspire-lab' ); ?>">
						<?php foreach ( $chips as $chip ) : ?>
							<a class="<?php echo ! empty( $chip['active'] ) ? 'is-active' : ''; ?>"
								href="<?php echo esc_url( (string) $chip['url'] ); ?>"
								<?php echo ! empty( $chip['active'] ) ? 'aria-current="page"' : ''; ?>>
								<?php echo esc_html( (string) $chip['label'] ); ?>
								<?php if ( (int) $chip['count'] > 0 ) : ?>
									<span data-aspire-count="<?php echo esc_attr( (string) (int) $chip['count'] ); ?>"><?php echo esc_html( (string) (int) $chip['count'] ); ?></span>
								<?php endif; ?>
							</a>
						<?php endforeach; ?>
					</nav>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<?php if ( empty( $products ) ) : ?>
			<?php
			aspire_lab_empty_state(
				'' !== $empty_msg
					? $empty_msg
					: __( 'Nothing is published in this category yet. As soon as the record is added in WooCommerce it appears here automatically.', 'aspire-lab' )
			);
			?>
		<?php elseif ( 'row' === $layout ) : ?>
			<?php aspire_lab_product_row( $products, '' !== trim( $heading ) ? $heading : __( 'Catalogue', 'aspire-lab' ) ); ?>
		<?php elseif ( 'carousel' === $layout ) : ?>
			<?php aspire_lab_carousel_open( '' !== trim( $heading ) ? $heading : __( 'Catalogue', 'aspire-lab' ), false ); ?>
			<?php aspire_lab_product_grid( $products, '', true, $columns ); ?>
			<?php aspire_lab_carousel_close(); ?>
		<?php else : ?>
			<?php aspire_lab_product_grid( $products, '', false, $columns ); ?>
		<?php endif; ?>
	</div>
</section>
