<?php
/**
 * Catalogue card — compact, horizontal, spec-sheet style.
 *
 *   ┌──────────┬───────────────────────────────────────────────┐
 *   │          │ PREPARATION · HEMATOLOGY                      │
 *   │  square  │ Complete Blood Count (CBC)                    │
 *   │   photo  │ ┌────────┬─────────────┐ ┌────────┬────────┐  │
 *   │          │ │ Sample │ Blood       │ │ Report │ 8 hrs  │  │
 *   │          │ └────────┴─────────────┘ └────────┴────────┘  │
 *   │          │ Rs 1,250  ·  Apply for test ─────────────────►│
 *   └──────────┴───────────────────────────────────────────────┘
 *
 * Rules honoured here:
 *  - The photo is a fixed square. Any aspect ratio is cropped 1:1, never
 *    stretched; with no image at all the card draws its own motif.
 *  - Data is ORGANISED as labelled rows (Sample / Fasting / Report), not a run of
 *    loose chips, and only rows that have a real value are printed. A Health Card
 *    therefore never shows "Fasting not required" — that product has no such fact.
 *  - Home-sampling eligibility is NEVER shown on a card. It belongs to the booking
 *    sheet, which asks the patient to choose home visit or centre visit.
 *
 * @package Aspire_Lab
 *
 * @var array $args [ 'product' => array ]
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$aspire_product = isset( $args['product'] ) && is_array( $args['product'] ) ? $args['product'] : array();
if ( empty( $aspire_product ) ) {
	return;
}

$aspire_cats = ! empty( $aspire_product['category_names'] ) ? array_map( 'strval', (array) $aspire_product['category_names'] ) : array();
$aspire_cat  = isset( $aspire_cats[0] ) ? (string) $aspire_cats[0] : '';

$aspire_slugs = ! empty( $aspire_product['category_slugs'] ) ? array_map( 'strval', (array) $aspire_product['category_slugs'] ) : array();
$aspire_is_card = (bool) array_intersect( array( 'health-card', 'health-cards', 'cards' ), $aspire_slugs );

/*
 * The spec rows. Each entry is label => value; a row with an empty value is not
 * rendered, so the card only ever says what the product record actually says.
 */
$aspire_rows = array();

if ( '' !== trim( (string) ( $aspire_product['sample_type'] ?? '' ) ) ) {
	$aspire_rows[] = array(
		'label' => __( 'Sample', 'aspire-lab' ),
		'value' => (string) $aspire_product['sample_type'],
		'icon'  => 'sample',
	);
}

$aspire_fasting = (string) ( $aspire_product['fasting_req'] ?? '' );
if ( 'yes' === $aspire_fasting ) {
	$aspire_rows[] = array(
		'label' => __( 'Fasting', 'aspire-lab' ),
		// Hours AND minutes — "1 hour 30 minutes", not "1 hour".
		'value' => aspire_lab_duration_label(
			(int) ( $aspire_product['fasting_hours'] ?? 0 ),
			(int) ( $aspire_product['fasting_mins'] ?? 0 ),
			__( 'Required', 'aspire-lab' )
		),
		'icon'  => 'clock',
	);
} elseif ( 'no' === $aspire_fasting ) {
	$aspire_rows[] = array(
		'label' => __( 'Fasting', 'aspire-lab' ),
		'value' => __( 'Not required', 'aspire-lab' ),
		'icon'  => 'clock',
	);
}

$aspire_report_val  = (int) ( $aspire_product['report_time_val'] ?? 0 );
$aspire_report_mins = (int) ( $aspire_product['report_time_mins'] ?? 0 );
$aspire_report_unit = (string) ( $aspire_product['report_time_unit'] ?? '' );
if ( $aspire_report_val > 0 || $aspire_report_mins > 0 ) {
	$aspire_rows[] = array(
		'label' => __( 'Report', 'aspire-lab' ),
		'value' => 'hours' === $aspire_report_unit
			? aspire_lab_duration_label( $aspire_report_val, $aspire_report_mins )
			/* translators: %d: days. */
			: sprintf( _n( '%d day', '%d days', $aspire_report_val, 'aspire-lab' ), $aspire_report_val ),
		'icon'  => 'report',
	);
}

// Anything the laboratory typed into its own free-text detail field.
$aspire_extra = trim( (string) ( $aspire_product['extra_detail'] ?? '' ) );
$aspire_summary = trim( (string) ( $aspire_product['short_description'] ?? '' ) );

// Products are applied for, not "added to a cart" — the owner's wording.
$aspire_label = $aspire_is_card ? __( 'Apply', 'aspire-lab' ) : __( 'Apply for test', 'aspire-lab' );
?>
<li class="aspire-pcard" data-aspire-tilt data-aspire-tilt-strength="12">
	<a class="aspire-pcard__media" href="<?php echo esc_url( (string) $aspire_product['permalink'] ); ?>" aria-hidden="true" tabindex="-1">
		<?php if ( '' !== (string) $aspire_product['image'] ) : ?>
			<img src="<?php echo esc_url( (string) $aspire_product['image'] ); ?>"
				alt="<?php echo esc_attr( (string) $aspire_product['image_alt'] ); ?>"
				loading="lazy" decoding="async" width="200" height="200" />
		<?php else : ?>
			<?php
			$aspire_motif = 'sample';
			if ( $aspire_is_card ) {
				$aspire_motif = 'award';
			} elseif ( array_intersect( array( 'health-packages', 'health-package', 'packages' ), $aspire_slugs ) ) {
				$aspire_motif = 'shield';
			}
			?>
			<span class="aspire-pcard__ph aspire-pcard__ph--<?php echo esc_attr( $aspire_motif ); ?>">
				<?php echo aspire_lab_icon( $aspire_motif, 26 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
			</span>
		<?php endif; ?>
	</a>

	<div class="aspire-pcard__body">
		<?php if ( '' !== $aspire_cat ) : ?>
			<p class="aspire-pcard__cat"><?php echo esc_html( strtoupper( $aspire_cat ) ); ?></p>
		<?php endif; ?>

		<h3 class="aspire-pcard__title">
			<a href="<?php echo esc_url( (string) $aspire_product['permalink'] ); ?>">
				<?php echo esc_html( (string) $aspire_product['name'] ); ?>
			</a>
		</h3>

		<?php if ( ! empty( $aspire_rows ) ) : ?>
			<dl class="aspire-pcard__specs">
				<?php foreach ( $aspire_rows as $aspire_row ) : ?>
					<div class="aspire-pcard__spec">
						<dt>
							<?php echo aspire_lab_svg( (string) $aspire_row['icon'], 13 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
							<?php echo esc_html( (string) $aspire_row['label'] ); ?>
						</dt>
						<dd><?php echo esc_html( (string) $aspire_row['value'] ); ?></dd>
					</div>
				<?php endforeach; ?>
			</dl>
		<?php endif; ?>

		<?php if ( '' !== $aspire_summary ) : ?>
			<p class="aspire-pcard__summary"><?php echo esc_html( $aspire_summary ); ?></p>
		<?php endif; ?>
		<?php if ( '' !== $aspire_extra ) : ?>
			<p class="aspire-pcard__extra"><?php echo esc_html( $aspire_extra ); ?></p>
		<?php endif; ?>

		<div class="aspire-pcard__foot">
			<?php if ( '' !== (string) $aspire_product['price_html'] ) : ?>
				<p class="aspire-pcard__price"><?php echo wp_kses_post( (string) $aspire_product['price_html'] ); ?></p>
			<?php endif; ?>

			<?php if ( ! empty( $aspire_product['purchasable'] ) && ! empty( $aspire_product['in_stock'] ) && '' !== (string) $aspire_product['add_to_cart_url'] ) : ?>
				<a class="aspire-pcard__cart" href="<?php echo esc_url( (string) $aspire_product['add_to_cart_url'] ); ?>">
					<?php echo esc_html( $aspire_label ); ?>
				</a>
			<?php else : ?>
				<a class="aspire-pcard__cart aspire-pcard__cart--ghost" href="<?php echo esc_url( (string) $aspire_product['permalink'] ); ?>">
					<?php esc_html_e( 'View', 'aspire-lab' ); ?>
				</a>
			<?php endif; ?>
		</div>
	</div>
</li>
