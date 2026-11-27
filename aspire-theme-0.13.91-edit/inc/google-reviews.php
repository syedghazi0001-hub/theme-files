<?php
/** Google Places review settings. API content is fetched client-side and never persisted. @package Aspire_Lab */
declare( strict_types=1 );
if ( ! defined( 'ABSPATH' ) ) { exit; }

const ASPIRE_GOOGLE_REVIEWS_PLACE_ID_DEFAULT = 'ChIJpQKV6ikFGTkRGqeSlhZkHtQ';
const ASPIRE_GOOGLE_REVIEWS_URL_DEFAULT = 'https://maps.app.goo.gl/5Qtspg3z5qYVw8848';

add_action( 'admin_menu', static function (): void {
	add_theme_page( __( 'Google Reviews', 'aspire-lab' ), __( 'Google Reviews', 'aspire-lab' ), 'manage_options', 'aspire-google-reviews', 'aspire_lab_google_reviews_settings_page' );
} );
add_action( 'admin_init', static function (): void {
	register_setting( 'aspire_google_reviews', 'aspire_google_places_api_key', array( 'sanitize_callback' => 'aspire_lab_sanitize_google_api_key' ) );
	register_setting( 'aspire_google_reviews', 'aspire_google_places_place_id', array( 'sanitize_callback' => 'sanitize_text_field' ) );
} );

function aspire_lab_sanitize_google_api_key( mixed $value ): string {
	$value = is_scalar( $value ) ? trim( (string) $value ) : '';
	if ( '' === $value ) { return (string) get_option( 'aspire_google_places_api_key', '' ); }
	return preg_replace( '/[^A-Za-z0-9_\-]/', '', $value ) ?: '';
}

function aspire_lab_google_reviews_settings_page(): void {
	if ( ! current_user_can( 'manage_options' ) ) { return; }
	$place_id = (string) get_option( 'aspire_google_places_place_id', ASPIRE_GOOGLE_REVIEWS_PLACE_ID_DEFAULT );
	$key_set = '' !== (string) get_option( 'aspire_google_places_api_key', '' );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Google Reviews — Aspire', 'aspire-lab' ); ?></h1>
		<p><?php esc_html_e( 'The Aspire Core review records remain untouched in the dashboard. Public review cards are read live from the selected Google listing; review text is not stored by this theme.', 'aspire-lab' ); ?></p>
		<div class="notice notice-info inline"><p><?php esc_html_e( 'Google Places returns up to five reviews for one listing. Google Maps Platform requires billing and a restricted API key; usage is pay-as-you-go, not unlimited-free. Restrict the key to your website domains and only the Maps JavaScript API and Places API.', 'aspire-lab' ); ?></p></div>
		<form method="post" action="options.php">
			<?php settings_fields( 'aspire_google_reviews' ); ?>
			<table class="form-table" role="presentation">
				<tr><th scope="row"><label for="aspire-google-place-id"><?php esc_html_e( 'Google Place ID', 'aspire-lab' ); ?></label></th><td><input id="aspire-google-place-id" name="aspire_google_places_place_id" type="text" class="regular-text code" value="<?php echo esc_attr( $place_id ); ?>" autocomplete="off"><p class="description"><?php esc_html_e( 'Pre-filled from the Aspire Head Office listing you supplied. Only change it if the Google listing is different.', 'aspire-lab' ); ?></p></td></tr>
				<tr><th scope="row"><label for="aspire-google-api-key"><?php esc_html_e( 'Google Maps Platform API key', 'aspire-lab' ); ?></label></th><td><input id="aspire-google-api-key" name="aspire_google_places_api_key" type="password" class="regular-text code" value="" autocomplete="new-password" placeholder="<?php echo $key_set ? esc_attr__( 'Key saved — leave blank to keep it', 'aspire-lab' ) : esc_attr__( 'Paste restricted API key', 'aspire-lab' ); ?>"><p class="description"><?php esc_html_e( 'Stored only in WordPress options and injected into the browser for the Maps JavaScript API. Because browser keys are visible to visitors, HTTP-referrer and API restrictions are essential.', 'aspire-lab' ); ?> <?php if ( $key_set ) : ?><strong><?php esc_html_e( 'A key is currently saved.', 'aspire-lab' ); ?></strong><?php endif; ?></p></td></tr>
			</table>
			<?php submit_button( __( 'Save Google Reviews settings', 'aspire-lab' ) ); ?>
		</form>
		<hr><h2><?php esc_html_e( 'Google policy checklist', 'aspire-lab' ); ?></h2>
		<ul style="list-style:disc;padding-left:22px"><li><?php esc_html_e( 'Show the Google attribution and reviewer attribution (name/profile link/photo where supplied); the review carousel does this automatically.', 'aspire-lab' ); ?></li><li><?php esc_html_e( 'Keep an accessible Privacy Policy and Terms of Use for the site, and add the Google Maps Platform notices required for your use.', 'aspire-lab' ); ?></li><li><?php esc_html_e( 'Do not copy API review text into Aspire Core or cache it in a plugin/theme; the Google review content is requested live in the browser.', 'aspire-lab' ); ?></li></ul>
		<p><a href="<?php echo esc_url( ASPIRE_GOOGLE_REVIEWS_URL_DEFAULT ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Open the configured Google listing', 'aspire-lab' ); ?> ↗</a></p>
	</div>
	<?php
}
