<?php
/**
 * Fallback template.
 *
 * @package Aspire_Lab
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<div class="aspire-container aspire-archive">
	<?php if ( have_posts() ) : ?>
		<h1 class="aspire-archive__title">
			<?php
			if ( is_search() ) {
				printf(
					/* translators: %s: search query. */
					esc_html__( 'Search results for “%s”', 'aspire-lab' ),
					esc_html( get_search_query() )
				);
			} elseif ( is_archive() ) {
				the_archive_title();
			} else {
				esc_html_e( 'Latest', 'aspire-lab' );
			}
			?>
		</h1>

		<ul class="aspire-grid aspire-grid--posts">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<li class="aspire-card">
					<div class="aspire-card__body">
						<h2 class="aspire-card__title">
							<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
						</h2>
						<p class="aspire-card__excerpt"><?php echo esc_html( aspire_lab_excerpt( get_the_excerpt(), 30 ) ); ?></p>
					</div>
				</li>
			<?php endwhile; ?>
		</ul>

		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<h1 class="aspire-archive__title"><?php esc_html_e( 'Nothing found', 'aspire-lab' ); ?></h1>
		<?php aspire_lab_empty_state( __( 'No content matches this request yet.', 'aspire-lab' ) ); ?>
		<?php get_search_form(); ?>
	<?php endif; ?>
</div>
<?php
get_footer();
