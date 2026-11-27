<?php
/**
 * Small, dependency-free helpers.
 *
 * @package Aspire_Lab
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Return a URL, accepting Elementor's array shape or a plain string.
 *
 * Elementor 4.4 stores URL controls as arrays. Both shapes must survive.
 *
 * @param mixed  $value   Control value.
 * @param string $default Fallback URL.
 */
function aspire_lab_url( mixed $value, string $default = '' ): string {
	if ( is_array( $value ) ) {
		$value = isset( $value['url'] ) && is_scalar( $value['url'] ) ? (string) $value['url'] : '';
	}

	$value = is_scalar( $value ) ? trim( (string) $value ) : '';
	if ( '' === $value ) {
		return $default;
	}

	return $value;
}

/**
 * Return a sanitized image data array from an Elementor MEDIA control.
 *
 * @param mixed $value Control value.
 * @return array{url:string,id:int,alt:string}
 */
function aspire_lab_media( mixed $value ): array {
	$url = '';
	$id  = 0;
	$alt = '';

	if ( is_array( $value ) ) {
		$url = isset( $value['url'] ) && is_scalar( $value['url'] ) ? (string) $value['url'] : '';
		$id  = isset( $value['id'] ) ? absint( $value['id'] ) : 0;
		if ( isset( $value['alt'] ) && is_scalar( $value['alt'] ) && '' !== (string) $value['alt'] ) {
			$alt = (string) $value['alt'];
		}
	} elseif ( is_scalar( $value ) ) {
		$url = (string) $value;
	}

	if ( $id > 0 ) {
		$meta_alt = get_post_meta( $id, '_wp_attachment_image_alt', true );
		if ( '' === $alt && is_string( $meta_alt ) ) {
			$alt = $meta_alt;
		}
	}

	return array(
		'url' => $url,
		'id'  => $id,
		'alt' => $alt,
	);
}

/**
 * Return the first non-empty scalar from a list of candidate meta keys.
 *
 * @param int      $post_id Post ID.
 * @param string[] $keys    Meta keys, most specific first.
 * @param string   $default Fallback.
 */
function aspire_lab_first_meta( int $post_id, array $keys, string $default = '' ): string {
	foreach ( $keys as $key ) {
		$value = get_post_meta( $post_id, $key, true );
		if ( is_scalar( $value ) && '' !== trim( (string) $value ) ) {
			return trim( (string) $value );
		}
	}

	return $default;
}

/**
 * Return a featured image data array for a post.
 *
 * @param int    $post_id Post ID.
 * @param string $size    Image size.
 * @return array{url:string,id:int,alt:string}
 */
function aspire_lab_post_image( int $post_id, string $size = 'large' ): array {
	$image_id = (int) get_post_thumbnail_id( $post_id );
	if ( $image_id <= 0 ) {
		return array(
			'url' => '',
			'id'  => 0,
			'alt' => '',
		);
	}

	$url = wp_get_attachment_image_url( $image_id, $size );
	$alt = get_post_meta( $image_id, '_wp_attachment_image_alt', true );

	return array(
		'url' => is_string( $url ) ? $url : '',
		'id'  => $image_id,
		'alt' => is_string( $alt ) ? $alt : '',
	);
}

/**
 * Trim a value to a plain-text excerpt.
 *
 * @param string $value Raw value.
 * @param int    $words Word count.
 */
function aspire_lab_excerpt( string $value, int $words = 28 ): string {
	$value = trim( wp_strip_all_tags( $value ) );
	if ( '' === $value ) {
		return '';
	}

	return wp_trim_words( $value, max( 1, $words ), '…' );
}

/**
 * True when the current request is a WooCommerce screen.
 */
function aspire_lab_is_woo(): bool {
	return function_exists( 'is_woocommerce' )
		&& ( is_woocommerce() || is_cart() || is_checkout() || is_account_page() );
}

/**
 * Return the configured slug for a special catalogue bucket.
 *
 * The defaults match the public ALDC category scheme; both are filterable so
 * the owner can rename categories without touching theme code.
 *
 * @param string $bucket Either `cards` or `packages`.
 */
function aspire_lab_bucket_slug( string $bucket ): string {
	$defaults = array(
		'cards'    => 'health-cards',
		'packages' => 'health-packages',
	);

	$slug = isset( $defaults[ $bucket ] ) ? $defaults[ $bucket ] : '';
	$slug = (string) apply_filters( 'aspire_lab_bucket_slug', $slug, $bucket );

	return sanitize_title( $slug );
}

/**
 * Every category slug that belongs to a bucket, including the aliases an owner
 * may have used when creating the category by hand.
 *
 * If the owner creates "Health Card", "health_card" or "Aspire Health Cards"
 * instead of the exact slug, that category still behaves as the bucket: it is
 * kept out of the test list and it drives the Health Cards page. No code change
 * is needed for any spelling.
 *
 * @param string $bucket `cards` or `packages`.
 * @return string[]
 */
function aspire_lab_bucket_slug_aliases( string $bucket ): array {
	$primary = aspire_lab_bucket_slug( $bucket );

	$aliases = array(
		'cards'    => array( 'health-card', 'health_cards', 'health-cards', 'card', 'health-card-plans', 'discount-card', 'discount-cards' ),
		'packages' => array( 'health-package', 'health_packages', 'health-packages', 'package', 'packages', 'health-plans' ),
	);

	$slugs = isset( $aliases[ $bucket ] ) ? $aliases[ $bucket ] : array();
	$slugs[] = $primary;

	$slugs = (array) apply_filters( 'aspire_lab_bucket_slug_aliases', $slugs, $bucket );

	$slugs = array_values( array_unique( array_filter( array_map( 'sanitize_title', array_map( 'strval', array_map( 'strval', $slugs ) ) ) ) ) );

	// Only keep the ones that actually exist, so nothing is invented.
	if ( taxonomy_exists( 'product_cat' ) ) {
		$slugs = array_values(
			array_filter(
				$slugs,
				static function ( string $slug ): bool {
					return (bool) term_exists( $slug, 'product_cat' );
				}
			)
		);
	}

	return $slugs;
}

/**
 * Products that are neither a test nor a health card/package.
 *
 * The public ALDC catalogue files radiology and imaging under their own
 * categories. They are real services, but presenting a CT scan as a "test" in
 * the lab directory is misleading, so they are grouped separately and only the
 * section that is specifically about them lists them.
 *
 * Every slug here is filterable through `aspire_lab_imaging_category_slugs`, and
 * the list simply matches whatever categories the owner actually creates — an
 * empty result means the sections that depend on it stay hidden.
 *
 * @return string[]
 */
function aspire_lab_imaging_category_slugs(): array {
	$defaults = array( 'radiology', 'imaging', 'x-ray', 'ultrasound', 'ct-scan', 'mri', 'diagnostic-imaging' );

	$slugs = (array) apply_filters( 'aspire_lab_imaging_category_slugs', $defaults );

	return array_values( array_unique( array_filter( array_map( 'sanitize_title', array_map( 'strval', $slugs ) ) ) ) );
}

/**
 * Does this catalogue row belong to an imaging/radiology category?
 *
 * @param array<string,mixed> $row Normalized catalogue row.
 */
function aspire_lab_is_imaging( array $row ): bool {
	$slugs = isset( $row['category_slugs'] ) && is_array( $row['category_slugs'] ) ? $row['category_slugs'] : array();

	return (bool) array_intersect( aspire_lab_imaging_category_slugs(), array_map( 'strval', $slugs ) );
}

/**
 * Every category slug (primary + aliases + name matches) that drives a bucket
 * page. Used by the catalogue queries and by the navigation.
 *
 * @param string $bucket `cards` or `packages`.
 * @return string[]
 */
function aspire_lab_bucket_category_slugs( string $bucket ): array {
	$slugs = aspire_lab_bucket_slug_aliases( $bucket );
	$slug  = aspire_lab_bucket_slug( $bucket );

	if ( '' !== $slug ) {
		$slugs[] = $slug;
	}

	if ( taxonomy_exists( 'product_cat' ) ) {
		$terms = get_terms(
			array(
				'taxonomy'   => 'product_cat',
				'hide_empty' => false,
			)
		);
		if ( ! is_wp_error( $terms ) ) {
			foreach ( $terms as $term ) {
				if ( $term instanceof WP_Term && aspire_lab_bucket_for_name( (string) $term->name ) === $bucket ) {
					$slugs[] = (string) $term->slug;
				}
			}
		}
	}

	$slugs = array_values( array_unique( array_filter( array_map( 'sanitize_title', array_map( 'strval', $slugs ) ) ) ) );

	return $slugs;
}

/**
 * Which bucket a category NAME reads as, if any.
 *
 * Used so a hand-made category called "Health Card" or "Health Package" is
 * understood without any code change.
 *
 * @param string $name Category name.
 * @return string `cards`, `packages`, or an empty string.
 */
function aspire_lab_bucket_for_name( string $name ): string {
	$name = strtolower( trim( $name ) );

	if ( '' === $name ) {
		return '';
	}

	// Plural and possessive spellings count too ("Health Card", "Health Cards",
	// "Aspire Health Packages"), so any real-world category name is understood.
	if ( preg_match( '/\bcards?\b/', $name ) ) {
		return 'cards';
	}
	if ( preg_match( '/\bpackages?\b/', $name ) ) {
		return 'packages';
	}

	return '';
}

/**
 * Category slugs that must never appear as a clinical department or a test.

 *
 * @return string[]
 */
function aspire_lab_excluded_category_slugs(): array {
	$excluded = array_merge(
		aspire_lab_bucket_slug_aliases( 'cards' ),
		aspire_lab_bucket_slug_aliases( 'packages' ),
		array(
			aspire_lab_bucket_slug( 'cards' ),
			aspire_lab_bucket_slug( 'packages' ),
		)
	);

	/*
	 * "Uncategorized" is deliberately NOT excluded any more.
	 *
	 * Most real catalogues start life with every product sitting in the default
	 * Uncategorized category. Hiding that category emptied the Services dropdown
	 * and the department rail on a fresh site — which is exactly the bug the owner
	 * reported: "Services shows only All Services". A test is a test wherever it
	 * is filed, so it is listed under whatever name the owner gave it.
	 *
	 * Only genuine card/package categories are removed: any category whose NAME
	 * reads as a card or a package, whatever slug the owner ended up with
	 * ("Health Card", "Aspire Packages", …).
	 */
	if ( taxonomy_exists( 'product_cat' ) ) {
		$terms = get_terms(
			array(
				'taxonomy'   => 'product_cat',
				'hide_empty' => false,
			)
		);
		if ( ! is_wp_error( $terms ) ) {
			foreach ( $terms as $term ) {
				if ( $term instanceof WP_Term && '' !== aspire_lab_bucket_for_name( (string) $term->name ) ) {
					$excluded[] = (string) $term->slug;
				}
			}
		}
	}

	$excluded = (array) apply_filters( 'aspire_lab_excluded_category_slugs', $excluded );

	return array_values( array_unique( array_filter( array_map( 'sanitize_title', array_map( 'strval', $excluded ) ) ) ) );
}

/**
 * Render a safe internal or external href, falling back to `#`-free markup.
 *
 * MD rule 6: no dead `#` buttons. When a URL is unknown the caller must pass an
 * empty string and the button is not rendered.
 *
 * @param string $url Candidate URL.
 */
function aspire_lab_safe_href( string $url ): string {
	$url = trim( $url );
	if ( '' === $url ) {
		return '';
	}

	$url = esc_url_raw( $url );
	if ( '' === $url ) {
		return '';
	}

	return $url;
}

/**
 * Format a fasting / report-time fact from real Core meta.
 *
 * @param string $sample_type  Sample type label.
 * @param string $fasting_req  `yes` or `no`.
 * @param int    $fasting_hours Hours.
 * @param int    $report_val   Report time value.
 * @param string $report_unit  `hours` or `days`.
 * @return array<string,string>
 */
function aspire_lab_clinical_facts( string $sample_type, string $fasting_req, int $fasting_hours, int $report_val, string $report_unit, int $report_mins = 0, int $fasting_mins = 0 ): array {
	$facts = array();

	if ( '' !== $sample_type ) {
		$facts[ __( 'Sample', 'aspire-lab' ) ] = $sample_type;
	}

	if ( 'yes' === $fasting_req ) {
		$facts[ __( 'Fasting', 'aspire-lab' ) ] = aspire_lab_duration_label( $fasting_hours, $fasting_mins, __( 'Required', 'aspire-lab' ) );
	} elseif ( 'no' === $fasting_req ) {
		$facts[ __( 'Fasting', 'aspire-lab' ) ] = __( 'Not required', 'aspire-lab' );
	}

	if ( $report_val > 0 || $report_mins > 0 ) {
		$facts[ __( 'Report in', 'aspire-lab' ) ] = 'hours' === $report_unit
			? aspire_lab_duration_label( $report_val, $report_mins )
			/* translators: %d: number of days. */
			: sprintf( _n( '%d day', '%d days', $report_val, 'aspire-lab' ), $report_val );
	}

	return $facts;
}

/**
 * "8 hours", "1 hour 30 minutes", "90 minutes", "12 hours 15 minutes".
 *
 * Hours and minutes are both supported because the laboratory's own turnaround
 * times are not always whole hours (a 90-minute profile, a 2 hour 40 minute
 * culture). When Core sends no minutes the label stays exactly as it was.
 *
 * @param int    $hours   Whole hours.
 * @param int    $minutes Extra minutes (0–59).
 * @param string $fallback Shown when both are zero.
 */
function aspire_lab_duration_label( int $hours, int $minutes = 0, string $fallback = '' ): string {
	$hours   = max( 0, $hours );
	$minutes = max( 0, min( 59, $minutes ) );

	if ( 0 === $hours && 0 === $minutes ) {
		return '' !== $fallback ? $fallback : __( 'Required', 'aspire-lab' );
	}

	$parts = array();

	if ( $hours > 0 ) {
		/* translators: %d: number of hours. */
		$parts[] = sprintf( _n( '%d hour', '%d hours', $hours, 'aspire-lab' ), $hours );
	}

	if ( $minutes > 0 ) {
		/* translators: %d: number of minutes. */
		$parts[] = sprintf( _n( '%d minute', '%d minutes', $minutes, 'aspire-lab' ), $minutes );
	}

	return implode( ' ', $parts );
}

/**
 * Render a star rating as accessible text plus glyphs.
 *
 * @param int $rating 1–5.
 */
function aspire_lab_stars( int $rating ): string {
	$rating = max( 0, min( 5, $rating ) );
	if ( 0 === $rating ) {
		return '';
	}

	return sprintf(
		'<span class="aspire-rating" role="img" aria-label="%1$s"><span aria-hidden="true">%2$s</span></span>',
		esc_attr(
			/* translators: %d: rating out of five. */
			sprintf( __( 'Rated %d out of 5', 'aspire-lab' ), $rating )
		),
		esc_html( str_repeat( '★', $rating ) . str_repeat( '☆', 5 - $rating ) )
	);
}

/**
 * The brand lockup shipped with the theme.
 *
 * A Customizer "Logo" always wins; otherwise the official Aspire lockup that
 * lives in `assets/img/aspire-logo.png` is used, so the site never falls back to
 * a grey placeholder square.
 *
 * @return array{url:string,alt:string,width:int,height:int}
 */
function aspire_lab_brand_logo(): array {
	$custom = (int) get_theme_mod( 'custom_logo' );

	if ( $custom > 0 ) {
		$url = wp_get_attachment_image_url( $custom, 'full' );
		if ( is_string( $url ) && '' !== $url ) {
			$meta = wp_get_attachment_metadata( $custom );

			return array(
				'url'    => $url,
				'alt'    => (string) get_post_meta( $custom, '_wp_attachment_image_alt', true ),
				'width'  => isset( $meta['width'] ) ? (int) $meta['width'] : 0,
				'height' => isset( $meta['height'] ) ? (int) $meta['height'] : 0,
			);
		}
	}

	return array(
		'url'    => ASPIRE_LAB_URL . '/assets/img/aspire-logo.png',
		'alt'    => __( 'Aspire Lahore Lab & Diagnostic Center', 'aspire-lab' ),
		'width'  => 1600,
		'height' => 266,
	);
}

/**
 * The site name as it should read in the UI.
 *
 * WordPress falls back to something generic ("My Blog", "WordPress") on a fresh
 * clone. Rather than print that, the theme uses the real laboratory name in its
 * own strings and only defers to the site name when the owner has actually set
 * one.
 */
function aspire_lab_site_name(): string {
	$name = trim( (string) get_bloginfo( 'name' ) );
	$bail = array( '', 'my blog', 'wordpress', 'site title', 'aspire' );

	if ( in_array( strtolower( $name ), $bail, true ) ) {
		return __( 'Aspire Lahore Lab', 'aspire-lab' );
	}

	return $name;
}

/**
 * The global collection-centre image set in Aspire Core.
 *
 * Core stores it as `aspire_core_default_branch_image_url` (Branches → Aspire
 * Settings). A branch's own featured image always wins; this is only the
 * documented fallback so a card is never a grey box.
 */
function aspire_lab_branch_global_image(): string {
	$candidates = array(
		Aspire_Lab_Core_Bridge::DEFAULT_BRANCH_IMAGE_OPTION,
		// Older/alternative Core key spellings, so an existing setting is never
		// ignored because of a key name.
		'aspire_core_branch_default_image_url',
		'aspire_default_branch_image_url',
		'aspire_core_branch_image',
	);

	foreach ( $candidates as $option ) {
		$url = (string) get_option( $option, '' );
		$url = esc_url_raw( trim( $url ) );
		if ( '' !== $url ) {
			return $url;
		}
	}

	// Nothing configured: use the shipped centre photograph so a branch card is
	// never a grey block. The owner's Core setting always wins.
	$fallback = ASPIRE_LAB_PATH . '/assets/img/branch-default.jpg';
	if ( file_exists( $fallback ) ) {
		return ASPIRE_LAB_URL . '/assets/img/branch-default.jpg';
	}

	return '';
}
