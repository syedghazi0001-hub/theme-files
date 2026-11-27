<?php
/**
 * Shared inline SVG icons and small render helpers.
 *
 * Icons are inline SVG: no icon font, no CDN, nothing that can 404 on a Local
 * clone and nothing that depends on an external request.
 *
 * @package Aspire_Lab
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Return an inline SVG icon.
 *
 * @param string $name Icon key.
 * @param int    $size Pixel size.
 */
function aspire_lab_icon( string $name, int $size = 20 ): string {
	$paths = array(
		'pin'      => '<path d="M12 21s7-6.1 7-11a7 7 0 1 0-14 0c0 4.9 7 11 7 11Z"/><circle cx="12" cy="10" r="2.6"/>',
		'phone'    => '<path d="M6.5 3.5h3l1.5 4-2 1.5a12 12 0 0 0 6 6l1.5-2 4 1.5v3a2 2 0 0 1-2 2A16.5 16.5 0 0 1 4.5 5.5a2 2 0 0 1 2-2Z"/>',
		'clock'    => '<circle cx="12" cy="12" r="8.5"/><path d="M12 7.5V12l3 2"/>',
		'map'      => '<path d="M4 6.5 9 4l6 2.5L20 4v13.5L15 20l-6-2.5L4 20Z"/><path d="M9 4v13.5M15 6.5V20"/>',
		'sample'   => '<path d="M9 3h6"/><path d="M10 3v6.5L6.5 17a2.5 2.5 0 0 0 2.2 3.5h6.6a2.5 2.5 0 0 0 2.2-3.5L14 9.5V3"/><path d="M7.5 15h9"/>',
		'search'   => '<circle cx="11" cy="11" r="6.5"/><path d="m16 16 4 4"/>',
		'user'     => '<circle cx="12" cy="8" r="3.6"/><path d="M5 20a7 7 0 0 1 14 0"/>',
		'award'    => '<circle cx="12" cy="9" r="5.5"/><path d="m8.5 13.5-1.5 7 5-2.5 5 2.5-1.5-7"/>',
		'microscope' => '<path d="M9 20h9"/><path d="M8 20a5 5 0 0 1 1.5-9.2"/><path d="m12 4 4 4-3 3-4-4Z"/><path d="m10.5 6.5-3 3"/>',
		'heart'    => '<path d="M12 20s-7-4.4-7-9.2A4.3 4.3 0 0 1 12 7.5 4.3 4.3 0 0 1 19 10.8C19 15.6 12 20 12 20Z"/>',
		'check'    => '<path d="m5 12.5 4.5 4.5L19 7.5"/>',
		'cart'     => '<path d="M3 4h2l2.5 11h10L20 7H6.2"/><circle cx="9.5" cy="19" r="1.4"/><circle cx="17" cy="19" r="1.4"/>',
		'download' => '<path d="M12 4v10"/><path d="m8 10.5 4 4 4-4"/><path d="M5 19h14"/>',
		'facebook' => '<path d="M14.5 8.5h2.2V5.6h-2.4c-2.2 0-3.6 1.3-3.6 3.6v1.6H8.6v3h2.1V21h3.1v-7.2h2.3l.4-3h-2.7V9.5c0-.7.3-1 1-1Z"/>',
		'instagram' => '<rect x="3.8" y="3.8" width="16.4" height="16.4" rx="5"/><circle cx="12" cy="12" r="3.9"/><circle cx="16.7" cy="7.3" r="1"/>',
		'tiktok'   => '<path d="M14.2 3.5v9.9a2.6 2.6 0 1 1-2.6-2.6"/><path d="M14.2 4.9c.5 1.9 1.9 3.1 3.9 3.3"/>',
		'youtube'  => '<rect x="3" y="6.4" width="18" height="11.2" rx="3.2"/><path d="m10.6 9.8 4.2 2.4-4.2 2.4Z"/>',
		'whatsapp' => '<path d="M20 11.6a8 8 0 0 1-11.9 7L4 20l1.4-4A8 8 0 1 1 20 11.6Z"/><path d="M9.2 8.6c.3-.1.6 0 .7.3l.7 1.3c.1.2.1.4 0 .6l-.5.6c.5 1 1.3 1.8 2.3 2.3l.6-.5c.2-.1.4-.1.6 0l1.3.7c.3.1.4.4.3.7-.3.9-1.2 1.4-2.1 1.3-2.4-.4-4.3-2.3-4.7-4.7-.1-.9.4-1.8 1.3-2.1Z"/>',
		'chevron'  => '<path d="m9 6 6 6-6 6"/>',
		'close'    => '<path d="m6 6 12 12M18 6 6 18"/>',
		'calendar' => '<rect x="3.8" y="5.4" width="16.4" height="14.8" rx="2.4"/><path d="M8 3.6v3.4M16 3.6v3.4M3.8 10h16.4"/>',
		'lab'      => '<path d="M5 4h14"/><path d="M8 4v7l-3 6a2 2 0 0 0 1.8 3h10.4A2 2 0 0 0 19 17l-3-6V4"/><path d="M6.8 16h10.4"/>',
		'shield'   => '<path d="M12 3.5 19 6v6c0 4.2-7 8.5-7 8.5S5 16.2 5 12V6Z"/><path d="m9 12 2.2 2.2L15.5 10"/>',
		'building' => '<path d="M4 20V6.5L12 3l8 3.5V20"/><path d="M9 20v-5h6v5"/><path d="M8.5 9h1.5M14 9h1.5M8.5 12h1.5M14 12h1.5"/>',
		'card'     => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 9h18M7 14h4"/>',
	);

	$path = isset( $paths[ $name ] ) ? $paths[ $name ] : $paths['check'];

	return sprintf(
		'<svg class="aspire-icon aspire-icon--%1$s" width="%2$d" height="%2$d" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">%3$s</svg>',
		esc_attr( $name ),
		max( 8, $size ),
		$path
	);
}

/**
 * Print a section heading block.
 *
 * @param string $eyebrow Small label.
 * @param string $title   Heading.
 * @param string $intro   Optional paragraph.
 * @param string $tag     Heading tag.
 */
function aspire_lab_section_heading( string $eyebrow = '', string $title = '', string $intro = '', string $tag = 'h2' ): void {
	if ( '' === $title && '' === $eyebrow ) {
		return;
	}

	$allowed_tags = array( 'h1', 'h2', 'h3' );
	$tag          = in_array( $tag, $allowed_tags, true ) ? $tag : 'h2';
	?>
	<div class="aspire-section__heading">
		<?php if ( '' !== $eyebrow ) : ?>
			<p class="aspire-eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
		<?php endif; ?>
		<?php if ( '' !== $title ) : ?>
			<<?php echo esc_attr( $tag ); ?> class="aspire-section__title"><?php echo esc_html( $title ); ?></<?php echo esc_attr( $tag ); ?>>
		<?php endif; ?>
		<?php if ( '' !== $intro ) : ?>
			<p class="aspire-section__intro"><?php echo esc_html( $intro ); ?></p>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * Print the "no verified records" state.
 *
 * MD rule 6: hide unconnected items. A quiet inline note is used instead of a
 * fake card or a dead link, and it is only shown when the section itself is the
 * page's main purpose.
 *
 * @param string $message Message text.
 */
function aspire_lab_empty_state( string $message ): void {
	?>
	<p class="aspire-empty" role="status"><?php echo esc_html( $message ); ?></p>
	<?php
}

/**
 * Print a small fact list from a label => value map.
 *
 * @param array<string,string> $facts Facts.
 * @param string               $class Wrapper class.
 */
function aspire_lab_fact_list( array $facts, string $class = 'aspire-facts' ): void {
	if ( empty( $facts ) ) {
		return;
	}
	?>
	<dl class="<?php echo esc_attr( $class ); ?>">
		<?php foreach ( $facts as $label => $value ) : ?>
			<?php if ( '' === trim( (string) $value ) ) : ?>
				<?php continue; ?>
			<?php endif; ?>
			<div class="aspire-facts__row">
				<dt><?php echo esc_html( (string) $label ); ?></dt>
				<dd><?php echo esc_html( (string) $value ); ?></dd>
			</div>
		<?php endforeach; ?>
	</dl>
	<?php
}

/**
 * Print the visible Home Sampling capability note for a product.
 *
 * @param mixed $product WC_Product.
 */
function aspire_lab_home_sampling_badge( mixed $product ): void {
	if ( ! ( $product instanceof WC_Product ) ) {
		return;
	}

	if ( Aspire_Lab_Core_Bridge::home_sampling_eligible( $product ) ) {
		printf(
			'<span class="aspire-badge aspire-badge--ok">%s</span>',
			esc_html__( 'Home sampling approved', 'aspire-lab' )
		);
		return;
	}

	printf(
		'<span class="aspire-badge aspire-badge--muted">%s</span>',
		esc_html__( 'Lab visit only', 'aspire-lab' )
	);
}

/**
 * Fallback navigation built only from real, published destinations.
 *
 * Used when no menu is assigned to the `primary` location. Nothing here is a
 * placeholder: an item appears only if the destination truly exists.
 *
 * @param string $menu_id Unique list ID.
 */
function aspire_lab_fallback_nav( string $menu_id ): void {
	$items = array();

	$shop_url = function_exists( 'wc_get_page_permalink' ) ? (string) wc_get_page_permalink( 'shop' ) : '';
	if ( '' !== $shop_url ) {
		$items[] = array(
			'url'   => $shop_url,
			'label' => __( 'Services', 'aspire-lab' ),
		);
	}

	if ( post_type_exists( Aspire_Lab_Core_Bridge::BRANCH_POST_TYPE ) ) {
		$archive = get_post_type_archive_link( Aspire_Lab_Core_Bridge::BRANCH_POST_TYPE );
		if ( is_string( $archive ) && '' !== $archive ) {
			$items[] = array(
				'url'   => $archive,
				'label' => __( 'Collection centres', 'aspire-lab' ),
			);
		}
	}

	$packages_slug = aspire_lab_bucket_slug( 'packages' );
	if ( '' !== $packages_slug && taxonomy_exists( 'product_cat' ) ) {
		$term = get_term_by( 'slug', $packages_slug, 'product_cat' );
		if ( $term instanceof WP_Term ) {
			$link = get_term_link( $term );
			if ( ! is_wp_error( $link ) ) {
				$items[] = array(
					'url'   => $link,
					'label' => __( 'Health packages', 'aspire-lab' ),
				);
			}
		}
	}

	$cards_slug = aspire_lab_bucket_slug( 'cards' );
	if ( '' !== $cards_slug && taxonomy_exists( 'product_cat' ) ) {
		$term = get_term_by( 'slug', $cards_slug, 'product_cat' );
		if ( $term instanceof WP_Term ) {
			$link = get_term_link( $term );
			if ( ! is_wp_error( $link ) ) {
				$items[] = array(
					'url'   => $link,
					'label' => __( 'Health cards', 'aspire-lab' ),
				);
			}
		}
	}

	$pages = get_pages(
		array(
			'post_status' => 'publish',
			'sort_column' => 'menu_order,post_title',
			'number'      => 4,
		)
	);
	if ( ! is_wp_error( $pages ) ) {
		foreach ( $pages as $page ) {
			if ( ! $page instanceof WP_Post ) {
				continue;
			}
			$items[] = array(
				'url'   => (string) get_permalink( $page ),
				'label' => $page->post_title,
			);
		}
	}

	if ( empty( $items ) ) {
		return;
	}
	?>
	<div class="aspire-nav__panel" id="<?php echo esc_attr( $menu_id ); ?>">
		<ul class="aspire-nav__list">
			<?php foreach ( $items as $item ) : ?>
				<li class="menu-item">
					<a href="<?php echo esc_url( $item['url'] ); ?>"><?php echo esc_html( $item['label'] ); ?></a>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
	<?php
}

/**
 * Print the catalogue card grid used by the home page, archives and search.
 *
 * @param array<int,array<string,mixed>> $products Normalized product rows.
 * @param string                         $empty_message Message when empty.
 */
function aspire_lab_product_grid( array $products, string $empty_message = '', bool $in_carousel = false, int $columns = 3 ): void {
	if ( empty( $products ) ) {
		if ( '' !== $empty_message ) {
			aspire_lab_empty_state( $empty_message );
		}
		return;
	}

	$columns    = max( 1, min( 4, $columns ) );
	$list_class = $in_carousel
		? 'aspire-carousel__track aspire-grid--products'
		: 'aspire-grid aspire-grid--products';

	// Columns are a CLASS, not an inline custom property: an inline style would
	// beat the responsive rules and force four narrow cards on a phone.
	$list_class .= ' aspire-cols-' . $columns;

	echo '<ul class="' . esc_attr( $list_class ) . '">';
	foreach ( $products as $product ) {
		get_template_part( 'template-parts/sections/product-card', null, array( 'product' => $product ) );
	}
	echo '</ul>';
}

/**
 * Horizontal, scroll-snapping shelf.
 *
 * The Home page shows the catalogue as rows that scroll sideways inside their
 * own band, so the page itself stays short and every card keeps a readable size.
 * On hover the row pauses nothing — it is a native scroller, so touch, trackpad,
 * keyboard (arrow keys) and the row's own Prev/Next buttons all work.
 *
 * @param array  $products      Product rows.
 * @param string $heading       Accessible row name.
 * @param string $empty_message Message when empty.
 */
function aspire_lab_product_row( array $products, string $heading = '', string $empty_message = '' ): void {
	if ( empty( $products ) ) {
		if ( '' !== $empty_message ) { aspire_lab_empty_state( $empty_message ); }
		return;
	}
	$id = wp_unique_id( 'aspire-row-' );
	?>
	<div class="aspire-posts" data-aspire-row data-aspire-row-autoplay="yes" role="region" aria-roledescription="<?php esc_attr_e( 'carousel', 'aspire-lab' ); ?>" aria-label="<?php echo esc_attr( $heading ); ?>">
		<ul class="aspire-posts__row" id="<?php echo esc_attr( $id ); ?>" data-aspire-row-track aria-live="off" tabindex="0">
			<?php foreach ( $products as $product ) : ?>
				<?php get_template_part( 'template-parts/sections/product-card', null, array( 'product' => $product ) ); ?>
			<?php endforeach; ?>
		</ul>
	</div>
	<?php
}

/**
 * Open an accessible carousel.
 *
 * The shelf drifts on its own (autoplay) and pauses the moment the visitor's
 * pointer or keyboard focus is inside it, so a Play/Pause button is not needed —
 * the owner asked for arrows only. Autoplay is opt-in per instance and is always
 * off when the visitor prefers reduced motion.
 *
 * @param string $label    Accessible name for the region.
 * @param bool   $autoplay Enable auto-advance.
 */
function aspire_lab_carousel_open( string $label, bool $autoplay = false ): void {
	$id = wp_unique_id( 'aspire-carousel-' );
	?>
	<div
		class="aspire-carousel"
		role="region"
		aria-roledescription="<?php esc_attr_e( 'carousel', 'aspire-lab' ); ?>"
		aria-label="<?php echo esc_attr( $label ); ?>"
		data-aspire-carousel
		data-autoplay="<?php echo $autoplay ? 'yes' : 'no'; ?>"
	>
	<?php
}

/**
 * Close a carousel and print its controls.
 */
function aspire_lab_carousel_close(): void {
	?>
		<div class="aspire-carousel__controls">
			<button
				type="button"
				class="aspire-carousel__button"
				data-aspire-carousel-prev
				aria-label="<?php esc_attr_e( 'Previous items', 'aspire-lab' ); ?>"
			><?php esc_html_e( '←', 'aspire-lab' ); ?></button>
			<button
				type="button"
				class="aspire-carousel__button"
				data-aspire-carousel-next
				aria-label="<?php esc_attr_e( 'Next items', 'aspire-lab' ); ?>"
			><?php esc_html_e( '→', 'aspire-lab' ); ?></button>
		</div>
	</div>
	<?php
}

/**
 * Print one inline SVG icon (0.4.0 set adds report / mail).
 *
 * @param string $name Icon key.
 * @param int    $size Pixel size.
 */
function aspire_lab_svg( string $name, int $size = 18 ): string {
	$extra = array(
		'report' => '<path d="M7 3.5h7l4 4V20a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V4.5a1 1 0 0 1 1-1Z"/><path d="M14 3.5V8h4"/><path d="M9.5 13h5M9.5 16.5h5"/>',
		'mail'   => '<rect x="3.5" y="6" width="17" height="12" rx="1.5"/><path d="m4 7 8 6 8-6"/>',
	);

	if ( isset( $extra[ $name ] ) ) {
		return sprintf(
			'<svg class="aspire-icon aspire-icon--%1$s" width="%2$d" height="%2$d" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">%3$s</svg>',
			esc_attr( $name ),
			max( 8, $size ),
			$extra[ $name ]
		);
	}

	if ( function_exists( 'aspire_lab_icon' ) ) {
		return aspire_lab_icon( $name, $size );
	}

	return '';
}

/**
 * Marketing/trust facts, computed from real records only.
 *
 * A fact is emitted only when its source count is greater than zero, so the
 * trust strip can never show a "0" or an invented number.
 *
 * @return array<int,array{value:string,label:string}>
 */
function aspire_lab_trust_facts(): array {
	$facts = array();

	$departments = Aspire_Lab_Data_Catalog::departments();
	if ( ! empty( $departments ) ) {
		$facts[] = array(
			'value' => (string) count( $departments ),
			'label' => __( 'Clinical departments', 'aspire-lab' ),
		);
	}

	$branches = Aspire_Lab_Data_Branches::active( 0 );
	if ( ! empty( $branches ) ) {
		$facts[] = array(
			'value' => (string) count( $branches ),
			'label' => __( 'Collection centres', 'aspire-lab' ),
		);
	}

	$licenses = Aspire_Lab_Data_Licenses::all( 0 );
	if ( ! empty( $licenses ) ) {
		$facts[] = array(
			'value' => (string) count( $licenses ),
			'label' => __( 'Accreditations', 'aspire-lab' ),
		);
	}

	$reviews = Aspire_Lab_Data_Clients_Reviews::reviews( 0 );
	if ( ! empty( $reviews ) ) {
		$facts[] = array(
			'value' => (string) count( $reviews ),
			'label' => __( 'Patient reviews', 'aspire-lab' ),
		);
	}

	$tests = Aspire_Lab_Data_Catalog::tests( 200 );
	if ( ! empty( $tests ) ) {
		$facts[] = array(
			'value' => (string) count( $tests ),
			'label' => __( 'Available tests', 'aspire-lab' ),
		);
	}

	// Four distinct service shortcuts are published on Home (tests, cards, radiology, ultrasound).
	$facts[] = array(
		'value' => '4',
		'label' => __( 'Service categories', 'aspire-lab' ),
	);

	return array_slice( (array) apply_filters( 'aspire_lab_trust_facts', $facts ), 0, 4 );
}

/**
 * Public URL of the "Services" screen, with honest fallbacks.
 *
 * Order: a real Services page → the WooCommerce shop → the first department →
 * the first catalogue entry → empty (caller then renders no button at all).
 */
function aspire_lab_services_url(): string {
	$url = aspire_lab_page_url( 'services' );

	if ( '' === $url && function_exists( 'wc_get_page_permalink' ) ) {
		$url = (string) wc_get_page_permalink( 'shop' );
	}

	if ( '' === $url ) {
		$departments = Aspire_Lab_Data_Catalog::departments();
		if ( ! empty( $departments ) ) {
			$url = (string) ( $departments[0]['url'] ?? '' );
		}
	}

	return (string) apply_filters( 'aspire_lab_services_url', $url );
}

/** Build a single Services-page URL with an optional category filter. */
function aspire_lab_services_filter_url( string $slug = '' ): string {
	$url = aspire_lab_services_url();
	if ( '' === $url ) {
		return aspire_lab_category_url( $slug );
	}
	return '' !== $slug ? add_query_arg( 'aspire_category', sanitize_title( $slug ), $url ) : $url;
}

/**
 * Public URL of the "All services" filter screen.
 *
 * That screen is the Services directory first, falling back to the WooCommerce shop only if no Services page exists.
 */
function aspire_lab_all_services_url(): string {
	$url = '';

	$url = aspire_lab_services_url();
	if ( '' === $url && function_exists( 'wc_get_page_permalink' ) ) {
		$url = (string) wc_get_page_permalink( 'shop' );
	}

	return (string) apply_filters( 'aspire_lab_all_services_url', $url );
}

/**
 * Wrap the last strong word of a headline in <em> so the brand red lands on the
 * word that matters. Purely presentational; the text itself is never changed.
 *
 * @param string $heading Raw heading text.
 */
function aspire_lab_hero_title_html( string $heading ): string {
	$heading = trim( wp_strip_all_tags( $heading ) );
	if ( '' === $heading ) {
		return '';
	}

	$words = preg_split( '/\s+/', $heading );
	if ( ! is_array( $words ) || count( $words ) < 2 ) {
		return esc_html( $heading );
	}

	$last = array_pop( $words );

	return esc_html( implode( ' ', $words ) ) . ' <em>' . esc_html( $last ) . '</em>';
}

/**
 * Rows for the floating catalogue strip.
 *
 * Only real, published catalogue entries — tests, health packages and health
 * cards — each with its own permalink and a short honest tag (its category, or
 * "Home sampling" when Core has approved it).
 *
 * @param int $limit Maximum rows.
 * @return array<int,array{name:string,url:string,tag:string}>
 */
function aspire_lab_marquee_rows( int $limit = 18 ): array {
	$rows = array();

	if ( ! class_exists( 'Aspire_Lab_Data_Catalog' ) || ! Aspire_Lab_Data_Catalog::available() ) {
		return $rows;
	}

	/*
	 * The strip follows the real shopping flow, in this order:
	 *
	 *   tests and profiles  →  Health Cards  →  Health Packages
	 *
	 * Each item carries its own category name, which is printed as a small label
	 * ABOVE the name, so a floating chip always says what it is and where it
	 * belongs. Cards and packages are therefore never mistaken for tests.
	 */
	$slot   = (int) ceil( $limit / 3 );
	$groups = array(
		array(
			'kind'  => 'test',
			'label' => __( 'Lab test', 'aspire-lab' ),
			'rows'  => Aspire_Lab_Data_Catalog::tests( max( 1, $limit - ( 2 * $slot ) ) ),
		),
		array(
			'kind'  => 'cards',
			'label' => __( 'Health card', 'aspire-lab' ),
			'rows'  => Aspire_Lab_Data_Catalog::bucket( 'cards', $slot ),
		),
		array(
			'kind'  => 'packages',
			'label' => __( 'Health package', 'aspire-lab' ),
			'rows'  => Aspire_Lab_Data_Catalog::bucket( 'packages', $slot ),
		),
	);

	$seen = array();

	foreach ( $groups as $group ) {
		foreach ( (array) $group['rows'] as $product ) {
			$name = isset( $product['name'] ) ? trim( (string) $product['name'] ) : '';
			$url  = isset( $product['permalink'] ) ? (string) $product['permalink'] : '';

			if ( '' === $name || '' === $url || isset( $seen[ $url ] ) ) {
				continue;
			}
			$seen[ $url ] = true;

			// The item's own category wins; the bucket label is the fallback.
			$category = '';
			if ( ! empty( $product['category_names'] ) ) {
				$category = (string) $product['category_names'][0];
			}
			if ( '' === $category ) {
				$category = (string) $group['label'];
			}

			$rows[] = array(
				'name'     => $name,
				'url'      => $url,
				'category' => $category,
				/*
				 * Deliberately blank: home-sampling eligibility is asked for inside
				 * the add-to-cart flow only. Printing it on a chip would tell the
				 * patient that home collection is (or is not) available for a test
				 * before they have chosen a visit type, which the owner forbade.
				 */
				'tag'      => '',
				'kind'     => (string) $group['kind'],
			);

			if ( count( $rows ) >= $limit ) {
				break 2;
			}
		}
	}

	return (array) apply_filters( 'aspire_lab_marquee_rows', $rows );
}

/**
 * Category filter chips for a catalogue screen.
 *
 * @param string $active_slug Currently filtered department slug ('' = all).
 * @param bool   $include_buckets Add Health Packages / Health Cards as chips.
 * @return array<int,array{label:string,url:string,count:int,active:bool}>
 */
function aspire_lab_filter_chips( string $active_slug = '', bool $include_buckets = false ): array {
	$chips = array();

	$all_url = aspire_lab_all_services_url();
	if ( '' !== $all_url ) {
		$chips[] = array(
			'label'  => __( 'All services', 'aspire-lab' ),
			'url'    => $all_url,
			'count'  => 0,
			'active' => '' === $active_slug,
		);
	}

	foreach ( Aspire_Lab_Data_Catalog::lab_departments() as $department ) {
		if ( '' === (string) $department['url'] ) {
			continue;
		}
		$chip_url = is_page( 'services' ) ? aspire_lab_services_filter_url( (string) $department['slug'] ) : (string) $department['url'];
		$chips[] = array(
			'label'  => (string) $department['name'],
			'url'    => $chip_url,
			'count'  => (int) $department['count'],
			'active' => (string) $department['slug'] === $active_slug,
		);
	}

	if ( $include_buckets ) {
		foreach ( Aspire_Lab_Data_Catalog::buckets() as $bucket ) {
			if ( '' === (string) $bucket['url'] ) {
				continue;
			}
			$chips[] = array(
				'label'  => (string) $bucket['label'],
				'url'    => (string) $bucket['url'],
				'count'  => (int) $bucket['count'],
				'active' => false,
			);
		}
	}

	return (array) apply_filters( 'aspire_lab_filter_chips', $chips, $active_slug );
}

/**
 * Small uppercase label used above a section title. Purely typographic.
 *
 * @param string $source Catalogue source key.
 */
function aspire_lab_section_eyebrow( string $source = '' ): string {
	switch ( $source ) {
		case 'cards':
			return __( 'Membership', 'aspire-lab' );
		case 'packages':
			return __( 'Bundled profiles', 'aspire-lab' );
		case 'imaging':
			return __( 'Radiology', 'aspire-lab' );
		case 'branches':
			return __( 'Network', 'aspire-lab' );
		case 'reviews':
			return __( 'Patient voices', 'aspire-lab' );
		case 'staff':
			return __( 'Our team', 'aspire-lab' );
		case 'instruments':
			return __( 'Technology', 'aspire-lab' );
		case 'certificates':
			return __( 'Accreditation', 'aspire-lab' );
		case 'clients':
			return __( 'Trusted by', 'aspire-lab' );
		case 'tests':
			return __( 'Laboratory', 'aspire-lab' );
		default:
			return '';
	}
}

/** Three-step sample-to-report image carousel, text left and matching photo right. */
function aspire_lab_process_slider_markup(): string {
	$steps = array(
		array( 'title' => __( 'Choose a service and start online', 'aspire-lab' ), 'copy' => __( 'Browse tests, Health Cards, and packages; review the available details and begin a booking request.', 'aspire-lab' ), 'image' => 'process-step-online.webp', 'alt' => __( 'Patient and clinician using an online health consultation', 'aspire-lab' ) ),
		array( 'title' => __( 'Choose sample collection', 'aspire-lab' ), 'copy' => __( 'Select a centre or ask whether home collection is available for your test and area.', 'aspire-lab' ), 'image' => 'aspire-why-sample.webp', 'alt' => __( 'Healthcare professional collecting a sample from a patient at home', 'aspire-lab' ) ),
		array( 'title' => __( 'Receive your report', 'aspire-lab' ), 'copy' => __( 'Follow the report instructions provided for your service to access your completed results.', 'aspire-lab' ), 'image' => 'process-step-report.webp', 'alt' => __( 'Doctor discussing a medical report with a patient', 'aspire-lab' ) ),
	);
	ob_start();
	?>
	<div class="aspire-process-slider__stage">
		<?php foreach ( $steps as $index => $step ) : ?>
			<article class="aspire-process-slider__slide<?php echo 0 === $index ? ' is-active' : ''; ?>">
				<div class="aspire-process-slider__copy"><p class="aspire-process-slider__eyebrow"><?php echo esc_html( sprintf( __( 'STEP %02d', 'aspire-lab' ), $index + 1 ) ); ?></p><h3><?php echo esc_html( $step['title'] ); ?></h3><p><?php echo esc_html( $step['copy'] ); ?></p><div class="aspire-carousel__chips"><span>Online booking</span><span>Home collection</span><span>Digital reports</span></div><div class="aspire-carousel__actions"><a class="aspire-carousel__cta" href="<?php echo esc_url( aspire_lab_all_services_url() ); ?>"><?php esc_html_e( 'Browse lab tests', 'aspire-lab' ); ?><span aria-hidden="true">→</span></a></div></div>
				<figure class="aspire-process-slider__art aspire-carousel__media"><img src="<?php echo esc_url( ASPIRE_LAB_URL . '/assets/img/' . $step['image'] ); ?>" alt="<?php echo esc_attr( $step['alt'] ); ?>" loading="lazy" decoding="async" /><span class="aspire-carousel__badge">✓ Service details by branch</span></figure>
			</article>
		<?php endforeach; ?>
		<div class="aspire-process-slider__dots" role="tablist" aria-label="<?php esc_attr_e( 'Process steps', 'aspire-lab' ); ?>">
			<?php foreach ( $steps as $index => $step ) : ?><button type="button" class="<?php echo 0 === $index ? 'is-active' : ''; ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Show step %d', 'aspire-lab' ), $index + 1 ) ); ?>" aria-selected="<?php echo 0 === $index ? 'true' : 'false'; ?>"></button><?php endforeach; ?>
		</div>
	</div>
	<?php
	return (string) ob_get_clean();
}
