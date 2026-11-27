<?php
/** Editable catalogue shortcuts for Home. @package Aspire_Lab @var array $args */
declare( strict_types=1 );
if ( ! defined( 'ABSPATH' ) ) { exit; }
$args = isset( $args ) && is_array( $args ) ? $args : array();
$heading = isset( $args['heading'] ) && is_scalar( $args['heading'] ) && '' !== trim( (string) $args['heading'] ) ? (string) $args['heading'] : __( 'What are you looking for?', 'aspire-lab' );
$intro = isset( $args['intro'] ) && is_scalar( $args['intro'] ) && '' !== trim( (string) $args['intro'] ) ? (string) $args['intro'] : __( 'Everything you need, all in one place — find the Aspire service that is right for you.', 'aspire-lab' );
$items = isset( $args['items'] ) && is_array( $args['items'] ) ? $args['items'] : array();
if ( empty( $items ) ) {
	$items = array(
		array( 'title' => __( 'Lab Tests', 'aspire-lab' ), 'desc' => __( 'Browse tests and their available preparation details.', 'aspire-lab' ), 'anchor' => 'lab-tests', 'class' => 'tests', 'index' => '01' ),
		array( 'title' => __( 'Health Cards', 'aspire-lab' ), 'desc' => __( 'Explore Aspire health card options.', 'aspire-lab' ), 'anchor' => 'health-card', 'class' => 'cards', 'index' => '02' ),
		array( 'title' => __( 'Radiology', 'aspire-lab' ), 'desc' => __( 'Explore radiology and diagnostic imaging services.', 'aspire-lab' ), 'anchor' => 'radiology', 'class' => 'radiology', 'index' => '03' ),
		array( 'title' => __( 'Ultrasound', 'aspire-lab' ), 'desc' => __( 'Browse ultrasound services and details.', 'aspire-lab' ), 'anchor' => 'ultrasound', 'class' => 'ultrasound', 'index' => '04' ),
	);
}
$tests_count = count( Aspire_Lab_Data_Catalog::tests( 200 ) );
$cards_count = count( Aspire_Lab_Data_Catalog::bucket( 'cards', 50 ) );
?>
<section class="aspire-catalogue-index" aria-labelledby="aspire-tabs-title">
	<div class="aspire-catalogue-index__ambient" aria-hidden="true"></div>
	<div class="aspire-container aspire-catalogue-index__layout">
		<div class="aspire-catalogue-index__intro aspire-reveal">
			<p class="aspire-catalogue-index__eyebrow"><span></span><?php esc_html_e( 'CATALOGUE / INDEX', 'aspire-lab' ); ?></p>
			<h2 id="aspire-tabs-title"><?php echo esc_html( $heading ); ?></h2>
			<p class="aspire-catalogue-index__copy"><?php echo esc_html( $intro ); ?></p>
			<div class="aspire-catalogue-index__footer"><span class="aspire-catalogue-index__rule"></span><span><?php esc_html_e( 'EXPLORE / INDEX', 'aspire-lab' ); ?></span><span class="aspire-catalogue-index__cross" aria-hidden="true">＋</span></div>
		</div>
		<div class="aspire-catalogue-index__grid" role="list" aria-label="<?php esc_attr_e( 'Choose a catalogue', 'aspire-lab' ); ?>">
		<?php foreach ( array_values( $items ) as $index => $item ) :
			if ( ! is_array( $item ) ) { continue; }
			// This Home shortcut is intentionally limited to the two requested shelves.
			if ( ! in_array( (string) ( $item['class'] ?? '' ), array( 'tests', 'cards', 'radiology', 'ultrasound' ), true ) ) { continue; }
			$title = sanitize_text_field( (string) ( $item['title'] ?? '' ) );
			$desc = sanitize_text_field( (string) ( $item['desc'] ?? $item['description'] ?? '' ) );
			$class = sanitize_html_class( (string) ( $item['class'] ?? 'service' ) );
			$anchor = sanitize_title( (string) ( $item['anchor'] ?? '' ) );
			$link_value = $item['url'] ?? '';
			$link = is_array( $link_value ) ? (string) ( $link_value['url'] ?? '' ) : ( is_scalar( $link_value ) ? (string) $link_value : '' );
			$href = '' !== $link ? aspire_lab_url( $link ) : ( '' !== $anchor ? '#' . $anchor : '' );
			$count = 'tests' === $class ? $tests_count : ( 'cards' === $class ? $cards_count : count( Aspire_Lab_Data_Catalog::tests( 200, 'ultrasound' === $class ? 'ultrasound' : 'radiology', '', 'imaging' ) ) );
			if ( '' === $title || '' === $href ) { continue; }
			$number = sprintf( '%02d', $index + 1 );
		?>
			<a class="aspire-catalogue-index__card aspire-catalogue-index__card--<?php echo esc_attr( $class ); ?>" href="<?php echo esc_url( $href ); ?>" role="listitem" data-aspire-tilt>
				<span class="aspire-catalogue-index__corners" aria-hidden="true"></span>
				<span class="aspire-catalogue-index__top"><span class="aspire-catalogue-index__icon" aria-hidden="true"><img src="<?php echo esc_url( ASPIRE_LAB_URL . '/assets/img/' . ( 'catalogue-' . ( 'cards' === $class ? 'health-card' : ( 'tests' === $class ? 'tests' : $class ) ) . '.webp' ) ); ?>" alt="" loading="lazy" decoding="async" /></span><span class="aspire-catalogue-index__number"><?php echo esc_html( $number ); ?></span></span>
				<span class="aspire-catalogue-index__title"><?php echo esc_html( $title ); ?></span><span class="aspire-catalogue-index__desc"><?php echo esc_html( $desc ); ?></span>
				<span class="aspire-catalogue-index__bottom"><span><strong data-aspire-count="<?php echo esc_attr( (string) $count ); ?>"><?php echo esc_html( (string) $count ); ?></strong> <?php esc_html_e( 'listed', 'aspire-lab' ); ?></span><span class="aspire-catalogue-index__arrow" aria-hidden="true">↗</span></span>
			</a>
		<?php endforeach; ?>
		</div>
	</div>
</section>
