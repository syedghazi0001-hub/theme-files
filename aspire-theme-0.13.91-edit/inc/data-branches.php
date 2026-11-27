<?php
/**
 * Branches (Collection Centres) data provider.
 *
 * Source: `aspire_branch` (Aspire_Branch_CPT, public) + Aspire_Branch_Meta fields.
 *
 * @package Aspire_Lab
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Reads real branch records.
 */
final class Aspire_Lab_Data_Branches {

	/** @var array<string,array<int,array<string,mixed>>> */
	private static array $cache = array();

	/**
	 * Active branches only, ordered like the Core sorter (menu_order, title).
	 *
	 * Inactive branches are excluded from every visitor-facing list. The status
	 * field is Core's `_aspire_status` with the documented `active` default.
	 *
	 * @param int $limit Maximum records (0 = all).
	 * @return array<int,array<string,mixed>>
	 */
	public static function active( int $limit = 0 ): array {
		$key = 'active-' . $limit;
		if ( isset( self::$cache[ $key ] ) ) {
			return self::$cache[ $key ];
		}

		$branches = self::query( true, $limit );
		self::$cache[ $key ] = $branches;

		return $branches;
	}

	/**
	 * Alias used by the `aspire_lab_records` filter.
	 *
	 * @param int $limit Maximum records.
	 * @return array<int,array<string,mixed>>
	 */
	public static function all( int $limit = 24 ): array {
		$export = self::active( $limit );

		return array_map(
			static function ( array $branch ): array {
				unset( $branch['raw_status'] );
				return $branch;
			},
			$export
		);
	}

	/**
	 * Distinct cities that actually contain active branches.
	 *
	 * @return string[]
	 */
	public static function cities(): array {
		$cities = array();
		foreach ( self::active( 0 ) as $branch ) {
			$city = (string) $branch['city'];
			if ( '' !== $city ) {
				$cities[ $city ] = $city;
			}
		}

		return array_values( $cities );
	}

	/**
	 * Query branches and normalize the real meta into a flat shape.
	 *
	 * @param bool $active_only Skip branches whose status is not `active`.
	 * @param int  $limit       Maximum records.
	 * @return array<int,array<string,mixed>>
	 */
	private static function query( bool $active_only, int $limit ): array {
		$post_type = Aspire_Lab_Core_Bridge::BRANCH_POST_TYPE;
		if ( ! post_type_exists( $post_type ) ) {
			return array();
		}

		$args = array(
			'post_type'              => $post_type,
			'post_status'            => 'publish',
			'posts_per_page'         => $limit > 0 ? $limit : -1,
			'orderby'                => array(
				'menu_order' => 'ASC',
				'title'      => 'ASC',
			),
			'no_found_rows'          => true,
			'ignore_sticky_posts'    => true,
			'update_post_term_cache' => false,
		);

		$query = new WP_Query( $args );
		$rows  = array();

		foreach ( $query->posts as $post ) {
			if ( ! $post instanceof WP_Post ) {
				continue;
			}

			$status = strtolower( Aspire_Lab_Core_Bridge::branch_field( (int) $post->ID, 'status', Aspire_Lab_Core_Bridge::ACTIVE_STATUS ) );
			if ( $active_only && Aspire_Lab_Core_Bridge::ACTIVE_STATUS !== $status ) {
				continue;
			}

			$image = aspire_lab_post_image( (int) $post->ID, 'medium_large' );

			// A branch without a featured image falls back to the global branch
			// image configured in Aspire Core → Branches → Aspire Settings,
			// exactly as Core documents that priority.
			if ( '' === (string) $image['url'] ) {
				$global = aspire_lab_branch_global_image();
				if ( '' !== $global ) {
					$image = array(
						'url' => $global,
						'alt' => $post->post_title,
					);
				}
			}

			$maps_link = aspire_lab_safe_href( Aspire_Lab_Core_Bridge::branch_field( (int) $post->ID, 'maps_link' ) );
			$map_coords = aspire_lab_branch_map_coordinates( (int) $post->ID, $maps_link );
			$location_type = 'stat_lab' === get_post_meta( (int) $post->ID, '_aspire_location_type', true ) ? 'stat_lab' : 'branch';

			$rows[] = array(
				'id'         => (int) $post->ID,
				'title'      => $post->post_title,
				'permalink'  => (string) get_permalink( $post ),
				'city'       => Aspire_Lab_Core_Bridge::branch_field( (int) $post->ID, 'city' ),
				'address'    => Aspire_Lab_Core_Bridge::branch_field( (int) $post->ID, 'address' ),
				'phone'      => Aspire_Lab_Core_Bridge::branch_field( (int) $post->ID, 'phone' ),
				'timings'    => Aspire_Lab_Core_Bridge::branch_field( (int) $post->ID, 'timings' ),
				'custom_fields' => get_post_meta( (int) $post->ID, '_aspire_branch_custom_fields', true ),
				'maps_link'  => $maps_link,
				'location_type' => $location_type,
				'map_lat' => isset( $map_coords['lat'] ) ? (float) $map_coords['lat'] : null,
				'map_lng' => isset( $map_coords['lng'] ) ? (float) $map_coords['lng'] : null,
				'image'      => $image['url'],
				'image_alt'  => '' !== $image['alt'] ? $image['alt'] : $post->post_title,
				'excerpt'    => aspire_lab_excerpt( (string) $post->post_excerpt, 24 ),
				'raw_status' => $status,
			);
		}

		return $rows;
	}
}
