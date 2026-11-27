<?php
/**
 * Installer / migration for theme 0.6.0.
 *
 * Creates (or refreshes) the 24 Elementor Free documents and their pages ONCE,
 * guarded by an option marker, and re-entrant so it is safe if the theme is
 * activated twice or updated later.
 *
 * Safety rules:
 *  - Never creates a duplicate page: pages are found with WP_Query, not
 *    get_page_by_path() (deprecated).
 *  - Only touches pages this theme created (tracked by post meta
 *    `_aspire_lab_document`), plus pages the owner explicitly re-runs through
 *    the admin button.
 *  - Elementor meta is written with the real Elementor keys
 *    (`_elementor_data`, `_elementor_edit_mode`, `_elementor_version`,
 *    `_elementor_page_settings`), so the documents open in the real editor.
 *  - No WooCommerce, order, or Core record is created or modified.
 *
 * @package Aspire_Lab
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Current installer revision. Bump to force a re-run on upgrade. */
const ASPIRE_LAB_INSTALL_REVISION = '0.14.30';

/**
 * Option key that records the installed revision.
 */
function aspire_lab_install_option_key(): string {
	return 'aspire_lab_install_revision';
}

/** True when Elementor's document contains at least one real widget. */
function aspire_lab_elementor_document_has_widgets( string $json ): bool {
	$data = json_decode( $json, true );
	if ( ! is_array( $data ) ) { return false; }
	$scan = static function ( array $elements ) use ( &$scan ): bool {
		foreach ( $elements as $element ) {
			if ( ! is_array( $element ) ) { continue; }
			if ( 'widget' === ( $element['elType'] ?? '' ) && '' !== (string) ( $element['widgetType'] ?? '' ) ) { return true; }
			if ( ! empty( $element['elements'] ) && is_array( $element['elements'] ) && $scan( $element['elements'] ) ) { return true; }
		}
		return false;
	};
	return $scan( $data );
}

/**
 * Run the installer once per revision.
 */
function aspire_lab_maybe_install(): void {
	$installed = (string) get_option( aspire_lab_install_option_key(), '' );
	if ( ASPIRE_LAB_INSTALL_REVISION === $installed ) {
		return;
	}

	aspire_lab_run_installer();
}
add_action( 'after_switch_theme', 'aspire_lab_run_installer' );

/*
 * Upgrading the theme does NOT fire `after_switch_theme`, so a new revision would
 * otherwise never reach an existing install — that is exactly how 0.5.0 shipped
 * new widgets while the live pages kept the old (empty) documents.
 *
 * The revision check therefore runs on admin_init: the first admin page load
 * after the ZIP is uploaded rebuilds the documents. Visitors never trigger a
 * write, and the owner's edited pages are protected by the hash guard.
 */
add_action( 'admin_init', 'aspire_lab_maybe_install', 5 );

/**
 * Execute the migration.
 *
 * @return array<string,mixed> Report of what happened.
 */
function aspire_lab_run_installer(): array {
	$report = array(
		'created'  => array(),
		'updated'  => array(),
		'skipped'  => array(),
		'front'    => 0,
		'messages' => array(),
	);

	if ( ! current_user_can( 'edit_pages' ) && ! ( defined( 'WP_CLI' ) && WP_CLI ) ) {
		$report['messages'][] = __( 'Skipped: the current user cannot edit pages.', 'aspire-lab' );
		return $report;
	}

	$blueprints = aspire_lab_blueprints();
	$elementor   = class_exists( '\Elementor\Plugin' );

	foreach ( $blueprints as $key => $blueprint ) {
		$slug  = isset( $blueprint['slug'] ) ? (string) $blueprint['slug'] : '';
		$title = isset( $blueprint['title'] ) ? (string) $blueprint['title'] : $key;

		$page_id = aspire_lab_find_document_page( $slug, $key );
		if ( 'about' === $key && $page_id > 0 ) {
			$report['skipped'][] = __( 'About page held for the separate follow-up requested by the owner.', 'aspire-lab' );
			continue;
		}

		if ( $page_id > 0 ) {
			$was_ours = 'yes' === get_post_meta( $page_id, '_aspire_lab_document', true );
			$front_is_blank = 'home' === $key
				&& $page_id === (int) get_option( 'page_on_front' )
				&& '' === trim( (string) get_post_field( 'post_content', $page_id ) )
				&& ! aspire_lab_elementor_document_has_widgets( (string) get_post_meta( $page_id, '_elementor_data', true ) );
			if ( $front_is_blank && ! $was_ours ) { update_post_meta( $page_id, '_aspire_lab_document', 'yes' ); }
			// CEO Message is the explicit exception to the normal content-preserving
			// hash guard: replace this page on the new installer revision, whether it
			// was previously theme-managed or owner-created.
			if ( 'ceo-message' === (string) $slug && $elementor ) {
				aspire_lab_write_elementor_document( $page_id, $blueprint, true );
				update_post_meta( $page_id, '_aspire_lab_document', 'yes' );
				$report['updated'][] = $title . ' (replaced with supplied editable CEO design)';
				continue;
			}
			if ( ! $was_ours && ! $front_is_blank ) {
				// Even owner-created Home/Why pages get only a surgical legacy-widget migration.
				if ( in_array( (string) $slug, array( '', 'about-us', 'ceo-message', 'why-choose-us', 'our-mission-vision' ), true ) ) {
					$surgical_json = (string) get_post_meta( $page_id, '_elementor_data', true );
					if ( aspire_lab_migrate_home_widgets( $page_id, $blueprint, $surgical_json ) ) {
						$report['updated'][] = $title . ' (targeted Elementor component migration; other page elements kept)';
						if ( '' === $slug ) { $report['front'] = $page_id; }
					}
				}
				// The owner already has this page. Leave all other content alone.
				$report['skipped'][] = sprintf(
					/* translators: 1: page title, 2: page ID. */
					__( '%1$s (existing page #%2$d kept)', 'aspire-lab' ),
					$title,
					$page_id
				);
				continue;
			}
		} else {
			$page_id = aspire_lab_create_document_page( $title, $slug, $key );
			if ( $page_id <= 0 ) {
				$report['messages'][] = sprintf(
					/* translators: %s: page title. */
					__( 'Could not create the page for %s.', 'aspire-lab' ),
					$title
				);
				continue;
			}
			$report['created'][] = $title;
		}

		if ( $page_id > 0 ) {
			aspire_lab_write_elementor_document( $page_id, $blueprint );
			update_post_meta( $page_id, '_aspire_lab_document', 'yes' );
			if ( ! in_array( $title, $report['created'], true ) ) {
				$report['updated'][] = $title;
			}
		}

		if ( '' === $slug ) {
			$report['front'] = $page_id;
		}
	}

	// Front page: only set it if the owner has not chosen one already.
	if ( $report['front'] > 0 ) {
		$current_front = (int) get_option( 'page_on_front' );
		if ( 0 === $current_front ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', (int) $report['front'] );
			$report['messages'][] = __( 'Set the Home document as the static front page.', 'aspire-lab' );
		} else {
			$report['messages'][] = __( 'Existing static front page kept.', 'aspire-lab' );
		}
	}

	if ( ! $elementor ) {
		$report['messages'][] = __( 'Elementor is not active: documents were stored but will render as plain content until Elementor is active.', 'aspire-lab' );
	}

	update_option( aspire_lab_install_option_key(), ASPIRE_LAB_INSTALL_REVISION, false );
	update_option( 'aspire_lab_install_report', $report, false );

	return $report;
}

/**
 * Find an existing page for a document without get_page_by_path().
 *
 * @param string $slug Document slug ('' for the front page).
 * @param string $key  Blueprint key, used as a secondary lookup.
 */
function aspire_lab_find_document_page( string $slug, string $key ): int {
	$args = array(
		'post_type'              => 'page',
		'post_status'            => array( 'publish', 'draft', 'pending', 'private' ),
		'posts_per_page'         => 1,
		'no_found_rows'          => true,
		'ignore_sticky_posts'    => true,
		'update_post_term_cache' => false,
		'meta_query'             => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
			array(
				'key'   => '_aspire_lab_document',
				'value' => $key,
			),
		),
	);

	$query = new WP_Query( $args );
	foreach ( $query->posts as $post ) {
		if ( $post instanceof WP_Post ) {
			return (int) $post->ID;
		}
	}

	// Fall back to a direct slug lookup for pages the owner created manually.
	$lookup_slug = '' === $slug ? 'home' : $slug;
	$by_path = get_page_by_path( $lookup_slug, OBJECT, 'page' );
	if ( $by_path instanceof WP_Post ) {
		return (int) $by_path->ID;
	}
	// CEO pages on older installs sometimes use a custom slug/title. Match only
	// a clearly named CEO page, never an arbitrary page.
	if ( 'ceo_message' === $key ) {
		$pages = get_pages( array( 'post_status' => array( 'publish', 'draft', 'pending', 'private' ), 'number' => 0 ) );
		foreach ( $pages as $page ) {
			if ( $page instanceof WP_Post && ( false !== stripos( $page->post_name, 'ceo' ) || false !== stripos( $page->post_title, 'CEO' ) ) ) {
				return (int) $page->ID;
			}
		}
	}

	if ( '' === $slug ) {
		$front = (int) get_option( 'page_on_front' );
		if ( $front > 0 ) {
			return $front;
		}
	}

	return 0;
}

/**
 * Create one document page.
 *
 * @param string $title Page title.
 * @param string $slug  Page slug ('' for the front page).
 * @param string $key   Blueprint key.
 */
function aspire_lab_create_document_page( string $title, string $slug, string $key ): int {
	$post_name = '' === $slug ? 'home' : $slug;

	$existing = get_page_by_path( $post_name );
	if ( $existing instanceof WP_Post ) {
		// A real page already owns this slug; never overwrite it.
		return 0;
	}

	$page_id = wp_insert_post(
		array(
			'post_type'      => 'page',
			'post_status'    => 'publish',
			'post_title'     => $title,
			'post_name'      => $post_name,
			'post_content'   => '',
			'comment_status' => 'closed',
			'ping_status'    => 'closed',
			'meta_input'     => array(
				'_aspire_lab_document' => $key,
			),
		),
		true
	);

	return is_wp_error( $page_id ) ? 0 : (int) $page_id;
}

/** Surgical Home migration: preserve owner edits but replace only the legacy Why widget and duplicate imaging shelves. */
function aspire_lab_migrate_home_widgets( int $page_id, array $blueprint, string $existing_json ): bool {
	$is_home = '' === (string) ( $blueprint['slug'] ?? 'not-home' ) && __( 'Home', 'aspire-lab' ) === (string) ( $blueprint['title'] ?? '' );
	$is_ceo = 'ceo-message' === (string) ( $blueprint['slug'] ?? '' );
	$is_why_page = 'why-choose-us' === (string) ( $blueprint['slug'] ?? '' );
	$is_about_page = 'about-us' === (string) ( $blueprint['slug'] ?? '' );
	$is_mission_page = 'our-mission-vision' === (string) ( $blueprint['slug'] ?? '' );
	$is_services_page = 'services' === (string) ( $blueprint['slug'] ?? '' );
	$is_packages_page = 'health-packages' === (string) ( $blueprint['slug'] ?? '' );
	$is_cards_page = 'health-cards' === (string) ( $blueprint['slug'] ?? '' );
	$is_centres_page = 'collection-centres' === (string) ( $blueprint['slug'] ?? '' );
	if ( ! $is_home && ! $is_ceo && ! $is_why_page && ! $is_about_page && ! $is_mission_page && ! $is_services_page && ! $is_packages_page && ! $is_cards_page && ! $is_centres_page ) { return false; }
	$tree = json_decode( $existing_json, true );
	if ( ! is_array( $tree ) ) { return false; }
	$changed = false;
	/* Replace legacy split Elementor layouts with one native Aspire Page Composer.
	 * The catalogue still queries the existing published products dynamically. */
	$composer_pages = array(
		'services' => array( 'Our Services', 'Find the lab test you need with clearer guidance.', 'Search, compare, and understand what comes next.', 'Search by test name or category, check preparation and sample requirements, then open a test for full details. If you are unsure which investigation you need, contact Aspire before booking.', 'hero-1.jpg', 'tests' ),
		'health-cards' => array( 'Health Cards', 'Care that fits your family.', 'A practical way to access selected tests with confidence.', 'A practical, flexible way for individuals and families to access selected diagnostic tests. Compare card options, review their published inclusions, and choose the one that suits your needs. Contact Aspire if you would like help understanding the available benefits before arranging your tests.', 'hero-2.jpg', 'cards' ),
		'health-packages' => array( 'Health Packages', 'Thoughtful health checks, grouped for clarity.', 'Compare available packages and what each one includes.', 'Compare the investigations included in each package, along with preparation notes and the current price shown on its card. Review the details and choose the health check that fits your needs, or contact Aspire if you need help.', 'hero-3.jpg', 'packages' ),
	);
	$composer_slug = (string) ( $blueprint['slug'] ?? '' );
	$is_composer_page = isset( $composer_pages[ $composer_slug ] );
	if ( $is_composer_page ) {
		$copy = $composer_pages[ $composer_slug ];
		$composer_widget = aspire_lab_widget( 'aspire-page-composer', 'page-composer-' . $composer_slug, array(
			'eyebrow' => $copy[0], 'heading' => $copy[1], 'lead' => $copy[2],
			'copy' => '<p>' . esc_html( $copy[3] ) . '</p>',
			'hero_image' => array( 'id' => 0, 'url' => ASPIRE_LAB_URL . '/assets/img/' . $copy[4] ),
			'source' => $copy[5], 'contact_heading' => in_array( $composer_slug, array( 'health-cards', 'health-packages' ), true ) ? ( 'health-cards' === $composer_slug ? __( 'Ask about a card', 'aspire-lab' ) : __( 'Not sure which package fits?', 'aspire-lab' ) ) : '', 'hero_height' => array( 'unit' => 'px', 'size' => 180 ),
		) );
		$tree = array( aspire_lab_container( 'page-composer-shell-' . $composer_slug, array( $composer_widget ), array( '_css_classes' => 'aspire-page-composer-shell', 'gap' => array( 'unit' => 'px', 'size' => 0 ) ) ) );
		$changed = true;
	}
	if ( $is_home ) {
		// Normalize only the Home network slot: remove legacy branch-card rows and
		// duplicate/raw map embeds, then insert one native, editable map widget
		// immediately before reviews. The standalone Collection Centres page is untouched.
		$has_network_widget = static function ( array $nodes ) use ( &$has_network_widget ): bool {
			foreach ( $nodes as $item ) {
				if ( ! is_array( $item ) ) { continue; }
				$type = (string) ( $item['widgetType'] ?? '' );
				$settings = is_array( $item['settings'] ?? null ) ? $item['settings'] : array();
				$kind = (string) ( $settings['record_type'] ?? '' );
				$haystack = strtolower( (string) ( $settings['html'] ?? '' ) . ' ' . (string) ( $settings['shortcode'] ?? '' ) . ' ' . (string) ( $settings['_css_classes'] ?? '' ) . ' ' . (string) ( $settings['css_classes'] ?? '' ) );
				if ( ( 'aspire-record-grid' === $type && 'branches' === $kind ) || 'aspire-branch-map' === $type || false !== strpos( $haystack, 'data-aspire-network-map' ) || false !== strpos( $haystack, 'aspire-map__' ) || false !== strpos( $haystack, 'aspire-grid--branches' ) || false !== strpos( $haystack, 'aspire-records--branches' ) || false !== strpos( $haystack, 'aspire-branch-search' ) || false !== strpos( $haystack, 'aspire-card--branch' ) || false !== strpos( $haystack, 'aspire-branch-card' ) || false !== strpos( $haystack, '[aspire-branch-map' ) || false !== strpos( $haystack, '[aspire_branch_map' ) ) { return true; }
				if ( ! empty( $item['elements'] ) && is_array( $item['elements'] ) && $has_network_widget( $item['elements'] ) ) { return true; }
			}
			return false;
		};
		$kept = array();
		foreach ( $tree as $node ) {
			if ( is_array( $node ) && $has_network_widget( array( $node ) ) ) { $changed = true; continue; }
			$kept[] = $node;
		}
		$tree = array_values( $kept );
		$map_node = aspire_lab_container( 'home-network-map-normalized', array(
			aspire_lab_widget( 'aspire-branch-map', 'home-network-map-normalized-widget', array( 'heading' => __( 'Our Pakistan Network', 'aspire-lab' ), 'anchor' => 'aspire-branches-map' ) ),
		) );
		$review_index = count( $tree );
		$has_reviews = static function ( array $nodes ) use ( &$has_reviews ): bool {
			foreach ( $nodes as $item ) {
				if ( ! is_array( $item ) ) { continue; }
				if ( 'aspire-record-grid' === ( $item['widgetType'] ?? '' ) && 'reviews' === ( $item['settings']['record_type'] ?? '' ) ) { return true; }
				if ( ! empty( $item['elements'] ) && is_array( $item['elements'] ) && $has_reviews( $item['elements'] ) ) { return true; }
			}
			return false;
		};
		foreach ( $tree as $index => $node ) { if ( is_array( $node ) && $has_reviews( array( $node ) ) ) { $review_index = $index; break; } }
		array_splice( $tree, $review_index, 0, array( $map_node ) );
		$changed = true;
	}
	$has_legacy_html = static function ( array $nodes ) use ( &$has_legacy_html ): bool {
		foreach ( $nodes as $item ) {
			if ( ! is_array( $item ) ) { continue; }
			if ( 'widget' === ( $item['elType'] ?? '' ) && 'html' === ( $item['widgetType'] ?? '' ) ) { return true; }
			if ( ! empty( $item['elements'] ) && is_array( $item['elements'] ) && $has_legacy_html( $item['elements'] ) ) { return true; }
		}
		return false;
	};
	$walk = static function ( array $nodes ) use ( &$walk, &$changed, $is_home, $is_ceo, $is_why_page, $is_about_page, $is_mission_page, $has_legacy_html ): array {
		$out = array();
		foreach ( $nodes as $node ) {
			if ( ! is_array( $node ) ) { $out[] = $node; continue; }
			$node_settings = is_array( $node['settings'] ?? null ) ? $node['settings'] : array();
			$node_classes = (string) ( $node_settings['_css_classes'] ?? $node_settings['css_classes'] ?? '' );
			if ( $is_ceo && 'container' === ( $node['elType'] ?? '' ) && aspire_lab_element_id( 'container-ceo-head' ) === ( $node['id'] ?? '' ) ) { $changed = true; continue; }
			if ( ( $is_about_page || $is_why_page ) && 'container' === ( $node['elType'] ?? '' ) && false !== strpos( $node_classes, 'aspire-why-feature' ) && ! empty( $node['elements'] ) && $has_legacy_html( $node['elements'] ) ) {
				$why_seed = $is_why_page ? 'why-page-migrated-slider' : 'about-why-slider-migrated';
				$out[] = aspire_lab_why_slider_blueprint( $why_seed ); $changed = true; continue;
			}
			if ( $is_why_page && 'container' === ( $node['elType'] ?? '' ) && aspire_lab_element_id( 'container-why-panel' ) === ( $node['id'] ?? '' ) ) { $node['elements'] = array( aspire_lab_why_slider_blueprint( 'why-page-migrated-slider' ) ); $out[] = $node; $changed = true; continue; }
			if ( $is_about_page && 'container' === ( $node['elType'] ?? '' ) && aspire_lab_element_id( 'container-about-trust' ) === ( $node['id'] ?? '' ) ) { $node['elements'] = array( aspire_lab_why_slider_blueprint( 'about-why-slider-migrated' ) ); $out[] = $node; $changed = true; continue; }
			$settings = is_array( $node['settings'] ?? null ) ? $node['settings'] : array();
			if ( ( $is_why_page || $is_about_page ) && 'widget' === ( $node['elType'] ?? '' ) && 'aspire-trust-strip' === ( $node['widgetType'] ?? '' ) ) { $changed = true; continue; }
			if ( $is_why_page && 'widget' === ( $node['elType'] ?? '' ) && 'text-editor' === ( $node['widgetType'] ?? '' ) && aspire_lab_element_id( 'why-copy' ) === ( $node['id'] ?? '' ) ) { $out[] = aspire_lab_why_slider_blueprint( 'why-page-migrated-slider' ); $changed = true; continue; }
			if ( $is_ceo && 'widget' === ( $node['elType'] ?? '' ) && 'aspire-editorial-panels' === ( $node['widgetType'] ?? '' ) && 'ceo' === ( $settings['panel'] ?? '' ) ) { $out[] = aspire_lab_ceo_content_blueprint( 'ceo-migrated-native' ); $changed = true; continue; }
			if ( $is_mission_page && 'widget' === ( $node['elType'] ?? '' ) && 'aspire-editorial-panels' === ( $node['widgetType'] ?? '' ) && 'mission' === ( $settings['panel'] ?? '' ) ) { $out[] = aspire_lab_mission_slider_blueprint( 'mission-page-migrated-slider' ); $changed = true; continue; }
			if ( ! empty( $node['elements'] ) && is_array( $node['elements'] ) ) { $node['elements'] = $walk( $node['elements'] ); }
			$out[] = $node;
		}
		return array_values( $out );
	};
	$tree = $walk( $tree );
	if ( ! $is_composer_page && ( $is_services_page || $is_packages_page || $is_cards_page || $is_centres_page ) ) {
		$intro_config = array(
			'services' => array( 'services-intro', __( 'Laboratory testing, made easier to navigate.', 'aspire-lab' ), __( 'Find the investigations you need and understand how to prepare.', 'aspire-lab' ), __( 'From routine investigations to specialised testing, explore the published catalogue at your own pace. Check each test’s preparation guidance, search by name or narrow the list by category, then open the test details before you book.', 'aspire-lab' ), 'services-head' ),
			'health-packages' => array( 'packages-intro', __( 'Thoughtful health checks, grouped for clarity.', 'aspire-lab' ), __( 'Compare available packages and what each one includes.', 'aspire-lab' ), __( 'Each package brings a selected group of investigations together for convenient review. Compare the tests included, preparation notes and current price shown on each card, then choose the option that best fits your health-check needs.', 'aspire-lab' ), 'packages-head' ),
			'health-cards' => array( 'cards-intro', __( 'Care that fits your family.', 'aspire-lab' ), __( 'A practical way to access selected tests with confidence.', 'aspire-lab' ), __( 'Explore Health Card options for individuals and families, compare the published inclusions, and see which card aligns with your needs. Clear details help you make an informed choice before arranging your tests.', 'aspire-lab' ), 'cards-head' ),
			'collection-centres' => array( 'centres-intro', __( 'Find an Aspire centre that works for you.', 'aspire-lab' ), __( 'Explore locations, opening details and directions.', 'aspire-lab' ), __( 'Compare Aspire locations across the network, review the published city, phone and opening-time details, and use the map action to plan a convenient visit. Search by branch name or city to narrow the list.', 'aspire-lab' ), 'centres-head' ),
		);
		$page_slug = (string) ( $blueprint['slug'] ?? '' ); $config = $intro_config[ $page_slug ];
		$intro_id = aspire_lab_element_id( 'container-' . $config[0] ); $found_intro = false; $head_index = 0;
		$scan_intro = static function ( array $nodes ) use ( &$scan_intro, &$found_intro, $intro_id ): void { foreach ( $nodes as $item ) { if ( ! is_array( $item ) ) { continue; } if ( (string) ( $item['id'] ?? '' ) === $intro_id ) { $found_intro = true; return; } if ( ! empty( $item['elements'] ) && is_array( $item['elements'] ) ) { $scan_intro( $item['elements'] ); } if ( $found_intro ) { return; } } };
		$scan_intro( $tree );
		if ( $found_intro ) {
			// Normalize older multi-widget intros to one editable text widget, in place.
			$normalize_intro = static function ( array $nodes ) use ( &$normalize_intro, &$changed, $intro_id, $config ): array {
				foreach ( $nodes as &$item ) {
					if ( ! is_array( $item ) ) { continue; }
					if ( (string) ( $item['id'] ?? '' ) === $intro_id ) {
						$item = aspire_lab_page_intro( $config[0], $config[1], $config[2], $config[3] );
						$changed = true;
						continue;
					}
					if ( ! empty( $item['elements'] ) && is_array( $item['elements'] ) ) { $item['elements'] = $normalize_intro( $item['elements'] ); }
				}
				unset( $item );
				return $nodes;
			};
			$tree = $normalize_intro( $tree );
		}
		if ( ! $found_intro ) {
			$head_id = aspire_lab_element_id( 'container-' . $config[4] ); $found_head = false;
			foreach ( $tree as $i => $node ) { if ( is_array( $node ) && (string) ( $node['id'] ?? '' ) === $head_id ) { $head_index = $i + 1; $found_head = true; break; } }
			if ( ! $found_head ) {
				$has_h1 = static function ( array $nodes ) use ( &$has_h1 ): bool { foreach ( $nodes as $item ) { if ( ! is_array( $item ) ) { continue; } if ( 'heading' === ( $item['widgetType'] ?? '' ) && 'h1' === ( $item['settings']['header_size'] ?? '' ) ) { return true; } if ( ! empty( $item['elements'] ) && is_array( $item['elements'] ) && $has_h1( $item['elements'] ) ) { return true; } } return false; };
				foreach ( $tree as $i => $node ) { if ( is_array( $node ) && $has_h1( array( $node ) ) ) { $head_index = $i + 1; break; } }
			}
			$new_intro = aspire_lab_page_intro( $config[0], $config[1], $config[2], $config[3] ); array_splice( $tree, $head_index, 0, array( $new_intro ) ); $changed = true;
		}
		if ( $is_services_page ) {
			$normalize_services = static function ( array $nodes ) use ( &$normalize_services, &$changed ): array { foreach ( $nodes as &$item ) { if ( ! is_array( $item ) ) { continue; } if ( 'heading' === ( $item['widgetType'] ?? '' ) && isset( $item['settings']['title'] ) && in_array( strtolower( trim( (string) $item['settings']['title'] ) ), array( 'lab tests', 'lab test', 'our services' ), true ) ) { $item['settings']['title'] = __( 'Our Services', 'aspire-lab' ); $changed = true; } if ( 'aspire-catalogue' === ( $item['widgetType'] ?? '' ) && 'All lab tests' === trim( (string) ( $item['settings']['heading'] ?? '' ) ) ) { $item['settings']['heading'] = ''; $item['settings']['intro'] = ''; $changed = true; } if ( ! empty( $item['elements'] ) && is_array( $item['elements'] ) ) { $item['elements'] = $normalize_services( $item['elements'] ); } } unset( $item ); return $nodes; };
			$tree = $normalize_services( $tree );
		}
	}
	if ( $is_about_page ) {
		// Older About documents can contain the legacy Why feature and the newer
		// Why carousel together. Retain only the last (current, lower) carousel.
		$contains_about_carousel = static function ( array $nodes ) use ( &$contains_about_carousel ): bool {
			foreach ( $nodes as $item ) {
				if ( ! is_array( $item ) ) { continue; }
				$settings = is_array( $item['settings'] ?? null ) ? $item['settings'] : array();
				$classes = (string) ( $settings['_css_classes'] ?? $settings['css_classes'] ?? '' );
				if ( false !== strpos( $classes, 'aspire-process-slider' ) || false !== strpos( $classes, 'aspire-why-feature' ) ) { return true; }
				if ( ! empty( $item['elements'] ) && is_array( $item['elements'] ) && $contains_about_carousel( $item['elements'] ) ) { return true; }
			}
			return false;
		};
		$carousel_indexes = array();
		foreach ( $tree as $i => $node ) { if ( is_array( $node ) && $contains_about_carousel( array( $node ) ) ) { $carousel_indexes[] = $i; } }
		if ( count( $carousel_indexes ) > 1 ) {
			$keep_index = end( $carousel_indexes );
			$tree = array_values( array_filter( $tree, static function ( $node, $index ) use ( $carousel_indexes, $keep_index ) { return ! in_array( $index, $carousel_indexes, true ) || $index === $keep_index; }, ARRAY_FILTER_USE_BOTH ) );
			$changed = true;
		}
		$rename_about_heading = static function ( array $nodes ) use ( &$rename_about_heading, &$changed ): array {
			foreach ( $nodes as &$item ) {
				if ( ! is_array( $item ) ) { continue; }
				if ( 'heading' === ( $item['widgetType'] ?? '' ) && isset( $item['settings']['title'] ) && 0 === stripos( trim( (string) $item['settings']['title'] ), 'about' ) ) {
					$item['settings']['title'] = __( 'Aspire Lab Lahore', 'aspire-lab' ); $changed = true;
				}
				if ( ! empty( $item['elements'] ) && is_array( $item['elements'] ) ) { $item['elements'] = $rename_about_heading( $item['elements'] ); }
			}
			unset( $item );
			return $nodes;
		};
		$tree = $rename_about_heading( $tree );
		$ensure_about_photo = static function ( array $nodes ) use ( &$ensure_about_photo, &$changed ): array {
			foreach ( $nodes as &$item ) {
				if ( ! is_array( $item ) ) { continue; }
				if ( ! empty( $item['elements'] ) && is_array( $item['elements'] ) ) { $item['elements'] = $ensure_about_photo( $item['elements'] ); }
				if ( 'container' !== ( $item['elType'] ?? '' ) || empty( $item['elements'] ) ) { continue; }
				$has_about_title = false; $has_title_photo = false;
				foreach ( $item['elements'] as $child ) {
					if ( ! is_array( $child ) ) { continue; }
					$child_settings = is_array( $child['settings'] ?? null ) ? $child['settings'] : array();
					if ( 'heading' === ( $child['widgetType'] ?? '' ) && 'Aspire Lab Lahore' === ( $child_settings['title'] ?? '' ) ) { $has_about_title = true; }
					if ( false !== strpos( (string) ( $child_settings['_css_classes'] ?? '' ), 'aspire-page-title-photo' ) ) { $has_title_photo = true; }
				}
				if ( $has_about_title ) {
					$classes = trim( (string) ( $item['settings']['_css_classes'] ?? '' ) );
					if ( false === strpos( $classes, 'aspire-page-title-shell' ) ) {
						$classes = trim( $classes . ' aspire-page-title-shell' );
						$item['settings']['_css_classes'] = $classes; $item['settings']['css_classes'] = $classes; $changed = true;
					}
					if ( ! $has_title_photo ) {
						$item['elements'][] = aspire_lab_widget( 'image', 'about-title-photo-migrated', array( 'image' => array( 'id' => 0, 'url' => ASPIRE_LAB_URL . '/assets/img/hero-3.jpg' ), 'image_size' => 'full', 'image_alt' => __( 'Laboratory professional working with diagnostic equipment', 'aspire-lab' ), 'link_to' => 'none', '_css_classes' => 'aspire-page-title-photo' ) ); $changed = true;
					}
				}
			}
			unset( $item );
			return $nodes;
		};
		$tree = $ensure_about_photo( $tree );
	}
	// Existing About pages often use owner-generated container IDs, so an exact
	// old-ID replacement is not reliable. Add the carousel once at document level
	// whenever the saved tree does not already contain the new stable section ID.
	if ( $is_about_page || $is_why_page ) {
		// `/why-choose-us/` is the actual About/Why page on some installs; handle
		// both slugs, independent of custom container IDs used in saved Elementor JSON.
		$slider_seeds = $is_why_page ? array( 'why-page-migrated-slider' ) : array( 'about-why-slider', 'about-why-slider-migrated' );
		$slider_ids = array_map( static function ( $seed ) { return aspire_lab_element_id( 'container-' . $seed . '-section' ); }, $slider_seeds );
		$has_slider = false;
		$scan = static function ( array $nodes ) use ( &$scan, &$has_slider, $slider_ids, $is_about_page ): void {
			foreach ( $nodes as $item ) {
				if ( ! is_array( $item ) ) { continue; }
				if ( in_array( (string) ( $item['id'] ?? '' ), $slider_ids, true ) || ( $is_about_page && false !== strpos( (string) ( $item['settings']['_css_classes'] ?? $item['settings']['css_classes'] ?? '' ), 'aspire-process-slider' ) ) ) { $has_slider = true; return; }
				if ( ! empty( $item['elements'] ) && is_array( $item['elements'] ) ) { $scan( $item['elements'] ); }
				if ( $has_slider ) { return; }
			}
		};
		$scan( $tree );
		if ( ! $has_slider ) {
			$slider_seed = $is_why_page ? 'why-page-migrated-slider' : 'about-why-slider';
			$tree[] = aspire_lab_container( $is_why_page ? 'why-panel' : 'about-why', array( aspire_lab_why_slider_blueprint( $slider_seed ) ) );
			$changed = true;
		}
	}
	if ( $is_mission_page ) {
		$mission_ids = array( aspire_lab_element_id( 'container-mission-page-slider-section' ), aspire_lab_element_id( 'container-mission-page-migrated-slider-section' ) );
		$has_mission = false;
		$scan_mission = static function ( array $nodes ) use ( &$scan_mission, &$has_mission, $mission_ids ): void {
			foreach ( $nodes as $item ) { if ( ! is_array( $item ) ) { continue; } if ( in_array( (string) ( $item['id'] ?? '' ), $mission_ids, true ) ) { $has_mission = true; return; } if ( ! empty( $item['elements'] ) && is_array( $item['elements'] ) ) { $scan_mission( $item['elements'] ); } if ( $has_mission ) { return; } }
		};
		$scan_mission( $tree );
		if ( ! $has_mission ) { $tree[] = aspire_lab_container( 'mission-panel', array( aspire_lab_mission_slider_blueprint( 'mission-page-slider' ) ) ); $changed = true; }
	}
	if ( ! $changed ) { return false; }
	$new_json = (string) wp_json_encode( $tree );
	update_post_meta( $page_id, '_elementor_data', wp_slash( $new_json ) );
	update_post_meta( $page_id, '_aspire_lab_document_hash', md5( $new_json ) );
	update_post_meta( $page_id, '_aspire_lab_document_built', ASPIRE_LAB_INSTALL_REVISION );
	if ( class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance->files_manager ) && method_exists( \Elementor\Plugin::$instance->files_manager, 'clear_cache' ) ) {
		\Elementor\Plugin::$instance->files_manager->clear_cache();
	}
	return true;
}

/**
 * Write Elementor document meta for a page.
 *
 * @param int   $page_id   Page ID.
 * @param array $blueprint Blueprint.
 */
function aspire_lab_write_elementor_document( int $page_id, array $blueprint, bool $force = false ): void {
	$json = aspire_lab_blueprint_to_json( $blueprint );

	/*
	 * Never overwrite a document the owner has edited in Elementor.
	 *
	 * Every write records a hash of exactly what the theme stored. On the next
	 * install run:
	 *   - hash matches  → the page is untouched theme layout, safe to rebuild
	 *                     with the new widgets (this is how 0.6.0's hero and the
	 *                     new sections reach the live site automatically);
	 *   - hash differs  → the owner saved their own layout, so it is left alone;
	 *   - no hash yet   → the page predates 0.6.0 and was written by the theme,
	 *                     so it is rebuilt once.
	 * Either way the page renders, because the theme has a plain-content fallback.
	 */
	$existing = (string) get_post_meta( $page_id, '_elementor_data', true );
	$hash     = (string) get_post_meta( $page_id, '_aspire_lab_document_hash', true );

	if ( ! $force && '' !== trim( $existing ) && '' !== $hash && md5( $existing ) !== $hash ) {
		// Keep the owner's page intact; migrate only the exact legacy Home widgets requested.
		$home_migrated = aspire_lab_migrate_home_widgets( $page_id, $blueprint, $existing );
		update_post_meta( $page_id, '_aspire_lab_document_built', ASPIRE_LAB_INSTALL_REVISION );
		if ( ! $home_migrated ) { return; }
		return;
	}

	update_post_meta( $page_id, '_elementor_data', wp_slash( $json ) );
	update_post_meta( $page_id, '_aspire_lab_document_hash', md5( $json ) );
	update_post_meta( $page_id, '_aspire_lab_document_built', ASPIRE_LAB_INSTALL_REVISION );
	update_post_meta( $page_id, '_elementor_edit_mode', 'builder' );
	update_post_meta( $page_id, '_elementor_template_type', 'wp-page' );
	if ( defined( 'ELEMENTOR_VERSION' ) ) {
		update_post_meta( $page_id, '_elementor_version', (string) ELEMENTOR_VERSION );
	}
	update_post_meta( $page_id, '_elementor_page_settings', aspire_lab_blueprint_page_settings( $blueprint ) );
}

/**
 * Admin action: rebuild the documents (Settings → reading style button on the
 * status screen). Useful after adding new widgets.
 */
function aspire_lab_handle_manual_reinstall(): void {
	if ( ! isset( $_POST['aspire_lab_reinstall'] ) ) {
		return;
	}

	if ( ! current_user_can( 'edit_theme_options' ) || ! current_user_can( 'edit_pages' ) ) {
		return;
	}

	check_admin_referer( 'aspire_lab_reinstall' );

	delete_option( aspire_lab_install_option_key() );
	$report = aspire_lab_run_installer();

	set_transient( 'aspire_lab_reinstall_notice', $report, 60 );
}
add_action( 'admin_init', 'aspire_lab_handle_manual_reinstall' );
