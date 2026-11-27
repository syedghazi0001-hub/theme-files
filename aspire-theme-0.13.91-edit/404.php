<?php
/**
 * Not found.
 *
 * @package Aspire_Lab
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<div class="aspire-container aspire-archive aspire-404">
	<h1 class="aspire-archive__title"><?php esc_html_e( 'Page not found', 'aspire-lab' ); ?></h1>
	<?php aspire_lab_empty_state( __( 'That address does not exist on this site.', 'aspire-lab' ) ); ?>
	<p><a class="aspire-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to home', 'aspire-lab' ); ?></a></p>
</div>
<?php
get_footer();
