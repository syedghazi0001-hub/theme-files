<?php
/**
 * Site header — rebuilt from the owner's Figma/HTML design (0.9.0).
 *
 * Three rows, exactly as designed:
 *
 *   1. TOP BAR      thin, grey      address · hours · emergency · email | reports · socials
 *   2. MAIN HEADER  white, tall     [logo]                          phone · search · cart
 *   3. NAVBAR       red band        the primary menu, active item in a black pill
 *
 * The design came from an HTML file the owner supplied; every measurement
 * (paddings, gaps, font sizes, radii, colours) is taken from that file. The only
 * things this file does NOT take from it are the parts that would break the site:
 *
 *  - data is real: address, hours, email, phone, report link, categories, cart
 *    count all come from Customize / Core / WooCommerce, never hard-coded;
 *  - the logo is the uploaded/Site-Identity logo (with the drawn "A" mark as a
 *    fallback), so replacing it is one Customize click;
 *  - every href is a real destination — no `#`;
 *  - the nav is the theme's single navigation source, so the Services dropdown,
 *    the mobile panel and the "new category appears automatically" behaviour all
 *    keep working;
 *  - the search form is a real product search, and the cart shows the live count;
 *  - mobile: the top bar collapses to two items, the search becomes an icon, the
 *    red band becomes the Menu button + panel.
 *
 * @package Aspire_Lab
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$opt = static function ( string $key, string $default = '' ): string {
	return aspire_lab_option( $key, $default );
};

$address   = $opt( 'aspire_lab_contact_address', (string) aspire_lab_default_address() );
$hours     = $opt( 'aspire_lab_utility_hours', (string) aspire_lab_default_hours() );
$emergency = $opt( 'aspire_lab_utility_emergency', (string) aspire_lab_default_emergency() );
$email     = $opt( 'aspire_lab_email', (string) aspire_lab_default_email() );
$phone     = $opt( 'aspire_lab_helpline', (string) aspire_lab_default_helpline() );
$reports   = $opt( 'aspire_lab_reports_url', (string) aspire_lab_default_reports_url() );
$wa        = aspire_lab_whatsapp_url();

$brand   = aspire_lab_site_name();
$logo    = function_exists( 'aspire_lab_brand_logo' ) ? aspire_lab_brand_logo() : array( 'url' => '', 'alt' => '' );
$home    = home_url( '/' );
$search_id = wp_unique_id( 'aspire-hdr-search-' );
$shop    = function_exists( 'wc_get_page_permalink' ) ? (string) wc_get_page_permalink( 'shop' ) : home_url( '/' );
$cart    = function_exists( 'wc_get_cart_url' ) ? (string) wc_get_cart_url() : '';
$count   = function_exists( 'WC' ) && WC()->cart instanceof WC_Cart ? (int) WC()->cart->get_cart_contents_count() : 0;
$socials = function_exists( 'aspire_lab_social_links' ) ? (array) aspire_lab_social_links() : array();

// Sticky header is opt-in: Customize → Aspire Shell → "Sticky header".
$sticky = 'yes' === aspire_lab_option( 'aspire_lab_sticky_header', 'no' );
?>
<header class="aspire-hdr<?php echo $sticky ? ' aspire-hdr--sticky' : ''; ?>" data-aspire-hdr>

	<!-- 1. TOP BAR ------------------------------------------------------- -->
	<div class="aspire-hdr__top">
		<div class="aspire-hdr__top-left">
			<?php if ( '' !== $address ) : ?>
				<span class="aspire-hdr__topitem">
					<?php echo aspire_lab_icon( 'pin', 12 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<?php echo esc_html( $address ); ?>
				</span>
				<span class="aspire-hdr__sep" aria-hidden="true">|</span>
			<?php endif; ?>

			<?php if ( '' !== $hours ) : ?>
				<span class="aspire-hdr__topitem">
					<?php echo aspire_lab_icon( 'clock', 12 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<?php echo esc_html( $hours ); ?>
				</span>
			<?php endif; ?>

			<?php if ( '' !== $emergency ) : ?>
				<span class="aspire-hdr__emergency"><?php echo esc_html( $emergency ); ?></span>
			<?php endif; ?>

			<?php if ( '' !== $email ) : ?>
				<span class="aspire-hdr__topitem aspire-hdr__topitem--email">
					<?php echo aspire_lab_svg( 'mail', 12 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<a href="<?php echo esc_url( 'mailto:' . $email ); ?>"><?php echo esc_html( $email ); ?></a>
				</span>
			<?php endif; ?>
		</div>

		<div class="aspire-hdr__top-right">
			<?php if ( '' !== $reports ) : ?>
				<a class="aspire-hdr__report" href="<?php echo esc_url( $reports ); ?>" target="_blank" rel="noopener">
					<?php echo aspire_lab_svg( 'report', 12 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<?php esc_html_e( 'Patient Reports', 'aspire-lab' ); ?>
				</a>
			<?php endif; ?>

			<?php if ( ! empty( $socials ) ) : ?>
				<ul class="aspire-hdr__social">
					<?php foreach ( $socials as $network => $link ) : ?>
						<?php if ( '' === trim( (string) $link ) ) { continue; } ?>
						<li>
							<a href="<?php echo esc_url( (string) $link ); ?>" target="_blank" rel="noopener"
								aria-label="<?php echo esc_attr( ucfirst( (string) $network ) ); ?>">
								<?php echo aspire_lab_svg( (string) $network, 13 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>
	</div>

	<!-- 2. MAIN HEADER ---------------------------------------------------- -->
	<div class="aspire-hdr__main">
		<a class="aspire-hdr__logo" href="<?php echo esc_url( $home ); ?>" rel="home">
			<?php if ( '' !== (string) $logo['url'] ) : ?>
				<img src="<?php echo esc_url( (string) $logo['url'] ); ?>"
					alt="<?php echo esc_attr( '' !== (string) $logo['alt'] ? (string) $logo['alt'] : $brand ); ?>"
					class="aspire-hdr__logoimg" decoding="async" />
			<?php else : ?>
				<span class="aspire-hdr__mark" aria-hidden="true">
					<svg viewBox="0 0 100 90" fill="none" xmlns="http://www.w3.org/2000/svg" focusable="false">
						<path d="M10 80 L40 10 L58 10 L28 80 Z" fill="#111"/>
						<path d="M43 10 L58 10 L82 65 L65 65 Z" fill="#d9141d"/>
						<polygon points="48,30 53,42 66,42 55,50 59,62 48,54 37,62 41,50 30,42 43,42" fill="#fff"/>
					</svg>
				</span>
				<span class="aspire-hdr__wordmark">
					<span class="aspire-hdr__wordmark-main">Aspire<span>LahoreLab</span></span>
					<span class="aspire-hdr__wordmark-sub"><?php esc_html_e( '& Diagnostic Center', 'aspire-lab' ); ?></span>
				</span>
			<?php endif; ?>
		</a>

		<div class="aspire-hdr__actions">
			<?php if ( '' !== $phone ) : ?>
				<a class="aspire-hdr__contact" href="<?php echo esc_url( '' !== $wa ? $wa : aspire_lab_tel_href( $phone ) ); ?>"
					<?php echo '' !== $wa ? 'target="_blank" rel="noopener"' : ''; ?>>
					<span class="aspire-hdr__phone-icon"><?php echo aspire_lab_icon( 'phone', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<span class="aspire-hdr__contact-info">
						<span class="aspire-hdr__contact-label"><?php esc_html_e( '24/7 Home Sampling', 'aspire-lab' ); ?></span>
						<span class="aspire-hdr__contact-number"><?php echo esc_html( $phone ); ?></span>
					</span>
				</a>
			<?php endif; ?>

			<form class="aspire-hdr__search" role="search" method="get" action="<?php echo esc_url( $home ); ?>">
				<label class="screen-reader-text" for="<?php echo esc_attr( $search_id ); ?>"><?php esc_html_e( 'Search the Aspire website', 'aspire-lab' ); ?></label>
				<button class="aspire-hdr__search-btn" type="submit">
					<span class="screen-reader-text"><?php esc_html_e( 'Search', 'aspire-lab' ); ?></span>
					<?php echo aspire_lab_svg( 'search', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</button>
				<input id="<?php echo esc_attr( $search_id ); ?>" type="search" name="s" placeholder="<?php esc_attr_e( 'Search tests, services, branches…', 'aspire-lab' ); ?>" required />
			</form>

			<?php if ( '' !== $cart ) : ?>
				<a class="aspire-hdr__cart" href="<?php echo esc_url( $cart ); ?>">
					<?php echo aspire_lab_svg( 'cart', 26 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span class="aspire-hdr__cart-badge" data-aspire-cart-count><?php echo esc_html( (string) $count ); ?></span>
					<span class="screen-reader-text"><?php esc_html_e( 'Cart', 'aspire-lab' ); ?></span>
				</a>
			<?php endif; ?>
		</div>
	</div>

	<!-- 3. NAVBAR -------------------------------------------------------- -->
	<?php aspire_lab_render_nav( array( 'class' => 'aspire-hdr__nav aspire-nav', 'inner' => 'aspire-hdr__navinner' ) ); ?>

</header>
