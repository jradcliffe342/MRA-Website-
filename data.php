<?php
/** Reading the photos, forms, rounds, links and records that editors manage. */
defined( 'ABSPATH' ) || exit;

function mra_seed( $key ) {
	static $seed = null;
	if ( null === $seed ) {
		$seed = json_decode( file_get_contents( get_theme_file_path( 'data/seed.json' ) ), true );
	}
	return $seed[ $key ] ?? array();
}

/** Saved list, or the starting content until someone saves that screen. */
function mra_list( $key ) {
	$saved = get_option( 'mra_' . $key, null );
	return is_array( $saved ) ? $saved : mra_seed( $key );
}

function mra_records() {
	$saved = get_option( 'mra_records', null );
	return is_array( $saved ) ? $saved : json_decode( file_get_contents( get_theme_file_path( 'data/records.json' ) ), true );
}

/** Named photo spots. "find" is the file on the current site used by Setup to fill an empty spot. */
function mra_photo_slots() {
	return array(
		'home'      => array( 'label' => 'Home page lead photo', 'used' => 'Home', 'find' => '4Y8A2670.jpg', 'alt' => 'Two racers leaned into a turn with golden prairie behind them' ),
		'raceday'   => array( 'label' => 'Race day', 'used' => 'Race day', 'find' => 'Ray-Thornton.jpg', 'alt' => 'Racer number 717 at full lean, knee on the ground' ),
		'school'    => array( 'label' => 'New Racers’ School', 'used' => 'Home, Schedule', 'find' => '2025-Race-School.jpg', 'alt' => 'Race school students lined up on the grid behind a red flag' ),
		'volunteer' => array( 'label' => 'Safety crew and volunteers', 'used' => 'Home', 'find' => 'Moham_Mattesen.jpg', 'alt' => 'A corner marshal hugging a racer beside the track' ),
		'spectate'  => array( 'label' => 'Spectators', 'used' => 'Home', 'find' => '2025-Round-1-Wilkerson-Pressuring-Hendry.jpg', 'alt' => 'Two racers nose to tail, seen from the grass at trackside' ),
		'history'   => array( 'label' => 'History', 'used' => 'History', 'find' => 'Woody-for-Press-Release.jpg', 'alt' => 'MRA founder Woody Witte beside a motorcycle wheel' ),
		'start'     => array( 'label' => 'Start racing', 'used' => 'Start racing', 'find' => 'Student-at-PMP.jpg', 'alt' => 'A student rider leaning through a turn at Pueblo Motorsports Park' ),
	);
}

function mra_photo( $slot ) {
	$all = get_option( 'mra_photos', array() );
	return wp_parse_args( $all[ $slot ] ?? array(), array( 'id' => 0, 'focus' => 'auto' ) );
}

function mra_photo_html( $slot, $size = 'mra-lead', $attr = array() ) {
	$photo = mra_photo( $slot );
	if ( ! $photo['id'] ) {
		return '';
	}
	$attr['class'] = trim( ( $attr['class'] ?? '' ) . ( 'auto' === $photo['focus'] ? '' : ' f-' . sanitize_html_class( $photo['focus'] ) ) );
	return wp_get_attachment_image( $photo['id'], $size, false, $attr );
}

function mra_form( $id ) {
	foreach ( mra_list( 'forms' ) as $form ) {
		if ( $form['id'] === $id && $form['on'] && $form['url'] ) {
			return $form;
		}
	}
	return null;
}

function mra_forms( $stage ) {
	return array_filter( mra_list( 'forms' ), function ( $f ) use ( $stage ) {
		return $f['on'] && $f['url'] && $f['stage'] === $stage;
	} );
}

/** Web address for a stored link. Links that start with / belong to this site. */
function mra_url( $url ) {
	return '/' === substr( $url, 0, 1 ) ? home_url( $url ) : $url;
}
function mra_is_external( $url ) {
	return wp_parse_url( mra_url( $url ), PHP_URL_HOST ) !== wp_parse_url( home_url(), PHP_URL_HOST );
}
function mra_link_attrs( $url ) {
	return 'href="' . esc_url( mra_url( $url ) ) . '"' . ( mra_is_external( $url ) ? ' target="_blank" rel="noopener"' : '' );
}
function mra_form_url( $form ) {
	return 'embed' === $form['show'] ? home_url( user_trailingslashit( '/forms/' . $form['id'] ) ) : mra_url( $form['url'] );
}

/** Rounds for one season in date order, and the season to show first. */
function mra_seasons() {
	$years = array_unique( array_map( function ( $r ) { return substr( $r['date'], 0, 4 ); }, mra_list( 'rounds' ) ) );
	rsort( $years );
	return $years;
}
function mra_rounds( $year ) {
	$rounds = array_filter( mra_list( 'rounds' ), function ( $r ) use ( $year ) { return substr( $r['date'], 0, 4 ) === (string) $year; } );
	usort( $rounds, function ( $a, $b ) { return strcmp( $a['date'], $b['date'] ); } );
	return $rounds;
}
function mra_next_round() {
	$rounds = array_filter( mra_list( 'rounds' ), function ( $r ) { return 'on' === $r['status'] && $r['date'] >= wp_date( 'Y-m-d' ); } );
	usort( $rounds, function ( $a, $b ) { return strcmp( $a['date'], $b['date'] ); } );
	return $rounds[0] ?? null;
}
function mra_season() {
	$next = mra_next_round();
	return $next ? substr( $next['date'], 0, 4 ) : ( mra_seasons()[0] ?? wp_date( 'Y' ) );
}
/** A stored calendar date, with no time zone shift. */
function mra_date( $date, $format = 'M j, Y' ) {
	$d = date_create( $date . ' 12:00:00', wp_timezone() );
	return $d ? wp_date( $format, $d->getTimestamp() ) : '';
}

/** "GTO" and "GTU" were renamed Open and Middleweight in 2026. Both names find the same records. */
function mra_search_text( $text ) {
	$text = ' ' . preg_replace( '/[^a-z0-9:.]+/', ' ', strtolower( remove_accents( $text ) ) ) . ' ';
	return trim( preg_replace( array( '/ (gtu|mw)(?= )/', '/ (gto|o)(?= )/' ), array( ' middleweight', ' open' ), $text ) );
}
function mra_seconds( $time ) {
	$p = preg_split( '/[:.]/', $time );
	return count( $p ) === 3 ? $p[0] * 60 + (float) ( $p[1] . '.' . $p[2] ) : 0;
}

/** Pages drawn by the theme from the MRA site screens. */
function mra_managed_pages() {
	return array(
		'race-day' => 'Forms and Race day links', 'schedule' => 'Race rounds', 'history' => 'Track records and History links',
		'contact-us' => 'Board members', 'sponsors/class-sponsors' => 'Sponsors',
		'membership/license-membership-info' => 'Membership and fees', 'racers/come-race-with-us' => 'Membership and fees',
	);
}
function mra_sponsor_levels() {
	return array( 'presenting' => 'Presenting sponsor', 'premier' => 'Premier classes', 'featured' => 'Featured classes and programs', 'sprint' => 'Sprint classes', 'partner' => 'Supporting partners' );
}
function mra_group( $key, $field, $value ) {
	return array_values( array_filter( mra_list( $key ), function ( $r ) use ( $field, $value ) { return $r[ $field ] === $value; } ) );
}
/** Picture for a list entry. SVG logos have no sizes, so they are shown as they are. */
function mra_image( $id, $alt, $size = 'mra-medium', $attr = array() ) {
	if ( ! $id ) { return ''; }
	$attr['alt'] = $alt;
	if ( 'image/svg+xml' !== get_post_mime_type( $id ) ) { return wp_get_attachment_image( $id, $size, false, $attr ); }
	return '<img src="' . esc_url( wp_get_attachment_url( $id ) ) . '" alt="' . esc_attr( $alt ) . '" loading="lazy">';
}
