<?php
/** Why Choose Aspire slider, adapted from the owner's supplied HTML reference. @package Aspire_Lab */
declare( strict_types=1 );
if ( ! defined( 'ABSPATH' ) ) { exit; }
$slides = array(
	array( 'eyebrow' => __( 'ASPIRE LOCATIONS', 'aspire-lab' ), 'title' => __( 'Find a nearby branch', 'aspire-lab' ), 'copy' => __( 'Explore Aspire’s published branches, compare location details, and choose a centre that suits your visit.', 'aspire-lab' ), 'note' => __( 'Branch information is managed by Aspire.', 'aspire-lab' ), 'image' => 'aspire-why-lab.webp', 'alt' => __( 'Receptionist assisting visitors at a modern healthcare reception', 'aspire-lab' ) ),
	array( 'eyebrow' => __( 'COLLECTION OPTIONS', 'aspire-lab' ), 'title' => __( 'Home sample collection', 'aspire-lab' ), 'copy' => __( 'Ask your nearby Aspire branch about home sample collection for eligible tests where the service is available.', 'aspire-lab' ), 'note' => __( 'Availability depends on the test and location.', 'aspire-lab' ), 'image' => 'aspire-why-sample.webp', 'alt' => __( 'Nurse collecting a blood sample from a patient in a clinic', 'aspire-lab' ) ),
	array( 'eyebrow' => __( 'ONLINE SERVICES', 'aspire-lab' ), 'title' => __( 'Online services in one place', 'aspire-lab' ), 'copy' => __( 'Browse tests, Health Cards, and available packages, review their details, and submit a booking request online.', 'aspire-lab' ), 'note' => __( 'Follow the booking hand-off shown on the site to complete your request.', 'aspire-lab' ), 'image' => 'aspire-why-online.webp', 'alt' => __( 'Doctor using a phone and tablet for an online consultation', 'aspire-lab' ) ),
);
?>
<section class="aspire-section aspire-why-feature" id="why-aspire">
	<div class="aspire-container aspire-why-feature__intro">
		<p class="aspire-catalogue-index__eyebrow"><span></span><?php esc_html_e( 'WHY CHOOSE ASPIRE', 'aspire-lab' ); ?></p>
		<h2><?php esc_html_e( 'Why Choose Aspire', 'aspire-lab' ); ?></h2>
		<p><?php esc_html_e( 'Thoughtful access to diagnostic care, clear information, and Aspire locations.', 'aspire-lab' ); ?></p>
	</div>
	<section class="aspire-feature" data-autoplay="5000" aria-roledescription="carousel" aria-label="Feature highlights" tabindex="0">
		<div class="aspire-feature__stage">
			<?php foreach ( $slides as $index => $slide ) : ?>
				<article class="aspire-feature__slide<?php echo 0 === $index ? ' is-active' : ''; ?>" aria-roledescription="slide" aria-label="<?php echo esc_attr( ( $index + 1 ) . ' of ' . count( $slides ) ); ?>">
					<div class="aspire-feature__copy">
						<span class="aspire-feature__eyebrow"><?php echo esc_html( $slide['eyebrow'] ); ?></span>
						<h3 class="aspire-feature__title"><?php echo esc_html( $slide['title'] ); ?></h3>
						<p class="aspire-feature__desc"><?php echo esc_html( $slide['copy'] ); ?></p>
						<p class="aspire-feature__note"><?php echo esc_html( $slide['note'] ); ?></p>
					</div>
					<figure class="aspire-feature__media"><img src="<?php echo esc_url( ASPIRE_LAB_URL . '/assets/img/' . $slide['image'] ); ?>" alt="<?php echo esc_attr( $slide['alt'] ); ?>" width="1400" height="933" loading="<?php echo 0 === $index ? 'eager' : 'lazy'; ?>" decoding="async" /></figure>
				</article>
			<?php endforeach; ?>
		</div>
		<nav class="aspire-feature__dots" aria-label="<?php esc_attr_e( 'Choose slide', 'aspire-lab' ); ?>"></nav>
	</section>
</section>
