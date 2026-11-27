<?php
/**
 * Instruments (technology) data provider.
 *
 * Source: `aspire_instrument` + Aspire_Content_Meta fields.
 *
 * @package Aspire_Lab
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Reads real instrument records.
 */
final class Aspire_Lab_Data_Instruments {

	/**
	 * Published instruments in Core's saved order.
	 *
	 * @param int $limit Maximum records (0 = all).
	 * @return array<int,array<string,mixed>>
	 */
	public static function all( int $limit = 0 ): array {
		$post_type = Aspire_Lab_Core_Bridge::INSTRUMENT_POST_TYPE;
		if ( ! post_type_exists( $post_type ) ) {
			return array();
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

			$image         = aspire_lab_post_image( (int) $post->ID, 'medium_large' );
			$highlighted   = aspire_lab_first_meta( (int) $post->ID, array( Aspire_Lab_Core_Bridge::INSTRUMENT_META['highlighted_name'] ) );
			$subheading    = aspire_lab_first_meta( (int) $post->ID, array( Aspire_Lab_Core_Bridge::INSTRUMENT_META['subheading'] ) );
			$description   = aspire_lab_first_meta( (int) $post->ID, array( Aspire_Lab_Core_Bridge::INSTRUMENT_META['description'] ) );

			$rows[] = array(
				'id'          => (int) $post->ID,
				'name'        => $post->post_title,
				'highlighted' => '' !== $highlighted ? $highlighted : $post->post_title,
				'subheading'  => $subheading,
				'description' => $description,
				'image'       => $image['url'],
				'image_alt'   => '' !== $image['alt'] ? $image['alt'] : $post->post_title,
			);
		}

		return $rows;
	}
}
