<?php
/**
 * Masthead markup — shared by the Aspire Masthead widget and the theme shell, so
 * there is exactly one implementation.
 *
 * Brand: the official lockup ships with the theme (assets/img/aspire-logo.png).
 * A Customizer logo, or a logo set in the widget, always wins over it.
 *
 * @package Aspire_Lab
 *
 * The phone chip sits to the LEFT of the search box and is a WhatsApp deep link:
 * clicking it opens WhatsApp with the standard "where would you like to go?"
 * prompt. There is no separate "Help" control — this replaces it.
 *
 * @var array $args { logo, brand_text, tagline, phone_label, whatsapp_url, show_cart, show_account }
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$args = isset( $args ) && is_array( $args ) ? $args : array();

$logo      = aspire_lab_media( $args['logo'] ?? array() );
$brand     = isset( $args['brand_text'] ) && is_scalar( $args['brand_text'] ) ? trim( (string) $args['brand_text'] ) : '';
$tagline   = isset( $args['tagline'] ) && is_scalar( $args['tagline'] ) ? trim( (string) $args['tagline'] ) : '';
$phone     = isset( $args['phone_label'] ) && is_scalar( $args['phone_label'] ) ? trim( (string) $args['phone_label'] ) : '';
$wa_url    = aspire_lab_url( $args['whatsapp_url'] ?? '' );
$show_cart = ! isset( $args['show_cart'] ) || 'yes' === (string) $args['show_cart'];
$show_acc  = ! isset( $args['show_account'] ) || 'yes' === (string) $args['show_account'];
$search_id = wp_unique_id( 'aspire-search-' );

if ( '' === (string) $logo['url'] ) {
	$logo = aspire_lab_brand_logo();
}

if ( '' === $brand ) {
	$brand = aspire_lab_site_name();
}
if ( '' === $phone ) {
	$phone = aspire_lab_option( 'aspire_lab_helpline', aspire_lab_default_helpline() );
}
if ( '' === $wa_url ) {
	$wa_url = aspire_lab_whatsapp_url();
}

$shop_url    = function_exists( 'wc_get_page_permalink' ) ? (string) wc_get_page_permalink( 'shop' ) : '';
$cart_url    = function_exists( 'wc_get_cart_url' ) ? (string) wc_get_cart_url() : '';
$account_url = function_exists( 'wc_get_page_permalink' ) ? (string) wc_get_page_permalink( 'myaccount' ) : '';
$cart_count  = 0;

/* The slogan beside the phone chip — 2–4 words, changeable in the Customizer. */
$slogan = trim( (string) aspire_lab_option( 'aspire_lab_slogan', '' ) );
if ( '' === $slogan ) {
	$slogan = __( 'Reports you can trust', 'aspire-lab' );
}

/* Branches button — points at the Branches section/page. */
$branches_url = trim( (string) aspire_lab_option( 'aspire_lab_branches_url', '' ) );
if ( '' === $branches_url ) {
	// The theme installs "Our Network" at /our-network/ — that is the branches page.
	$branches_url = home_url( '/our-network/' );
}
$branches_url = aspire_lab_url( $branches_url );
$branches_url = '' !== $branches_url ? $branches_url : home_url( '/our-network/' );

if ( function_exists( 'WC' ) && WC()->cart instanceof WC_Cart ) {
	$cart_count = (int) WC()->cart->get_cart_contents_count();
}
?>
<div class="aspire-masthead">
	<div class="aspire-container aspire-masthead__inner">
		<a class="aspire-masthead__brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
			<?php if ( '' !== (string) $logo['url'] ) : ?>
				<img
					class="aspire-masthead__logo"
					src="<?php echo esc_url( (string) $logo['url'] ); ?>"
					alt="<?php echo esc_attr( '' !== (string) $logo['alt'] ? (string) $logo['alt'] : $brand ); ?>"
					<?php if ( (int) ( $logo['width'] ?? 0 ) > 0 && (int) ( $logo['height'] ?? 0 ) > 0 ) : ?>
						width="<?php echo esc_attr( (string) (int) $logo['width'] ); ?>"
						height="<?php echo esc_attr( (string) (int) $logo['height'] ); ?>"
					<?php endif; ?>
					decoding="async"
				/>
			<?php else : ?>
				<span class="aspire-masthead__mark" aria-hidden="true"><?php echo esc_html( mb_substr( $brand, 0, 1 ) ); ?></span>
				<span class="aspire-masthead__text">
					<span class="aspire-masthead__name"><?php echo esc_html( $brand ); ?></span>
					<?php if ( '' !== $tagline ) : ?>
						<span class="aspire-masthead__tagline"><?php echo esc_html( $tagline ); ?></span>
					<?php endif; ?>
				</span>
			<?php endif; ?>
		</a>

		<div class="aspire-masthead__actions">
			<?php if ( '' !== $phone ) : ?>
				<?php $aspire_wa_target = '' !== $wa_url ? $wa_url : aspire_lab_tel_href( $phone ); ?>
				<a class="aspire-callchip"
					href="<?php echo esc_url( $aspire_wa_target ); ?>"
					<?php echo '' !== $wa_url ? 'target="_blank" rel="noopener"' : ''; ?>
					aria-label="<?php echo esc_attr( sprintf( /* translators: %s: phone number. */ __( 'Chat on WhatsApp: %s', 'aspire-lab' ), $phone ) ); ?>">
					<span class="aspire-callchip__pulse" aria-hidden="true"></span>
					<span class="aspire-callchip__icon"><?php echo aspire_lab_svg( 'whatsapp', 17 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></span>
					<span class="aspire-callchip__text">
						<span class="aspire-callchip__label"><?php esc_html_e( 'Talk to us', 'aspire-lab' ); ?></span>
						<span class="aspire-callchip__number"><?php echo esc_html( $phone ); ?></span>
					</span>
					<?php if ( '' !== $slogan ) : ?>
						<span class="aspire-callchip__slogan"><?php echo esc_html( $slogan ); ?></span>
					<?php endif; ?>
				</a>
			<?php endif; ?>

			<?php if ( '' !== $branches_url ) : ?>
				<a class="aspire-masthead__branches" href="<?php echo esc_url( $branches_url ); ?>">
					<?php echo aspire_lab_svg( 'building', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
					<span><?php esc_html_e( 'Branches', 'aspire-lab' ); ?></span>
				</a>
			<?php endif; ?>

			<?php // The search box is always shown: with Woo it searches products, without it the site. ?>
			<?php if ( true ) : ?>
				<form class="aspire-search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
					<label class="screen-reader-text" for="<?php echo esc_attr( $search_id ); ?>"><?php esc_html_e( 'Search the Aspire website', 'aspire-lab' ); ?></label>
					<input id="<?php echo esc_attr( $search_id ); ?>" type="search" name="s" placeholder="<?php esc_attr_e( 'Search tests, services, branches…', 'aspire-lab' ); ?>" required />
					<button type="submit">
						<?php echo aspire_lab_svg( 'search', 17 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
						<span class="screen-reader-text"><?php esc_html_e( 'Search', 'aspire-lab' ); ?></span>
					</button>
				</form>
			<?php endif; ?>

			<?php
			/*
			 * The account icon was removed on the owner's request: the row is search
			 * + cart, nothing else. My Account is still reachable from the footer and
			 * from checkout, so nothing is lost.
			 */
			?>

			<?php if ( $show_cart && '' !== $cart_url ) : ?>
				<a class="aspire-masthead__icon aspire-masthead__cart" href="<?php echo esc_url( $cart_url ); ?>">
					<?php echo aspire_lab_svg( 'cart', 19 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
					<span class="aspire-masthead__count" data-aspire-cart-count><?php echo esc_html( (string) $cart_count ); ?></span>
					<span class="screen-reader-text">
						<?php
						echo esc_html(
							/* translators: %d: cart item count. */
							sprintf( _n( 'Cart, %d item', 'Cart, %d items', $cart_count, 'aspire-lab' ), $cart_count )
						);
						?>
					</span>
				</a>
			<?php endif; ?>

		</div>
	</div>
</div>
