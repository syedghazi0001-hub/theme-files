<?php
/**
 * Add-to-cart intake flow.
 *
 * The problem this solves: tapping "Add to cart" used to fire WooCommerce's own
 * link, which either reloaded the page (feels broken) or dumped the patient on
 * the cart with no idea what to do next. It also never asked for the one thing
 * the laboratory actually needs — the sample details.
 *
 * The flow now is:
 *
 *   1. Patient taps "Add to cart" on a card.
 *   2. A panel opens (contained, scrollable, never taller than the screen) with
 *      the product, the price and a short intake form:
 *        • visit type — Home sample collection OR Lab visit
 *        • name, phone, address (the address is only asked for a home visit)
 *        • preferred date, optional note
 *   3. One request adds the WooCommerce cart item with that data attached AND
 *      returns a pre-filled WhatsApp link, so the lab sees the same request on
 *      WhatsApp that it sees in WooCommerce → Orders.
 *   4. The panel shows a success state with "Open WhatsApp" and "Go to cart".
 *
 * Visit type: the choice appears ONLY when Core has approved the product for home
 * collection. When it has not, the form silently asks for a lab visit and says
 * nothing about home sampling anywhere — which is exactly the rule the owner set.
 * Nothing about this appears on a card.
 *
 * All input is validated server-side; the WhatsApp message is plain text.
 *
 * @package Aspire_Lab
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Fields the intake form asks for.
 *
 * @return array<string,string> key => label.
 */
function aspire_lab_intake_fields(): array {
	return (array) apply_filters(
		'aspire_lab_intake_fields',
		array(
			'name'    => __( 'Full name', 'aspire-lab' ),
			'phone'   => __( 'Mobile number', 'aspire-lab' ),
			'address' => __( 'Collection address', 'aspire-lab' ),
			'date'    => __( 'Preferred date', 'aspire-lab' ),
			'note'    => __( 'Anything we should know', 'aspire-lab' ),
		)
	);
}

/**
 * Print the booking sheet once, in the footer of every page.
 *
 * It is hidden until a card's button is tapped, so it costs nothing on load.
 */
function aspire_lab_intake_panel(): void {
	$fields = aspire_lab_intake_fields();
	$wa_default = aspire_lab_whatsapp_url();
	?>
	<div class="aspire-sheet" id="aspire-intake" hidden data-aspire-intake>
		<div class="aspire-sheet__scrim" data-aspire-sheet-close></div>

		<div class="aspire-sheet__panel" role="dialog" aria-modal="true" aria-labelledby="aspire-intake-title">
			<button class="aspire-sheet__close" type="button" data-aspire-sheet-close aria-label="<?php esc_attr_e( 'Close', 'aspire-lab' ); ?>">
				<?php echo aspire_lab_svg( 'close', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
			</button>

			<div class="aspire-sheet__body">
				<p class="aspire-sheet__eyebrow"><?php esc_html_e( 'Book this test', 'aspire-lab' ); ?></p>
				<h2 class="aspire-sheet__title" id="aspire-intake-title" data-aspire-intake-name>
					<?php esc_html_e( 'Book this test', 'aspire-lab' ); ?>
				</h2>
				<p class="aspire-sheet__price" data-aspire-intake-price></p>

				<form class="aspire-intake" data-aspire-intake-form novalidate>
					<input type="hidden" name="product_id" value="" data-aspire-intake-id />

					<?php
					/*
					 * Visit type — the first thing on the sheet, and a real choice:
					 * two big cards, not two radio dots. It only appears for products
					 * Core has approved for home collection; for everything else the
					 * form quietly books a centre visit and never mentions home.
					 */
					?>
					<fieldset class="aspire-visit" data-aspire-intake-visits hidden>
						<legend><?php esc_html_e( 'How do you want to give the sample?', 'aspire-lab' ); ?></legend>
						<div class="aspire-visit__grid">
							<label class="aspire-visit__card">
								<input type="radio" name="visit" value="home" checked />
								<span class="aspire-visit__inner">
									<span class="aspire-visit__icon"><?php echo aspire_lab_svg( 'pin', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></span>
									<span class="aspire-visit__name"><?php esc_html_e( 'Home sample', 'aspire-lab' ); ?></span>
									<span class="aspire-visit__note"><?php esc_html_e( 'Our phlebotomist comes to you', 'aspire-lab' ); ?></span>
								</span>
							</label>
							<label class="aspire-visit__card">
								<input type="radio" name="visit" value="lab" />
								<span class="aspire-visit__inner">
									<span class="aspire-visit__icon"><?php echo aspire_lab_svg( 'building', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></span>
									<span class="aspire-visit__name"><?php esc_html_e( 'Visit a centre', 'aspire-lab' ); ?></span>
									<span class="aspire-visit__note"><?php esc_html_e( 'Walk in at any collection centre', 'aspire-lab' ); ?></span>
								</span>
							</label>
						</div>
					</fieldset>

					<div class="aspire-intake__grid">
						<p class="aspire-field aspire-field--full">
							<label for="aspire-intake-name-input"><?php echo esc_html( $fields['name'] ); ?></label>
							<input id="aspire-intake-name-input" type="text" name="name" autocomplete="name" required />
						</p>
						<p class="aspire-field">
							<label for="aspire-intake-phone"><?php echo esc_html( $fields['phone'] ); ?></label>
							<input id="aspire-intake-phone" type="tel" name="phone" inputmode="tel" autocomplete="tel" required
								placeholder="<?php esc_attr_e( '03XX-XXXXXXX', 'aspire-lab' ); ?>" />
						</p>
						<p class="aspire-field">
							<label for="aspire-intake-city"><?php esc_html_e( 'City', 'aspire-lab' ); ?></label>
							<input id="aspire-intake-city" type="text" name="city" value="<?php esc_attr_e( 'Lahore', 'aspire-lab' ); ?>" autocomplete="address-level2" />
						</p>
						<p class="aspire-field aspire-field--full" data-aspire-intake-address>
							<label for="aspire-intake-address"><?php echo esc_html( $fields['address'] ); ?></label>
							<textarea id="aspire-intake-address" name="address" rows="2" autocomplete="street-address"
								placeholder="<?php esc_attr_e( 'House, street, area — no postcode needed', 'aspire-lab' ); ?>"></textarea>
						</p>
						<p class="aspire-field">
							<label for="aspire-intake-date"><?php echo esc_html( $fields['date'] ); ?></label>
							<input id="aspire-intake-date" type="date" name="date" />
						</p>
						<p class="aspire-field">
							<label for="aspire-intake-note"><?php echo esc_html( $fields['note'] ); ?></label>
							<input id="aspire-intake-note" type="text" name="note" />
						</p>
					</div>

					<p class="aspire-intake__error" data-aspire-intake-error role="alert" hidden></p>

					<div class="aspire-intake__total">
						<span><?php esc_html_e( 'Pay at the centre — nothing to pay now', 'aspire-lab' ); ?></span>
						<span data-aspire-intake-total></span>
					</div>

					<div class="aspire-intake__actions">
						<button class="aspire-btn aspire-btn--primary" type="submit">
							<span data-aspire-intake-submit-label><?php esc_html_e( 'Place booking', 'aspire-lab' ); ?></span>
						</button>
						<button class="aspire-btn aspire-btn--ghost" type="button" data-aspire-sheet-close>
							<?php esc_html_e( 'Cancel', 'aspire-lab' ); ?>
						</button>
					</div>
					<p class="aspire-intake__fineprint">
						<?php esc_html_e( 'No payment method and no postcode: your booking is saved and the laboratory confirms it on WhatsApp straight away.', 'aspire-lab' ); ?>
					</p>
				</form>

				<div class="aspire-intake__done" data-aspire-intake-done hidden>
					<p class="aspire-intake__done-title"><?php esc_html_e( 'Booking placed', 'aspire-lab' ); ?></p>
					<p class="aspire-intake__done-copy" data-aspire-intake-done-copy>
						<?php esc_html_e( 'We are opening WhatsApp with your booking details so the laboratory can confirm the visit.', 'aspire-lab' ); ?>
					</p>
					<div class="aspire-intake__actions">
						<a class="aspire-btn aspire-btn--primary"
							href="<?php echo esc_url( '' !== $wa_default ? $wa_default : home_url( '/' ) ); ?>"
							target="_blank" rel="noopener" data-aspire-intake-whatsapp>
							<?php esc_html_e( 'Open WhatsApp', 'aspire-lab' ); ?>
						</a>
						<a class="aspire-btn aspire-btn--ghost" href="<?php echo esc_url( home_url( '/' ) ); ?>" data-aspire-intake-close-done>
							<?php esc_html_e( 'Done', 'aspire-lab' ); ?>
						</a>
					</div>
				</div>
			</div>
		</div>
	</div>
	<?php
}
add_action( 'wp_footer', 'aspire_lab_intake_panel', 40 );

/**
 * Place the booking straight from the sheet.
 *
 * The owner's rule: after the form there must be no second trip to the cart or
 * to checkout. One request → the order exists in WooCommerce → the patient is
 * sent to WhatsApp with the whole order in the message.
 *
 * So this endpoint does the whole job:
 *   1. validate the intake,
 *   2. find or respect the visit type (home is only honoured when Core approved
 *      the product for it),
 *   3. create a real WooCommerce order — no payment gateway, no postcode,
 *      status "processing", payment method "pay at collection centre",
 *   4. store the intake on the line item AND on the order,
 *   5. return the WhatsApp hand-off URL for that order.
 */
function aspire_lab_ajax_place_order(): void {
	check_ajax_referer( 'aspire_lab_intake', 'nonce' );

	if ( ! function_exists( 'wc_create_order' ) ) {
		wp_send_json_error( array( 'message' => __( 'The shop is not ready yet. Please call us instead.', 'aspire-lab' ) ), 400 );
	}

	$product_ids = isset( $_POST['product_ids'] ) && is_array( $_POST['product_ids'] ) ? array_values( array_filter( array_map( 'absint', wp_unslash( $_POST['product_ids'] ) ) ) ) : array();
	if ( empty( $product_ids ) && isset( $_POST['product_id'] ) ) { $product_ids[] = absint( $_POST['product_id'] ); }
	$product_id = (int) ( $product_ids[0] ?? 0 );
	$visit      = isset( $_POST['visit'] ) ? sanitize_key( wp_unslash( (string) $_POST['visit'] ) ) : 'lab';
	$visit      = in_array( $visit, array( 'home', 'lab' ), true ) ? $visit : 'lab';
	$posted_visits = array();
	if ( isset( $_POST['visits'] ) && is_array( $_POST['visits'] ) ) {
		foreach ( wp_unslash( $_POST['visits'] ) as $id => $value ) { $choice = sanitize_key( (string) $value ); $posted_visits[ absint( $id ) ] = in_array( $choice, array( 'home', 'lab' ), true ) ? $choice : 'lab'; }
	}

	$data = array(
		'name'    => isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( (string) $_POST['name'] ) ) : '',
		'phone'   => isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( (string) $_POST['phone'] ) ) : '',
		'address' => isset( $_POST['address'] ) ? sanitize_textarea_field( wp_unslash( (string) $_POST['address'] ) ) : '',
		'date'    => isset( $_POST['date'] ) ? sanitize_text_field( wp_unslash( (string) $_POST['date'] ) ) : '',
		'note'    => isset( $_POST['note'] ) ? sanitize_text_field( wp_unslash( (string) $_POST['note'] ) ) : '',
		'city'    => isset( $_POST['city'] ) ? sanitize_text_field( wp_unslash( (string) $_POST['city'] ) ) : '',
		'visit'   => $visit,
	);

	if ( '' === $data['name'] || '' === $data['phone'] ) {
		wp_send_json_error( array( 'message' => __( 'Please add your name and mobile number.', 'aspire-lab' ) ), 400 );
	}

	$products = array();
	foreach ( $product_ids as $id ) { $p = wc_get_product( $id ); if ( $p instanceof WC_Product && $p->is_purchasable() ) { $products[] = $p; } }
	if ( empty( $products ) ) { wp_send_json_error( array( 'message' => __( 'Your selected tests are not available. Please refresh and try again.', 'aspire-lab' ) ), 400 ); }
	$product = $products[0];
	$visit_by_product = array();
	foreach ( $products as $p ) {
		$requested = isset( $posted_visits[ $p->get_id() ] ) ? $posted_visits[ $p->get_id() ] : $visit;
		if ( 'home' === $requested && ( ! class_exists( 'Aspire_Lab_Core_Bridge' ) || ! Aspire_Lab_Core_Bridge::home_sampling_eligible( $p ) ) ) { $requested = 'lab'; }
		$visit_by_product[ (int) $p->get_id() ] = $requested;
	}
	$any_home = in_array( 'home', $visit_by_product, true );
	$any_lab  = in_array( 'lab', $visit_by_product, true );
	$data['visit'] = $any_home ? 'home' : 'lab';

	// Address is required only when at least one eligible product is booked as a home sample.
	if ( $any_home && '' === $data['address'] ) {
		wp_send_json_error( array( 'message' => __( 'Please add the address for the home visit.', 'aspire-lab' ) ), 400 );
	}

	$order = wc_create_order(
		array(
			'created_via' => 'aspire-sheet',
			'status'      => 'pending',
		)
	);

	if ( ! $order instanceof WC_Order ) {
		wp_send_json_error( array( 'message' => __( 'We could not create the booking. Please call us and we will book it for you.', 'aspire-lab' ) ), 400 );
	}

	$added_products = array();
	foreach ( $products as $product ) {
		$product_key = (string) $product->get_id();
		if ( isset( $added_products[ $product_key ] ) ) { continue; }
		$qty = 0;
		foreach ( $products as $candidate ) { if ( $candidate->get_id() === $product->get_id() ) { ++$qty; } }
		$added_products[ $product_key ] = true;
		$item_id = $order->add_product( $product, max( 1, $qty ) );
	$item    = $item_id ? $order->get_item( $item_id ) : null;
	if ( $item instanceof WC_Order_Item_Product ) {
		$item_visit = $visit_by_product[ (int) $product->get_id() ] ?? 'lab';
		$item->add_meta_data( '_aspire_visit', $item_visit, true );
		$item->add_meta_data( '_aspire_patient', $data['name'], true );
		$item->add_meta_data( '_aspire_phone', $data['phone'], true );
		$item->add_meta_data( '_aspire_address', $data['address'], true );
		$item->add_meta_data( '_aspire_date', $data['date'], true );
		$item->add_meta_data( '_aspire_note', $data['note'], true );
		$item->save();
	}
	}

	$name_parts = preg_split( '/\s+/', trim( $data['name'] ) );
	$city       = '' !== $data['city'] ? $data['city'] : 'Lahore';

	$order->set_address(
		array(
			'first_name' => (string) ( $name_parts[0] ?? '' ),
			'last_name'  => (string) ( $name_parts[1] ?? '' ),
			'phone'      => $data['phone'],
			'address_1'  => $data['address'],
			'city'       => $city,
			'country'    => 'PK',
		),
		'billing'
	);
	$order->set_address(
		array(
			'first_name' => (string) ( $name_parts[0] ?? '' ),
			'last_name'  => (string) ( $name_parts[1] ?? '' ),
			'address_1'  => $data['address'],
			'city'       => $city,
			'country'    => 'PK',
		),
		'shipping'
	);

	$order->set_payment_method( 'aspire_offline' );
	$order->set_payment_method_title( __( 'Pay at collection centre', 'aspire-lab' ) );
	$order->update_meta_data( '_aspire_visit', $any_home ? 'home' : 'lab' );
	$order->update_meta_data(
		'_aspire_visit_label',
		$any_home && $any_lab ? __( 'Mixed collection', 'aspire-lab' ) : ( $any_home ? __( 'Home sample', 'aspire-lab' ) : __( 'Centre visit', 'aspire-lab' ) )
	);
	$order->update_meta_data( '_aspire_source', 'Home page sheet' );

	$order->calculate_totals();
	$order->update_status(
		'processing',
		sprintf(
			/* translators: %s: visit type. */
			__( 'Booking created from the website. Collection: %s.', 'aspire-lab' ),
			$any_home && $any_lab ? __( 'Mixed collection', 'aspire-lab' ) : ( $any_home ? __( 'Home sample', 'aspire-lab' ) : __( 'Collection centre visit', 'aspire-lab' ) )
		)
	);
	$order->save();
	do_action( 'aspire_lab_order_created', $order );
	if ( function_exists( 'WC' ) && WC()->cart ) { WC()->cart->empty_cart(); }

	wp_send_json_success(
		array(
			'order_id'  => (int) $order->get_id(),
			'order'     => (string) $order->get_order_number(),
			'whatsapp'  => function_exists( 'aspire_lab_order_whatsapp_url' ) ? aspire_lab_order_whatsapp_url( $order ) : aspire_lab_intake_whatsapp_url( $product, $data ),
			'received'  => (string) $order->get_checkout_order_received_url(),
			'visit'     => $any_home && $any_lab ? 'mixed' : ( $any_home ? 'home' : 'lab' ),
		)
	);
}
add_action( 'wp_ajax_aspire_place_order', 'aspire_lab_ajax_place_order' );
add_action( 'wp_ajax_nopriv_aspire_place_order', 'aspire_lab_ajax_place_order' );

/**
 * The WhatsApp hand-off for one intake submission.
 *
 * @param WC_Product         $product Product.
 * @param array<string,string> $data    Intake data.
 */
function aspire_lab_intake_whatsapp_url( WC_Product $product, array $data ): string {
	$number = preg_replace( '/\D+/', '', aspire_lab_whatsapp_number() );
	if ( ! is_string( $number ) || '' === $number ) {
		return '';
	}
	if ( 0 === strpos( $number, '0' ) ) {
		$number = '92' . ltrim( $number, '0' );
	}

	$lines = array(
		sprintf( /* translators: %s: product name. */ __( 'New booking: %s', 'aspire-lab' ), $product->get_name() ),
		sprintf( /* translators: %s: price. */ __( 'Price: %s', 'aspire-lab' ), wp_strip_all_tags( (string) $product->get_price() ) ),
		sprintf(
			/* translators: %s: visit type. */
			__( 'Visit: %s', 'aspire-lab' ),
			'home' === $data['visit'] ? __( 'Home sample collection', 'aspire-lab' ) : __( 'Collection centre', 'aspire-lab' )
		),
		sprintf( /* translators: %s: patient name. */ __( 'Name: %s', 'aspire-lab' ), $data['name'] ),
		sprintf( /* translators: %s: phone number. */ __( 'Phone: %s', 'aspire-lab' ), $data['phone'] ),
	);

	if ( '' !== $data['address'] ) {
		$lines[] = sprintf( /* translators: %s: address. */ __( 'Address: %s', 'aspire-lab' ), $data['address'] );
	}
	if ( '' !== $data['date'] ) {
		$lines[] = sprintf( /* translators: %s: date. */ __( 'Preferred date: %s', 'aspire-lab' ), $data['date'] );
	}
	if ( '' !== $data['note'] ) {
		$lines[] = sprintf( /* translators: %s: note. */ __( 'Note: %s', 'aspire-lab' ), $data['note'] );
	}

	return 'https://wa.me/' . $number . '?text=' . rawurlencode( implode( "\n", $lines ) );
}

/**
 * Show the intake as cart/checkout line metadata.
 *
 * WooCommerce prints whatever this filter returns under the item name in the
 * cart AND at checkout, so the patient sees the visit type, name and phone on
 * both screens — and so does the order confirmation email.
 *
 * @param array<int,array{key:string,value:string,display?:string}> $item_data Existing rows.
 * @param array<string,mixed>                                       $cart_item Cart item.
 * @return array<int,array{key:string,value:string}>
 */
function aspire_lab_cart_item_intake( array $item_data, array $cart_item ): array {
	if ( empty( $cart_item['aspire_intake'] ) || ! is_array( $cart_item['aspire_intake'] ) ) {
		return $item_data;
	}

	$intake = $cart_item['aspire_intake'];
	$rows   = array(
		__( 'Visit', 'aspire-lab' )   => 'home' === ( $intake['visit'] ?? 'lab' ) ? __( 'Home sample collection', 'aspire-lab' ) : __( 'Collection centre', 'aspire-lab' ),
		__( 'Name', 'aspire-lab' )    => (string) ( $intake['name'] ?? '' ),
		__( 'Phone', 'aspire-lab' )   => (string) ( $intake['phone'] ?? '' ),
		__( 'Address', 'aspire-lab' ) => (string) ( $intake['address'] ?? '' ),
		__( 'Date', 'aspire-lab' )    => (string) ( $intake['date'] ?? '' ),
		__( 'Note', 'aspire-lab' )    => (string) ( $intake['note'] ?? '' ),
	);

	foreach ( $rows as $key => $value ) {
		if ( '' === trim( (string) $value ) ) {
			continue;
		}
		$item_data[] = array(
			'key'   => $key,
			'value' => (string) $value,
		);
	}

	return $item_data;
}
add_filter( 'woocommerce_get_item_data', 'aspire_lab_cart_item_intake', 10, 2 );

/**
 * Print the full intake under each cart / checkout line, so the patient and the
 * lab can both see what was asked for.
 *
 * @param array<string,mixed> $item Cart item.
 */
function aspire_lab_cart_item_intake_rows( array $item ): void {
	if ( empty( $item['aspire_intake'] ) || ! is_array( $item['aspire_intake'] ) ) {
		return;
	}
	$intake = $item['aspire_intake'];
	$rows   = array(
		__( 'Visit', 'aspire-lab' )    => 'home' === ( $intake['visit'] ?? 'lab' ) ? __( 'Home sample collection', 'aspire-lab' ) : __( 'Collection centre', 'aspire-lab' ),
		__( 'Name', 'aspire-lab' )     => (string) ( $intake['name'] ?? '' ),
		__( 'Phone', 'aspire-lab' )    => (string) ( $intake['phone'] ?? '' ),
		__( 'Address', 'aspire-lab' )  => (string) ( $intake['address'] ?? '' ),
		__( 'Date', 'aspire-lab' )     => (string) ( $intake['date'] ?? '' ),
		__( 'Note', 'aspire-lab' )     => (string) ( $intake['note'] ?? '' ),
	);
	?>
	<ul class="aspire-cart-intake">
		<?php foreach ( $rows as $label => $value ) : ?>
			<?php if ( '' === trim( (string) $value ) ) { continue; } ?>
			<li><strong><?php echo esc_html( (string) $label ); ?>:</strong> <?php echo esc_html( (string) $value ); ?></li>
		<?php endforeach; ?>
	</ul>
	<?php
}
add_action( 'woocommerce_after_cart_item_name', 'aspire_lab_cart_item_intake_rows', 10 );

/**
 * Persist the intake onto the order line and onto the order itself.
 *
 * @param WC_Order_Item_Product $item      Line item.
 * @param int                   $index     Cart index.
 * @param array<string,mixed>   $cart_item Cart item.
 */
add_action(
	'woocommerce_checkout_create_order_line_item',
	static function ( $item, $index, $cart_item ): void {
		if ( empty( $cart_item['aspire_intake'] ) || ! is_array( $cart_item['aspire_intake'] ) ) {
			return;
		}
		$intake = $cart_item['aspire_intake'];
		$item->add_meta_data( '_aspire_visit', (string) ( $intake['visit'] ?? 'lab' ), true );
		$item->add_meta_data( '_aspire_patient', (string) ( $intake['name'] ?? '' ), true );
		$item->add_meta_data( '_aspire_phone', (string) ( $intake['phone'] ?? '' ), true );
		$item->add_meta_data( '_aspire_address', (string) ( $intake['address'] ?? '' ), true );
		$item->add_meta_data( '_aspire_date', (string) ( $intake['date'] ?? '' ), true );
		$item->add_meta_data( '_aspire_note', (string) ( $intake['note'] ?? '' ), true );
	},
	10,
	3
);

/**
 * Show the intake in the admin order screen, so nobody has to open a database.
 *
 * @param WC_Order $order Order.
 */
add_action(
	'woocommerce_admin_order_data_after_billing_address',
	static function ( $order ): void {
		$items = $order->get_items();
		if ( empty( $items ) ) { return; }
		$first = current( $items );
		$rows = array(
			__( 'Collection', 'aspire-lab' ) => (string) $order->get_meta( '_aspire_visit_label', true ) ?: ( 'home' === (string) $order->get_meta( '_aspire_visit', true ) ? __( 'Home sample', 'aspire-lab' ) : __( 'Centre visit', 'aspire-lab' ) ),
			__( 'Patient', 'aspire-lab' ) => trim( $order->get_billing_first_name() . ' ' . $order->get_billing_last_name() ),
			__( 'Mobile', 'aspire-lab' ) => $order->get_billing_phone(),
			__( 'City', 'aspire-lab' ) => $order->get_billing_city(),
			__( 'Address', 'aspire-lab' ) => $order->get_billing_address_1(),
			__( 'Preferred date', 'aspire-lab' ) => (string) $first->get_meta( '_aspire_date', true ),
			__( 'Note', 'aspire-lab' ) => (string) $first->get_meta( '_aspire_note', true ),
		);
		echo '<section class="aspire-admin-intake"><h3>' . esc_html__( 'Aspire booking details', 'aspire-lab' ) . '</h3><table class="widefat striped"><tbody>';
		foreach ( $rows as $label => $value ) {
			if ( '' === trim( (string) $value ) ) { continue; }
			echo '<tr><th scope="row">' . esc_html( (string) $label ) . '</th><td>' . esc_html( (string) $value ) . '</td></tr>';
		}
		echo '</tbody></table><h4>' . esc_html__( 'Ordered products', 'aspire-lab' ) . '</h4><ul>';
		foreach ( $items as $item ) { $item_visit = (string) $item->get_meta( '_aspire_visit', true ); $visit_label = 'home' === $item_visit ? __( 'Home sample', 'aspire-lab' ) : __( 'Centre visit', 'aspire-lab' ); echo '<li>' . esc_html( $item->get_name() ) . ' × ' . esc_html( (string) $item->get_quantity() ) . ' — ' . esc_html( $visit_label ) . '</li>'; }
		echo '</ul></section>';
	},
	10
);

/**
 * Tell the front end what it needs: the AJAX URL, the nonce and the copy.
 */
function aspire_lab_intake_script_data(): void {
	wp_localize_script(
		'aspire-theme',
		'aspireLabIntake',
		array(
			'endpoint' => admin_url( 'admin-ajax.php' ),
			'nonce'    => wp_create_nonce( 'aspire_lab_intake' ),
			'strings'  => array(
				'adding'   => __( 'Placing booking…', 'aspire-lab' ),
				'submit'   => __( 'Place booking', 'aspire-lab' ),
				'placing'  => __( 'Placing booking…', 'aspire-lab' ),
				'placed'   => __( 'Booking placed', 'aspire-lab' ),
				'opening'  => __( 'opening WhatsApp now…', 'aspire-lab' ),
				'added'    => __( 'Booking placed', 'aspire-lab' ),
				'failed'   => __( 'Something went wrong. Please try again.', 'aspire-lab' ),
				'network'  => __( 'No connection. Please check your internet and try again.', 'aspire-lab' ),
				'required' => __( 'Please fill your name and mobile number.', 'aspire-lab' ),
				'address'  => __( 'Please add the address for the home visit.', 'aspire-lab' ),
			),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'aspire_lab_intake_script_data', 20 );


/** Replace the default WooCommerce checkout with one clean booking form. */
function aspire_lab_render_checkout_booking(): string {
	if ( ! function_exists( 'WC' ) || ! WC()->cart || WC()->cart->is_empty() ) {
		return '<section class="aspire-booking-page"><h1>Booking</h1><p>Your basket is empty. Choose a test or package first.</p><a class="aspire-btn aspire-btn--primary" href="' . esc_url( home_url( '/' ) ) . '">Browse tests</a></section>';
	}
	$ids = array(); $rows = array(); $choices = array(); $has_home_option = false;
	$card_slugs = function_exists( 'aspire_lab_bucket_category_slugs' ) ? (array) aspire_lab_bucket_category_slugs( 'cards' ) : array();
	foreach ( WC()->cart->get_cart() as $line ) {
		$product = $line['data'] ?? null;
		if ( ! $product instanceof WC_Product ) { continue; }
		$id = (int) $product->get_id();
		$qty = max( 1, (int) ( $line['quantity'] ?? 1 ) );
		for ( $i = 0; $i < $qty; ++$i ) { $ids[] = $id; }
		$product_terms = wp_get_post_terms( $id, 'product_cat', array( 'fields' => 'slugs' ) );
		$is_card = ! is_wp_error( $product_terms ) && ! empty( array_intersect( $card_slugs, (array) $product_terms ) );
		$home_ok = ! $is_card && class_exists( 'Aspire_Lab_Core_Bridge' ) && Aspire_Lab_Core_Bridge::home_sampling_eligible( $product );
		$choices[ $id ] = array( 'name' => $product->get_name(), 'home' => $home_ok, 'collection' => ! $is_card );
		$has_home_option = $has_home_option || $home_ok;
		$rows[] = '<li><span>' . esc_html( $product->get_name() ) . ' × ' . $qty . '</span><strong>' . wp_kses_post( wc_price( $product->get_price() * $qty ) ) . '</strong></li>';
	}
	ob_start(); ?>
	<section class="aspire-booking-page">
		<header><p class="aspire-booking-page__eyebrow">ASPIRE LAHORE LAB</p><h1>Complete your booking</h1><p>Apni booking details submit karein. Online payment ya postcode ki zarurat nahi.</p></header>
		<div class="aspire-booking-page__summary"><h2>Selected items</h2><ul><?php echo implode( '', $rows ); // escaped above. ?></ul><p class="aspire-booking-page__total"><span>Total</span><strong><?php echo wp_kses_post( WC()->cart->get_total() ); ?></strong></p></div>
		<form class="aspire-checkout-booking" data-aspire-checkout-booking>
			<?php foreach ( $ids as $id ) : ?><input type="hidden" name="product_ids[]" value="<?php echo esc_attr( (string) $id ); ?>"><?php endforeach; ?>
			<?php foreach ( $choices as $id => $choice ) : ?>
				<?php if ( ! $choice['collection'] ) : ?><input type="hidden" name="visits[<?php echo esc_attr( (string) $id ); ?>]" value="lab"><?php continue; endif; ?>
				<fieldset class="aspire-visit-choice"><legend><?php echo esc_html( $choice['name'] ); ?> — sample collection</legend>
					<?php if ( $choice['home'] ) : ?><label><input type="radio" name="visits[<?php echo esc_attr( (string) $id ); ?>]" value="home"> Home sample</label><?php endif; ?>
					<label><input type="radio" name="visits[<?php echo esc_attr( (string) $id ); ?>]" value="lab" checked> Visit a centre</label>
				</fieldset>
			<?php endforeach; ?>
			<div class="aspire-checkout-booking__grid">
				<label>Full name<input name="name" autocomplete="name" required></label>
				<label>Mobile number<input name="phone" type="tel" placeholder="03XX-XXXXXXX" autocomplete="tel" required></label>
				<label>City<input name="city" value="Lahore" autocomplete="address-level2"></label>
				<?php if ( $has_home_option ) : ?><label class="aspire-checkout-booking__address" hidden>Home collection address<input name="address" autocomplete="street-address" placeholder="House, street, area — no postcode"></label><?php endif; ?>
				<label>Preferred date<input name="date" type="date"></label>
				<label>Anything we should know<input name="note"></label>
			</div>
			<p data-aspire-checkout-error role="alert" hidden></p>
			<button type="submit" class="aspire-btn aspire-btn--primary">Place booking</button>
			<p class="aspire-booking-page__fine">No payment or postcode required. Booking is saved in WooCommerce and sent to WhatsApp.</p>
		</form>
	</section>
	<?php return (string) ob_get_clean();
}
function aspire_lab_checkout_content( string $content ): string {
	if ( ( function_exists('is_checkout') && is_checkout() && ! is_order_received_page() ) || ( function_exists('is_cart') && is_cart() ) ) { return aspire_lab_render_checkout_booking(); }
	return $content;
}
add_filter( 'the_content', 'aspire_lab_checkout_content', 999 );

add_filter( 'woocommerce_add_to_cart_redirect', static function ( $url ) { return function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : $url; }, 99 );
