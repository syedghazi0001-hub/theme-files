<?php
/**
 * Staff & Doctors data provider.
 *
 * Source: `aspire_staff` (admin-only CPT) + Aspire_Content_Meta fields.
 * Because the CPT is not public, records are rendered by the theme rather than
 * linked to a single page — there is no public permalink to point at.
 *
 * @package Aspire_Lab
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Reads real staff records.
 */
final class Aspire_Lab_Data_Staff {

	/** @var array<int,array<string,mixed>>|null */
	private static ?array $cache = null;

	/**
	 * Published staff records in Core's saved order.
	 *
	 * @param int $limit Maximum records (0 = all).
	 * @return array<int,array<string,mixed>>
	 */
	public static function all( int $limit = 0 ): array {
		$post_type = Aspire_Lab_Core_Bridge::STAFF_POST_TYPE;
		if ( ! post_type_exists( $post_type ) ) {
			return array();
		}

		if ( null !== self::$cache && 0 === $limit ) {
			return self::$cache;
		}

		$query = new WP_Query(
			array(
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
			)
		);

		$rows = array();
		foreach ( $query->posts as $post ) {
			if ( ! $post instanceof WP_Post ) {
				continue;
			}

			$image = aspire_lab_post_image( (int) $post->ID, 'medium' );

			$rows[] = array(
				'id'             => (int) $post->ID,
				'name'           => $post->post_title,
				'designation'    => aspire_lab_first_meta( (int) $post->ID, array( Aspire_Lab_Core_Bridge::STAFF_META['designation'] ) ),
				'specialization' => aspire_lab_first_meta( (int) $post->ID, array( Aspire_Lab_Core_Bridge::STAFF_META['specialization'] ) ),
				'description'    => aspire_lab_first_meta( (int) $post->ID, array( Aspire_Lab_Core_Bridge::STAFF_META['description'] ) ),
				'image'          => $image['url'],
				'image_alt'      => '' !== $image['alt'] ? $image['alt'] : $post->post_title,
			);
		}

		if ( 0 === $limit ) {
			self::$cache = $rows;
		}

		return $rows;
	}
}
