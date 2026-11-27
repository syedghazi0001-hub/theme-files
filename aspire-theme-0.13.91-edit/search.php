<?php
/**
 * Search results: real products first, then real posts/pages.
 *
 * @package Aspire_Lab
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$aspire_term = trim( (string) get_search_query() );
if ( '' === $aspire_term ) {
	wp_safe_redirect( home_url( '/' ), 302 );
	exit;
}
get_header();
?>
<div class="aspire-container aspire-archive">
	<h1 class="aspire-archive__title">
		<?php
		printf(
			/* translators: %s: search query. */
			esc_html__( 'Results for “%s”', 'aspire-lab' ),
			esc_html( $aspire_term )
		);
		?>
	</h1>

	<?php if ( '' !== $aspire_term ) : ?>
		<?php $aspire_matches = Aspire_Lab_Data_Catalog::products( array( 'limit' => 12, 's' => $aspire_term ) ); ?>
		<?php if ( ! empty( $aspire_matches ) ) : ?>
			<section class="aspire-section" aria-labelledby="aspire-search-tests">
				<h2 class="aspire-section__title" id="aspire-search-tests"><?php esc_html_e( 'Matching tests, services and packages', 'aspire-lab' ); ?></h2>
				<?php aspire_lab_product_grid( $aspire_matches ); ?>
			</section>
		<?php endif; ?>
	<?php endif; ?>

	<?php if ( have_posts() ) : ?>
		<ul class="aspire-grid aspire-grid--posts">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<li class="aspire-card">
					<div class="aspire-card__body">
						<h2 class="aspire-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<p class="aspire-card__excerpt"><?php echo esc_html( aspire_lab_excerpt( get_the_excerpt(), 28 ) ); ?></p>
					</div>
				</li>
			<?php endwhile; ?>
		</ul>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<?php aspire_lab_empty_state( __( 'No pages or posts match this search.', 'aspire-lab' ) ); ?>
	<?php endif; ?>
</div>
<?php
get_footer();
