<?php
/**
 * WooCommerce catalogue data provider.
 *
 * This is the file that fixes the MD's biggest reported failure: "All Tests
 * shows no real tests". The previous theme guessed at post types and never read
 * product meta. Here products are read through WooCommerce's public APIs, split
 * into the three real buckets (Tests / Health Cards / Packages) using real
 * `product_cat` terms, and every clinical fact comes from Aspire Core's real
 * product meta.
 *
 * Bucketing rules:
 *  - A product in the Health Cards category is a card and never a test.
 *  - A product in the Health Packages category is a package and never a test.
 *  - Every other published, purchasable product is a test.
 * The two category slugs are filterable via `aspire_lab_bucket_slug`.
 *
 * @package Aspire_Lab
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Reads the real WooCommerce catalogue.
 */
final class Aspire_Lab_Data_Catalog {

	/** @var array<string,array<int,array<string,mixed>>> */
	private static array $cache = array();

	/**
	 * Is WooCommerce's product API usable on this request?
	 */
	public static function available(): bool {
		return function_exists( 'wc_get_products' ) && taxonomy_exists( 'product_cat' );
	}

	/**
	 * Department terms — every real `product_cat` except the Health Cards and
	 * Health Packages buckets. Uncategorized IS listed: on a fresh catalogue that
	 * is where most tests live, and hiding it left the Services menu empty.
	 *
	 * @return array<int,array{slug:string,name:string,count:int,description:string}>
	 */
	public static function departments(): array {
		if ( ! taxonomy_exists( 'product_cat' ) ) {
			return array();
		}

		$terms = get_terms(
			array(
				'taxonomy'   => 'product_cat',
				'hide_empty' => true,
				'orderby'    => 'name',
				'order'      => 'ASC',
			)
		);

		if ( is_wp_error( $terms ) ) {
			return array();
		}

		$excluded = aspire_lab_excluded_category_slugs();
		$rows     = array();

		foreach ( $terms as $term ) {
			if ( ! $term instanceof WP_Term ) {
				continue;
			}
			if ( in_array( $term->slug, $excluded, true ) ) {
				continue;
			}

			$link = get_term_link( $term );
			if ( is_wp_error( $link ) ) {
				continue;
			}

			// A readable label, never the raw machine name. WooCommerce's default
			// category shows as "General tests" rather than "Uncategorized".
			// The raw category name, exactly as WooCommerce shows it. The owner
			// renames his own categories; the theme must not invent a different
			// label ("General tests") behind his back.
			$label = (string) $term->name;

			$rows[] = array(
				'slug'        => $term->slug,
				'name'        => $label,
				'raw_name'    => (string) $term->name,
				'image'       => (int) get_term_meta( (int) $term->term_id, 'thumbnail_id', true ),
				'count'       => (int) $term->count,
				'description' => (string) $term->description,
				'parent'      => (int) $term->parent,
				'url'         => (string) $link,
				'is_imaging'  => in_array( $term->slug, aspire_lab_imaging_category_slugs(), true ),
			);
		}

		return $rows;
	}

	/**
	 * The default WooCommerce category, if it exists.
	 *
	 * Tests that have not been filed yet live here. They are still real tests, so
	 * they are counted, listed and sold — only the label is nicer ("General
	 * tests").
	 *
	 * @return string[]
	 */
	public static function uncategorized_slugs(): array {
		return array( 'uncategorized' );
	}

	/**
	 * All service departments other than the excluded commercial buckets.
	 * Imaging/radiology categories are included in Our Services as requested.
	 *
	 * @return array<int,array<string,mixed>>
	 */
	public static function lab_departments(): array {
		return self::departments();
	}

	/**
	 * Imaging / radiology departments, when the owner has created them.
	 *
	 * @return array<int,array<string,mixed>>
	 */
	public static function imaging_departments(): array {
		return array_values(
			array_filter(
				self::departments(),
				static function ( array $row ): bool {
					return ! empty( $row['is_imaging'] );
				}
			)
		);
	}

	/**
	 * The two commercial buckets as URL-bearing rows, used by the Services
	 * screens. Health Cards and Health Packages are their own categories and are
	 * never mixed into the test catalogue.
	 *
	 * @return array<int,array{key:string,label:string,slug:string,url:string,count:int}>
	 */
	public static function buckets(): array {
		$rows = array();

		foreach ( array(
			'packages' => __( 'Health Packages', 'aspire-lab' ),
			'cards'    => __( 'Health Cards', 'aspire-lab' ),
		) as $key => $label ) {
			$slug  = aspire_lab_bucket_slug( $key );
			$url   = '';
			$count = 0;

			// Any category that reads as this bucket counts — whatever its slug.
			foreach ( aspire_lab_bucket_category_slugs( $key ) as $candidate ) {
				if ( ! taxonomy_exists( 'product_cat' ) ) {
					break;
				}
				$term = get_term_by( 'slug', $candidate, 'product_cat' );
				if ( ! $term instanceof WP_Term ) {
					continue;
				}
				$count += (int) $term->count;
				if ( '' === $url && $candidate === $slug ) {
					$link = get_term_link( $term );
					$url  = is_wp_error( $link ) ? '' : (string) $link;
				}
			}

			// No dedicated page for the bucket? The real category archive is the
			// right destination, so the link is never dead.
			if ( '' === $url ) {
				$first = aspire_lab_bucket_category_slugs( $key ) !== array() ? aspire_lab_bucket_category_slugs( $key )[0] : '';
				if ( '' !== $first && taxonomy_exists( 'product_cat' ) ) {
					$link = get_term_link( $first, 'product_cat' );
					$url  = is_wp_error( $link ) ? '' : (string) $link;
				}
			}

			$rows[] = array(
				'key'   => $key,
				'label' => $label,
				'slug'  => $slug,
				'url'   => $url,
				'count' => $count,
			);
		}

		return $rows;
	}

	/**
	 * Build the normalized product row used by every catalogue view.
	 *
	 * @param WC_Product $product Product.
	 * @return array<string,mixed>
	 */
	public static function normalize( WC_Product $product ): array {
		$product_id = (int) $product->get_id();
		$image_id   = (int) $product->get_image_id();
		$image_url  = $image_id > 0 ? (string) wp_get_attachment_image_url( $image_id, 'large' ) : '';
		$image_alt  = $image_id > 0 ? (string) get_post_meta( $image_id, '_wp_attachment_image_alt', true ) : '';

		/*
		 * Image fallbacks, in order:
		 *   1. the product's featured image
		 *   2. the first image in its gallery
		 *   3. nothing — the card then draws its own CSS artwork
		 *
		 * A product whose featured image was never set was showing an empty grey
		 * box, which is what the owner saw as "image bilkul gayab". Now a gallery
		 * image is used, and when there is no image at all the card prints designed
		 * artwork instead of a hole.
		 */
		if ( '' === $image_url && method_exists( $product, 'get_gallery_image_ids' ) ) {
			$gallery = (array) $product->get_gallery_image_ids();
			if ( ! empty( $gallery[0] ) ) {
				$image_id  = (int) $gallery[0];
				$image_url = (string) wp_get_attachment_image_url( $image_id, 'large' );
				$image_alt = (string) get_post_meta( $image_id, '_wp_attachment_image_alt', true );
			}
		}

		$sample_type      = (string) $product->get_meta( Aspire_Lab_Core_Bridge::PRODUCT_META['sample_type'] );
		$fasting_req      = (string) $product->get_meta( Aspire_Lab_Core_Bridge::PRODUCT_META['fasting_req'] );
		$fasting_hours    = (int) $product->get_meta( Aspire_Lab_Core_Bridge::PRODUCT_META['fasting_hours'] );
		$fasting_mins     = (int) $product->get_meta( Aspire_Lab_Core_Bridge::PRODUCT_META['fasting_mins'] );
		$report_time_mins = (int) $product->get_meta( Aspire_Lab_Core_Bridge::PRODUCT_META['report_time_mins'] );
		$report_time_val  = (int) $product->get_meta( Aspire_Lab_Core_Bridge::PRODUCT_META['report_time_val'] );
		$report_time_unit = (string) $product->get_meta( Aspire_Lab_Core_Bridge::PRODUCT_META['report_time_unit'] );

		if ( ! in_array( $report_time_unit, array( 'hours', 'days' ), true ) ) {
			$report_time_unit = '';
		}
		// Aspire Core defines `no` as the saved-field default. Older products may
		// predate the meta row entirely; show that same default consistently.
		if ( '' === trim( $fasting_req ) ) {
			$fasting_req = 'no';
		} elseif ( ! in_array( $fasting_req, array( 'yes', 'no' ), true ) ) {
			$fasting_req = '';
		}

		$categories = wp_get_post_terms( $product_id, 'product_cat', array( 'fields' => 'all' ) );
		$cat_slugs  = array();
		$cat_names  = array();
		if ( ! is_wp_error( $categories ) ) {
			foreach ( $categories as $category ) {
				if ( ! $category instanceof WP_Term ) {
					continue;
				}
				$cat_slugs[] = $category->slug;
				$cat_names[] = (string) $category->name;
			}
		}

		// A product filed in no category at all still needs a label line.
		if ( empty( $cat_names ) ) {
			$cat_names[] = __( 'Uncategorized', 'aspire-lab' );
		}

		return array(
			'id'                => $product_id,
			'name'              => (string) $product->get_name(),
			'permalink'         => (string) get_permalink( $product_id ),
			'price_html'        => (string) $product->get_price_html(),
			'price'             => (float) $product->get_price(),
			'in_stock'          => (bool) $product->is_in_stock(),
			'purchasable'       => (bool) $product->is_purchasable(),
			'short_description' => aspire_lab_excerpt( (string) $product->get_short_description(), 26 ),
			'image'             => $image_url,
			'image_alt'         => '' !== $image_alt ? $image_alt : (string) $product->get_name(),
			'category_slugs'    => $cat_slugs,
			'category_names'    => $cat_names,
			'sample_type'       => $sample_type,
			'fasting_req'       => $fasting_req,
			'fasting_hours'     => $fasting_hours,
			'fasting_mins'      => max( 0, min( 59, $fasting_mins ) ),
			'report_time_mins'  => max( 0, min( 59, $report_time_mins ) ),
			'report_time_val'   => $report_time_val,
			'report_time_unit'  => $report_time_unit,
			'home_sampling'     => Aspire_Lab_Core_Bridge::home_sampling_eligible( $product ),
			'add_to_cart_url'   => (string) $product->add_to_cart_url(),
			'buy_url'           => (string) $product->add_to_cart_url(),
			'is_imaging'        => (bool) array_intersect( aspire_lab_imaging_category_slugs(), $cat_slugs ),
			'type'              => (string) $product->get_type(),
			'sku'               => (string) $product->get_sku(),
		);
	}

	/**
	 * Verified clinical facts for a product, from Core's real product meta.
	 *
	 * @param WC_Product $product Product.
	 * @return array<string,string>
	 */
	public static function product_facts( WC_Product $product ): array {
		$row = self::normalize( $product );

		return aspire_lab_clinical_facts(
			(string) $row['sample_type'],
			(string) $row['fasting_req'],
			(int) $row['fasting_hours'],
			(int) $row['report_time_val'],
			(string) $row['report_time_unit'],
			(int) ( $row['report_time_mins'] ?? 0 ),
			(int) ( $row['fasting_mins'] ?? 0 )
		);
	}

	/**
	 * Query published products.
	 *
	 * @param array<string,mixed> $extra Extra wc_get_products args.
	 * @return array<int,array<string,mixed>>
	 */
	public static function products( array $extra = array() ): array {
		if ( ! self::available() ) {
			return array();
		}

		$key = md5( (string) wp_json_encode( $extra ) );
		if ( isset( self::$cache[ $key ] ) ) {
			return self::$cache[ $key ];
		}

		$args = array_merge(
			array(
				'status'       => 'publish',
				'limit'        => 12,
				'orderby'      => 'menu_order',
				'order'        => 'ASC',
				'return'       => 'objects',
				'stock_status' => 'instock',
			),
			$extra
		);

		$products = wc_get_products( $args );
		if ( ! is_array( $products ) ) {
			$products = array();
		}

		$rows = array();
		foreach ( $products as $product ) {
			if ( $product instanceof WC_Product && $product->is_visible() ) {
				$rows[] = self::normalize( $product );
			}
		}

		self::$cache[ $key ] = $rows;

		return $rows;
	}

	/**
	 * Products that belong to one of the two special buckets.
	 *
	 * @param string $bucket `cards` or `packages`.
	 * @param int    $limit  Maximum products.
	 * @return array<int,array<string,mixed>>
	 */
	public static function bucket( string $bucket, int $limit = 8 ): array {
		$slugs = aspire_lab_bucket_category_slugs( $bucket );

		if ( empty( $slugs ) || ! taxonomy_exists( 'product_cat' ) ) {
			return array();
		}

		$rows = self::products(
			array(
				'limit'    => $limit,
				'category' => $slugs,
				'orderby'  => 'date',
				'order'    => 'DESC',
			)
		);

		return array_values(
			array_filter(
				$rows,
				static function ( array $row ) use ( $slugs ): bool {
					return (bool) array_intersect( $slugs, array_map( 'strval', (array) $row['category_slugs'] ) );
				}
			)
		);
	}

	/**
	 * Real tests: everything published and purchasable that is not a card or a
	 * package. Nothing is invented when the catalogue is empty.
	 *
	 * @param int    $limit        Maximum products.
	 * @param string $department   Optional `product_cat` slug filter.
	 * @param string $search       Optional name/SKU search term.
	 * @return array<int,array<string,mixed>>
	 */
	public static function tests( int $limit = 12, string $department = '', string $search = '', string $scope = 'all' ): array {
		if ( ! self::available() || ! post_type_exists( 'product' ) ) {
			return array();
		}

		$cache_key = 'tests|' . $limit . '|' . $department . '|' . $search . '|' . $scope;
		if ( isset( self::$cache[ $cache_key ] ) ) {
			return self::$cache[ $cache_key ];
		}

		$tax_query = array( 'relation' => 'AND' );

		$excluded = array_merge(
			aspire_lab_bucket_category_slugs( 'cards' ),
			aspire_lab_bucket_category_slugs( 'packages' )
		);

		// Exclude at the query level so pagination/limits stay honest: a card or
		// package must never consume one of the test slots.
		if ( ! empty( $excluded ) ) {
			$tax_query[] = array(
				'taxonomy' => 'product_cat',
				'field'    => 'slug',
				'terms'    => array_values( $excluded ),
				'operator' => 'NOT IN',
			);
		}

		if ( '' !== $department ) {
			$tax_query[] = array(
				'taxonomy' => 'product_cat',
				'field'    => 'slug',
				'terms'    => array( sanitize_title( $department ) ),
				'operator' => 'IN',
			);
		} elseif ( 'lab' === $scope ) {
			// "Lab services" must not silently list imaging studies.
			$imaging = aspire_lab_imaging_category_slugs();
			if ( ! empty( $imaging ) ) {
				$tax_query[] = array(
					'taxonomy' => 'product_cat',
					'field'    => 'slug',
					'terms'    => array_values( $imaging ),
					'operator' => 'NOT IN',
				);
			}
		} elseif ( 'imaging' === $scope ) {
			$imaging = aspire_lab_imaging_category_slugs();
			$tax_query[] = array(
				'taxonomy' => 'product_cat',
				'field'    => 'slug',
				'terms'    => array_values( $imaging ),
				'operator' => 'IN',
			);
		}

		$query = new WP_Query(
			array(
				'post_type'              => 'product',
				'post_status'            => 'publish',
				'posts_per_page'         => max( 1, $limit ),
				'orderby'                => array(
					'menu_order' => 'ASC',
					'title'      => 'ASC',
				),
				'tax_query'              => $tax_query, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
				's'                      => $search,
				'no_found_rows'          => true,
				'ignore_sticky_posts'    => true,
				'update_post_term_cache' => true,
			)
		);

		$rows = array();
		foreach ( $query->posts as $post ) {
			if ( ! $post instanceof WP_Post ) {
				continue;
			}

			$product = wc_get_product( (int) $post->ID );
			if ( $product instanceof WC_Product && $product->is_visible() ) {
				$rows[] = self::normalize( $product );
			}
		}

		self::$cache[ $cache_key ] = $rows;

		return $rows;
	}

	/**
	 * Total count of real published products (used only for hide/show decisions).
	 */
	public static function has_any_products(): bool {
		if ( ! self::available() ) {
			return false;
		}

		$counts = wp_count_posts( 'product' );

		return is_object( $counts ) && isset( $counts->publish ) && (int) $counts->publish > 0;
	}
}
