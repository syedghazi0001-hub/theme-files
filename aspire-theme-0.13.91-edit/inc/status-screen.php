<?php
/**
 * Appearance → Aspire Theme Status.
 *
 * Read-only. 0.3.0 showed whether a binding was live; 0.5.0 also shows WHERE the
 * records appear in the UI, which is what was missing when the status table was
 * all green but the page was empty.
 *
 * @package Aspire_Lab
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Where each record type is rendered.
 *
 * @return array<string,string>
 */
function aspire_lab_binding_locations(): array {
	return array(
		'branches'     => __( 'Home → Network map, Collection Centres page, Our Network page, Contact page, footer, Aspire Record Grid widget', 'aspire-lab' ),
		'staff'        => __( 'Our Experts page, About → Experts panel, Aspire Record Grid widget', 'aspire-lab' ),
		'instruments'  => __( 'Technology page, About → Technology panel, Aspire Record Grid widget', 'aspire-lab' ),
		'certificates' => __( 'Accreditations page, About → Accreditations panel, Aspire Record Grid widget', 'aspire-lab' ),
		'clients'      => __( 'Happy Clients page, Aspire Record Grid widget', 'aspire-lab' ),
		'reviews'      => __( 'Home → What patients say, Patient Reviews page, Happy Clients page, Aspire Record Grid widget', 'aspire-lab' ),
		'tests'        => __( 'Home → Lab services, Services page (category filter), department category archives, shop and search results, Aspire Catalogue widget', 'aspire-lab' ),
		'cards'        => __( 'Health Cards page + nav item, Home → Health cards (both hidden when the category is empty)', 'aspire-lab' ),
		'packages'     => __( 'Health Packages page + nav item, Home → Health packages (both hidden when the category is empty)', 'aspire-lab' ),
		'imaging'      => __( 'Home → Radiology & imaging, Services page (radiology block), Aspire Catalogue widget with source = imaging', 'aspire-lab' ),
	);
}

/**
 * Add the status page.
 */
function aspire_lab_status_menu(): void {
	add_theme_page(
		__( 'Aspire Theme Status', 'aspire-lab' ),
		__( 'Aspire Theme Status', 'aspire-lab' ),
		'edit_theme_options',
		'aspire-lab-status',
		'aspire_lab_render_status_page'
	);
}
add_action( 'admin_menu', 'aspire_lab_status_menu' );

/**
 * Render the status page.
 */
function aspire_lab_render_status_page(): void {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to view this page.', 'aspire-lab' ) );
	}

	$rows      = (array) apply_filters( 'aspire_lab_binding_status', array() );
	$positions = aspire_lab_binding_locations();
	$notice    = get_transient( 'aspire_lab_reinstall_notice' );
	$installed = (string) get_option( aspire_lab_install_option_key(), '' );

	if ( false !== $notice ) {
		delete_transient( 'aspire_lab_reinstall_notice' );
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Aspire Theme Status', 'aspire-lab' ); ?></h1>

		<div class="notice notice-info" style="max-width:1100px">
			<p>
				<strong><?php esc_html_e( 'Design system', 'aspire-lab' ); ?></strong> —
				<?php esc_html_e( 'brand red #EB1C24 and indigo #434194 are sampled from the official logo, type is Sora + Manrope (self-hosted), and every surface uses the same elevation scale. The logo file ships in the theme and is replaced automatically when you set Appearance → Customize → Site Identity → Logo.', 'aspire-lab' ); ?>
			</p>
			<p>
				<strong><?php esc_html_e( 'Category model', 'aspire-lab' ); ?></strong> —
				<?php esc_html_e( 'Health Cards and Health Packages are their own categories with their own nav items and screens. Every other product category is a service: it appears in Services ▾, in the department rail and in the “All services” filter. There is no “All Tests” label anywhere in the theme.', 'aspire-lab' ); ?>
			</p>
		</div>

		<p>
			<?php
			printf(
				/* translators: 1: theme version, 2: Elementor state */
				esc_html__( 'Theme %1$s. Elementor: %2$s.', 'aspire-lab' ),
				esc_html( ASPIRE_LAB_THEME_VERSION ),
				esc_html( function_exists( 'aspire_lab_elementor_state' ) ? aspire_lab_elementor_state() : __( 'unknown', 'aspire-lab' ) )
			);
			?>
			<?php if ( '' !== $installed ) : ?>
				<?php
				printf(
					/* translators: %s: installer revision */
					esc_html__( 'Documents installed at revision %s.', 'aspire-lab' ),
					esc_html( $installed )
				);
				?>
			<?php endif; ?>
		</p>

		<?php if ( is_array( $notice ) ) : ?>
			<div class="notice notice-success is-dismissible">
				<p>
					<?php
					printf(
						/* translators: 1: created count, 2: updated count, 3: skipped count */
						esc_html__( 'Rebuild finished: %1$d created, %2$d refreshed, %3$d skipped.', 'aspire-lab' ),
						count( (array) ( $notice['created'] ?? array() ) ),
						count( (array) ( $notice['updated'] ?? array() ) ),
						count( (array) ( $notice['skipped'] ?? array() ) )
					);
					?>
				</p>
			</div>
		<?php endif; ?>

		<table class="widefat striped" style="max-width:1100px">
			<thead>
				<tr>
					<th scope="col"><?php esc_html_e( 'Record type', 'aspire-lab' ); ?></th>
					<th scope="col"><?php esc_html_e( 'Records', 'aspire-lab' ); ?></th>
					<th scope="col"><?php esc_html_e( 'Visible in UI?', 'aspire-lab' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ( $rows as $row ) : ?>
					<?php
					$label  = (string) ( $row['label'] ?? '' );
					$value  = (string) ( $row['value'] ?? '' );
					$state  = (string) ( $row['state'] ?? '' );
					$key    = '';
					foreach ( array_keys( $positions ) as $candidate ) {
						if ( false !== strpos( $label, $candidate ) ) {
							$key = $candidate;
							break;
						}
					}
					?>
					<tr>
						<th scope="row"><?php echo esc_html( $label ); ?></th>
						<td>
							<?php echo esc_html( $value ); ?>
							<?php if ( 'ok' === $state ) : ?>
								<span style="color:#1a7f37">&#10003;</span>
							<?php else : ?>
								<span style="color:#b32d2e">&#9888;</span>
							<?php endif; ?>
						</td>
						<td>
							<?php
							if ( '' !== $key && 'ok' === $state ) {
								echo esc_html( $positions[ $key ] );
							} elseif ( '' !== $key ) {
								echo '<em>' . esc_html__( 'Hidden — the source is not available on this install.', 'aspire-lab' ) . '</em>';
							} else {
								echo '<em>' . esc_html__( 'Theme-level binding.', 'aspire-lab' ) . '</em>';
							}
							?>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>

		<hr />

		<h2><?php esc_html_e( 'Rebuild pages', 'aspire-lab' ); ?></h2>
		<p><?php esc_html_e( 'Refreshes theme-managed documents. On an existing edited Home page, other Elementor sections are preserved while the obsolete Home branch-card/map blocks are normalized to one editable map before reviews. The separate Collection Centres page and branch records are not removed.', 'aspire-lab' ); ?></p>
		<form method="post">
			<?php wp_nonce_field( 'aspire_lab_reinstall' ); ?>
			<p>
				<button type="submit" class="button button-primary" name="aspire_lab_reinstall" value="1">
					<?php esc_html_e( 'Rebuild pages', 'aspire-lab' ); ?>
				</button>
			</p>
		</form>
	</div>
	<?php
}
