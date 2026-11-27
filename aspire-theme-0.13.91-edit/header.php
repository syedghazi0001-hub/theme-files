<?php
/**
 * Header shell: three separate, compact rows.
 *
 *   1. Utility strip (~32px)  — template-parts/parts/utility.php
 *   2. Masthead     (~72px)  — template-parts/parts/masthead.php
 *   3. Nav band     (~48px)  — aspire_lab_render_nav()
 *
 * 0.5.0: these are plain template parts, NOT Elementor widgets. The same parts
 * back the Aspire Utility Strip / Masthead / Nav widgets, so the markup exists
 * once — but the shell never enters the Elementor control stack (which is what
 * fataled in 0.4.0).
 *
 * @package Aspire_Lab
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?> class="no-js">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div class="aspire-lab-scene-backdrop" aria-hidden="true" role="presentation">
	<svg viewBox="0 0 680 500" focusable="false">
		<path d="M76 361c-46-73-7-168 75-196 37-95 177-128 261-60 96-20 187 57 166 151 55 82-10 182-118 186H150c-36-8-58-35-74-81Z" fill="#dcefe4"/>
		<ellipse cx="353" cy="447" rx="278" ry="22" fill="#c9e4d3"/>
		<!-- Rounded lab bench, rack, and analyzer -->
		<path d="M66 390h535" stroke="#52636a" stroke-width="13" stroke-linecap="round"/>
		<path d="M93 390V275c0-19 15-34 34-34h120c19 0 34 15 34 34v115" fill="#fff" stroke="#26353b" stroke-width="10" stroke-linejoin="round"/>
		<path d="M112 273c0-8 7-15 15-15h120c8 0 15 7 15 15v74H112z" fill="#edf6f0"/>
		<circle class="lab-analyzer-light" cx="235" cy="285" r="9" fill="#c51f2b"/><path d="M132 300h76m-76 21h53" stroke="#9aabb0" stroke-width="9" stroke-linecap="round"/>
		<path d="M121 370h132" stroke="#178f53" stroke-width="11" stroke-linecap="round"/>
		<!-- Microscope, drawn with soft rounded forms -->
		<path d="m300 205 42-43 39 35-40 45z" fill="#fff" stroke="#26353b" stroke-width="10" stroke-linejoin="round"/>
		<path d="m331 168 34-40 47 39-32 39z" fill="#178f53" stroke="#26353b" stroke-width="10" stroke-linejoin="round"/>
		<path d="m366 128 25-32 43 34-24 31z" fill="#c51f2b" stroke="#26353b" stroke-width="9" stroke-linejoin="round"/>
		<path d="M365 223c-38 27-52 64-46 109m-12 0h112m-100-71h65" stroke="#26353b" stroke-width="13" stroke-linecap="round" stroke-linejoin="round"/>
		<path d="M329 300h94" stroke="#178f53" stroke-width="10" stroke-linecap="round"/>
		<!-- Scientist, lab coat, and careful sample handling -->
		<path d="M407 438c4-83 21-132 65-159l42 11c39 33 48 79 50 148Z" fill="#fff" stroke="#26353b" stroke-width="11" stroke-linejoin="round"/>
		<path d="m459 282 31 47 31-44 25 153H432z" fill="#eaf5ee" stroke="#178f53" stroke-width="8" stroke-linejoin="round"/>
		<path d="M446 176c0-49 27-79 68-79 43 0 70 32 65 81l-9 36c-9 30-31 48-58 48-33 0-57-22-63-54Z" fill="#f0bd99" stroke="#26353b" stroke-width="10"/>
		<path d="M445 181c-8-47 17-91 70-91 49 0 77 37 64 91-21-5-36-22-43-44-19 27-49 40-91 44Z" fill="#26353b" stroke="#26353b" stroke-width="8" stroke-linejoin="round"/>
		<path d="m468 185 17-3m49 2 16 3" stroke="#26353b" stroke-width="6" stroke-linecap="round"/><circle cx="483" cy="201" r="4" fill="#26353b"/><circle cx="533" cy="201" r="4" fill="#26353b"/><path d="M496 225c9 5 18 5 26 0" stroke="#a6534b" stroke-width="5" stroke-linecap="round"/>
		<path class="lab-scientist-arm" d="M441 314c-31 2-54 25-69 49l-30 4c-15 2-17 24-1 29l47-2c24-7 46-23 65-42" fill="#f0bd99" stroke="#26353b" stroke-width="10" stroke-linecap="round" stroke-linejoin="round"/>
		<g class="lab-sample-vial"><path d="M330 270h38m-31 0v22l-17 41a21 21 0 0 0 19 30h23a21 21 0 0 0 19-30l-17-41v-22" fill="#fff" stroke="#26353b" stroke-width="8" stroke-linejoin="round"/><path class="lab-sample-fluid" d="M326 325h44l9 13a17 17 0 0 1-16 25h-27a17 17 0 0 1-16-25z" fill="#c51f2b"/><path d="M329 269h40" stroke="#178f53" stroke-width="12" stroke-linecap="round"/></g>
		<circle class="lab-microscope-glint" cx="380" cy="199" r="8" fill="#fff"/>
		<circle class="lab-cell lab-cell--one" cx="167" cy="180" r="18" fill="#fff" stroke="#c51f2b" stroke-width="8"/><circle class="lab-cell lab-cell--two" cx="213" cy="202" r="10" fill="#178f53"/>
	</svg>
</div>

<a class="aspire-skip" href="#aspire-main"><?php esc_html_e( 'Skip to content', 'aspire-lab' ); ?></a>

<div id="page" class="aspire-site">

	<div class="aspire-shell">
		<?php aspire_lab_render_shell_header(); ?>
	</div>

	<main id="aspire-main" class="aspire-main">
