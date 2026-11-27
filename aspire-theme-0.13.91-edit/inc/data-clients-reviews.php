<?php
/**
 * Happy Clients and Reviews data providers.
 *
 * Source: `aspire_client` and `aspire_review` + Aspire_Content_Meta fields.
 *
 * @package Aspire_Lab
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Reads real client logos and patient reviews.
 */
final class Aspire_Lab_Data_Clients_Reviews {

	/**
	 * Client logos. The Featured Image is documented as the logo.
	 *
	 * @param int $limit Maximum records (0 = all).
	 * @return array<int,array<string,mixed>>
	 */
	public static function clients( int $limit = 0 ): array {
		$post_type = Aspire_Lab_Core_Bridge::CLIENT_POST_TYPE;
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

			$image = aspire_lab_post_image( (int) $post->ID, 'medium' );
			$name  = aspire_lab_first_meta( (int) $post->ID, array( Aspire_Lab_Core_Bridge::CLIENT_META['client_name'] ), $post->post_title );

			// A client with no logo and no name carries no information for a visitor.
			if ( '' === $image['url'] && '' === $name ) {
				continue;
			}

			$rows[] = array(
				'id'        => (int) $post->ID,
				'name'      => $name,
				'image'     => $image['url'],
				'image_alt' => '' !== $image['alt'] ? $image['alt'] : $name,
			);
		}

		return $rows;
	}

	/**
	 * Published reviews. A review with no text is skipped: an empty quote card
	 * would be a placeholder, which the MD forbids.
	 *
	 * @param int $limit Maximum records (0 = all).
	 * @return array<int,array<string,mixed>>
	 */
	public static function reviews( int $limit = 0 ): array {
		$post_type = Aspire_Lab_Core_Bridge::REVIEW_POST_TYPE;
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

			$text = aspire_lab_first_meta( (int) $post->ID, array( Aspire_Lab_Core_Bridge::REVIEW_META['text'] ) );
			if ( '' === $text ) {
				continue;
			}

			$rating = (int) aspire_lab_first_meta( (int) $post->ID, array( Aspire_Lab_Core_Bridge::REVIEW_META['rating'] ), '0' );
			$name   = aspire_lab_first_meta( (int) $post->ID, array( Aspire_Lab_Core_Bridge::REVIEW_META['reviewer_name'] ), $post->post_title );
			$image  = aspire_lab_post_image( (int) $post->ID, 'thumbnail' );

			$rows[] = array(
				'id'        => (int) $post->ID,
				'name'      => $name,
				'text'      => $text,
				'rating'    => max( 0, min( 5, $rating ) ),
				'image'     => $image['url'],
				'image_alt' => '' !== $image['alt'] ? $image['alt'] : $name,
			);
		}

		return $rows;
	}
}
