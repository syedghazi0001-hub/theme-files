<?php
/**
 * Collection centres archive (real `aspire_branch` records).
 *
 * @package Aspire_Lab
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$aspire_branches = Aspire_Lab_Data_Branches::active( 0 );
$aspire_query    = isset( $_GET['q'] ) ? sanitize_text_field( wp_unslash( (string) $_GET['q'] ) ) : '';
$aspire_city     = isset( $_GET['city'] ) ? sanitize_text_field( wp_unslash( (string) $_GET['city'] ) ) : '';
if ( '' !== $aspire_query || '' !== $aspire_city ) {
	$aspire_branches = array_values(
		array_filter(
			$aspire_branches,
			static function ( array $branch ) use ( $aspire_query, $aspire_city ): bool {
				if ( '' !== $aspire_city && strcasecmp( trim( (string) ( $branch['city'] ?? '' ) ), $aspire_city ) !== 0 ) { return false; }
				if ( '' === $aspire_query ) { return true; }
				$needle = function_exists( 'mb_strtolower' ) ? mb_strtolower( $aspire_query, 'UTF-8' ) : strtolower( $aspire_query );
				$haystack = implode( ' ', array_map( 'strval', array_intersect_key( $branch, array_flip( array( 'title', 'city', 'address', 'phone', 'timings' ) ) ) ) );
				$haystack = function_exists( 'mb_strtolower' ) ? mb_strtolower( $haystack, 'UTF-8' ) : strtolower( $haystack );
				return false !== strpos( $haystack, $needle );
			}
		)
	);
}
?>
<div class="aspire-container aspire-archive aspire-branch-directory">
	<header class="aspire-branch-directory__title-banner aspire-title--branches">
		<div class="aspire-branch-directory__title-copy"><p class="aspire-section__eyebrow"><span></span><?php esc_html_e( 'FIND YOUR NEAREST CENTRE', 'aspire-lab' ); ?></p><h1 class="aspire-archive__title"><?php post_type_archive_title(); ?></h1></div>
	</header>
	<p class="aspire-branch-directory__intro"><strong><?php esc_html_e( 'Find a convenient Aspire collection centre.', 'aspire-lab' ); ?></strong> <?php esc_html_e( 'Search by branch name or city to check available locations, contact details and directions before your visit.', 'aspire-lab' ); ?></p>
	<form class="aspire-branch-search aspire-branch-search--directory" action="<?php echo esc_url( get_post_type_archive_link( 'aspire_branch' ) ); ?>" method="get" role="search">
			<label class="screen-reader-text" for="aspire-directory-query"><?php esc_html_e( 'Search branches and cities', 'aspire-lab' ); ?></label>
			<input id="aspire-directory-query" type="search" name="q" value="<?php echo esc_attr( $aspire_query ); ?>" placeholder="<?php esc_attr_e( 'Search branches or cities…', 'aspire-lab' ); ?>" autocomplete="off" />
			<label class="screen-reader-text" for="aspire-directory-city"><?php esc_html_e( 'Filter by city', 'aspire-lab' ); ?></label>
			<select id="aspire-directory-city" name="city" aria-label="<?php esc_attr_e( 'Choose a city', 'aspire-lab' ); ?>">
				<option value=""><?php esc_html_e( 'All cities', 'aspire-lab' ); ?></option>
				<?php foreach ( Aspire_Lab_Data_Branches::cities() as $aspire_filter_city ) : ?><option value="<?php echo esc_attr( $aspire_filter_city ); ?>" <?php selected( $aspire_city, $aspire_filter_city ); ?>><?php echo esc_html( $aspire_filter_city ); ?></option><?php endforeach; ?>
			</select>
			<button type="submit"><?php echo aspire_lab_icon( 'search', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?><span><?php esc_html_e( 'Search', 'aspire-lab' ); ?></span></button>
	</form>
	<p class="aspire-branch-directory__count" aria-live="polite"><?php echo esc_html( sprintf( _n( '%s centre found', '%s centres found', count( $aspire_branches ), 'aspire-lab' ), number_format_i18n( count( $aspire_branches ) ) ) ); ?><?php if ( '' !== $aspire_query ) : ?> <span><?php echo esc_html( sprintf( __( 'for “%s”', 'aspire-lab' ), $aspire_query ) ); ?></span><?php endif; ?><?php if ( '' !== $aspire_city ) : ?> <span><?php echo esc_html( sprintf( __( 'in %s', 'aspire-lab' ), $aspire_city ) ); ?></span><?php endif; ?></p>

	<?php if ( ! empty( $aspire_branches ) ) : ?>
		<ul class="aspire-grid aspire-grid--branches">
			<?php foreach ( $aspire_branches as $aspire_branch ) : ?>
				<?php get_template_part( 'template-parts/sections/branch-card', null, array( 'branch' => $aspire_branch ) ); ?>
			<?php endforeach; ?>
		</ul>
	<?php else : ?>
		<div class="aspire-branch-directory__empty" role="status"><span aria-hidden="true">⌕</span><h2><?php esc_html_e( 'No matching centres', 'aspire-lab' ); ?></h2><p><?php esc_html_e( 'Try another branch name or city, or browse every active location.', 'aspire-lab' ); ?></p><a class="aspire-button aspire-button--sm" href="<?php echo esc_url( get_post_type_archive_link( 'aspire_branch' ) ); ?>"><?php esc_html_e( 'View all branches', 'aspire-lab' ); ?></a></div>
	<?php endif; ?>
</div>
<?php
get_footer();
