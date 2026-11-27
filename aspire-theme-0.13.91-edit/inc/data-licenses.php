<?php
/**
 * Licences & Accreditations data provider.
 *
 * Source: `aspire_license` + Aspire_Content_Meta fields, including the
 * serialized `_aspire_license_variables` label/value repeater.
 *
 * @package Aspire_Lab
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Reads real licence / accreditation records.
 */
final class Aspire_Lab_Data_Licenses {

	/**
	 * Published licences. Inactive licences are withheld from visitor output:
	 * `_aspire_license_status` allows exactly `active` or `inactive`.
	 *
	 * @param int  $limit         Maximum records (0 = all).
	 * @param bool $active_only   Skip `inactive` records.
	 * @return array<int,array<string,mixed>>
	 */
	public static function all( int $limit = 0, bool $active_only = true ): array {
		$post_type = Aspire_Lab_Core_Bridge::LICENSE_POST_TYPE;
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

			$status = strtolower( aspire_lab_first_meta( (int) $post->ID, array( Aspire_Lab_Core_Bridge::LICENSE_META['status'] ), 'active' ) );
			if ( $active_only && 'inactive' === $status ) {
				continue;
			}

			$image = aspire_lab_post_image( (int) $post->ID, 'medium' );
			$pdf_id = absint( get_post_meta( (int) $post->ID, Aspire_Lab_Core_Bridge::LICENSE_META['pdf_id'], true ) );
			$pdf_url = $pdf_id && 'application/pdf' === get_post_mime_type( $pdf_id ) ? wp_get_attachment_url( $pdf_id ) : '';

			$rows[] = array(
				'id'          => (int) $post->ID,
				'title'       => $post->post_title,
				'status'      => $status,
				'description' => aspire_lab_first_meta( (int) $post->ID, array( Aspire_Lab_Core_Bridge::LICENSE_META['description'] ) ),
				'variables'   => Aspire_Lab_Core_Bridge::license_variables( (int) $post->ID ),
				'image'       => $image['url'],
				'image_alt'   => '' !== $image['alt'] ? $image['alt'] : $post->post_title,
				'pdf_url'     => $pdf_url ? $pdf_url : '',
			);
		}

		return $rows;
	}
}
