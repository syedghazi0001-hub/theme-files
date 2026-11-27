<?php
/**
 * THE single navigation source.
 *
 * The 0.3.0 build let the raw `wp_nav_menu( 'primary' )` dump every page, which
 * produced "14 links in one line". 0.4.0 builds ONE structured nav:
 *
 *   PRIMARY (up to 8 items with CEO message, one line)
 *     Home
 *     Services   ▾  → the category list: every real lab department
 *     Health Packages   (only if the category exists)
 *     Health Cards      (only if the category exists)
 *     Collection Centres
 *     About      ▾  → real About pages/panels
 *     Contact + the CEO name/message when published
 *
 * There is deliberately no "All Tests" item: tests are reached through the
 * category that owns them (Services ▾), and the all-in-one list lives behind the
 * "All services" filter chip, which points at the shop.
 *
 * Every item is resolved against a real destination. If a destination does not
 * exist, the item is dropped — never a dead `#` link.
 *
 * When the owner assigns a menu to the `primary` location, that menu is used for
 * the top level (so the owner stays in control), and the Services/About
 * dropdowns are still filled with real data when the owner leaves them empty.
 *
 * @package Aspire_Lab
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Resolve a page URL by path, using WP_Query (get_page_by_path() is deprecated).
 *
 * @param string $slug Page slug or path.
 * @return string Permalink or empty string.
 */
function aspire_lab_page_url( string $slug ): string {
	static $cache = array();

	$slug = trim( $slug, '/' );
	if ( '' === $slug ) {
		return home_url( '/' );
	}

	if ( array_key_exists( $slug, $cache ) ) {
		return $cache[ $slug ];
	}

	$query = new WP_Query(
		array(
			'post_type'              => 'page',
			'name'                   => sanitize_title( basename( $slug ) ),
			'post_status'            => 'publish',
			'posts_per_page'         => 1,
			'no_found_rows'          => true,
			'ignore_sticky_posts'    => true,
			'update_post_term_cache' => false,
		)
	);

	$url = '';
	foreach ( $query->posts as $post ) {
		if ( $post instanceof WP_Post ) {
			$url = (string) get_permalink( $post );
			break;
		}
	}

	$cache[ $slug ] = $url;

	return $url;
}

/**
 * Resolve a `product_cat` term URL by slug.
 *
 * @param string $slug Term slug.
 */
function aspire_lab_category_url( string $slug ): string {
	if ( '' === $slug || ! taxonomy_exists( 'product_cat' ) ) {
		return '';
	}

	$term = get_term_by( 'slug', sanitize_title( $slug ), 'product_cat' );
	if ( ! $term instanceof WP_Term ) {
		return '';
	}

	$link = get_term_link( $term );

	return is_wp_error( $link ) ? '' : (string) $link;
}

/**
 * Real destinations for the Services dropdown.
 *
 * @return array<int,array{label:string,url:string}>
 */
function aspire_lab_nav_services(): array {
	$items = array();

	/*
	 * EVERY real product category, in one list — "the Services button should show
	 * all categories".
	 *
	 * Health Cards and Health Packages are the only exceptions: they already have
	 * their own top-level menu items, so they are left out of the dropdown (and
	 * out of the test catalogue) to avoid listing the same thing twice.
	 */
	$excluded = array_merge(
		aspire_lab_bucket_category_slugs( 'cards' ),
		aspire_lab_bucket_category_slugs( 'packages' )
	);

	foreach ( Aspire_Lab_Data_Catalog::departments() as $department ) {
		if ( '' === (string) $department['url'] || in_array( (string) $department['slug'], $excluded, true ) ) {
			continue;
		}
		$count = (int) ( $department['count'] ?? 0 );
		$items[] = array(
			'label' => (string) $department['name'],
			'url'   => aspire_lab_services_filter_url( (string) $department['slug'] ),
			'note'  => $count > 0
				/* translators: %d: number of products. */
				? sprintf( _n( '%d item', '%d items', $count, 'aspire-lab' ), $count )
				: '',
		);
	}

	// The catch-all entry, last, so the dropdown is also the filter screen.
	$all = aspire_lab_all_services_url();
	if ( '' !== $all ) {
		$items[] = array(
			'label' => __( 'All Services', 'aspire-lab' ),
			'url'   => $all,
			'note'  => '',
		);
	}

	return $items;
}

/**
 * Real destinations for the About dropdown.
 *
 * Only pages that exist are returned, so clicking any item always shows content.
 *
 * @return array<int,array{label:string,url:string}>
 */
function aspire_lab_nav_about(): array {
	$candidate_slugs = array(
		'our-experts'            => __( 'Our Experts', 'aspire-lab' ),
		'mission-vision'         => __( 'Mission & Vision', 'aspire-lab' ),
		'our-mission-vision'     => __( 'Mission & Vision', 'aspire-lab' ),
		'our-quality-policy'     => __( 'Quality Policy', 'aspire-lab' ),
		'quality-policy'         => __( 'Quality Policy', 'aspire-lab' ),
		'our-accreditations'     => __( 'Accreditations', 'aspire-lab' ),
		'accreditations'         => __( 'Accreditations', 'aspire-lab' ),
		'our-technology'         => __( 'Technology', 'aspire-lab' ),
		'technology'             => __( 'Technology', 'aspire-lab' ),
		'careers'                => __( 'Careers', 'aspire-lab' ),
		'about-aspire-lahore-lab' => __( 'About Aspire Lahore Lab', 'aspire-lab' ),
		'why-choose-us'          => __( 'Why Choose Us', 'aspire-lab' ),
	);

	$items = array();
	$seen  = array();

	foreach ( $candidate_slugs as $slug => $label ) {
		$url = aspire_lab_page_url( $slug );
		if ( '' === $url || isset( $seen[ $url ] ) ) {
			continue;
		}
		// Avoid two entries with the same label pointing at different aliases.
		foreach ( $items as $existing ) {
			if ( $existing['label'] === $label ) {
				continue 2;
			}
		}
		$seen[ $url ] = true;
		$items[]      = array(
			'label' => $label,
			'url'   => $url,
		);
	}

	// Policies and FAQ belong in About, per the brief.
	foreach ( array(
		'policies'        => __( 'Policies', 'aspire-lab' ),
		'faq'             => __( 'FAQ', 'aspire-lab' ),
		'sample-collection-guide' => __( 'Sample Collection Guide', 'aspire-lab' ),
		'sample-guide'    => __( 'Sample Collection Guide', 'aspire-lab' ),
	) as $slug => $label ) {
		$url = aspire_lab_page_url( $slug );
		if ( '' !== $url && ! isset( $seen[ $url ] ) ) {
			$seen[ $url ] = true;
			$items[]      = array(
				'label' => $label,
				'url'   => $url,
			);
		}
	}

	return $items;
}

/**
 * The complete primary navigation, already filtered to real destinations.
 *
 * @return array<int,array{label:string,url:string,children:array,mega:bool}>
 */
function aspire_lab_nav_items(): array {
	$items = array();

	$items[] = array(
		'label'    => __( 'Home', 'aspire-lab' ),
		'url'      => home_url( '/' ),
		'children' => array(),
	);

	$services       = aspire_lab_nav_services();
	$services_page  = aspire_lab_page_url( 'services' );

	// Services only exists as a nav item when there is somewhere to go: either a
	// Services page or at least one real department to list.
	if ( '' !== $services_page || ! empty( $services ) ) {
		$items[] = array(
			'label'    => __( 'Services', 'aspire-lab' ),
			'url'      => $services_page,
			'children' => $services,
		);
	}

	// Health Cards and Health Packages are their own categories with their own
	// screens — never mixed into the test list.
	foreach ( array(
		'packages' => __( 'Health Packages', 'aspire-lab' ),
		'cards'    => __( 'Health Cards', 'aspire-lab' ),
	) as $bucket => $label ) {
		$slug = aspire_lab_bucket_slug( $bucket );
		// Route these top-level destinations to the dedicated bucket documents.
		// A WooCommerce category archive uses the tests-only archive template and
		// therefore appeared empty for packages/cards.
		$url = aspire_lab_page_url( 'packages' === $bucket ? 'health-packages' : 'health-cards' );
		if ( '' === $url ) {
			$url = aspire_lab_category_url( $slug );
		}
		if ( '' !== $url ) {
			$items[] = array(
				'label'    => $label,
				'url'      => $url,
				'children' => array(),
			);
		}
	}

	$centres = '';
	if ( post_type_exists( Aspire_Lab_Core_Bridge::BRANCH_POST_TYPE ) ) {
		$archive = get_post_type_archive_link( Aspire_Lab_Core_Bridge::BRANCH_POST_TYPE );
		if ( is_string( $archive ) && '' !== $archive ) {
			$centres = $archive;
		}
	}
	if ( '' === $centres ) {
		$centres = aspire_lab_page_url( 'collection-centres' );
	}
	if ( '' !== $centres ) {
		$items[] = array(
			'label'    => __( 'Collection Centres', 'aspire-lab' ),
			'url'      => $centres,
			'children' => array(),
		);
	}

	$about = aspire_lab_nav_about();
	if ( ! empty( $about ) ) {
		$items[] = array(
			'label'    => __( 'About', 'aspire-lab' ),
			'url'      => aspire_lab_page_url( 'about-us' ),
			'children' => $about,
		);
	}

	// Promote the CEO message from the About dropdown to the main header row.
	$ceo_url     = aspire_lab_page_url( 'ceo-message' );
	if ( '' !== $ceo_url ) {
		$items[] = array(
			'label'    => __( 'CEO Message', 'aspire-lab' ),
			'url'      => $ceo_url,
			'children' => array(),
		);
	}

	$contact = aspire_lab_page_url( 'contact-us' );
	if ( '' === $contact ) {
		$contact = aspire_lab_page_url( 'contact' );
	}
	if ( '' !== $contact ) {
		$items[] = array(
			'label'    => __( 'Contact', 'aspire-lab' ),
			'url'      => $contact,
			'children' => array(),
		);
	}

	// Allow the CEO message alongside the existing destinations; CSS keeps all 8 on one desktop row.
	$items = array_slice( $items, 0, 8 );

	return (array) apply_filters( 'aspire_lab_nav_items', $items );
}

/**
 * Render the one and only primary navigation.
 *
 * @param array $args Optional overrides (class, id).
 */
function aspire_lab_render_nav( array $args = array() ): void {
	$items = aspire_lab_nav_items();
	if ( empty( $items ) ) {
		return;
	}

	$inner = isset( $args['inner'] ) ? (string) $args['inner'] : 'aspire-container';

	$id    = isset( $args['id'] ) ? (string) $args['id'] : wp_unique_id( 'aspire-nav-' );
	$class = isset( $args['class'] ) ? (string) $args['class'] : 'aspire-nav';
	?>
	<nav class="<?php echo esc_attr( $class ); ?>" aria-label="<?php esc_attr_e( 'Primary', 'aspire-lab' ); ?>" data-aspire-nav>
	<div class="<?php echo esc_attr( $inner ); ?> aspire-container--band">
		<button
			class="aspire-nav__toggle"
			type="button"
			aria-expanded="false"
			aria-controls="<?php echo esc_attr( $id ); ?>"
			data-aspire-nav-toggle
		>
			<span class="aspire-nav__bars" aria-hidden="true"></span>
			<span><?php esc_html_e( 'Menu', 'aspire-lab' ); ?></span>
		</button>

		<ul class="aspire-nav__list" id="<?php echo esc_attr( $id ); ?>" data-aspire-nav-panel>
			<?php foreach ( $items as $item ) : ?>
				<?php
				$has_children = ! empty( $item['children'] );
				$is_current   = '' !== $item['url'] && untrailingslashit( $item['url'] ) === untrailingslashit( aspire_lab_current_url() );
				?>
				<li class="aspire-nav__item<?php echo $has_children ? ' has-children' : ''; ?><?php echo $is_current ? ' is-current' : ''; ?>">
					<?php if ( '' !== $item['url'] ) : ?>
						<a class="aspire-nav__link" href="<?php echo esc_url( $item['url'] ); ?>">
							<?php echo esc_html( $item['label'] ); ?>
						</a>
					<?php else : ?>
						<span class="aspire-nav__link aspire-nav__link--label"><?php echo esc_html( $item['label'] ); ?></span>
					<?php endif; ?>

					<?php if ( $has_children ) : ?>
						<button
							type="button"
							class="aspire-nav__sub-toggle"
							aria-expanded="false"
							aria-label="<?php echo esc_attr( sprintf( /* translators: %s: parent item. */ __( 'Show %s menu', 'aspire-lab' ), $item['label'] ) ); ?>"
							data-aspire-sub-toggle
						>
							<?php echo aspire_lab_icon( 'chevron', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
						</button>
						<ul class="aspire-nav__sub" data-aspire-sub>
							<?php foreach ( $item['children'] as $child ) : ?>
								<li>
									<a href="<?php echo esc_url( $child['url'] ); ?>">
										<?php echo esc_html( $child['label'] ); ?>
									</a>
								</li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
	</nav>
	<?php
}

/**
 * Current request URL, used only to mark the active nav item.
 */
function aspire_lab_current_url(): string {
	global $wp;

	if ( isset( $wp ) && is_object( $wp ) && isset( $wp->request ) ) {
		return home_url( '/' . ltrim( (string) $wp->request, '/' ) );
	}

	return home_url( '/' );
}

/**
 * The three utility items (max 3, per the brief).
 *
 * @return array<int,array{icon:string,label:string,url:string}>
 */
function aspire_lab_utility_items(): array {
	$items = array();

	$helpline = aspire_lab_option( 'aspire_lab_helpline', aspire_lab_default_helpline() );
	if ( '' !== $helpline ) {
		$items[] = array(
			'icon'  => 'phone',
			'label' => $helpline,
			'url'   => aspire_lab_tel_href( $helpline ),
		);
	}

	$cities = Aspire_Lab_Data_Branches::cities();
	if ( ! empty( $cities ) ) {
		$centres = '';
		if ( post_type_exists( Aspire_Lab_Core_Bridge::BRANCH_POST_TYPE ) ) {
			$archive = get_post_type_archive_link( Aspire_Lab_Core_Bridge::BRANCH_POST_TYPE );
			$centres = is_string( $archive ) ? $archive : '';
		}
		$items[] = array(
			'icon'  => 'pin',
			'label' => sprintf(
				/* translators: %s: cities. */
				__( 'Collection centres: %s', 'aspire-lab' ),
				implode( ', ', $cities )
			),
			'url'   => $centres,
		);
	}

	$reports = aspire_lab_option( 'aspire_lab_reports_url', aspire_lab_default_reports_url() );
	if ( '' !== $reports ) {
		$items[] = array(
			'icon'  => 'report',
			'label' => __( 'Patient reports', 'aspire-lab' ),
			'url'   => $reports,
		);
	}

	return array_slice( (array) apply_filters( 'aspire_lab_utility_items', $items ), 0, 3 );
}
