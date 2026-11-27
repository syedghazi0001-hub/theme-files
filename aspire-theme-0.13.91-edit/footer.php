<?php
/** Premium four-column footer, inspired by the live ALDC reference. @package Aspire_Lab */
declare( strict_types=1 );
if ( ! defined( 'ABSPATH' ) ) { exit; }

$branches = class_exists( 'Aspire_Lab_Data_Branches' ) ? Aspire_Lab_Data_Branches::active( 0 ) : array();
$primary  = isset( $branches[0] ) && is_array( $branches[0] ) ? $branches[0] : array();
$address  = trim( (string) ( $primary['address'] ?? '' ) );
$address  = '' !== $address ? $address : aspire_lab_default_address();
$phone    = trim( (string) ( $primary['phone'] ?? '' ) );
$phone    = '' !== $phone ? $phone : aspire_lab_option( 'aspire_lab_helpline', aspire_lab_default_helpline() );
$timings  = trim( (string) ( $primary['timings'] ?? '' ) );
$email    = aspire_lab_option( 'aspire_lab_email', '' );
$logo     = aspire_lab_brand_logo();
$reports  = aspire_lab_option( 'aspire_lab_reports_url', aspire_lab_default_reports_url() );
$map_url  = 'https://www.google.com/maps?q=' . rawurlencode( $address ) . '&output=embed';
$quick = array(
	__( 'Home', 'aspire-lab' ) => home_url( '/' ),
	__( 'About Us', 'aspire-lab' ) => aspire_lab_page_url( 'about-us' ),
	__( 'Services', 'aspire-lab' ) => aspire_lab_page_url( 'services' ),
	__( 'Departments', 'aspire-lab' ) => aspire_lab_page_url( 'departments' ),
	__( 'Health Packages', 'aspire-lab' ) => aspire_lab_page_url( 'health-packages' ),
	__( 'Test Directory', 'aspire-lab' ) => aspire_lab_all_services_url(),
	__( 'Collection Centres', 'aspire-lab' ) => aspire_lab_page_url( 'collection-centres' ),
	__( 'Contact Us', 'aspire-lab' ) => aspire_lab_page_url( 'contact-us' ),
);
$policies = array(
	__( 'Privacy Policy', 'aspire-lab' ) => 'privacy-policy',
	__( 'Terms & Conditions', 'aspire-lab' ) => 'terms-conditions',
	__( 'Refund Policy', 'aspire-lab' ) => 'refund-policy',
	__( 'Home Sampling Policy', 'aspire-lab' ) => 'home-sampling-policy',
	__( 'FAQ', 'aspire-lab' ) => 'frequently-asked-questions',
	__( 'Disclaimer', 'aspire-lab' ) => 'disclaimer',
);
$resources = array(
	__( 'Online Reports', 'aspire-lab' ) => $reports,
	__( 'Home Sampling', 'aspire-lab' ) => aspire_lab_page_url( 'home-sampling' ),
	__( 'Book Appointment', 'aspire-lab' ) => aspire_lab_page_url( 'book-appointment' ),
	__( 'Test Preparation Guide', 'aspire-lab' ) => aspire_lab_page_url( 'test-preparation' ),
	__( 'Sample Collection Guide', 'aspire-lab' ) => aspire_lab_page_url( 'sample-collection-guide' ),
);
$licenses = class_exists( 'Aspire_Lab_Data_Licenses' ) ? Aspire_Lab_Data_Licenses::all( 6, true ) : array();
$socials  = aspire_lab_social_links();
?>
</main>
<footer class="aspire-footer-premium" role="contentinfo">
	<div class="aspire-footer-container">
		<div class="aspire-footer-columns">
			<div class="aspire-footer-col aspire-footer-col-brand">
				<a class="aspire-footer-logo-link" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( aspire_lab_site_name() . ' home' ); ?>">
					<img src="<?php echo esc_url( $logo['url'] ); ?>" alt="<?php echo esc_attr( $logo['alt'] ); ?>" width="<?php echo esc_attr( (string) $logo['width'] ); ?>" height="<?php echo esc_attr( (string) $logo['height'] ); ?>" loading="lazy" />
				</a>
				<p class="aspire-footer-desc"><?php esc_html_e( 'Thoughtful laboratory services, clear information and support for patients and healthcare professionals.', 'aspire-lab' ); ?></p>
				<div class="aspire-footer-ctas">
					<a class="aspire-footer-btn aspire-footer-btn-primary" href="<?php echo esc_url( aspire_lab_page_url( 'book-appointment' ) ?: home_url( '/contact-us/' ) ); ?>"><?php esc_html_e( 'Book Appointment', 'aspire-lab' ); ?></a>
					<a class="aspire-footer-btn aspire-footer-btn-secondary" href="<?php echo esc_url( aspire_lab_page_url( 'home-sampling' ) ?: home_url( '/contact-us/' ) ); ?>"><?php esc_html_e( 'Home Sampling', 'aspire-lab' ); ?></a>
				</div>
			</div>
			<nav class="aspire-footer-col" aria-label="<?php esc_attr_e( 'Quick links', 'aspire-lab' ); ?>">
				<h3 class="aspire-footer-heading"><?php esc_html_e( 'Quick Links', 'aspire-lab' ); ?></h3>
				<ul class="aspire-footer-links">
					<?php foreach ( $quick as $label => $url ) : if ( '' === (string) $url ) { continue; } ?>
						<li><a href="<?php echo esc_url( (string) $url ); ?>"><?php echo esc_html( $label ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</nav>
			<nav class="aspire-footer-col" aria-label="<?php esc_attr_e( 'Information and policies', 'aspire-lab' ); ?>">
				<h3 class="aspire-footer-heading"><?php esc_html_e( 'Information', 'aspire-lab' ); ?></h3>
				<ul class="aspire-footer-links">
					<?php foreach ( $policies as $label => $slug ) : $url = aspire_lab_page_url( $slug ); if ( '' === $url ) { continue; } ?>
						<li><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $label ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</nav>
			<div class="aspire-footer-col">
				<h3 class="aspire-footer-heading"><?php esc_html_e( 'Patient Resources', 'aspire-lab' ); ?></h3>
				<ul class="aspire-footer-links">
					<?php foreach ( $resources as $label => $url ) : if ( '' === (string) $url ) { continue; } ?>
						<li><a href="<?php echo esc_url( (string) $url ); ?>"<?php echo str_starts_with( (string) $url, 'http' ) && false === strpos( (string) $url, home_url() ) ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>><?php echo esc_html( $label ); ?></a></li>
					<?php endforeach; ?>
				</ul>
				<h3 class="aspire-footer-heading aspire-footer-heading-mt"><?php esc_html_e( 'Contact Information', 'aspire-lab' ); ?></h3>
				<div class="aspire-footer-contact">
					<div class="aspire-footer-contact-item"><span class="aspire-footer-contact-icon" aria-hidden="true">⌖</span><span><?php echo nl2br( esc_html( $address ) ); ?></span></div>
					<?php if ( '' !== $phone ) : ?><div class="aspire-footer-contact-item"><span class="aspire-footer-contact-icon" aria-hidden="true">☎</span><a href="<?php echo esc_url( aspire_lab_tel_href( $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a></div><?php endif; ?>
					<?php if ( '' !== $email ) : ?><div class="aspire-footer-contact-item"><span class="aspire-footer-contact-icon" aria-hidden="true">✉</span><a href="<?php echo esc_url( 'mailto:' . $email ); ?>"><?php echo esc_html( $email ); ?></a></div><?php endif; ?>
					<?php if ( '' !== $timings ) : ?><div class="aspire-footer-contact-item"><span class="aspire-footer-contact-icon" aria-hidden="true">◷</span><span><?php echo esc_html( $timings ); ?></span></div><?php endif; ?>
					<div class="aspire-footer-contact-item aspire-footer-emergency"><span class="aspire-footer-contact-icon" aria-hidden="true">＋</span><span><?php esc_html_e( 'For urgent or home-sampling enquiries, contact the laboratory to confirm availability.', 'aspire-lab' ); ?></span></div>
				</div>
			</div>
		</div>
		<div class="aspire-footer-map"><iframe src="<?php echo esc_url( $map_url ); ?>" title="<?php echo esc_attr( sprintf( __( 'Map to %s', 'aspire-lab' ), $address ) ); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe></div>
		<?php if ( ! empty( $licenses ) ) : ?>
			<div class="aspire-footer-certs" aria-label="<?php esc_attr_e( 'Published licences and accreditations', 'aspire-lab' ); ?>">
				<?php foreach ( $licenses as $license ) : ?><div class="aspire-footer-cert"><span class="aspire-footer-cert-badge"><?php echo esc_html( (string) $license['title'] ); ?></span><span class="aspire-footer-cert-label"><?php esc_html_e( 'Published record', 'aspire-lab' ); ?></span></div><?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
	<div class="aspire-footer-bottom">
		<div class="aspire-footer-container aspire-footer-bottom-inner">
			<p class="aspire-footer-bottom-left">© <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( aspire_lab_site_name() ); ?>. <?php esc_html_e( 'All rights reserved.', 'aspire-lab' ); ?></p>
			<div class="aspire-footer-bottom-center">
				<?php foreach ( array_slice( $policies, 0, 4, true ) as $label => $slug ) : $url = aspire_lab_page_url( $slug ); if ( '' === $url ) { continue; } ?><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $label ); ?></a><?php endforeach; ?>
			</div>
			<?php if ( ! empty( $socials ) ) : ?><ul class="aspire-footer-social"><?php foreach ( $socials as $network => $url ) : if ( '' === (string) $url ) { continue; } ?><li><a href="<?php echo esc_url( (string) $url ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( ucfirst( (string) $network ) ); ?>"><?php echo aspire_lab_svg( (string) $network, 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG icon. ?></a></li><?php endforeach; ?></ul><?php endif; ?>
		</div>
	</div>
</footer>
</div>
<?php get_template_part( 'template-parts/parts/float-whatsapp' ); wp_footer(); ?>
</body>
</html>
