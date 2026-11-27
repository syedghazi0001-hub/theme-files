<?php
/**
 * Theme options (Customizer) — Aspire Shell + Aspire Contact.
 *
 * Everything here is optional. A blank value hides its item; it never prints a
 * placeholder or a `#` link.
 *
 * @package Aspire_Lab
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Default helpline. The brief supplies this number; the owner can change it.
 */
function aspire_lab_default_helpline(): string {
	return (string) apply_filters( 'aspire_lab_default_helpline', '0326-6660390' );
}

/**
 * Default patient-report portal (official ALDC reports portal).
 */
function aspire_lab_default_reports_url(): string {
	return (string) apply_filters( 'aspire_lab_default_reports_url', 'https://aspirelab.nextstep.pk/Patients/Login.aspx' );
}

/**
 * Read a theme option with a fallback.
 *
 * @param string $key     Option key.
 * @param string $default Fallback.
 */
function aspire_lab_option( string $key, string $default = '' ): string {
	$value = get_theme_mod( $key, $default );

	return is_scalar( $value ) ? trim( (string) $value ) : $default;
}

/**
 * Register Customizer sections and fields.
 *
 * @param WP_Customize_Manager $wp_customize Customizer.
 */
function aspire_lab_customize_register( WP_Customize_Manager $wp_customize ): void {
	$wp_customize->add_section(
		'aspire_lab_shell',
		array(
			'title'       => __( 'Aspire Shell', 'aspire-lab' ),
			'priority'    => 30,
			'description' => __( 'Used by the utility strip, masthead and footer. Leave a field empty to hide that item.', 'aspire-lab' ),
		)
	);

	$fields = array(
		'aspire_lab_helpline'         => array( __( 'Helpline number', 'aspire-lab' ), '', 'text' ),
		'aspire_lab_whatsapp'         => array( __( 'WhatsApp number', 'aspire-lab' ), '', 'text' ),
		'aspire_lab_whatsapp_prompt'  => array( __( 'WhatsApp opening message', 'aspire-lab' ), '', 'text' ),
		'aspire_lab_reports_url'      => array( __( 'Patient reports portal URL', 'aspire-lab' ), aspire_lab_default_reports_url(), 'url' ),
		'aspire_lab_email'            => array( __( 'Public email address', 'aspire-lab' ), aspire_lab_default_email(), 'text' ),
		'aspire_lab_contact_address'  => array( __( 'Head office address (top strip + contact)', 'aspire-lab' ), aspire_lab_default_address(), 'text' ),
		'aspire_lab_utility_hours'    => array( __( 'Top strip: opening hours', 'aspire-lab' ), aspire_lab_default_hours(), 'text' ),
		'aspire_lab_utility_emergency' => array( __( 'Top strip: emergency line', 'aspire-lab' ), aspire_lab_default_emergency(), 'text' ),
		'aspire_lab_social_facebook'  => array( __( 'Facebook URL', 'aspire-lab' ), '', 'url' ),
		'aspire_lab_social_instagram' => array( __( 'Instagram URL', 'aspire-lab' ), '', 'url' ),
		'aspire_lab_social_tiktok'    => array( __( 'TikTok URL', 'aspire-lab' ), '', 'url' ),
		'aspire_lab_social_youtube'   => array( __( 'YouTube URL', 'aspire-lab' ), '', 'url' ),
		'aspire_lab_utility_note'     => array( __( 'Utility strip note (optional)', 'aspire-lab' ), '', 'text' ),
		'aspire_lab_sticky_header'    => array( __( 'Sticky header (yes / no)', 'aspire-lab' ), 'no', 'text' ),
		'aspire_lab_header_template'  => array( __( 'Elementor header template ID (0 = built-in header)', 'aspire-lab' ), '', 'text' ),
		'aspire_lab_slogan'           => array( __( 'Header slogan (2–4 words, beside "Talk to us")', 'aspire-lab' ), __( 'Reports you can trust', 'aspire-lab' ), 'text' ),
		'aspire_lab_branches_url'     => array( __( 'Branches button — link (leave empty to hide)', 'aspire-lab' ), '', 'url' ),
		'aspire_lab_hero_heading'     => array( __( 'Home hero heading', 'aspire-lab' ), '', 'text' ),
		'aspire_lab_hero_support'     => array( __( 'Home hero support line', 'aspire-lab' ), '', 'text' ),
		'aspire_lab_hero_eyebrow'     => array( __( 'Home hero eyebrow label', 'aspire-lab' ), __( 'Trusted diagnostics', 'aspire-lab' ), 'text' ),
		'aspire_lab_hero_cta_one_label' => array( __( 'Hero button 1 label', 'aspire-lab' ), __( 'Browse services', 'aspire-lab' ), 'text' ),
		'aspire_lab_hero_cta_one_url'   => array( __( 'Hero button 1 URL', 'aspire-lab' ), '', 'url' ),
		'aspire_lab_hero_cta_two_label' => array( __( 'Hero button 2 label', 'aspire-lab' ), __( 'Book an appointment', 'aspire-lab' ), 'text' ),
		'aspire_lab_hero_cta_two_url'   => array( __( 'Hero button 2 URL', 'aspire-lab' ), '', 'url' ),
	);

	foreach ( $fields as $key => $config ) {
		$wp_customize->add_setting(
			$key,
			array(
				'default'           => $config[1],
				'sanitize_callback' => 'url' === $config[2] ? 'esc_url_raw' : 'sanitize_text_field',
				'transport'         => 'refresh',
			)
		);

		$wp_customize->add_control(
			$key,
			array(
				'label'   => $config[0],
				'section' => 'aspire_lab_shell',
				'type'    => 'text',
			)
		);
	}

	$wp_customize->add_section(
		'aspire_lab_contact',
		array(
			'title'    => __( 'Aspire Contact', 'aspire-lab' ),
			'priority' => 31,
		)
	);

	$contact_fields = array(
		'aspire_lab_contact_address' => __( 'Head office address', 'aspire-lab' ),
		'aspire_lab_contact_phone'   => __( 'Contact phone', 'aspire-lab' ),
		'aspire_lab_contact_email'   => __( 'Contact email', 'aspire-lab' ),
		'aspire_lab_contact_hours'   => __( 'Working hours', 'aspire-lab' ),
	);

	foreach ( $contact_fields as $key => $label ) {
		$wp_customize->add_setting(
			$key,
			array(
				'default'           => '',
				'sanitize_callback' => 'sanitize_text_field',
				'transport'         => 'refresh',
			)
		);

		$wp_customize->add_control(
			$key,
			array(
				'label'   => $label,
				'section' => 'aspire_lab_contact',
				'type'    => 'text',
			)
		);
	}

	$wp_customize->add_section( 'aspire_lab_reviews', array( 'title' => __( 'Aspire Reviews & Video', 'aspire-lab' ), 'priority' => 32 ) );
	$wp_customize->add_setting( 'aspire_lab_reviews_video_url', array( 'default' => '', 'sanitize_callback' => 'esc_url_raw', 'transport' => 'refresh' ) );
	$wp_customize->add_control( 'aspire_lab_reviews_video_url', array( 'label' => __( 'Review video URL (YouTube, Vimeo, direct video, or any platform link)', 'aspire-lab' ), 'description' => __( 'Supported video links embed in the review panel; other platform links open safely in a new tab.', 'aspire-lab' ), 'section' => 'aspire_lab_reviews', 'type' => 'url' ) );
	$wp_customize->add_setting( 'aspire_lab_reviews_video_title', array( 'default' => __( 'A patient story', 'aspire-lab' ), 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'refresh' ) );
	$wp_customize->add_control( 'aspire_lab_reviews_video_title', array( 'label' => __( 'Review video title', 'aspire-lab' ), 'section' => 'aspire_lab_reviews', 'type' => 'text' ) );
}
add_action( 'customize_register', 'aspire_lab_customize_register' );

/**
 * Social profiles. Blank hides the icon — never a dead link.
 *
 * @return array<string,string>
 */
function aspire_lab_social_links(): array {
	$defaults = array(
		'facebook'  => '',
		'instagram' => '',
		'tiktok'    => '',
		'youtube'   => '',
	);

	$links = array();
	foreach ( $defaults as $network => $unused ) {
		$value = aspire_lab_option( 'aspire_lab_social_' . $network, '' );
		$links[ $network ] = '' !== $value ? esc_url_raw( $value ) : '';
	}

	return (array) apply_filters( 'aspire_lab_social_links', $links );
}

/**
 * Clinical reference values for the owner's own lab.
 */
function aspire_lab_default_address(): string {
	return (string) apply_filters(
		'aspire_lab_default_address',
		'Marghazar Colony, Purani Chungi Chowk, Link Jail Road, Gujrat'
	);
}

function aspire_lab_default_hours(): string {
	return (string) apply_filters( 'aspire_lab_default_hours', 'Monday – Sunday | 08:30 AM – 9:00 PM' );
}

function aspire_lab_default_emergency(): string {
	return (string) apply_filters( 'aspire_lab_default_emergency', '24/7 Emergency Home Sampling' );
}

function aspire_lab_default_email(): string {
	return (string) apply_filters( 'aspire_lab_default_email', 'info@aldc.com.pk' );
}

/**
 * WhatsApp number, digits only. Defaults to the helpline.
 */
function aspire_lab_whatsapp_number(): string {
	$number = aspire_lab_option( 'aspire_lab_whatsapp', '' );

	if ( '' === $number ) {
		$number = aspire_lab_option( 'aspire_lab_helpline', aspire_lab_default_helpline() );
	}

	$digits = preg_replace( '/[^0-9]/', '', $number );
	$digits = is_string( $digits ) ? $digits : '';

	// Local Pakistani format 03xxxxxxxx → international 923xxxxxxxx.
	if ( 0 === strpos( $digits, '0' ) ) {
		$digits = '92' . substr( $digits, 1 );
	}

	return $digits;
}

/**
 * WhatsApp deep link with the standard "where would you like to go" prompt.
 *
 * The prompt is replaceable through the `aspire_lab_whatsapp_prompt` filter and
 * through the Customizer, so the wording never lives only in code.
 */
function aspire_lab_whatsapp_url(): string {
	$number = aspire_lab_whatsapp_number();

	if ( '' === $number ) {
		return '';
	}

	$prompt = aspire_lab_option( 'aspire_lab_whatsapp_prompt', '' );
	if ( '' === $prompt ) {
		$prompt = __( 'Assalam-o-Alaikum! Aspire Lahore Lab mein khush aamdeed. Aap kahan jana chahte hain — test ya package ki maloomat, home sample collection, ya report?', 'aspire-lab' );
	}
	$prompt = (string) apply_filters( 'aspire_lab_whatsapp_prompt', $prompt );

	return 'https://wa.me/' . $number . ( '' !== $prompt ? '?text=' . rawurlencode( $prompt ) : '' );
}

/**
 * Convert a phone string into a tel: href.
 *
 * @param string $phone Raw phone.
 */
function aspire_lab_tel_href( string $phone ): string {
	$digits = preg_replace( '/[^0-9+]/', '', $phone );

	return is_string( $digits ) && '' !== $digits ? 'tel:' . $digits : '';
}
