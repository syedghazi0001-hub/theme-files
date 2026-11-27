<?php
/**
 * Aspire Core bridge.
 *
 * Every value in this file is taken from the real Aspire Core 0.10.4 source,
 * not from guesses. The MD forbids inventing CPT slugs or meta keys, so the
 * constants below are copied from the plugin classes named in each comment.
 *
 * @package Aspire_Lab
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Real record-source definitions, read from Aspire Core 0.10.4.
 */
final class Aspire_Lab_Core_Bridge {

	/** Aspire_Branch_CPT::POST_TYPE (public, archive `branches`, REST `aspire_branches`). */
	public const BRANCH_POST_TYPE = 'aspire_branch';

	/** Aspire_Content_CPTs constants; all non-public, admin-only. */
	public const STAFF_POST_TYPE      = 'aspire_staff';
	public const LICENSE_POST_TYPE    = 'aspire_license';
	public const INSTRUMENT_POST_TYPE = 'aspire_instrument';
	public const CLIENT_POST_TYPE     = 'aspire_client';
	public const REVIEW_POST_TYPE     = 'aspire_review';

	/** Aspire_Branch_Meta::META_* */
	/** Aspire Core's global branch image option (Branches → Aspire Settings). */
	public const DEFAULT_BRANCH_IMAGE_OPTION = 'aspire_core_default_branch_image_url';

	/** Aspire Core's branch popup image option. */
	public const POPUP_IMAGE_OPTION = 'aspire_core_popup_image_url';

	public const BRANCH_META = array(
		'city'      => '_aspire_city',
		'address'   => '_aspire_address',
		'maps_link' => '_aspire_maps_link',
		'status'    => '_aspire_status',
		'phone'     => '_aspire_branch_phone',
		'timings'   => '_aspire_branch_timings',
	);

	/**
	 * Legacy branch meta keys that Aspire_Branch_Meta::get_meta() falls back to.
	 * Kept for read-only compatibility so older records are not hidden.
	 */
	public const BRANCH_META_LEGACY = array(
		'city'      => '_aspire_branch_city',
		'address'   => '_aspire_branch_address',
		'maps_link' => '_aspire_branch_maps_link',
		'status'    => '_aspire_branch_status',
		'phone'     => '_aspire_branch_phone',
		'timings'   => '_aspire_branch_timings',
		'hours'     => '_aspire_branch_hours',
	);

	/** Aspire_Content_Meta::FIELDS keys per post type. */
	public const STAFF_META = array(
		'designation'    => '_aspire_staff_designation',
		'specialization' => '_aspire_staff_specialization',
		'description'    => '_aspire_staff_description',
	);

	public const LICENSE_META = array(
		'status'      => '_aspire_license_status',
		'description' => '_aspire_license_description',
		'variables'   => '_aspire_license_variables',
		'pdf_id'      => '_aspire_license_pdf_id',
	);

	public const INSTRUMENT_META = array(
		'highlighted_name' => '_aspire_instrument_highlighted_name',
		'subheading'       => '_aspire_instrument_subheading',
		'description'      => '_aspire_instrument_description',
	);

	public const CLIENT_META = array(
		'client_name' => '_aspire_client_name',
	);

	public const REVIEW_META = array(
		'reviewer_name' => '_aspire_review_reviewer_name',
		'text'          => '_aspire_review_text',
		'rating'        => '_aspire_review_rating',
	);

	/** Aspire_WC_Fields::META_* (WooCommerce product meta). */
	public const PRODUCT_META = array(
		'sample_type'      => '_aspire_sample_type',
		'fasting_req'      => '_aspire_fasting_req',
		'fasting_hours'    => '_aspire_fasting_hours',
		'fasting_mins'     => '_aspire_fasting_mins',
		'report_time_val'  => '_aspire_report_time_val',
		'report_time_mins' => '_aspire_report_time_mins',
		'report_time_unit' => '_aspire_report_time_unit',
		'home_sampling'    => '_aspire_home_sampling',
		'home_sampling_reviewed' => '_aspire_home_sampling_reviewed',
	);

	/** Aspire_Shortcodes::PRIMARY_MENU_LOCATION — the shortcode reads this location. */
	public const PRIMARY_MENU_LOCATION = 'primary';

	/** Core statuses. Aspire_Branch_Meta allows exactly these two values. */
	public const ACTIVE_STATUS = 'active';

	/**
	 * Is the Aspire Core plugin present and providing the expected surface?
	 */
	public static function core_active(): bool {
		return function_exists( 'aspire_core' )
			|| defined( 'ASPIRE_CORE_VERSION' )
			|| class_exists( 'Aspire_WC_Fields' )
			|| post_type_exists( self::BRANCH_POST_TYPE );
	}

	/**
	 * Version string of the installed Core, when it exposes one.
	 */
	public static function core_version(): string {
		return defined( 'ASPIRE_CORE_VERSION' ) ? (string) ASPIRE_CORE_VERSION : '';
	}

	/**
	 * Post types the theme can bind to, filtered through the MD contract.
	 *
	 * @return array<string,string> Record type => resolved post type slug.
	 */
	public static function record_post_types(): array {
		$map = array(
			'branches'    => self::BRANCH_POST_TYPE,
			'staff'       => self::STAFF_POST_TYPE,
			'instruments' => self::INSTRUMENT_POST_TYPE,
			'certificates' => self::LICENSE_POST_TYPE,
			'clients'     => self::CLIENT_POST_TYPE,
			'reviews'     => self::REVIEW_POST_TYPE,
		);

		return (array) apply_filters( 'aspire_lab_record_post_types', $map );
	}

	/**
	 * Resolve one record type's post type slug.
	 *
	 * @param string $record_type Record type key.
	 */
	public static function post_type_for( string $record_type ): string {
		$map = self::record_post_types();

		return isset( $map[ $record_type ] ) && is_string( $map[ $record_type ] ) ? $map[ $record_type ] : '';
	}

	/**
	 * Is the Aspire home-sampling helper available and the product approved?
	 *
	 * Aspire_WC_Fields::is_home_sampling_eligible() is the single source of
	 * truth: it requires `_aspire_home_sampling = yes` AND the explicit
	 * `_aspire_home_sampling_reviewed = yes` marker. The theme never re-derives
	 * this and never writes it.
	 *
	 * @param mixed $product WC_Product, product ID, or anything else.
	 */
	public static function home_sampling_eligible( mixed $product ): bool {
		if ( class_exists( 'Aspire_WC_Fields' ) && method_exists( 'Aspire_WC_Fields', 'is_home_sampling_eligible' ) ) {
			return (bool) Aspire_WC_Fields::is_home_sampling_eligible( $product );
		}

		return false;
	}

	/**
	 * Read a branch field using Core's own getter, then the documented fallback.
	 *
	 * @param int    $post_id Branch ID.
	 * @param string $field   One of the BRANCH_META keys.
	 * @param string $default Fallback value.
	 */
	public static function branch_field( int $post_id, string $field, string $default = '' ): string {
		if ( class_exists( 'Aspire_Branch_Meta' ) && method_exists( 'Aspire_Branch_Meta', 'get_meta' ) ) {
			$value = Aspire_Branch_Meta::get_meta( $post_id, $field, $default );
			if ( is_scalar( $value ) && '' !== trim( (string) $value ) ) {
				return trim( (string) $value );
			}
		}

		$keys = array();
		if ( isset( self::BRANCH_META[ $field ] ) ) {
			$keys[] = self::BRANCH_META[ $field ];
		}
		if ( isset( self::BRANCH_META_LEGACY[ $field ] ) ) {
			$keys[] = self::BRANCH_META_LEGACY[ $field ];
		}

		return aspire_lab_first_meta( $post_id, $keys, $default );
	}

	/**
	 * Read a licence Variables repeater (serialized label/value pairs).
	 *
	 * @param int $post_id Licence ID.
	 * @return array<int,array{label:string,value:string}>
	 */
	public static function license_variables( int $post_id ): array {
		$raw = get_post_meta( $post_id, self::LICENSE_META['variables'], true );
		if ( ! is_array( $raw ) ) {
			return array();
		}

		$pairs = array();
		foreach ( $raw as $row ) {
			if ( ! is_array( $row ) || ! isset( $row['label'], $row['value'] ) ) {
				continue;
			}
			$label = is_scalar( $row['label'] ) ? trim( (string) $row['label'] ) : '';
			$value = is_scalar( $row['value'] ) ? trim( (string) $row['value'] ) : '';
			if ( '' === $label ) {
				continue;
			}
			$pairs[] = array(
				'label' => $label,
				'value' => $value,
			);
		}

		return $pairs;
	}
}

/**
 * Provide the MD integration contract through real Core data.
 *
 * These filters let Elementor-authored pages and any third-party template ask
 * one question — "what records exist for this type?" — and get real posts back.
 */

/**
 * `aspire_lab_records` — records for a real Core type.
 *
 * @param array  $records     Preseeded records (unused by default).
 * @param string $record_type branches|staff|instruments|certificates|clients|reviews.
 * @param int    $limit       Maximum records.
 * @return array<int,array<string,mixed>>
 */
function aspire_lab_filter_records( mixed $records, string $record_type, int $limit = 24 ): array {
	$post_type = Aspire_Lab_Core_Bridge::post_type_for( $record_type );
	if ( '' === $post_type || ! post_type_exists( $post_type ) ) {
		return array();
	}

	switch ( $record_type ) {
		case 'branches':
			return Aspire_Lab_Data_Branches::all( $limit );
		case 'staff':
			return Aspire_Lab_Data_Staff::all( $limit );
		case 'instruments':
			return Aspire_Lab_Data_Instruments::all( $limit );
		case 'certificates':
			return Aspire_Lab_Data_Licenses::all( $limit );
		case 'clients':
			return Aspire_Lab_Data_Clients_Reviews::clients( $limit );
		case 'reviews':
			return Aspire_Lab_Data_Clients_Reviews::reviews( $limit );
	}

	return array();
}
add_filter( 'aspire_lab_records', 'aspire_lab_filter_records', 10, 3 );

/**
 * `aspire_lab_record_facts` — verified label => value facts for a record.
 *
 * @param array $facts Existing facts.
 * @param mixed $object WP_Post|WC_Product|int.
 * @return array<string,string>
 */
function aspire_lab_filter_record_facts( mixed $facts, mixed $object ): array {
	$facts = is_array( $facts ) ? $facts : array();
	$id    = 0;

	if ( is_object( $object ) && isset( $object->ID ) ) {
		$id = (int) $object->ID;
	} elseif ( is_numeric( $object ) ) {
		$id = (int) $object;
	}

	if ( $id <= 0 ) {
		return $facts;
	}

	$post_type = (string) get_post_type( $id );

	if ( Aspire_Lab_Core_Bridge::BRANCH_POST_TYPE === $post_type ) {
		$city    = Aspire_Lab_Core_Bridge::branch_field( $id, 'city' );
		$phone   = Aspire_Lab_Core_Bridge::branch_field( $id, 'phone' );
		$timings = Aspire_Lab_Core_Bridge::branch_field( $id, 'timings' );
		if ( '' !== $city ) {
			$facts[ __( 'City', 'aspire-lab' ) ] = $city;
		}
		if ( '' !== $phone ) {
			$facts[ __( 'Phone', 'aspire-lab' ) ] = $phone;
		}
		if ( '' !== $timings ) {
			$facts[ __( 'Timings', 'aspire-lab' ) ] = $timings;
		}
	}

	if ( 'product' === $post_type && function_exists( 'wc_get_product' ) ) {
		$product = wc_get_product( $id );
		if ( $product instanceof WC_Product ) {
			$facts = array_merge( $facts, Aspire_Lab_Data_Catalog::product_facts( $product ) );
		}
	}

	return $facts;
}
add_filter( 'aspire_lab_record_facts', 'aspire_lab_filter_record_facts', 10, 2 );

/**
 * `aspire_lab_binding_status` — read-only rows for the status screen.
 *
 * @return array<int,array{label:string,value:string,state:string}>
 */
function aspire_lab_binding_status_rows(): array {
	$rows = array();

	$rows[] = array(
		'label' => __( 'Aspire Core plugin', 'aspire-lab' ),
		'value' => Aspire_Lab_Core_Bridge::core_active()
			? sprintf(
				/* translators: %s: plugin version. */
				__( 'Detected, version %s', 'aspire-lab' ),
				'' !== Aspire_Lab_Core_Bridge::core_version() ? Aspire_Lab_Core_Bridge::core_version() : __( 'unknown', 'aspire-lab' )
			)
			: __( 'Not detected — record sections stay hidden', 'aspire-lab' ),
		'state' => Aspire_Lab_Core_Bridge::core_active() ? 'ok' : 'blocked',
	);

	foreach ( Aspire_Lab_Core_Bridge::record_post_types() as $record_type => $post_type ) {
		$exists = is_string( $post_type ) && post_type_exists( $post_type );
		$count  = $exists ? wp_count_posts( $post_type ) : null;
		$total  = 0;
		if ( is_object( $count ) ) {
			foreach ( array( 'publish', 'draft', 'pending', 'private', 'future' ) as $status ) {
				$total += isset( $count->$status ) ? (int) $count->$status : 0;
			}
		}

		$rows[] = array(
			'label' => sprintf( '%s (%s)', $record_type, (string) $post_type ),
			'value' => ! $exists
				? __( 'Post type not registered by Core', 'aspire-lab' )
				: sprintf(
					/* translators: %d: record count. */
					_n( '%d record', '%d records', $total, 'aspire-lab' ),
					$total
				),
			'state' => $exists ? 'ok' : 'blocked',
		);
	}

	$woo = function_exists( 'wc_get_products' );
	$rows[] = array(
		'label' => __( 'WooCommerce catalogue', 'aspire-lab' ),
		'value' => $woo ? __( 'Available', 'aspire-lab' ) : __( 'Not available — catalogue sections stay hidden', 'aspire-lab' ),
		'state' => $woo ? 'ok' : 'blocked',
	);

	$home_sampling = class_exists( 'Aspire_WC_Fields' ) && method_exists( 'Aspire_WC_Fields', 'is_home_sampling_eligible' );
	$rows[] = array(
		'label' => __( 'Home Sampling eligibility helper', 'aspire-lab' ),
		'value' => $home_sampling
			? __( 'Available — approved products only', 'aspire-lab' )
			: __( 'Missing in Core — every product is treated as Lab Visit only', 'aspire-lab' ),
		'state' => $home_sampling ? 'ok' : 'blocked',
	);

	return $rows;
}

add_filter( 'aspire_lab_binding_status', 'aspire_lab_binding_status_rows' );
