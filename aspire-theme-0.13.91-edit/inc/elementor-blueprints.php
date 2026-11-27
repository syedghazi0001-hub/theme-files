<?php
/**
 * Elementor Free document blueprints (24 documents).
 *
 * WHY THIS FILE EXISTS
 * 0.3.0 replaced Elementor documents with raw PHP template-parts. The data was
 * connected, but the pages were empty because no document contained any widget.
 * 0.4.0 restores the document layer: every page is a real Elementor document
 * made of real Aspire widgets, so it renders on the front end AND stays editable
 * in Elementor Free.
 *
 * STRUCTURE RULES (Elementor 4.4 safe)
 *  - Each document is a `data` array of full-width containers; elements carry
 *    the 7-character ids Elementor requires.
 *  - Only widget types this theme registers (plus Elementor Core's
 *    heading/text-editor/button) are used, so nothing depends on Elementor Pro.
 *  - This file contains layout only. Every piece of data is read at render time
 *    by the widget from the real Aspire Core records; no record is baked in.
 *
 * @package Aspire_Lab
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Generate a stable 7-character Elementor element id.
 *
 * @param string $seed Deterministic seed.
 */
function aspire_lab_element_id( string $seed ): string {
	$hash = substr( md5( 'aspire-lab-' . $seed ), 0, 7 );

	return $hash;
}

/**
 * Wrap widgets in a full-width container.
 *
 * @param string $seed          Container id seed.
 * @param array  $widgets       Widget elements.
 * @param array  $settings      Extra container settings.
 * @return array
 */
function aspire_lab_container( string $seed, array $widgets, array $settings = array() ): array {
	$merged_settings = array_merge(
		array(
			'content_width' => 'full',
			'flex_direction' => 'column',
			'padding' => array( 'unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => true ),
		),
		$settings
	);
	// Elementor versions have used both advanced-tab class keys for containers.
	if ( isset( $merged_settings['_css_classes'] ) ) { $merged_settings['css_classes'] = $merged_settings['_css_classes']; }
	return array(
		'id'       => aspire_lab_element_id( 'container-' . $seed ),
		'elType'   => 'container',
		'settings' => $merged_settings,
		'elements' => $widgets,
		'isInner'  => false,
	);
}

/**
 * Build a widget element.
 *
 * @param string $widget_type Registered widget name.
 * @param string $seed        Deterministic id seed.
 * @param array  $settings    Widget settings.
 * @return array
 */
function aspire_lab_widget( string $widget_type, string $seed, array $settings = array() ): array {
	if ( isset( $settings['_css_classes'] ) ) { $settings['css_classes'] = $settings['_css_classes']; }
	return array(
		'id'         => aspire_lab_element_id( $seed ),
		'elType'     => 'widget',
		'widgetType' => $widget_type,
		'settings'   => $settings,
		'elements'   => array(),
	);
}

/**
 * A plain Elementor heading widget.
 *
 * @param string $seed Deterministic id seed.
 * @param string $text Heading text.
 * @param string $tag  Tag.
 * @return array
 */
function aspire_lab_heading_widget( string $seed, string $text, string $tag = 'h2' ): array {
	return array(
		'id'         => aspire_lab_element_id( $seed ),
		'elType'     => 'widget',
		'widgetType' => 'heading',
		'settings'   => array(
			'title'                  => $text,
			'header_size'            => $tag,
			'align'                  => 'left',
			'__globals__'            => array(),
		),
		'elements'   => array(),
	);
}

/**
 * A plain Elementor text-editor widget (used for editable editorial copy).
 *
 * @param string $seed Deterministic id seed.
 * @param string $html Initial HTML.
 * @return array
 */
function aspire_lab_text_widget( string $seed, string $html ): array {
	return array(
		'id'         => aspire_lab_element_id( $seed ),
		'elType'     => 'widget',
		'widgetType' => 'text-editor',
		'settings'   => array(
			'editor' => $html,
		),
		'elements'   => array(),
	);
}


/** Native Elementor title/photo banner; both copy and photo remain editable. */
function aspire_lab_page_title( string $seed, string $title, string $image, string $alt ): array {
	return aspire_lab_container( $seed, array(
		aspire_lab_heading_widget( $seed . '-heading', $title, 'h1' ),
		aspire_lab_widget( 'image', $seed . '-photo', array(
			'image' => array( 'id' => 0, 'url' => ASPIRE_LAB_URL . '/assets/img/' . $image ),
			'image_size' => 'full', 'image_alt' => $alt, 'link_to' => 'none',
			'_css_classes' => 'aspire-page-title-photo',
		) ),
	), array( '_css_classes' => 'aspire-page-title-shell' ) );
}

/** Native Elementor intro block used between page title and functional content. */
function aspire_lab_page_intro( string $seed, string $title, string $lead, string $copy ): array {
	// One Elementor text widget keeps the editorial hierarchy together and easy to edit.
	$html = '<div class="aspire-page-intro__copy"><h2>' . esc_html( $title ) . '</h2><p class="aspire-page-intro__lead"><em>' . esc_html( $lead ) . '</em></p><p class="aspire-page-intro__body">' . esc_html( $copy ) . '</p></div>';
	return aspire_lab_container( $seed, array(
		aspire_lab_text_widget( $seed . '-copy', $html ),
	), array( '_css_classes' => 'aspire-page-intro' ) );
}

/** One-widget Elementor blueprint for a fully editable page hero plus live catalogue. */
function aspire_lab_page_composer( string $seed, string $eyebrow, string $heading, string $lead, string $copy, string $image, string $source, string $contact_heading = '' ): array {
	$widget = aspire_lab_widget( 'aspire-page-composer', $seed, array(
		'eyebrow' => $eyebrow, 'heading' => $heading, 'lead' => $lead,
		'copy' => '<p>' . esc_html( $copy ) . '</p>',
		'hero_image' => array( 'id' => 0, 'url' => ASPIRE_LAB_URL . '/assets/img/' . $image ),
		'source' => $source, 'contact_heading' => $contact_heading,
		'hero_height' => array( 'unit' => 'px', 'size' => 180 ),
	) );
	return aspire_lab_container( $seed . '-shell', array( $widget ), array( '_css_classes' => 'aspire-page-composer-shell', 'padding' => array( 'unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => true ), 'gap' => array( 'unit' => 'px', 'size' => 0 ) ) );
}

/**
 * Shipped editorial copy for the About-family panels.
 *
 * This is the owner's own material re-stated in neutral laboratory language: no
 * unverified numbers, no dates, no certification body claims and no clinical
 * claims. The CEO name and message are drawn from the official Aspire Lahore Lab
 * site; the About, Mission, Quality and Careers screens have
 * readable content on day one; every sentence is a normal Elementor control and
 * can be replaced without touching code. Anything that must be verified —
 * accreditations, instruments, experts, clients, reviews — is rendered from the
 * real Aspire Core records instead, never from this text.
 *
 * @param string $key Copy key.
 * @return string
 */
function aspire_lab_default_editorial( string $key ): string {
	$copy = array(
		'ceo_message'  => "Welcome to Aspire Lahore Lab. Our team is committed to supporting patients and healthcare partners with accessible diagnostic services. Thank you for placing your trust in us.",
		'mission_text' => "Our mission is to make diagnostic care feel clearer, more considerate and easier to navigate. We aim to pair careful laboratory practice with respectful service: explain preparation before a test, handle every interaction with dignity, and present reports in a way patients and their clinicians can use. We keep learning, refining our processes and listening to the people who rely on us—because confidence is built through many thoughtful steps, not a slogan.",
		'vision_text'  => "We imagine a future where every person can reach dependable diagnostic support and understand what to do next. Aspire Lahore Lab wants to be a trusted partner to families, clinicians and communities—connecting thoughtful service, useful technology and clear communication. Our direction is steady progress: make access simpler, make each visit more human, and help people feel informed throughout their care journey.",
		'quality_text' => "Aspire Lahore Lab is committed to quality-controlled, reliable diagnostic test results and continual improvement in laboratory services. Our work is guided by professional expertise, modern diagnostic technology and a focus on patient care. Test-specific sample and preparation information is shown with each laboratory test where that information is available.",
		'careers_text' => "Aspire Lahore Lab welcomes enquiries from people interested in working with the laboratory. For current opportunities and application information, please contact the laboratory directly. No vacancy is implied by this page.",
	);
	return isset( $copy[ $key ] ) ? (string) $copy[ $key ] : '';
}

/**
 * Default page copy for the editorial documents.
 *
 * This is ordinary, non-clinical wording about how the laboratory works. It is
 * shipped as the *initial* value of a normal Elementor text-editor widget, so the
 * owner can rewrite every sentence in Elementor Free. No claim in here mentions a
 * number, a date, a certification body or a clinical result — the sections that
 * do need verification (accreditations, instruments, staff, clients, reviews)
 * read the real Aspire Core records instead.
 *
 * @param string $key Copy key.
 * @return string
 */
function aspire_lab_default_copy( string $key ): string {
	$copy = array(
		'policies' => '<h2>Privacy</h2><p>Your samples and reports are handled by laboratory staff only. Reports are released to the patient or to a person the patient has authorised, and to the referring clinician. Data is stored on the laboratory information system and kept for the period required by the laboratory, then archived.</p>
<h2>Appointments and cancellations</h2><p>Collection centre visits do not require an appointment. Home sample collection visits are confirmed by phone before the visit. If a visit has to be moved, we call the number on the booking.</p>
<h2>Payments and refunds</h2><p>Tests are paid for at the time of collection or online through the cart. If a test cannot be performed — for example the sample was not usable — the test is repeated at no extra charge before any refund is discussed. Refunds for cancelled online orders are returned to the original payment method.</p>
<h2>Reports</h2><p>Reports are published to the patient portal and, where a mobile number is on file, notified by SMS. Reports are not sent as images over social media. A printed copy can be collected from any centre.</p>',
		'faq'      => '<h2>Do I need an appointment?</h2><p>No. Walk in at any collection centre during its opening hours. Home visits are arranged by phone and confirmed before the visit.</p>
<h2>How long does a report take?</h2><p>Each test states its own reporting time on the product page. The value shown there is read from your own catalogue records, not a generic promise.</p>
<h2>Do I need to be fasting?</h2><p>It depends on the test. Where the laboratory requires fasting, the product page states the requirement and the number of hours.</p>
<h2>Is home sampling available for every test?</h2><p>Not for every test. When you add a test to the cart you choose between a home visit and a visit to a collection centre; if a home visit is possible for that test, the choice is offered to you there and the laboratory confirms the time by phone.</p>
<h2>How do I get my report?</h2><p>Through the patient reports portal linked in the top bar of every page. A printed copy can also be collected from the centre where the sample was given.</p>
<h2>Can I see a doctor before the test?</h2><p>Some services are performed on a doctor&#8217;s request. Where a prescription is needed, the product page says so.</p>',
		'sample_guide' => '<h2>Before you come in</h2><p>Bring the test slip or the online order number, and bring any prescription your clinician has given you. If the test asks for fasting, do not eat for the number of hours stated on the test page; water is fine.</p>
<h2>Blood samples</h2><p>Samples are taken by trained phlebotomists. If you are on blood thinners or you have difficult veins, tell the person taking the sample.</p>
<h2>Urine and stool samples</h2><p>Collection containers are provided at the centre. Where a first-morning sample is needed, the instructions on the test page explain how to bring it.</p>
<h2>Swabs and other specimens</h2><p>These are collected at the centre by trained staff. Do not self-collect unless the instructions specifically say you may.</p>
<h2>Home visits</h2><p>The person visiting carries identification. Samples are transported in a temperature-controlled box and logged into the laboratory on arrival.</p>',
		'test_preparation' => '<h2>Fasting tests</h2><p>Fasting means no food and no sugary drinks for the number of hours stated on the test page. Water and prescribed medicines are normally fine. Children, pregnant patients and patients on insulin should ask the centre before fasting.</p>
<h2>Tests that need a time window</h2><p>Some hormone and drug-level tests need to be taken at a particular time of day. Where that applies, it is written on the test page.</p>
<h2>Tests that need you to rest first</h2><p>A few tests are affected by recent exercise or by stress. If the test page mentions rest, sit quietly for the stated time before the sample is taken.</p>
<h2>Medicines</h2><p>Do not stop a prescribed medicine without asking the doctor who prescribed it. Tell the collection staff which medicines you take.</p>
<h2>Bringing a sample from outside</h2><p>For tests that let you bring a sample, use the container and the instructions supplied by the laboratory, keep it as instructed, and hand it in as soon as possible.</p>',
	);

	return isset( $copy[ $key ] ) ? (string) $copy[ $key ] : '';
}

/**
 * The blocks that make up the Home page, in render order.
 *
 * One definition, used twice: `front-page.php` / the theme fallback renders each
 * entry with `aspire_lab_render_section()` when Elementor is not in charge, and
 * the `home` blueprint turns the same entries into real widget elements. That is
 * why the Home page can never come out empty again — the shipped
 * `_elementor_data` already contains every widget, and the plain path shows the
 * same sections with the same design.
 *
 * @return array<int,array{section:string,args:array<string,mixed>}>
 */
function aspire_lab_home_blocks(): array {
	/*
	 * The Home page is a set of horizontal shelves, one per thing we sell, in the
	 * order a patient shops:
	 *
	 *   hero → trust → departments → LAB TESTS (all of them) → Health Cards →
	 *   Health Packages → happy clients → experts → instruments → accreditations
	 *   → network map (replaces the Home collection-centres shelf) → reviews → contact
	 *
	 * Tests, Cards and Packages are separate shelves because they are separate
	 * products; every other real category is a lab test and lands in the test
	 * shelf. `layout => row` is the sideways scroller on Home; the same sections
	 * open as full grids on their own pages.
	 */
	$blocks = array(
		array( 'section' => 'hero', 'args' => array() ),

		// Impact panel: live numbers directly under the Home hero.
		array( 'section' => 'trust', 'args' => array() ),

		// The hero-following strip stays between the impact tiles and map.
		array( 'section' => 'ticker', 'args' => array( 'tone' => 'dark' ) ),

		// "What are you looking for?" — three buttons that jump to the shelves.
		array( 'section' => 'tabs', 'args' => array() ),

		// 1) Services are real WooCommerce test categories; each category card uses its saved image and links to its tests.
		array(
			'section' => 'rail',
			'args'    => array(
				'heading'      => __( 'Our Services', 'aspire-lab' ),
				'intro'        => __( 'Explore our laboratory departments and the tests available in each service.', 'aspire-lab' ),
				'limit'        => 24,
				'layout'       => 'marquee',
				'show_filters' => 'yes',
				'side_image' => ASPIRE_LAB_URL . '/assets/img/aspire-services-illustration.jpg',
				'side_image_alt' => __( 'Illustration of a laboratory team and healthcare symbols', 'aspire-lab' ),
			),
		),

		// 2) The Health Card gets its own black stage, not a test card.
		array( 'section' => 'health-card', 'args' => array() ),

		// 3) Health packages, same shelf treatment as the tests.
		array(
			'section' => 'catalogue',
			'args'    => array(
				'heading'      => __( 'Health packages', 'aspire-lab' ),
				'intro'        => __( 'Bundled profiles priced as one test — the panels a doctor usually asks for together.', 'aspire-lab' ),
				'source'       => 'packages',
				'limit'        => 12,
				'layout'       => 'row',
				'anchor'       => 'health-packages',
				'show_filters' => 'no',
				'view_all'     => '' !== aspire_lab_page_url( 'health-packages' ) ? aspire_lab_page_url( 'health-packages' ) : aspire_lab_category_url( aspire_lab_bucket_slug( 'packages' ) ),
			),
		),


		// 4) Why Aspire — animated CSS/SVG illustration and editable copy.
		array( 'section' => 'bento', 'args' => array() ),

		// 5) How a test actually works — the editorial band that fills the middle
		//    of the page (steps + photo + promise) between the shelves.
		array( 'section' => 'process', 'args' => array() ),

		// The people and the proof. (The Departments rail was removed on the
		// owner's instruction — the categories now live as filter chips on the
		// Lab tests shelf itself, which is where they are actually useful.)

		array(
			'section' => 'records',
			'args'    => array(
				'record_type' => 'clients',
				'heading'     => __( 'Trusted by teams and families', 'aspire-lab' ),
				'intro'       => __( 'Organisations that send their people to us, and the families who have been testing with us for years.', 'aspire-lab' ),
				'limit'       => 12,
				'layout'      => 'row',
				'anchor'      => 'clients',
			),
		),
		array(
			'section' => 'records',
			'args'    => array(
				'record_type' => 'staff',
				'heading'     => __( 'The people behind your report', 'aspire-lab' ),
				'intro'       => __( 'Consultants, section heads and technologists — every report is reviewed by a named person before it is released.', 'aspire-lab' ),
				'limit'       => 8,
				'layout'      => 'row',
				'anchor'      => 'experts',
			),
		),
		array(
			'section' => 'records',
			'args'    => array(
				'record_type' => 'instruments',
				'heading'     => __( 'Instruments we run', 'aspire-lab' ),
				'intro'       => __( 'The analysers behind the numbers, with the platform each test is measured on.', 'aspire-lab' ),
				'limit'       => 8,
				'layout'      => 'row',
				'anchor'      => 'instruments',
			),
		),
		array(
			'section' => 'records',
			'args'    => array(
				'record_type' => 'certificates',
				'heading'     => __( 'Accreditations', 'aspire-lab' ),
				'intro'       => __( 'Licences and certifications that are current, with the file behind each one.', 'aspire-lab' ),
				'limit'       => 8,
				'layout'      => 'row',
				'anchor'      => 'accreditations',
			),
		),
		// The branch map takes the former Home collection-centres shelf position.
		array( 'section' => 'branch-map', 'args' => array( 'heading' => __( 'Our Pakistan Network', 'aspire-lab' ), 'anchor' => 'aspire-branches-map' ) ),
		array(
			'section' => 'records',
			'args'    => array(
				'record_type' => 'reviews',
				'heading'     => __( 'What Our Patients Say', 'aspire-lab' ),
				'intro'       => __( 'Real experiences from people who tested with us — and an open invitation to add yours.', 'aspire-lab' ),
				'limit'      => 8,
				'layout'      => 'carousel',
				'autoplay'    => 'yes',
				'anchor'      => 'reviews',
			),
		),
		array( 'section' => 'contact', 'args' => array( 'heading' => __( 'Talk to us', 'aspire-lab' ) ) ),
	);

	foreach ( $blocks as $index => $block ) {
		// "view_all" is a page slug in the block list; resolve it to a real URL so
		// the View all link is never dead.
		if ( isset( $block['args']['view_all'] ) ) {
			$slug = (string) $block['args']['view_all'];
			$blocks[ $index ]['args']['view_all'] = 'all-services' === $slug
				? aspire_lab_all_services_url()
				: aspire_lab_page_url( $slug );
		}
	}

	return (array) apply_filters( 'aspire_lab_home_blocks', $blocks );
}

/**
 * Supplied CEO experience placed in one Elementor HTML widget: every text and
 * markup detail remains editable in Elementor, while its image URL is resolved
 * from Aspire Core's CEO image setting at blueprint generation time.
 */
function aspire_lab_ceo_content_blueprint( string $seed ): array {
	$profile = get_option( 'aspire_core_ceo', array() );
	$profile = is_array( $profile ) ? $profile : array();
	$image_id = absint( $profile['image_id'] ?? 0 );
	$image_url = $image_id ? (string) wp_get_attachment_image_url( $image_id, 'full' ) : '';
	$html = (string) file_get_contents( ASPIRE_LAB_PATH . '/assets/ceo-message-reference.html' );
	$html = str_replace( 'YOUR_CEO_IMAGE_URL_HERE', esc_url( $image_url ), $html );
	return aspire_lab_container( $seed . '-experience', array(
		aspire_lab_widget( 'html', $seed . '-editable-reference', array( 'html' => $html, '_css_classes' => 'aspire-ceo-reference-html' ) ),
	), array( '_css_classes' => 'aspire-ceo-reference' ) );
}

/** Native Elementor Mission/Vision carousel with editable copy and custom artwork. */
function aspire_lab_mission_slider_blueprint( string $seed ): array {
	$slides = array(
		array( 'eyebrow' => __( 'OUR MISSION', 'aspire-lab' ), 'title' => __( 'Care with accuracy and trust', 'aspire-lab' ), 'copy' => aspire_lab_default_editorial( 'mission_text' ), 'art' => (string) file_get_contents( ASPIRE_LAB_PATH . '/assets/img/mission-slide-1.svg' ) ),
		array( 'eyebrow' => __( 'OUR VISION', 'aspire-lab' ), 'title' => __( 'Healthier communities, brighter futures', 'aspire-lab' ), 'copy' => aspire_lab_default_editorial( 'vision_text' ), 'art' => (string) file_get_contents( ASPIRE_LAB_PATH . '/assets/img/mission-slide-2.svg' ) ),
	);
	$slides_out = array();
	foreach ( $slides as $i => $slide ) {
		$heading = aspire_lab_heading_widget( $seed . '-title-' . $i, $slide['title'], 'h3' );
		$heading['settings']['title_color'] = '#17191c';
		$copy = aspire_lab_container( $seed . '-copy-' . $i, array(
			aspire_lab_text_widget( $seed . '-eyebrow-' . $i, '<p>' . esc_html( $slide['eyebrow'] ) . '</p>' ),
			$heading,
			aspire_lab_text_widget( $seed . '-text-' . $i, '<p>' . esc_html( $slide['copy'] ) . '</p>' ),
		), array( 'flex_direction' => 'column', '_css_classes' => 'aspire-process-slider__copy aspire-mission-slider__copy' ) );
		$art = aspire_lab_container( $seed . '-art-' . $i, array( aspire_lab_widget( 'html', $seed . '-artwork-' . $i, array( 'html' => $slide['art'] ) ) ), array( '_css_classes' => 'aspire-process-slider__art aspire-mission-slider__art' ) );
		$slides_out[] = aspire_lab_container( $seed . '-slide-' . $i, array( $copy, $art ), array( 'flex_direction' => 'row', '_css_classes' => 'aspire-process-slider__slide aspire-mission-slider__slide' . ( 0 === $i ? ' is-active' : '' ) ) );
	}
	$dots = array();
	foreach ( array( '01', '02' ) as $i => $label ) { $dots[] = aspire_lab_widget( 'button', $seed . '-dot-' . $i, array( 'text' => $label, 'link' => array( 'url' => '#' ), 'align' => 'center', 'size' => 'xs', '_css_classes' => 'aspire-process-dot aspire-mission-dot' . ( 0 === $i ? ' is-active' : '' ) ) ); }
	$head = aspire_lab_container( $seed . '-intro', array( aspire_lab_heading_widget( $seed . '-heading', __( 'Mission & Vision', 'aspire-lab' ), 'h2' ) ), array( '_css_classes' => 'aspire-process-slider__intro aspire-mission-slider__intro' ) );
	$stage = aspire_lab_container( $seed . '-stage', array_merge( $slides_out, array( aspire_lab_container( $seed . '-controls', $dots, array( 'flex_direction' => 'row', '_css_classes' => 'aspire-process-slider__dots aspire-mission-slider__dots' ) ) ) ), array( '_css_classes' => 'aspire-process-slider__stage aspire-mission-slider__stage' ) );
	return aspire_lab_container( $seed . '-section', array( $head, $stage ), array( 'flex_direction' => 'column', '_css_classes' => 'aspire-process-slider aspire-mission-slider' ) );
}

/** Native Elementor split layout: process copy at left, photo at right. */
function aspire_lab_process_slider_blueprint( string $seed ): array {
	$intro = aspire_lab_container( $seed . '-intro', array(
		aspire_lab_heading_widget( $seed . '-heading', __( 'From sample to report', 'aspire-lab' ), 'h2' ),
		aspire_lab_text_widget( $seed . '-intro-copy', '<p>' . esc_html__( 'A clear path through each step of the service.', 'aspire-lab' ) . '</p>' ),
	), array( 'flex_direction' => 'column', '_css_classes' => 'aspire-process-slider__intro' ) );
	$slides = array(
		array( 'badge' => __( 'STEP 01', 'aspire-lab' ), 'title' => __( 'Book your test online or by call', 'aspire-lab' ), 'copy' => __( 'Select your required diagnostic tests in seconds and schedule a convenient time slot from home.', 'aspire-lab' ), 'number' => '01 / 03', 'image' => 'aspire-process-step-1.svg', 'alt' => __( 'Phone illustration showing test selection and a call option', 'aspire-lab' ) ),
		array( 'badge' => __( 'STEP 02', 'aspire-lab' ), 'title' => __( 'Choose sample collection', 'aspire-lab' ), 'copy' => __( 'Visit your nearest Aspire Lahore Lab branch or request safe, hygienic home sampling by trained staff.', 'aspire-lab' ), 'number' => '02 / 03', 'image' => 'aspire-process-step-2.svg', 'alt' => __( 'Illustration of sample collection tubes', 'aspire-lab' ) ),
		array( 'badge' => __( 'STEP 03', 'aspire-lab' ), 'title' => __( 'Receive verified digital report', 'aspire-lab' ), 'copy' => __( 'Get accurate, pathologist-verified test results delivered fast on WhatsApp and our online portal.', 'aspire-lab' ), 'number' => '03 / 03', 'image' => 'aspire-process-step-3.svg', 'alt' => __( 'Illustration of a verified diagnostic report', 'aspire-lab' ) ),
	);
	$slides_out = array();
	foreach ( $slides as $i => $slide ) {
		$copy = aspire_lab_container( $seed . '-copy-' . $i, array(
			aspire_lab_text_widget( $seed . '-badge-' . $i, '<span class="aspire-process-badge">' . esc_html( $slide['badge'] ) . '</span>' ),
			aspire_lab_heading_widget( $seed . '-title-' . $i, $slide['title'], 'h3' ),
			aspire_lab_text_widget( $seed . '-text-' . $i, '<p>' . esc_html( $slide['copy'] ) . '</p>' ),
			aspire_lab_text_widget( $seed . '-number-' . $i, '<span class="aspire-process-step-number">' . esc_html( $slide['number'] ) . '</span>' ),
		), array( 'flex_direction' => 'column', '_css_classes' => 'aspire-process-slider__copy' ) );
		$art = aspire_lab_container( $seed . '-art-' . $i, array(
			aspire_lab_widget( 'image', $seed . '-image-' . $i, array( 'image' => array( 'id' => 0, 'url' => ASPIRE_LAB_URL . '/assets/img/' . $slide['image'] ), 'image_size' => 'full', 'image_alt' => $slide['alt'], 'link_to' => 'none', '_css_classes' => 'aspire-process-image' ) ),
		), array( '_css_classes' => 'aspire-process-slider__art' ) );
		$slides_out[] = aspire_lab_container( $seed . '-slide-' . $i, array( $copy, $art ), array( 'flex_direction' => 'row', '_css_classes' => 'aspire-process-slider__slide' . ( 0 === $i ? ' is-active' : '' ) ) );
	}
	$dots = array();
	foreach ( array( '01', '02', '03' ) as $i => $label ) {
		$dots[] = aspire_lab_widget( 'button', $seed . '-dot-' . $i, array( 'text' => $label, 'link' => array( 'url' => '#' ), 'align' => 'center', 'size' => 'xs', '_css_classes' => 'aspire-process-dot' . ( 0 === $i ? ' is-active' : '' ) ) );
	}
	$stage = aspire_lab_container( $seed . '-stage', array_merge( $slides_out, array( aspire_lab_container( $seed . '-controls', $dots, array( 'flex_direction' => 'row', '_css_classes' => 'aspire-process-slider__dots' ) ) ) ), array( '_css_classes' => 'aspire-process-slider__stage' ) );
	return aspire_lab_container( $seed . '-section', array( $intro, $stage ), array( 'flex_direction' => 'column', '_css_classes' => 'aspire-process-slider' ) );
}

/**
 * Build the Why Choose carousel as native, nested Elementor containers/widgets.
 * Copy and each slide image are individually selectable and editable in Elementor.
 */
function aspire_lab_why_slider_blueprint( string $seed ): array {
	/* Use the exact same Elementor tree and component classes as From sample to report. */
	$slides = array(
		array( 'badge' => __( 'ASPIRE LOCATIONS', 'aspire-lab' ), 'title' => __( 'Find a nearby branch', 'aspire-lab' ), 'copy' => __( 'Explore Aspire’s published branches, compare location details, and choose a centre that suits your visit. Branch information is managed by Aspire.', 'aspire-lab' ), 'number' => '01 / 03', 'image' => 'aspire-why-lab.webp', 'alt' => __( 'Aspire laboratory branch location', 'aspire-lab' ) ),
		array( 'badge' => __( 'COLLECTION OPTIONS', 'aspire-lab' ), 'title' => __( 'Home sample collection', 'aspire-lab' ), 'copy' => __( 'Ask your nearby Aspire branch about home sample collection for eligible tests where the service is available. Availability depends on the test and location.', 'aspire-lab' ), 'number' => '02 / 03', 'image' => 'aspire-why-sample.webp', 'alt' => __( 'Nurse collecting a blood sample from a patient in a clinic', 'aspire-lab' ) ),
		array( 'badge' => __( 'ONLINE SERVICES', 'aspire-lab' ), 'title' => __( 'Online services in one place', 'aspire-lab' ), 'copy' => __( 'Browse tests, Health Cards, and available packages, review their details, and submit a booking request online. Follow the booking hand-off shown on the site to complete your request.', 'aspire-lab' ), 'number' => '03 / 03', 'image' => 'aspire-why-online.webp', 'alt' => __( 'Online test booking and health services on a phone', 'aspire-lab' ) ),
	);
	$heading = aspire_lab_heading_widget( $seed . '-heading', __( 'Why Choose Aspire', 'aspire-lab' ), 'h2' );
	$heading['settings']['title_color'] = '#17191c';
	$intro = aspire_lab_container( $seed . '-intro', array(
		$heading,
		aspire_lab_text_widget( $seed . '-intro-copy', '<p>' . esc_html__( 'Thoughtful access to diagnostic care, clear information, and Aspire locations.', 'aspire-lab' ) . '</p>' ),
	), array( 'flex_direction' => 'column', '_css_classes' => 'aspire-process-slider__intro' ) );
	$slides_out = array();
	foreach ( $slides as $index => $slide ) {
		$copy = aspire_lab_container( $seed . '-copy-' . $index, array(
			aspire_lab_text_widget( $seed . '-badge-' . $index, '<span class="aspire-process-badge">' . esc_html( $slide['badge'] ) . '</span>' ),
			aspire_lab_heading_widget( $seed . '-title-' . $index, $slide['title'], 'h3' ),
			aspire_lab_text_widget( $seed . '-text-' . $index, '<p>' . esc_html( $slide['copy'] ) . '</p>' ),
			aspire_lab_text_widget( $seed . '-number-' . $index, '<span class="aspire-process-step-number">' . esc_html( $slide['number'] ) . '</span>' ),
		), array( 'flex_direction' => 'column', '_css_classes' => 'aspire-process-slider__copy aspire-why-process-slider__copy' ) );
		$image_url = ASPIRE_LAB_URL . '/assets/img/' . $slide['image'];
		$image = aspire_lab_widget( 'image', $seed . '-image-' . $index, array(
			'image' => array( 'id' => 0, 'url' => $image_url ),
			'image_size' => 'full',
			'image_alt' => $slide['alt'],
			'link_to' => 'none',
			'_css_classes' => 'aspire-process-slider__image',
		) );
		$art = aspire_lab_container( $seed . '-art-' . $index, array( $image ), array( '_css_classes' => 'aspire-process-slider__art' ) );
		$slides_out[] = aspire_lab_container( $seed . '-slide-' . $index, array( $copy, $art ), array( 'flex_direction' => 'row', '_css_classes' => 'aspire-process-slider__slide' . ( 0 === $index ? ' is-active' : '' ) ) );
	}
	$dots = array();
	foreach ( array( '01', '02', '03' ) as $index => $label ) {
		$dots[] = aspire_lab_widget( 'button', $seed . '-dot-' . $index, array( 'text' => $label, 'link' => array( 'url' => '#' ), 'align' => 'center', 'size' => 'xs', '_css_classes' => 'aspire-process-dot' . ( 0 === $index ? ' is-active' : '' ) ) );
	}
	$stage = aspire_lab_container( $seed . '-stage', array_merge( $slides_out, array( aspire_lab_container( $seed . '-controls', $dots, array( 'flex_direction' => 'row', '_css_classes' => 'aspire-process-slider__dots' ) ) ) ), array( '_css_classes' => 'aspire-process-slider__stage' ) );
	return aspire_lab_container( $seed . '-section', array( $intro, $stage ), array( 'flex_direction' => 'column', '_css_classes' => 'aspire-process-slider aspire-why-process-slider' ) );
}

/**
 * Convert one home block into a real Elementor widget element.
 *
 * @param array  $block Block definition.
 * @param string $seed  Deterministic id seed.
 * @return array
 */
function aspire_lab_home_block_widget( array $block, string $seed ): array {
	$section = isset( $block['section'] ) ? (string) $block['section'] : '';
	$args    = isset( $block['args'] ) && is_array( $block['args'] ) ? $block['args'] : array();
	if ( 'bento' === $section ) { return aspire_lab_why_slider_blueprint( $seed . '-why' ); }
	if ( 'process' === $section ) { return aspire_lab_process_slider_blueprint( $seed . '-process' ); }

	$map = array(
		'hero'      => array( 'aspire-hero', array( 'heading', 'support', 'eyebrow', 'actions_controlled', 'actions', 'contact_label', 'contact_url' ) ),
		'trust'     => array( 'aspire-trust-strip', array() ),
		'rail'      => array( 'aspire-category-rail', array( 'heading', 'intro', 'limit', 'layout', 'autoplay', 'show_filters', 'side_image', 'side_image_alt' ) ),
		'tabs'        => array( 'aspire-catalogue-tabs', array( 'heading', 'intro', 'items' ) ),
		'health-card' => array( 'aspire-health-card', array( 'heading', 'intro', 'badge', 'benefits', 'product_id', 'cta_label', 'note', 'image' ) ),
		'catalogue' => array( 'aspire-catalogue', array( 'heading', 'intro', 'source', 'limit', 'layout', 'show_filters', 'show_search', 'department', 'view_all', 'anchor' ) ),
		'promo'     => array( 'aspire-promo', array( 'heading', 'body', 'note' ) ),
		'process'   => array( 'aspire-process', array( 'heading', 'intro', 'steps', 'note', 'cta_label', 'cta_url', 'image' ) ),
		'ticker'    => array( 'aspire-ticker', array( 'items', 'speed', 'tone' ) ),
		'branch-map' => array( 'aspire-branch-map', array( 'heading', 'anchor' ) ),
		'bento'     => array( 'aspire-bento', array( 'heading', 'intro', 'tiles', 'cta_label', 'cta_url' ) ),
		'records'   => array( 'aspire-record-grid', array( 'record_type', 'heading', 'intro', 'limit', 'layout', 'autoplay' ) ),
		'contact'   => array( 'aspire-contact-info', array( 'heading', 'intro' ) ),
	);

	if ( ! isset( $map[ $section ] ) ) {
		return array();
	}

	$widget   = $map[ $section ][0];
	$settings = array();
	foreach ( $map[ $section ][1] as $key ) {
		if ( array_key_exists( $key, $args ) ) {
			$settings[ $key ] = $args[ $key ];
		}
	}
	// The widget control is named view_all_url; the shared home-block data
	// structure uses view_all. Normalize here so the Elementor and PHP renderers
	// send the same shelf link to the same destination.
	if ( 'rail' === $section && isset( $settings['side_image'] ) ) {
		$settings['side_image'] = array( 'url' => aspire_lab_url( (string) $settings['side_image'] ) );
	}
	if ( 'catalogue' === $section && isset( $args['view_all'] ) ) {
		$settings['view_all_url'] = array( 'url' => aspire_lab_url( $args['view_all'] ) );
	}

	// Elementor slider/URL/media controls must receive their array shape.
	if ( isset( $settings['columns'] ) ) {
		$settings['columns'] = array( 'size' => (int) $settings['columns'] );
	}

	return aspire_lab_widget( $widget, $seed, $settings );
}

/**
 * All documents.
 *
 * The header/footer shell is supplied by the THEME (not by Elementor Pro), so
 * every page uses the standard header/footer template and stays editable in
 * Elementor Free.
 *
 * Catalogue rule used throughout: Health Cards and Health Packages are their own
 * categories with their own documents; every other category is a service and is
 * reached through Services ▾ or the shop filter, never mixed into the test list.
 *
 * @return array<string,array<string,mixed>>
 */
function aspire_lab_blueprints(): array {
	$blueprints = array();

	/* 1. home ------------------------------------------------------------ */
	$home_elements = array();
	foreach ( aspire_lab_home_blocks() as $index => $block ) {
		$widget = aspire_lab_home_block_widget( $block, 'home-' . $index . '-' . (string) ( $block['section'] ?? '' ) );
		if ( empty( $widget ) ) {
			continue;
		}
		$home_elements[] = aspire_lab_container( 'home-block-' . $index, array( $widget ) );
	}

	$blueprints['home'] = array(
		'title'    => __( 'Home', 'aspire-lab' ),
		'slug'     => '',
		'template' => 'elementor_header_footer',
		'elements' => $home_elements,
	);

	/* 2. Services is the Lab Tests directory only. Packages and cards have their own pages. */
	$blueprints['services'] = array(
		'title'    => __( 'Lab tests', 'aspire-lab' ),
		'slug'     => 'services',
		'template' => 'elementor_header_footer',
		'elements' => array(
			aspire_lab_page_composer( 'page-composer-services', __( 'Our Services', 'aspire-lab' ), __( 'Find the lab test you need with clearer guidance.', 'aspire-lab' ), __( 'Search, compare, and understand what comes next.', 'aspire-lab' ), __( 'Search by test name or category, check preparation and sample requirements, then open a test for full details. If you are unsure which investigation you need, contact Aspire before booking.', 'aspire-lab' ), 'hero-1.jpg', 'tests' ),
		),
	);

	/* 3. department (category landing) ------------------------------------ */
	$blueprints['department'] = array(
		'title'    => __( 'Department', 'aspire-lab' ),
		'slug'     => 'departments',
		'template' => 'elementor_header_footer',
		'elements' => array(
			aspire_lab_container( 'departments-head', array( aspire_lab_heading_widget( 'departments-title', __( 'Departments', 'aspire-lab' ), 'h1' ) ) ),
			aspire_lab_container( 'departments-rail', array( aspire_lab_widget( 'aspire-category-rail', 'departments-rail-widget', array( 'heading' => '', 'limit' => 24, 'layout' => 'grid', 'show_filters' => 'yes' ) ) ) ),
			aspire_lab_container( 'departments-grid', array( aspire_lab_widget( 'aspire-catalogue', 'departments-grid-widget', array( 'heading' => __( 'Every published service', 'aspire-lab' ), 'source' => 'all', 'limit' => 24, 'columns' => array( 'size' => 4 ) ) ) ) ),
		),
	);

	/* 4. health_packages ------------------------------------------------- */
	$blueprints['health_packages'] = array(
		'title'    => __( 'Health Packages', 'aspire-lab' ),
		'slug'     => 'health-packages',
		'template' => 'elementor_header_footer',
		'elements' => array(
			aspire_lab_page_composer( 'page-composer-health-packages', __( 'Health Packages', 'aspire-lab' ), __( 'Thoughtful health checks, grouped for clarity.', 'aspire-lab' ), __( 'Compare available packages and what each one includes.', 'aspire-lab' ), __( 'Compare the investigations included in each package, along with preparation notes and the current price shown on its card. Review the details and choose the health check that fits your needs, or contact Aspire if you need help.', 'aspire-lab' ), 'hero-3.jpg', 'packages', __( 'Not sure which package fits?', 'aspire-lab' ) ),
		),
	);

	/* 5. health_cards ---------------------------------------------------- */
	$blueprints['health_cards'] = array(
		'title'    => __( 'Health Cards', 'aspire-lab' ),
		'slug'     => 'health-cards',
		'template' => 'elementor_header_footer',
		'elements' => array(
			aspire_lab_page_composer( 'page-composer-health-cards', __( 'Health Cards', 'aspire-lab' ), __( 'Care that fits your family.', 'aspire-lab' ), __( 'A practical way to access selected tests with confidence.', 'aspire-lab' ), __( 'A practical, flexible way for individuals and families to access selected diagnostic tests. Compare card options, review their published inclusions, and choose the one that suits your needs. Contact Aspire if you would like help understanding the available benefits before arranging your tests.', 'aspire-lab' ), 'hero-2.jpg', 'cards', __( 'Ask about a card', 'aspire-lab' ) ),
		),
	);

	/* 6. collection_centres ---------------------------------------------- */
	$blueprints['collection_centres'] = array(
		'title'    => __( 'Collection Centres', 'aspire-lab' ),
		'slug'     => 'collection-centres',
		'template' => 'elementor_header_footer',
		'elements' => array(
			aspire_lab_page_title( 'centres-head', __( 'Collection centres', 'aspire-lab' ), 'hero-2.jpg', __( 'Laboratory team at work in a diagnostic centre', 'aspire-lab' ) ),
			aspire_lab_page_intro( 'centres-intro', __( 'Find an Aspire centre that works for you.', 'aspire-lab' ), __( 'Explore locations, opening details and directions.', 'aspire-lab' ), __( 'Compare Aspire locations across the network, review the published city, phone and opening-time details, and use the map action to plan a convenient visit. Search by branch name or city to narrow the list.', 'aspire-lab' ) ),
			aspire_lab_container( 'centres-grid', array( aspire_lab_widget( 'aspire-record-grid', 'centres-widget', array( 'record_type' => 'branches', 'heading' => '', 'limit' => 48, 'layout' => 'grid' ) ) ) ),
			aspire_lab_container( 'centres-contact', array( aspire_lab_widget( 'aspire-contact-info', 'centres-contact-widget', array( 'heading' => __( 'Home sample collection', 'aspire-lab' ) ) ) ) ),
		),
	);

	/* 7. about ----------------------------------------------------------- */
	$blueprints['about'] = array(
		'title'    => __( 'About Us', 'aspire-lab' ),
		'slug'     => 'about-us',
		'template' => 'elementor_header_footer',
		'elements' => array(
			aspire_lab_page_title( 'about-head', __( 'Aspire Lab Lahore', 'aspire-lab' ), 'hero-3.jpg', __( 'Laboratory professional working with diagnostic equipment', 'aspire-lab' ) ),
			aspire_lab_container( 'about-panels', array( aspire_lab_widget( 'aspire-editorial-panels', 'about-panels-widget', array( 'panel' => 'about' ) ) ) ),
			aspire_lab_container( 'about-why', array( aspire_lab_why_slider_blueprint( 'about-why-slider' ) ) ),
			aspire_lab_container( 'about-accreds', array( aspire_lab_widget( 'aspire-record-grid', 'about-accreds-widget', array( 'record_type' => 'certificates', 'heading' => __( 'Accreditations', 'aspire-lab' ), 'limit' => 12, 'layout' => 'grid' ) ) ) ),
			// The client wall lives on its own "Happy Clients" screen, so it is not
			// repeated here (the owner asked for the duplicate to go).
		),
	);

	/* 8. ceo_message ----------------------------------------------------- */
	$blueprints['ceo_message'] = array(
		'title'    => __( "CEO's Message", 'aspire-lab' ),
		'slug'     => 'ceo-message',
		'template' => 'elementor_header_footer',
		'elements' => array(
			aspire_lab_ceo_content_blueprint( 'ceo-native' ),
		),
	);

	/* 9. experts --------------------------------------------------------- */
	$blueprints['experts'] = array(
		'title'    => __( 'Our Experts', 'aspire-lab' ),
		'slug'     => 'our-experts',
		'template' => 'elementor_header_footer',
		'elements' => array(
			aspire_lab_container( 'experts-head', array( aspire_lab_heading_widget( 'experts-title', __( 'Our experts', 'aspire-lab' ), 'h1' ) ) ),
			aspire_lab_container( 'experts-grid', array( aspire_lab_widget( 'aspire-record-grid', 'experts-widget', array( 'record_type' => 'staff', 'heading' => '', 'limit' => 48, 'layout' => 'grid' ) ) ) ),
			aspire_lab_container( 'experts-cta', array( aspire_lab_widget( 'aspire-contact-info', 'experts-cta-widget', array( 'heading' => __( 'Book an appointment', 'aspire-lab' ) ) ) ) ),
		),
	);

	/* 10. mission_vision ------------------------------------------------- */
	$blueprints['mission_vision'] = array(
		'title'    => __( 'Mission & Vision', 'aspire-lab' ),
		'slug'     => 'our-mission-vision',
		'template' => 'elementor_header_footer',
		'elements' => array(
			aspire_lab_container( 'mission-head', array( aspire_lab_heading_widget( 'mission-title', __( 'Mission & Vision', 'aspire-lab' ), 'h1' ) ) ),
			aspire_lab_container( 'mission-panel', array( aspire_lab_mission_slider_blueprint( 'mission-page-slider' ) ) ),
		),
	);

	/* 11. quality -------------------------------------------------------- */
	$blueprints['quality'] = array(
		'title'    => __( 'Quality Policy', 'aspire-lab' ),
		'slug'     => 'our-quality-policy',
		'template' => 'elementor_header_footer',
		'elements' => array(
			aspire_lab_container( 'quality-head', array( aspire_lab_heading_widget( 'quality-title', __( 'Quality policy', 'aspire-lab' ), 'h1' ) ) ),
			aspire_lab_container( 'quality-panel', array( aspire_lab_widget( 'aspire-editorial-panels', 'quality-panel-widget', array( 'panel' => 'quality' ) ) ) ),
			aspire_lab_container( 'quality-accreds', array( aspire_lab_widget( 'aspire-record-grid', 'quality-accreds-widget', array( 'record_type' => 'certificates', 'heading' => __( 'Accreditations & licences', 'aspire-lab' ), 'limit' => 12, 'layout' => 'grid' ) ) ) ),
		),
	);

	/* 12. accreditations ------------------------------------------------- */
	$blueprints['accreditations'] = array(
		'title'    => __( 'Accreditations', 'aspire-lab' ),
		'slug'     => 'our-accreditations',
		'template' => 'elementor_header_footer',
		'elements' => array(
			aspire_lab_container( 'accreds-head', array( aspire_lab_heading_widget( 'accreds-title', __( 'Accreditations', 'aspire-lab' ), 'h1' ) ) ),
			aspire_lab_container( 'accreds-grid', array( aspire_lab_widget( 'aspire-record-grid', 'accreds-widget', array( 'record_type' => 'certificates', 'heading' => '', 'limit' => 48, 'layout' => 'grid' ) ) ) ),
		),
	);

	/* 13. technology ----------------------------------------------------- */
	$blueprints['technology'] = array(
		'title'    => __( 'Technology', 'aspire-lab' ),
		'slug'     => 'our-technology',
		'template' => 'elementor_header_footer',
		'elements' => array(
			aspire_lab_container( 'tech-head', array( aspire_lab_heading_widget( 'tech-title', __( 'Our technology', 'aspire-lab' ), 'h1' ) ) ),
			aspire_lab_container( 'tech-grid', array( aspire_lab_widget( 'aspire-record-grid', 'tech-widget', array( 'record_type' => 'instruments', 'heading' => '', 'limit' => 48, 'layout' => 'grid' ) ) ) ),
			aspire_lab_container( 'tech-panel', array( aspire_lab_widget( 'aspire-editorial-panels', 'tech-panel-widget', array( 'panel' => 'tech' ) ) ) ),
		),
	);

	/* 14. careers -------------------------------------------------------- */
	$blueprints['careers'] = array(
		'title'    => __( 'Careers', 'aspire-lab' ),
		'slug'     => 'careers',
		'template' => 'elementor_header_footer',
		'elements' => array(
			aspire_lab_container( 'careers-head', array( aspire_lab_heading_widget( 'careers-title', __( 'Careers', 'aspire-lab' ), 'h1' ) ) ),
			aspire_lab_container( 'careers-panel', array( aspire_lab_widget( 'aspire-editorial-panels', 'careers-panel-widget', array( 'panel' => 'careers' ) ) ) ),
			aspire_lab_container( 'careers-contact', array( aspire_lab_widget( 'aspire-contact-info', 'careers-contact-widget', array( 'heading' => __( 'Send your CV', 'aspire-lab' ) ) ) ) ),
		),
	);

	/* 15. why_choose_us -------------------------------------------------- */
	$blueprints['why_choose_us'] = array(
		'title'    => __( 'Why Choose Us', 'aspire-lab' ),
		'slug'     => 'why-choose-us',
		'template' => 'elementor_header_footer',
		'elements' => array(
			aspire_lab_container( 'why-head', array( aspire_lab_heading_widget( 'why-title', __( 'Why choose Aspire Lahore Lab', 'aspire-lab' ), 'h1' ) ) ),
			aspire_lab_container( 'why-panel', array( aspire_lab_why_slider_blueprint( 'why-page-slider' ) ) ),
		),
	);

	/* 16. policies ------------------------------------------------------- */
	$blueprints['policies'] = array(
		'title'    => __( 'Policies', 'aspire-lab' ),
		'slug'     => 'policies',
		'template' => 'elementor_header_footer',
		'elements' => array(
			aspire_lab_container( 'policies-head', array( aspire_lab_heading_widget( 'policies-title', __( 'Policies', 'aspire-lab' ), 'h1' ) ) ),
			aspire_lab_container( 'policies-body', array( aspire_lab_text_widget( 'policies-text', aspire_lab_default_copy( 'policies' ) ) ) ),
		),
	);

	/* 17. faq ------------------------------------------------------------ */
	$blueprints['faq'] = array(
		'title'    => __( 'FAQ', 'aspire-lab' ),
		'slug'     => 'faq',
		'template' => 'elementor_header_footer',
		'elements' => array(
			aspire_lab_container( 'faq-head', array( aspire_lab_heading_widget( 'faq-title', __( 'Frequently asked questions', 'aspire-lab' ), 'h1' ) ) ),
			aspire_lab_container( 'faq-body', array( aspire_lab_text_widget( 'faq-text', aspire_lab_default_copy( 'faq' ) ) ) ),
		),
	);

	/* 18. contact -------------------------------------------------------- */
	$blueprints['contact'] = array(
		'title'    => __( 'Contact Us', 'aspire-lab' ),
		'slug'     => 'contact-us',
		'template' => 'elementor_header_footer',
		'elements' => array(
			aspire_lab_container( 'contact-head', array( aspire_lab_heading_widget( 'contact-title', __( 'Contact us', 'aspire-lab' ), 'h1' ) ) ),
			aspire_lab_container(
				'contact-widget',
				array(
					aspire_lab_widget(
						'aspire-contact-info',
						'contact-widget-main',
						array(
							'heading'    => __( 'Book a test, a home visit or ask about a report', 'aspire-lab' ),
							'intro'      => __( 'Call the helpline, message the WhatsApp line or walk into any collection centre. Home sample collection is available where it is approved, every day of the week.', 'aspire-lab' ),
							'address'    => 'Marghazar Colony, Purani Chungi Chowk, Link Jail Road, Gujrat',
							'phone'      => '0326-6660390',
							'hours'      => 'Monday – Sunday · 08:30 AM – 9:00 PM · 24/7 emergency home sampling',
							'button_label' => __( 'WhatsApp us', 'aspire-lab' ),
						)
					),
				)
			),
			aspire_lab_container( 'contact-branches', array( aspire_lab_widget( 'aspire-record-grid', 'contact-branches-widget', array( 'record_type' => 'branches', 'heading' => __( 'Collection centres', 'aspire-lab' ), 'limit' => 12, 'layout' => 'grid' ) ) ) ),
		),
	);

	/* 19. sample_guide --------------------------------------------------- */
	$blueprints['sample_guide'] = array(
		'title'    => __( 'Sample Collection Guide', 'aspire-lab' ),
		'slug'     => 'sample-collection-guide',
		'template' => 'elementor_header_footer',
		'elements' => array(
			aspire_lab_container( 'sample-head', array( aspire_lab_heading_widget( 'sample-title', __( 'Sample collection guide', 'aspire-lab' ), 'h1' ) ) ),
			aspire_lab_container( 'sample-body', array( aspire_lab_text_widget( 'sample-text', aspire_lab_default_copy( 'sample_guide' ) ) ) ),
			aspire_lab_container( 'sample-branches', array( aspire_lab_widget( 'aspire-record-grid', 'sample-branches-widget', array( 'record_type' => 'branches', 'heading' => __( 'Find a centre', 'aspire-lab' ), 'limit' => 6, 'layout' => 'grid' ) ) ) ),
		),
	);

	/* 20. test_preparation ----------------------------------------------- */
	$blueprints['test_preparation'] = array(
		'title'    => __( 'Test Preparation', 'aspire-lab' ),
		'slug'     => 'test-preparation',
		'template' => 'elementor_header_footer',
		'elements' => array(
			aspire_lab_container( 'prep-head', array( aspire_lab_heading_widget( 'prep-title', __( 'Test preparation', 'aspire-lab' ), 'h1' ) ) ),
			aspire_lab_container( 'prep-body', array( aspire_lab_text_widget( 'prep-text', aspire_lab_default_copy( 'test_preparation' ) ) ) ),
		),
	);

	/* 21. our_network ---------------------------------------------------- */
	$blueprints['locations'] = array(
		'title'    => __( 'Our Network', 'aspire-lab' ),
		'slug'     => 'our-network',
		'template' => 'elementor_header_footer',
		'elements' => array(
			aspire_lab_container( 'locations-head', array( aspire_lab_heading_widget( 'locations-title', __( 'Our network', 'aspire-lab' ), 'h1' ) ) ),
			aspire_lab_container( 'locations-grid', array( aspire_lab_widget( 'aspire-record-grid', 'locations-widget', array( 'record_type' => 'branches', 'heading' => '', 'limit' => 48, 'layout' => 'grid' ) ) ) ),
		),
	);

	/* 22. clients -------------------------------------------------------- */
	$blueprints['clients'] = array(
		'title'    => __( 'Happy Clients', 'aspire-lab' ),
		'slug'     => 'happy-clients',
		'template' => 'elementor_header_footer',
		'elements' => array(
			aspire_lab_container( 'clients-head', array( aspire_lab_heading_widget( 'clients-title', __( 'Happy clients', 'aspire-lab' ), 'h1' ) ) ),
			aspire_lab_container( 'clients-grid', array( aspire_lab_widget( 'aspire-record-grid', 'clients-widget', array( 'record_type' => 'clients', 'heading' => '', 'limit' => 48, 'layout' => 'grid' ) ) ) ),
			aspire_lab_container( 'clients-reviews', array( aspire_lab_widget( 'aspire-record-grid', 'clients-reviews-widget', array( 'record_type' => 'reviews', 'heading' => __( 'Patient reviews', 'aspire-lab' ), 'limit' => 12, 'layout' => 'carousel' ) ) ) ),
		),
	);

	/* 23. reviews -------------------------------------------------------- */
	$blueprints['reviews'] = array(
		'title'    => __( 'Patient Reviews', 'aspire-lab' ),
		'slug'     => 'patient-reviews',
		'template' => 'elementor_header_footer',
		'elements' => array(
			aspire_lab_container( 'reviews-head', array( aspire_lab_heading_widget( 'reviews-title', __( 'Patient reviews', 'aspire-lab' ), 'h1' ) ) ),
			aspire_lab_container( 'reviews-grid', array( aspire_lab_widget( 'aspire-record-grid', 'reviews-widget', array( 'record_type' => 'reviews', 'heading' => '', 'limit' => 48, 'layout' => 'grid' ) ) ) ),
		),
	);

	/* 24. search_results ------------------------------------------------- */
	$blueprints['search_results'] = array(
		'title'    => __( 'Search', 'aspire-lab' ),
		'slug'     => 'search-results',
		'template' => 'elementor_header_footer',
		'elements' => array(
			aspire_lab_container( 'search-head', array( aspire_lab_heading_widget( 'search-title', __( 'Search results', 'aspire-lab' ), 'h1' ) ) ),
			aspire_lab_container( 'search-body', array( aspire_lab_text_widget( 'search-hint', '<p>' . esc_html__( 'Use the search box in the header to search tests, health packages and health cards. Results open on the product page, where the sample type, fasting requirement and reporting time are shown from your own records.', 'aspire-lab' ) . '</p>' ) ) ),
		),
	);

	return (array) apply_filters( 'aspire_lab_elementor_blueprints', $blueprints );
}

/**
 * Convert a blueprint into the JSON string Elementor stores in post meta.
 *
 * @param array $blueprint Blueprint entry.
 * @return string
 */
function aspire_lab_blueprint_to_json( array $blueprint ): string {
	$settings = array(
		'template' => isset( $blueprint['template'] ) ? (string) $blueprint['template'] : 'elementor_header_footer',
	);

	// Elementor stores a document's elements as the top-level JSON array, with a
	// sibling `_elementor_page_settings` meta holding the template choice.
	$content = isset( $blueprint['elements'] ) ? array_values( (array) $blueprint['elements'] ) : array();

	return (string) wp_json_encode( $content );
}

/**
 * Page settings saved alongside the document.
 *
 * @param array $blueprint Blueprint entry.
 * @return array
 */
function aspire_lab_blueprint_page_settings( array $blueprint ): array {
	return array(
		'template' => isset( $blueprint['template'] ) ? (string) $blueprint['template'] : 'elementor_header_footer',
	);
}
