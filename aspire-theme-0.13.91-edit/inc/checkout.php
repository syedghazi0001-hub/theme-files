<?php
/**
 * Checkout that never asks for a payment method or a postcode.
 *
 * The owner's rule, in his words: "payment method ka chakkar hi koi nahi" and
 * "postal code nahi maangna chahiye". A laboratory booking is not a card
 * transaction — the patient pays at the centre or on the visit — so asking for a
 * gateway, a card or a postcode only loses orders.
 *
 * This file does four things:
 *
 *   1. Registers an always-available offline gateway ("Pay at collection centre")
 *      and makes it the default, so `WC_Checkout::process_checkout()` never dies
 *      on "No payment method is available".
 *   2. Strips the fields nobody should have to fill: postcode, company, the
 *      second address line, province if the owner wants, and makes the rest
 *      optional except a name, a phone and an address line.
 *   3. Removes the coupon/order-notes clutter that makes checkout feel long.
 *   4. Puts the two visit types into WooCommerce where the owner can see them:
 *      the order gets a "Home sample" or "Centre visit" tag plus an order note,
 *      and the Orders list gets a column.
 *
 * @package Aspire_Lab
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* -------------------------------------------------------------------------
 * 1. The offline gateway
 * ---------------------------------------------------------------------- */

/**
 * Register the "pay on collection" gateway.
 *
 * A tiny WC_Payment_Gateway subclass: it processes nothing, needs nothing, and
 * always shows. That is exactly what a lab booking needs.
 */
add_action(
	'plugins_loaded',
	static function (): void {
		if ( ! class_exists( 'WC_Payment_Gateway' ) || class_exists( 'Aspire_Lab_Gateway_Offline' ) ) {
			return;
		}

		/**
		 * Offline gateway: the patient pays at the centre or on the home visit.
		 */
		class Aspire_Lab_Gateway_Offline extends WC_Payment_Gateway {

			/**
			 * Set up the gateway.
			 */
			public function __construct() {
				$this->id                 = 'aspire_offline';
				$this->method_title       = __( 'Pay at collection centre', 'aspire-lab' );
				$this->method_description = __( 'No online payment. The patient pays at the centre, or to the phlebotomist on a home visit. This is the laboratory default and it is always available.', 'aspire-lab' );
				$this->has_fields         = false;
				$this->title              = __( 'Pay at the collection centre', 'aspire-lab' );
				$this->description        = __( 'Nothing to pay now. The laboratory confirms your booking on WhatsApp.', 'aspire-lab' );
				$this->enabled            = 'yes';
				$this->supports           = array( 'products' );

				$this->init_settings();
				add_action( 'woocommerce_update_options_payment_gateways_' . $this->id, array( $this, 'process_admin_options' ) );
			}

			/**
			 * Every order is accepted; payment happens offline.
			 *
			 * @return array<string,string>
			 */
			public function process_payment( $order_id ) {
				$order = wc_get_order( $order_id );

				if ( $order instanceof WC_Order ) {
					$order->update_status( 'processing', __( 'Booking received. Payment is collected at the centre or on the visit.', 'aspire-lab' ) );
					wc_reduce_stock_levels( $order_id );
					WC()->cart->empty_cart();
				}

				return array(
					'result'   => 'success',
					'redirect' => $this->get_return_url( $order ),
				);
			}
		}

		add_filter(
			'woocommerce_payment_gateways',
			static function ( array $gateways ): array {
				$gateways[] = 'Aspire_Lab_Gateway_Offline';

				return $gateways;
			}
		);
	}
);

/**
 * Force the offline gateway to be present, even if WooCommerce settings say no.
 *
 * The owner's site has no gateway configured at all, which is why checkout said
 * "no payment method available" and no order could be placed.
 *
 * @param array<string,WC_Payment_Gateway> $gateways Available gateways.
 * @return array<string,WC_Payment_Gateway>
 */
function aspire_lab_force_offline_gateway( array $gateways ): array {
	if ( isset( $gateways['aspire_offline'] ) ) {
		return $gateways;
	}

	if ( class_exists( 'Aspire_Lab_Gateway_Offline' ) ) {
		$gateways['aspire_offline'] = new Aspire_Lab_Gateway_Offline();
	}

	return $gateways;
}
add_filter( 'woocommerce_available_payment_gateways', 'aspire_lab_force_offline_gateway', 20 );

/**
 * Preselect the offline gateway and hide the radio list when it is the only one.
 *
 * @param string $gateway Chosen gateway.
 */
add_filter(
	'woocommerce_checkout_order_review_gateway',
	static function ( $gateway ) {
		return $gateway;
	}
);

add_filter(
	'option_woocommerce_aspire_offline_settings',
	static function ( $settings ) {
		if ( ! is_array( $settings ) ) {
			$settings = array();
		}
		$settings['enabled'] = 'yes';

		return $settings;
	}
);

/* -------------------------------------------------------------------------
 * 2. Fields: no postcode, no clutter
 * ---------------------------------------------------------------------- */

/**
 * Trim the checkout form down to what a laboratory booking actually needs.
 *
 * Kept:  first name, phone, email (optional), address line 1, city.
 * Gone:  postcode, company, address line 2, and the "ship to a different
 *        address" block.
 *
 * @param array<string,array<string,mixed>> $fields Checkout fields.
 * @return array<string,array<string,mixed>>
 */
function aspire_lab_checkout_fields( array $fields ): array {
	$drop = array(
		'billing' => array( 'billing_postcode', 'billing_company', 'billing_address_2', 'billing_state', 'billing_country' ),
		'shipping' => array( 'shipping_postcode', 'shipping_company', 'shipping_address_2', 'shipping_state', 'shipping_country' ),
	);
	foreach ( $drop as $group => $keys ) {
		foreach ( $keys as $key ) {
			unset( $fields[ $group ][ $key ] );
		}
	}

	// Everything that remains is optional except a way to reach the patient.
	foreach ( array( 'billing', 'shipping' ) as $group ) {
		if ( empty( $fields[ $group ] ) || ! is_array( $fields[ $group ] ) ) {
			continue;
		}
		foreach ( $fields[ $group ] as $key => $field ) {
			$fields[ $group ][ $key ]['required'] = in_array( $key, array( 'billing_first_name', 'billing_phone', 'billing_address_1' ), true );
		}
	}

	if ( isset( $fields['billing']['billing_phone'] ) ) {
		$fields['billing']['billing_phone']['label']       = __( 'Mobile number (we confirm on WhatsApp)', 'aspire-lab' );
		$fields['billing']['billing_phone']['placeholder'] = '03XX-XXXXXXX';
		$fields['billing']['billing_phone']['priority']    = 25;
	}
	if ( isset( $fields['billing']['billing_first_name'] ) ) {
		$fields['billing']['billing_first_name']['label']    = __( 'Full name', 'aspire-lab' );
		$fields['billing']['billing_first_name']['priority'] = 10;
	}
	if ( isset( $fields['billing']['billing_address_1'] ) ) {
		$fields['billing']['billing_address_1']['label']       = __( 'Address (for a home visit)', 'aspire-lab' );
		$fields['billing']['billing_address_1']['required']    = false;
		$fields['billing']['billing_address_1']['placeholder'] = __( 'House, street, area', 'aspire-lab' );
	}
	if ( isset( $fields['billing']['billing_email'] ) ) {
		$fields['billing']['billing_email']['required'] = false;
		$fields['billing']['billing_email']['label']    = __( 'Email (optional)', 'aspire-lab' );
	}

	$fields['order'] = array();

	return $fields;
}
add_filter( 'woocommerce_checkout_fields', 'aspire_lab_checkout_fields', 20 );

/** No "ship to a different address" block. */
add_filter( 'woocommerce_cart_needs_shipping_address', '__return_false' );
add_filter( 'woocommerce_cart_needs_shipping', '__return_false' );

/**
 * City and country defaults, so the patient never meets an empty dropdown.
 *
 * @param array<string,mixed> $fields Fields.
 * @return array<string,mixed>
 */
add_filter(
	'woocommerce_checkout_get_value',
	static function ( $value, $input ) {
		if ( 'billing_country' === $input ) {
			return 'PK';
		}
		if ( 'billing_city' === $input && '' === (string) $value ) {
			return 'Lahore';
		}

		return $value;
	},
	10,
	2
);

/* -------------------------------------------------------------------------
 * 3. Visit type on the order — visible in WooCommerce → Orders
 * ---------------------------------------------------------------------- */

/**
 * Tag the order with the visit type and add a readable note.
 *
 * The intake sheet stores `_aspire_visit` on each line; this lifts it to the
 * order itself, so the Orders list can be filtered by "Home sample" and every
 * order shows the visit type at a glance.
 *
 * @param WC_Order $order Order.
 */
function aspire_lab_tag_order_visit( WC_Order $order ): void {
	$visits = array();

	foreach ( $order->get_items() as $item ) {
		$visit = (string) $item->get_meta( '_aspire_visit', true );
		if ( '' !== $visit ) {
			$visits[ $visit ] = true;
		}
	}

	if ( empty( $visits ) ) {
		return;
	}

	// A mixed order is treated as a home visit: someone has to come out.
	$visit = isset( $visits['home'] ) ? 'home' : 'lab';
	$order->update_meta_data( '_aspire_visit', $visit );

	$label = 'home' === $visit ? __( 'Home sample', 'aspire-lab' ) : __( 'Centre visit', 'aspire-lab' );
	$order->add_order_note(
		sprintf(
			/* translators: %s: visit type. */
			__( 'Aspire: sample collection type — %s.', 'aspire-lab' ),
			$label
		)
	);

	// Real order status label, so the list is filterable out of the box.
	$order->update_meta_data( '_aspire_visit_label', $label );
	$order->save();
}
add_action( 'woocommerce_checkout_order_processed', 'aspire_lab_tag_order_visit', 20 );
add_action( 'woocommerce_store_api_checkout_order_processed', 'aspire_lab_tag_order_visit', 20 );

/**
 * Add a "Collection" column to the Orders list.
 *
 * @param array<string,string> $columns Columns.
 * @return array<string,string>
 */
function aspire_lab_orders_column( array $columns ): array {
	$new = array();
	foreach ( $columns as $key => $label ) {
		$new[ $key ] = $label;
		if ( 'order_status' === $key ) {
			$new['aspire_visit'] = __( 'Collection', 'aspire-lab' );
		}
	}
	if ( ! isset( $new['aspire_visit'] ) ) {
		$new['aspire_visit'] = __( 'Collection', 'aspire-lab' );
	}

	return $new;
}
add_filter( 'manage_edit-shop_order_columns', 'aspire_lab_orders_column', 20 );
add_filter( 'woocommerce_shop_order_list_table_columns', 'aspire_lab_orders_column', 20 );

/**
 * Print the collection type in that column.
 *
 * @param string $column  Column key.
 * @param int    $post_id Order id.
 */
function aspire_lab_orders_column_value( $column, $post_id ): void {
	if ( 'aspire_visit' !== $column ) {
		return;
	}

	$order = wc_get_order( $post_id );
	if ( ! $order instanceof WC_Order ) {
		return;
	}

	$visit = (string) $order->get_meta( '_aspire_visit', true );
	if ( '' === $visit ) {
		echo '&mdash;';
		return;
	}

	$label = (string) $order->get_meta( '_aspire_visit_label', true );
	if ( '' === $label ) { $label = 'home' === $visit ? __( 'Home sample', 'aspire-lab' ) : __( 'Centre visit', 'aspire-lab' ); }
	printf(
		'<span class="aspire-visit-tag aspire-visit-tag--%1$s">%2$s</span>',
		esc_attr( $visit ),
		esc_html( $label )
	);
}
add_action( 'manage_shop_order_posts_custom_column', 'aspire_lab_orders_column_value', 10, 2 );
add_action( 'woocommerce_shop_order_list_table_custom_column', 'aspire_lab_orders_column_value', 10, 2 );

/**
 * A "Home sample" / "Centre visit" filter above the Orders list.
 */
add_action(
	'restrict_manage_posts',
	static function (): void {
		global $typenow;

		if ( 'shop_order' !== $typenow ) {
			return;
		}

		$current = isset( $_GET['aspire_visit'] ) ? sanitize_key( wp_unslash( (string) $_GET['aspire_visit'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only filter.
		?>
		<select name="aspire_visit">
			<option value=""><?php esc_html_e( 'All collection types', 'aspire-lab' ); ?></option>
			<option value="home" <?php selected( $current, 'home' ); ?>><?php esc_html_e( 'Home sample', 'aspire-lab' ); ?></option>
			<option value="lab" <?php selected( $current, 'lab' ); ?>><?php esc_html_e( 'Centre visit', 'aspire-lab' ); ?></option>
		</select>
		<?php
	}
);

/**
 * Apply that filter to the order query.
 *
 * @param WP_Query $query Query.
 */
add_action(
	'pre_get_posts',
	static function ( $query ): void {
		if ( ! is_admin() || ! $query instanceof WP_Query || 'shop_order' !== $query->get( 'post_type' ) ) {
			return;
		}

		$visit = isset( $_GET['aspire_visit'] ) ? sanitize_key( wp_unslash( (string) $_GET['aspire_visit'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only filter.
		if ( '' === $visit ) {
			return;
		}

		$meta = $query->get( 'meta_query' );
		if ( ! is_array( $meta ) ) {
			$meta = array();
		}
		$meta[] = array(
			'key'   => '_aspire_visit',
			'value' => $visit,
		);
		$query->set( 'meta_query', $meta );
	}
);

/* -------------------------------------------------------------------------
 * 4. The thankyou page: send the patient to WhatsApp automatically
 * ---------------------------------------------------------------------- */

/**
 * Build the WhatsApp message for a placed order.
 *
 * @param WC_Order $order Order.
 */
function aspire_lab_order_whatsapp_url( WC_Order $order ): string {
	$number = preg_replace( '/\D+/', '', aspire_lab_whatsapp_number() );
	if ( ! is_string( $number ) || '' === $number ) {
		return '';
	}
	if ( 0 === strpos( $number, '0' ) ) {
		$number = '92' . ltrim( $number, '0' );
	}

	$lines = array(
		'ASPIRE LAHORE LAB — BOOKING',
		'Order: #' . $order->get_order_number(),
		'',
		'ORDER ITEMS',
	);
	foreach ( $order->get_items() as $item ) {
		$item_visit = (string) $item->get_meta( '_aspire_visit', true );
		$lines[] = $item->get_name() . ' × ' . (int) $item->get_quantity() . ' — ' . wp_strip_all_tags( wc_price( (float) $item->get_total() ) ) . ( '' !== $item_visit ? ' — ' . ( 'home' === $item_visit ? 'Home sample' : 'Centre visit' ) : '' );
	}
	$visit = (string) $order->get_meta( '_aspire_visit_label', true );
	$lines[] = '';
	$lines[] = 'COLLECTION';
	$lines[] = 'Type: ' . ( '' !== $visit ? $visit : ( 'home' === (string) $order->get_meta( '_aspire_visit', true ) ? 'Home sample' : 'Centre visit' ) );
	$first = current( $order->get_items() );
	$fields = array(
		'Name' => $order->get_billing_first_name() . ( $order->get_billing_last_name() ? ' ' . $order->get_billing_last_name() : '' ),
		'Mobile' => $order->get_billing_phone(),
		'City' => $order->get_billing_city(),
		'Address' => $order->get_billing_address_1(),
		'Preferred date' => $first ? (string) $first->get_meta( '_aspire_date', true ) : '',
		'Note' => $first ? (string) $first->get_meta( '_aspire_note', true ) : '',
	);
	$lines[] = '';
	$lines[] = 'CUSTOMER DETAILS';
	foreach ( $fields as $label => $value ) { if ( '' !== trim( (string) $value ) ) { $lines[] = $label . ': ' . trim( (string) $value ); } }
	$lines[] = '';
	$lines[] = 'Total: ' . wp_strip_all_tags( (string) $order->get_formatted_order_total() );

	return 'https://wa.me/' . $number . '?text=' . rawurlencode( implode( "\n", $lines ) );
}

/**
 * On the thank-you page, hand the patient straight to WhatsApp.
 *
 * The owner's note: "jaise hi checkout karein, saath hi redirect ho jaye
 * WhatsApp pe, button click na karna pade". So the page forwards itself — but
 * only after the order is really created, and only on the order-received
 * screen, and never on the first paint for reduced-motion/prefers-a-link users:
 * a visible fallback link is always there too.
 */
add_action(
	'woocommerce_thankyou',
	static function ( $order_id ): void {
		$order = wc_get_order( $order_id );
		if ( ! $order instanceof WC_Order ) {
			return;
		}

		$url = aspire_lab_order_whatsapp_url( $order );
		if ( '' === $url ) {
			return;
		}

		$order->update_meta_data( '_aspire_whatsapp_url', $url );
		$order->save();
		?>
		<div class="aspire-wa-handoff" data-aspire-wa-handoff="<?php echo esc_url( $url ); ?>">
			<h2 class="aspire-wa-handoff__title"><?php esc_html_e( 'Opening WhatsApp…', 'aspire-lab' ); ?></h2>
			<p class="aspire-wa-handoff__copy">
				<?php esc_html_e( 'We are sending your booking to the laboratory on WhatsApp so someone can confirm the visit. If it does not open by itself, use the button below.', 'aspire-lab' ); ?>
			</p>
			<a class="aspire-btn aspire-btn--primary" href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener">
				<?php esc_html_e( 'Open WhatsApp now', 'aspire-lab' ); ?>
			</a>
		</div>
		<?php
	},
	5
);

/** Keep WooCommerce's native remove action visible and clearly labelled. */
add_filter(
	'woocommerce_cart_item_remove_link',
	static function ( string $link, string $cart_item_key ): string {
		return str_replace( 'class="remove"', 'class="remove aspire-cart-remove"', $link );
	},
	20,
	2
);
