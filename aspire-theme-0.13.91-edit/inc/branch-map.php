<?php
/** Branch and STAT-lab map fields, coordinate parsing, and SVG projection helpers. @package Aspire_Lab */
declare( strict_types=1 );
if ( ! defined( 'ABSPATH' ) ) { exit; }

/** Extract decimal latitude/longitude from common Google Maps URL forms. */
function aspire_lab_map_coordinates_from_url( string $url ): array {
	$url = rawurldecode( html_entity_decode( $url, ENT_QUOTES, 'UTF-8' ) );
	$patterns = array(
		'/!3d\s*(-?\d{1,2}\.\d+)!4d\s*(-?\d{1,3}\.\d+)/',
		'/(?:q|query|ll|center)=\s*(-?\d{1,2}\.\d+)\s*,\s*(-?\d{1,3}\.\d+)/i',
		'/@\s*(-?\d{1,2}\.\d+)\s*,\s*(-?\d{1,3}\.\d+)/',
		'~/(?:place/)?(-?\d{1,2}\.\d+)\s*,\s*(-?\d{1,3}\.\d+)(?:[,/?]|$)~',
	);
	foreach ( $patterns as $pattern ) {
		if ( preg_match( $pattern, $url, $match ) ) {
			$lat = (float) $match[1]; $lng = (float) $match[2];
			if ( $lat >= 23.0 && $lat <= 38.5 && $lng >= 60.0 && $lng <= 78.5 ) { return array( 'lat' => $lat, 'lng' => $lng ); }
		}
	}
	return array();
}

/** Return validated stored coordinates, or coordinates embedded in the map URL. */
function aspire_lab_branch_map_coordinates( int $post_id, string $maps_url = '' ): array {
	$lat = get_post_meta( $post_id, '_aspire_map_latitude', true );
	$lng = get_post_meta( $post_id, '_aspire_map_longitude', true );
	if ( is_numeric( $lat ) && is_numeric( $lng ) ) {
		$lat = (float) $lat; $lng = (float) $lng;
		if ( $lat >= 23.0 && $lat <= 38.5 && $lng >= 60.0 && $lng <= 78.5 ) { return array( 'lat' => $lat, 'lng' => $lng ); }
	}
	return aspire_lab_map_coordinates_from_url( $maps_url );
}

/** Read a compact offline GeoNames lookup for Pakistan populated places. */
function aspire_lab_map_geonames_city( string $city ): array {
	$key = strtolower( remove_accents( trim( explode( ',', $city )[0] ) ) );
	$key = trim( preg_replace( '/\\s+/', ' ', (string) preg_replace( '/[^a-z0-9 ]+/', ' ', $key ) ) );
	static $places = null;
	if ( null === $places ) {
		$file = ASPIRE_LAB_PATH . '/assets/data-pakistan-city-centers.json';
		$decoded = is_file( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : array();
		$places = is_array( $decoded ) ? $decoded : array();
	}
	if ( isset( $places[ $key ] ) && is_array( $places[ $key ] ) ) { return $places[ $key ]; }
	foreach ( $places as $name => $place ) {
		if ( '' !== $name && preg_match( '/(?:^|\\s)' . preg_quote( (string) $name, '/' ) . '(?:$|\\s)/', $key ) ) { return is_array( $place ) ? $place : array(); }
	}
	return array();
}

/** Project Pakistan lon/lat to the bundled map's SVG canvas. */
function aspire_lab_map_city_coordinates( string $city ): array {
	$key = strtolower( remove_accents( trim( explode( ',', $city )[0] ) ) );
	$key = preg_replace( '/[^a-z0-9 ]+/', ' ', $key );
	$key = trim( preg_replace( '/\\s+/', ' ', (string) $key ) );
	$places = array(
		'lahore' => array( 31.5204, 74.3587 ), 'karachi' => array( 24.8607, 67.0011 ), 'islamabad' => array( 33.6844, 73.0479 ),
		'rawalpindi' => array( 33.5651, 73.0169 ), 'faisalabad' => array( 31.4504, 73.1350 ), 'multan' => array( 30.1575, 71.5249 ),
		'gujranwala' => array( 32.1877, 74.1945 ), 'gujrat' => array( 32.5742, 74.0754 ), 'sialkot' => array( 32.4945, 74.5229 ),
		'sargodha' => array( 32.0836, 72.6711 ), 'sahiwal' => array( 30.6682, 73.1114 ), 'okara' => array( 30.8138, 73.4534 ),
		'pakpattan' => array( 30.3410, 73.3866 ), 'bahawalpur' => array( 29.3956, 71.6836 ), 'rahim yar khan' => array( 28.4202, 70.2952 ),
		'dera ghazi khan' => array( 30.0561, 70.6348 ), 'jhelum' => array( 32.9405, 73.7276 ), 'kharian' => array( 32.8110, 73.8650 ),
		'mandi bahauddin' => array( 32.5870, 73.4912 ), 'wazirabad' => array( 32.4432, 74.1200 ), 'lalamusa' => array( 32.70138, 73.95746 ),
		'lala musa' => array( 32.70138, 73.95746 ), 'peshawar' => array( 34.0151, 71.5249 ), 'mardan' => array( 34.1980, 72.0400 ),
		'abbottabad' => array( 34.1688, 73.2215 ), 'mingora' => array( 34.7795, 72.3627 ), 'quetta' => array( 30.1798, 66.9750 ),
		'hyderabad' => array( 25.3960, 68.3578 ), 'sukkur' => array( 27.7052, 68.8574 ), 'larkana' => array( 27.5590, 68.2120 ),
		'gilgit' => array( 35.9208, 74.3144 ), 'muzaffarabad' => array( 34.3700, 73.4710 ), 'mirpur' => array( 33.1481, 73.7510 ),
	);
	if ( isset( $places[ $key ] ) ) { return $places[ $key ]; }
	foreach ( $places as $place => $coordinates ) {
		if ( preg_match( '/(?:^|\\s)' . preg_quote( $place, '/' ) . '(?:$|\\s)/', $key ) ) { return $coordinates; }
	}
	$geo = aspire_lab_map_geonames_city( $key );
	return isset( $geo['lat'], $geo['lng'] ) ? array( (float) $geo['lat'], (float) $geo['lng'] ) : array();
}

function aspire_lab_map_city_province( string $city ): string {
	$key = strtolower( remove_accents( trim( explode( ',', $city )[0] ) ) );
	$key = trim( preg_replace( '/\\s+/', ' ', (string) preg_replace( '/[^a-z0-9 ]+/', ' ', $key ) ) );
	$group = array(
		'punjab' => array( 'lahore','rawalpindi','faisalabad','multan','gujranwala','gujrat','sialkot','sargodha','sahiwal','okara','pakpattan','bahawalpur','rahim yar khan','dera ghazi khan','jhelum','kharian','mandi bahauddin','wazirabad','lalamusa','lala musa','sheikhupura','kasur','chiniot','jhang','toba tek singh','vehari','khanewal','lodhran','muzaffargarh','layyah','bhakkar','mianwali','attock','chakwal','hafizabad','narowal','burewala','kamoke','gujrat' ),
		'sindh' => array( 'karachi','hyderabad','sukkur','larkana','nawabshah','mirpur khas','khairpur','jacobabad','shikarpur','thatta','badin','dadu','tando adam','tando allahyar','umerkot','ghotki' ),
		'khyber-pakhtunkhwa' => array( 'peshawar','mardan','abbottabad','mingora','swat','kohat','bannu','dera ismail khan','mansehra','haripur','nowshera','charsadda','swabi','lower dir','malakand' ),
		'balochistan' => array( 'quetta','gwadar','turbat','khuzdar','sibi','zhob','loralai','chaman','hub','chagai' ),
		'gilgit-baltistan' => array( 'gilgit','skardu','hunza','ghizer','nagar','astore' ),
		'azad-kashmir' => array( 'muzaffarabad','mirpur','kotli','rawalakot','bagh','bhimber','palandri' ),
		'islamabad-capital-territory' => array( 'islamabad' ),
	);
	foreach ( $group as $province => $cities ) {
		foreach ( $cities as $city ) {
			if ( $key === $city || preg_match( '/(?:^|\\s)' . preg_quote( $city, '/' ) . '(?:$|\\s)/', $key ) ) { return $province; }
		}
	}
	$geo = aspire_lab_map_geonames_city( $key );
	return isset( $geo['province'] ) ? (string) $geo['province'] : '';
}

function aspire_lab_map_province_from_coordinates( float $lat, float $lng ): string {
	if ( $lat >= 35.0 && $lng >= 72.8 ) { return 'gilgit-baltistan'; }
	if ( $lat >= 33.0 && $lat < 35.2 && $lng >= 73.35 ) { return 'azad-kashmir'; }
	if ( $lat >= 33.45 && $lat <= 33.95 && $lng >= 72.85 && $lng <= 73.35 ) { return 'islamabad-capital-territory'; }
	if ( $lat >= 32.8 && $lat < 36.0 && $lng < 73.25 ) { return 'khyber-pakhtunkhwa'; }
	if ( $lat < 28.8 && $lng >= 66.5 ) { return 'sindh'; }
	if ( $lat < 31.2 && $lng < 66.5 ) { return 'balochistan'; }
	if ( $lat >= 28.5 && $lat < 34.0 && $lng >= 69.2 ) { return 'punjab'; }
	if ( $lat < 29.0 ) { return 'sindh'; }
	return '';
}

function aspire_lab_map_province_center( string $province ): array {
	$centers = array(
		'balochistan' => array( 28.4, 65.8 ), 'sindh' => array( 26.2, 68.5 ), 'punjab' => array( 31.1, 72.6 ),
		'khyber-pakhtunkhwa' => array( 34.1, 71.4 ), 'gilgit-baltistan' => array( 36.1, 74.6 ),
		'azad-kashmir' => array( 34.0, 73.7 ), 'islamabad-capital-territory' => array( 33.7, 73.05 ),
	);
	return $centers[ $province ] ?? array();
}

function aspire_lab_map_bounds(): array {
	return array( 'minLng' => 60.8, 'maxLng' => 77.9, 'minLat' => 23.5, 'maxLat' => 37.2 );
}
function aspire_lab_map_project( float $lat, float $lng ): array {
	$bounds = aspire_lab_map_bounds();
	return array(
		'x' => ( $lng - $bounds['minLng'] ) / ( $bounds['maxLng'] - $bounds['minLng'] ) * 760,
		'y' => ( $bounds['maxLat'] - $lat ) / ( $bounds['maxLat'] - $bounds['minLat'] ) * 650,
	);
}

/** Add one compact location-only panel to Aspire Core's existing branch editor. */
function aspire_lab_branch_map_meta_box(): void {
	add_meta_box( 'aspire-location-map-details', __( 'Map location', 'aspire-lab' ), 'aspire_lab_branch_map_meta_box_html', Aspire_Lab_Core_Bridge::BRANCH_POST_TYPE, 'normal', 'high' );
}
add_action( 'add_meta_boxes_' . Aspire_Lab_Core_Bridge::BRANCH_POST_TYPE, 'aspire_lab_branch_map_meta_box', 30 );

function aspire_lab_branch_map_meta_box_html( WP_Post $post ): void {
	$map_url = (string) Aspire_Lab_Core_Bridge::branch_field( $post->ID, 'maps_link' );
	$coords = aspire_lab_branch_map_coordinates( $post->ID, $map_url );
	wp_nonce_field( 'aspire_save_location_map', 'aspire_location_map_nonce' );
	?>
	<div class="aspire-location-box" style="max-width:900px;padding:8px 0">
		<p style="margin:0 0 14px;color:#50575e"><?php esc_html_e( 'Choose the map category, then enter either a Google Maps pin link or both coordinates. Branch name, city, address and other details remain managed by Aspire Core.', 'aspire-lab' ); ?></p>
		<?php $network_type = (string) get_post_meta( $post->ID, '_aspire_network_type', true ); if ( ! in_array( $network_type, array( 'collection', 'stat_lab', 'hq' ), true ) ) { $network_type = 'collection'; } ?>
		<p style="margin:0 0 14px"><label for="aspire-network-type"><strong><?php esc_html_e( 'Map category', 'aspire-lab' ); ?></strong></label><br><select id="aspire-network-type" name="aspire_network_type"><option value="collection" <?php selected( $network_type, 'collection' ); ?>><?php esc_html_e( 'Collection centre', 'aspire-lab' ); ?></option><option value="stat_lab" <?php selected( $network_type, 'stat_lab' ); ?>><?php esc_html_e( 'STAT laboratory', 'aspire-lab' ); ?></option><option value="hq" <?php selected( $network_type, 'hq' ); ?>><?php esc_html_e( 'Head office', 'aspire-lab' ); ?></option></select></p>
		<p style="margin:0 0 14px"><label for="aspire-map-url"><strong><?php esc_html_e( 'Google Maps link (optional)', 'aspire-lab' ); ?></strong></label><br><input id="aspire-map-url" class="large-text" type="url" name="aspire_map_url" value="" placeholder="https://maps.google.com/?q=31.5204,74.3587" autocomplete="url"><span class="description"><?php esc_html_e( 'Use a full pin/share URL with coordinates. If you use this field, leave Latitude and Longitude blank.', 'aspire-lab' ); ?></span></p>
		<?php if ( isset( $coords['lat'], $coords['lng'] ) ) : ?><p class="description"><?php printf( esc_html__( 'Current saved point: %1$s, %2$s', 'aspire-lab' ), esc_html( (string) $coords['lat'] ), esc_html( (string) $coords['lng'] ) ); ?><?php if ( '' !== $map_url ) : ?> · <a href="<?php echo esc_url( $map_url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Open saved map link', 'aspire-lab' ); ?></a><?php endif; ?></p><?php else : ?><p class="description" style="color:#b32d2e"><?php esc_html_e( 'No exact pin saved yet. Add a map link or both coordinates; city-only records are deliberately not plotted at a guessed position.', 'aspire-lab' ); ?></p><?php endif; ?>
		<div style="display:flex;gap:16px;flex-wrap:wrap">
			<p style="flex:1 1 220px;margin:0"><label for="aspire-map-latitude"><strong><?php esc_html_e( 'Latitude', 'aspire-lab' ); ?></strong></label><br><input id="aspire-map-latitude" class="regular-text" name="aspire_map_latitude" type="number" step="any" min="23" max="38.5" value="" placeholder="31.5204"></p>
			<p style="flex:1 1 220px;margin:0"><label for="aspire-map-longitude"><strong><?php esc_html_e( 'Longitude', 'aspire-lab' ); ?></strong></label><br><input id="aspire-map-longitude" class="regular-text" name="aspire_map_longitude" type="number" step="any" min="60" max="78.5" value="" placeholder="74.3587"></p>
		</div>
		<p class="description" style="margin-top:10px"><?php esc_html_e( 'Use the link OR both coordinates, not both methods. Pakistan location range is validated. A shortened maps.app.goo.gl link may not expose coordinates; in that case enter the pin coordinates.', 'aspire-lab' ); ?></p>
	</div>
	<?php
}

/** Save only the map location, after Aspire Core has saved its own record fields. */
function aspire_lab_branch_map_save( int $post_id, WP_Post $post ): void {
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) { return; }
	if ( ! isset( $_POST['aspire_location_map_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( (string) $_POST['aspire_location_map_nonce'] ) ), 'aspire_save_location_map' ) ) { return; }
	delete_transient( 'aspire_map_save_error_' . $post_id );
	delete_transient( 'aspire_map_save_info_' . $post_id );
	$map_type = isset( $_POST['aspire_network_type'] ) ? sanitize_key( wp_unslash( (string) $_POST['aspire_network_type'] ) ) : 'collection';
	update_post_meta( $post_id, '_aspire_network_type', in_array( $map_type, array( 'collection', 'stat_lab', 'hq' ), true ) ? $map_type : 'collection' );
	delete_transient( 'aspire_network_branches_v3' );
	delete_transient( 'aspire_network_branches_v1' );
	$url = isset( $_POST['aspire_map_url'] ) ? esc_url_raw( trim( wp_unslash( (string) $_POST['aspire_map_url'] ) ) ) : '';
	$lat_raw = isset( $_POST['aspire_map_latitude'] ) ? trim( sanitize_text_field( wp_unslash( (string) $_POST['aspire_map_latitude'] ) ) ) : '';
	$lng_raw = isset( $_POST['aspire_map_longitude'] ) ? trim( sanitize_text_field( wp_unslash( (string) $_POST['aspire_map_longitude'] ) ) ) : '';
	if ( '' !== $url && ( '' !== $lat_raw || '' !== $lng_raw ) ) { set_transient( 'aspire_map_save_error_' . $post_id, __( 'Choose one location method: a map link OR both coordinates. Existing saved location was kept.', 'aspire-lab' ), 60 ); return; }
	if ( '' !== $url ) {
		$point = aspire_lab_map_coordinates_from_url( $url );
		if ( empty( $point ) ) { set_transient( 'aspire_map_save_error_' . $post_id, __( 'This link did not contain readable pin coordinates. Existing saved location was kept; use a full pin URL or enter latitude and longitude.', 'aspire-lab' ), 60 ); return; }
		update_post_meta( $post_id, '_aspire_maps_link', $url );
		update_post_meta( $post_id, '_aspire_map_latitude', (string) $point['lat'] );
		update_post_meta( $post_id, '_aspire_map_longitude', (string) $point['lng'] );
	} elseif ( '' !== $lat_raw || '' !== $lng_raw ) {
		if ( ! is_numeric( $lat_raw ) || ! is_numeric( $lng_raw ) ) { set_transient( 'aspire_map_save_error_' . $post_id, __( 'Enter both numeric coordinates. Existing saved location was kept.', 'aspire-lab' ), 60 ); return; }
		$lat = (float) $lat_raw; $lng = (float) $lng_raw;
		if ( $lat < 23.0 || $lat > 38.5 || $lng < 60.0 || $lng > 78.5 ) { set_transient( 'aspire_map_save_error_' . $post_id, __( 'Coordinates are outside Pakistan. Existing saved location was kept.', 'aspire-lab' ), 60 ); return; }
		update_post_meta( $post_id, '_aspire_map_latitude', (string) $lat );
		update_post_meta( $post_id, '_aspire_map_longitude', (string) $lng );
		update_post_meta( $post_id, '_aspire_maps_link', 'https://www.google.com/maps?q=' . rawurlencode( (string) $lat . ',' . (string) $lng ) );
	} else {
		// Aspire Core's own Branch Details map-link field is the normal entry point.
		// Parse it after Core has saved, so new branches appear without a second manual copy.
		$core_url = Aspire_Lab_Core_Bridge::branch_field( $post_id, 'maps_link' );
		$point = aspire_lab_map_coordinates_from_url( $core_url );
		if ( isset( $point['lat'], $point['lng'] ) ) {
			update_post_meta( $post_id, '_aspire_map_latitude', (string) $point['lat'] );
			update_post_meta( $post_id, '_aspire_map_longitude', (string) $point['lng'] );
		} elseif ( '' === trim( (string) get_post_meta( $post_id, '_aspire_map_latitude', true ) ) || '' === trim( (string) get_post_meta( $post_id, '_aspire_map_longitude', true ) ) ) {
			$core_city = Aspire_Lab_Core_Bridge::branch_field( $post_id, 'city' );
			$city_point = aspire_lab_map_city_coordinates( $core_city );
			if ( isset( $city_point[0], $city_point[1] ) ) {
				set_transient( 'aspire_map_save_info_' . $post_id, __( 'Branch details saved. It will appear at the city-centre marker; add an exact pin link or both coordinates for precise branch-level placement.', 'aspire-lab' ), 60 );
			} else {
				set_transient( 'aspire_map_save_error_' . $post_id, __( 'Branch details saved, but its city was not recognized for map placement. Add a full pin link or both coordinates in Map location.', 'aspire-lab' ), 60 );
			}
		}
	}
	if ( ! get_transient( 'aspire_map_save_error_' . $post_id ) ) { delete_transient( 'aspire_map_save_error_' . $post_id ); }
	delete_transient( 'aspire_network_branches_v3' );
	delete_transient( 'aspire_network_branches_v1' );
}
add_action( 'save_post_aspire_branch', 'aspire_lab_branch_map_save', 999, 2 );

add_action( 'admin_notices', static function (): void {
	$screen = get_current_screen();
	if ( ! $screen || Aspire_Lab_Core_Bridge::BRANCH_POST_TYPE !== $screen->post_type ) { return; }
	global $post;
	if ( ! ( $post instanceof WP_Post ) ) { return; }
	$error = get_transient( 'aspire_map_save_error_' . $post->ID );
	$info = get_transient( 'aspire_map_save_info_' . $post->ID );
	if ( $error ) { delete_transient( 'aspire_map_save_error_' . $post->ID ); echo '<div class="notice notice-error"><p>' . esc_html( (string) $error ) . '</p></div>'; }
	elseif ( $info ) { delete_transient( 'aspire_map_save_info_' . $post->ID ); echo '<div class="notice notice-info"><p>' . esc_html( (string) $info ) . '</p></div>'; }
} );

/** SVG path for an ADM1 feature's outer borders and province boundaries. */
function aspire_lab_map_feature_path( array $geometry ): string {
	$polygons = 'Polygon' === ( $geometry['type'] ?? '' ) ? array( $geometry['coordinates'] ?? array() ) : ( $geometry['coordinates'] ?? array() );
	$d = '';
	foreach ( $polygons as $polygon ) {
		foreach ( $polygon as $ring ) {
			foreach ( $ring as $index => $point ) {
				if ( ! isset( $point[0], $point[1] ) ) { continue; }
				$xy = aspire_lab_map_project( (float) $point[1], (float) $point[0] );
				$d .= ( 0 === $index ? 'M' : 'L' ) . number_format( $xy['x'], 1, '.', '' ) . ' ' . number_format( $xy['y'], 1, '.', '' ) . ' ';
			}
			$d .= 'Z ';
		}
	}
	return trim( $d );
}
