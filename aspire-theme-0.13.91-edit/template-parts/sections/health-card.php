<?php
/**
 * Health Card section — the black flagship plate.
 *
 * A membership card is not a test, so it should not look like a test card. This
 * section sells the one card as a product: a floating, tilted, glossy card on the
 * left, the price and the three things a card does for you on the right.
 *
 * Rules honoured here:
 *   - No product photo is required. The card artwork is drawn in CSS/SVG, so the
 *     section looks finished even before the owner uploads anything. An optional
 *     image (`image_id` / an Elementor image control) replaces the drawing.
 *   - Red / black / white only.
 *   - The Add to cart button is the real WooCommerce product: tapping it opens the
 *     same intake sheet as every other product, so the card is ordered exactly
 *     like a test (WooCommerce order + WhatsApp hand-off).
 *   - Every sentence is an Elementor control, so the owner can rewrite it without
 *     touching code.
 *
 * @package Aspire_Lab
 *
 * @var array $args {
 *     heading, intro, badge, price_label, benefits (list, one per line),
 *     product_id, cta_label, image, image_id, note
 * }
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$args = isset( $args ) && is_array( $args ) ? $args : array();

$heading = isset( $args['heading'] ) && is_scalar( $args['heading'] ) ? trim( (string) $args['heading'] ) : '';
if ( '' === $heading ) {
	$heading = __( 'The Aspire Health Card', 'aspire-lab' );
}

$intro = isset( $args['intro'] ) && is_scalar( $args['intro'] ) ? trim( (string) $args['intro'] ) : '';
if ( '' === $intro ) {
	$intro = __( 'Your household\'s laboratory card. Every test, every profile, every repeat — billed at the member rate at any Aspire collection centre, and on home visits too. No forms, no approval calls, no expiry surprises.', 'aspire-lab' );
}

$badge = isset( $args['badge'] ) && is_scalar( $args['badge'] ) ? trim( (string) $args['badge'] ) : '';
if ( '' === $badge ) {
	$badge = __( 'Membership', 'aspire-lab' );
}

$cta = isset( $args['cta_label'] ) && is_scalar( $args['cta_label'] ) ? trim( (string) $args['cta_label'] ) : '';
if ( '' === $cta ) {
	$cta = __( 'Get the card', 'aspire-lab' );
}

$note = isset( $args['note'] ) && is_scalar( $args['note'] ) ? trim( (string) $args['note'] ) : '';
if ( '' === $note ) {
	$note = __( 'The card is issued at any collection centre and stays valid for the period printed on it.', 'aspire-lab' );
}

/*
 * Benefits: one per line from the Elementor textarea, with three sensible
 * defaults so the section reads complete on day one.
 */
$benefits = array();
if ( ! empty( $args['benefits'] ) ) {
	$lines = is_array( $args['benefits'] ) ? $args['benefits'] : preg_split( '/\r\n|\r|\n/', (string) $args['benefits'] );
	foreach ( (array) $lines as $line ) {
		$line = trim( wp_strip_all_tags( (string) $line ) );
		if ( '' !== $line ) {
			$benefits[] = $line;
		}
	}
}
if ( empty( $benefits ) ) {
	$benefits = array(
		__( 'Member pricing on every test, profile and package', 'aspire-lab' ),
		__( 'One card covers the whole household — dependants included', 'aspire-lab' ),
		__( 'Valid at every collection centre and on home sample visits', 'aspire-lab' ),
		__( 'Priority reporting for card holders on the patient portal', 'aspire-lab' ),
	);
}

// The card product itself: the real WooCommerce product, so Add to cart works.
$card_product_id = isset( $args['product_id'] ) ? absint( $args['product_id'] ) : 0;
$card_product    = null;

if ( $card_product_id > 0 && function_exists( 'wc_get_product' ) ) {
	$candidate = wc_get_product( $card_product_id );
	if ( $candidate instanceof WC_Product ) {
		$card_product = $candidate;
	}
}

if ( ! $card_product && class_exists( 'Aspire_Lab_Data_Catalog' ) ) {
	$cards = Aspire_Lab_Data_Catalog::bucket( 'cards', 1 );
	if ( ! empty( $cards[0] ) && function_exists( 'wc_get_product' ) ) {
		$candidate = wc_get_product( (int) $cards[0]['id'] );
		if ( $candidate instanceof WC_Product ) {
			$card_product = $candidate;
		}
	}
}

$price_html = $card_product instanceof WC_Product ? (string) $card_product->get_price_html() : '';
$card_url   = $card_product instanceof WC_Product ? (string) $card_product->add_to_cart_url() : '';

// Optional owner artwork. Without it the CSS card is drawn.
$art = aspire_lab_media( $args['image'] ?? array() );
if ( '' === (string) $art['url'] && ! empty( $args['image_id'] ) ) {
	$art = aspire_lab_media( array( 'id' => absint( $args['image_id'] ) ) );
}
?>
<section class="aspire-cardhero" id="health-card">
	<div class="aspire-cardhero__glow" aria-hidden="true"></div>
	<div class="aspire-container aspire-cardhero__inner">

		<div class="aspire-cardhero__stage" aria-hidden="true">
			<div class="aspire-cardhero__float">
				<?php if ( '' !== (string) $art['url'] ) : ?>
					<div class="aspire-cardhero__art">
						<img src="<?php echo esc_url( (string) $art['url'] ); ?>" alt="<?php echo esc_attr( (string) $art['alt'] ); ?>" loading="lazy" decoding="async" />
					</div>
				<?php else : ?>
					<div class="aspire-hcard">
						<span class="aspire-hcard__shine" aria-hidden="true"></span>
						<span class="aspire-hcard__arc" aria-hidden="true"></span>
						<span class="aspire-hcard__mesh" aria-hidden="true"></span>

						<span class="aspire-hcard__brand">
							<span class="aspire-hcard__mark" aria-hidden="true">A</span>
							<span class="aspire-hcard__brandtext">
								<span class="aspire-hcard__name"><?php echo esc_html( aspire_lab_site_name() ); ?></span>
								<span class="aspire-hcard__sub"><?php esc_html_e( 'Diagnostic Center', 'aspire-lab' ); ?></span>
							</span>
							<span class="aspire-hcard__kind"><?php esc_html_e( 'HEALTH', 'aspire-lab' ); ?></span>
						</span>

						<span class="aspire-hcard__mid">
							<span class="aspire-hcard__chip" aria-hidden="true">
								<span></span><span></span><span></span>
							</span>
							<span class="aspire-hcard__waves" aria-hidden="true">
								<?php echo aspire_lab_svg( 'whatsapp', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- decorative. ?>
							</span>
						</span>

						<span class="aspire-hcard__id" aria-hidden="true">AL · 2026 · 0001</span>

						<span class="aspire-hcard__holder">
							<span class="aspire-hcard__field">
								<span class="aspire-hcard__label"><?php esc_html_e( 'Card holder', 'aspire-lab' ); ?></span>
								<span class="aspire-hcard__value"><?php esc_html_e( 'Family membership', 'aspire-lab' ); ?></span>
							</span>
							<span class="aspire-hcard__field">
								<span class="aspire-hcard__label"><?php esc_html_e( 'Valid thru', 'aspire-lab' ); ?></span>
								<span class="aspire-hcard__value">12 / 27</span>
							</span>
						</span>

						<span class="aspire-hcard__foot">
							<span class="aspire-hcard__tag"><?php esc_html_e( 'Member rate on every test', 'aspire-lab' ); ?></span>
							<span class="aspire-hcard__dots" aria-hidden="true"></span>
						</span>
					</div>
				<?php endif; ?>

				<span class="aspire-cardhero__shadow" aria-hidden="true"></span>
			</div>
		</div>

		<div class="aspire-cardhero__content">
			<p class="aspire-cardhero__eyebrow">
				<span class="aspire-cardhero__rule" aria-hidden="true"></span>
				<?php echo esc_html( $badge ); ?>
			</p>

			<h2 class="aspire-cardhero__title"><?php echo esc_html( $heading ); ?></h2>
			<p class="aspire-cardhero__intro"><?php echo esc_html( $intro ); ?></p>

			<ul class="aspire-cardhero__list">
				<?php foreach ( $benefits as $benefit ) : ?>
					<li>
						<span class="aspire-cardhero__tick" aria-hidden="true">
							<?php echo aspire_lab_svg( 'check', 12 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
						</span>
						<?php echo esc_html( $benefit ); ?>
					</li>
				<?php endforeach; ?>
			</ul>

			<?php if ( '' !== $price_html ) : ?>
				<p class="aspire-cardhero__price">
					<span class="aspire-cardhero__price-label"><?php esc_html_e( 'Card price', 'aspire-lab' ); ?></span>
					<?php echo wp_kses_post( $price_html ); ?>
				</p>
			<?php endif; ?>

			<div class="aspire-cardhero__actions">
				<?php if ( '' !== $card_url ) : ?>
					<a class="aspire-btn aspire-btn--primary"
						href="<?php echo esc_url( $card_url ); ?>">
						<?php echo esc_html( $cta ); ?>
					</a>
				<?php endif; ?>

				<a class="aspire-cardhero__link" href="<?php echo esc_url( '' !== aspire_lab_page_url( 'health-cards' ) ? aspire_lab_page_url( 'health-cards' ) : home_url( '/' ) ); ?>">
					<?php esc_html_e( 'How the card works', 'aspire-lab' ); ?>
				</a>
			</div>

			<?php if ( '' !== $note ) : ?>
				<p class="aspire-cardhero__note"><?php echo esc_html( $note ); ?></p>
			<?php endif; ?>

			<ul class="aspire-cardhero__meta">
				<li><strong><?php echo esc_html( (string) count( Aspire_Lab_Data_Branches::active( 0 ) ) ); ?></strong> <?php esc_html_e( 'collection centres', 'aspire-lab' ); ?></li>
				<li><strong><?php echo esc_html( (string) count( Aspire_Lab_Data_Catalog::tests( 200 ) ) ); ?></strong> <?php esc_html_e( 'tests at member rate', 'aspire-lab' ); ?></li>
				<li><strong><?php esc_html_e( '1', 'aspire-lab' ); ?></strong> <?php esc_html_e( 'card for the family', 'aspire-lab' ); ?></li>
			</ul>
		</div>
	</div>
</section>
