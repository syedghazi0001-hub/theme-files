<?php
/**
 * Department/service shelf built from real WooCommerce product categories.
 * Our Services uses an editable left image and continuously moving service cards.
 *
 * @package Aspire_Lab
 * @var array $args { heading, intro, limit, layout, autoplay, scope, show_filters, side_image_id, side_image_url, side_image_alt }
 */
declare( strict_types=1 );
if ( ! defined( 'ABSPATH' ) ) { exit; }
$args = isset( $args ) && is_array( $args ) ? $args : array();
$heading = isset( $args['heading'] ) ? (string) $args['heading'] : __( 'Departments', 'aspire-lab' );
$intro = isset( $args['intro'] ) ? (string) $args['intro'] : '';
$limit = isset( $args['limit'] ) ? max( 1, min( 48, (int) $args['limit'] ) ) : 12;
$layout = isset( $args['layout'] ) ? (string) $args['layout'] : 'rail';
$autoplay = isset( $args['autoplay'] ) && 'yes' === (string) $args['autoplay'];
$scope = isset( $args['scope'] ) ? (string) $args['scope'] : 'lab';
$filters = ! empty( $args['show_filters'] );
$feature_services = 'Our Services' === trim( $heading ) && in_array( $layout, array( 'rail', 'marquee' ), true );
$departments = 'imaging' === $scope ? Aspire_Lab_Data_Catalog::imaging_departments() : Aspire_Lab_Data_Catalog::lab_departments();
if ( 'Our Services' !== $heading ) { $departments = array_slice( $departments, 0, $limit ); }
if ( empty( $departments ) ) { return; }
$side_image_id = absint( $args['side_image_id'] ?? 0 );
$side_image_url = esc_url( (string) ( $args['side_image_url'] ?? '' ) );
if ( '' === $side_image_url && ! $side_image_id ) { $side_image_url = ASPIRE_LAB_URL . '/assets/img/aspire-why-sample.webp'; }
$side_image_alt = sanitize_text_field( (string) ( $args['side_image_alt'] ?? __( 'Patient receiving a clinical blood test', 'aspire-lab' ) ) );
$can_loop = count( $departments ) > 1;
?>
<section class="aspire-section aspire-rail<?php echo $feature_services ? ' aspire-rail--services-feature' : ''; ?>"<?php echo 'Our Services' === $heading ? ' id="lab-tests"' : ''; ?>>
	<div class="aspire-container">
		<?php if ( '' !== trim( $heading ) || '' !== trim( $intro ) ) : ?>
			<div class="aspire-section__head">
				<?php aspire_lab_section_heading( '', $heading, $intro ); ?>
				<?php if ( $filters ) : ?>
					<a class="aspire-link aspire-all-services-button" href="<?php echo esc_url( aspire_lab_all_services_url() ); ?>"><?php esc_html_e( 'All services', 'aspire-lab' ); ?> <span aria-hidden="true">→</span></a>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<?php if ( $feature_services ) : ?>
			<div class="aspire-services-feature">
				<figure class="aspire-services-feature__image">
					<?php if ( $side_image_id ) : ?>
						<?php echo wp_get_attachment_image( $side_image_id, 'large', false, array( 'alt' => $side_image_alt, 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
					<?php else : ?>
						<img src="<?php echo esc_url( $side_image_url ); ?>" alt="<?php echo esc_attr( $side_image_alt ); ?>" loading="lazy" decoding="async" />
					<?php endif; ?>
				</figure>
				<div class="aspire-services-marquee<?php echo $can_loop ? ' is-moving' : ' is-static'; ?>" role="region" aria-label="<?php esc_attr_e( 'Aspire services', 'aspire-lab' ); ?>">
					<div class="aspire-services-marquee__viewport">
						<div class="aspire-services-marquee__track">
							<?php for ( $group = 0; $group < ( $can_loop ? 2 : 1 ); $group++ ) : ?>
								<ul class="aspire-services-marquee__group"<?php echo 1 === $group ? ' aria-hidden="true"' : ''; ?>>
									<?php foreach ( $departments as $department ) : ?>
										<?php get_template_part( 'template-parts/sections/department-card', null, array( 'department' => $department, 'duplicate' => 1 === $group ) ); ?>
									<?php endforeach; ?>
								</ul>
							<?php endfor; ?>
						</div>
					</div>
				</div>
			</div>
		<?php elseif ( 'grid' === $layout ) : ?>
			<ul class="aspire-grid aspire-grid--departments">
				<?php foreach ( $departments as $department ) : ?><?php get_template_part( 'template-parts/sections/department-card', null, array( 'department' => $department ) ); ?><?php endforeach; ?>
			</ul>
		<?php else : ?>
			<?php aspire_lab_carousel_open( __( 'Departments', 'aspire-lab' ), $autoplay ); ?>
			<ul class="aspire-carousel__track aspire-rail__track">
				<?php foreach ( $departments as $department ) : ?><?php get_template_part( 'template-parts/sections/department-card', null, array( 'department' => $department ) ); ?><?php endforeach; ?>
			</ul>
			<?php aspire_lab_carousel_close(); ?>
		<?php endif; ?>
	</div>
</section>
