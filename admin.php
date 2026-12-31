<?php
/** "MRA site" screens: photos, forms, rounds, links, records and setup. */
defined( 'ABSPATH' ) || exit;

const MRA_CAP = 'edit_pages'; // Editors and administrators.

/** Fields for each list screen. */
function mra_schemas() {
	$url = 'A full link starting with https://, or a page on this site starting with /';
	return array(
		'forms'   => array(
			'title' => 'Forms', 'item' => 'form', 'intro' => 'These appear on the home page and Race day. Paste the link from Google Forms or any other form tool. Turning a form off hides it everywhere.',
			'fields' => array(
				'title' => array( 'Button text', 'text' ),
				'url'   => array( 'Form link', 'url', $url ),
				'note'  => array( 'Short note', 'text' ),
				'stage' => array( 'When it is needed', 'select', array( 'during' => 'During the weekend', 'before' => 'Before the weekend', 'after' => 'After the race' ) ),
				'show'  => array( 'How it opens', 'select', array( 'embed' => 'On our website', 'link' => 'As a link to the other site' ) ),
				'on'    => array( 'Show this form', 'check' ),
			),
		),
		'rounds'  => array(
			'title' => 'Race rounds', 'item' => 'round', 'intro' => 'The home page and Schedule use this list. Rounds sort themselves by date, and past seasons stay available on Schedule.',
			'fields' => array(
				'date'     => array( 'Date', 'date' ),
				'label'    => array( 'Number plate', 'text', 'The round number, or up to 3 letters' ),
				'title'    => array( 'Name', 'text' ),
				'track'    => array( 'Track', 'text' ),
				'status'   => array( 'Status', 'select', array( 'on' => 'Going ahead', 'postponed' => 'Postponed', 'cancelled' => 'Cancelled' ) ),
				'details'  => array( 'Details', 'text' ),
				'register' => array( 'Registration link', 'url', 'Optional' ),
				'rv'       => array( 'RV and carport link', 'url', 'Optional' ),
			),
		),
		'board'   => array(
			'title' => 'Board members', 'item' => 'board member', 'name' => 'role', 'intro' => 'The Contact page. List what each person handles, separated by commas. Those become the “Who do you need?” links at the top of the page.',
			'fields' => array(
				'image'   => array( 'Photo', 'image' ),
				'role'    => array( 'Role', 'text' ),
				'name'    => array( 'Name', 'text', 'Leave empty if the seat is vacant' ),
				'handles' => array( 'What they handle', 'text', 'Separate with commas' ),
				'email'   => array( 'Email', 'text' ),
				'phone'   => array( 'Phone', 'text', 'Optional. Shown to everyone.' ),
				'group'   => array( 'Section', 'select', array( 'officers' => 'Officers', 'riderreps' => 'Rider representatives' ) ),
			),
		),
		'sponsors' => array(
			'title' => 'Sponsors', 'item' => 'sponsor', 'name' => 'name', 'intro' => 'The Sponsors page, and the presenting sponsor on the home page. Leave the sponsor name empty to show that a class is open for sponsorship. Logos sit on a dark background, so use the light version.',
			'fields' => array(
				'image' => array( 'Logo', 'image' ),
				'name'  => array( 'Sponsor name', 'text', 'Empty means open for sponsorship' ),
				'cls'   => array( 'Race class or program', 'text' ),
				'level' => array( 'Section', 'select', mra_sponsor_levels() ),
				'url'   => array( 'Website', 'url', 'Optional' ),
			),
		),
		'membership' => array(
			'title' => 'Membership and fees', 'item' => 'entry', 'name' => 'title', 'intro' => 'Prices and wording on Start racing and Licenses. Start a line with a dash to make it a bullet. To link some words, type [words](https://address).',
			'fields' => array(
				'title'  => array( 'Title', 'text' ),
				'price'  => array( 'Price', 'text', 'Optional' ),
				'group'  => array( 'Where it shows', 'select', array( 'start' => 'Start racing: ways in', 'fees' => 'Start racing: entry fees', 'types' => 'Licenses: types', 'qualify' => 'Licenses: who qualifies', 'steps' => 'Licenses: checklist' ) ),
				'text'   => array( 'Text', 'area' ),
				'button' => array( 'Button text', 'text', 'Optional' ),
				'url'    => array( 'Button link', 'url', 'Optional' ),
			),
		),
		'links'   => array(
			'title' => 'Race day links', 'item' => 'link', 'intro' => 'The links at the top of Race day. The first two also show on the home page.',
			'fields' => array( 'title' => array( 'Name', 'text' ), 'note' => array( 'Short note', 'text' ), 'url' => array( 'Link', 'url', $url ) ),
		),
		'archive' => array(
			'title' => 'History links', 'item' => 'link', 'intro' => 'Outside results, season programs and past rulebooks on the History page.',
			'fields' => array( 'group' => array( 'Section', 'select', array( 'results' => 'Results and lap times', 'programs' => 'Season programs', 'rulebooks' => 'Past rulebooks' ) ), 'title' => array( 'Name or year', 'text' ), 'note' => array( 'Short note', 'text' ), 'url' => array( 'Link', 'url', $url ) ),
		),
	);
}

add_action( 'admin_menu', function () {
	add_menu_page( 'MRA site: Photos', 'MRA site', MRA_CAP, 'mra-photos', 'mra_photos_screen', 'dashicons-flag', 3 );
	add_submenu_page( 'mra-photos', 'Photos', 'Photos', MRA_CAP, 'mra-photos', 'mra_photos_screen' );
	foreach ( mra_schemas() as $key => $s ) {
		add_submenu_page( 'mra-photos', $s['title'], $s['title'], MRA_CAP, 'mra-' . $key, function () use ( $key ) { mra_list_screen( $key ); } );
	}
	add_submenu_page( 'mra-photos', 'Track records', 'Track records', MRA_CAP, 'mra-records', 'mra_records_screen' );
	add_submenu_page( 'mra-photos', 'Setup', 'Setup', 'manage_options', 'mra-setup', 'mra_setup_screen' );
} );

add_action( 'admin_enqueue_scripts', function () {
	if ( 0 !== strpos( sanitize_key( $_GET['page'] ?? '' ), 'mra-' ) ) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_style( 'mra-admin', get_theme_file_uri( 'assets/admin.css' ), array(), MRA_VERSION );
	wp_enqueue_script( 'mra-admin', get_theme_file_uri( 'assets/admin.js' ), array( 'media-editor' ), MRA_VERSION, true );
} );

/* ---------- shared ---------- */

function mra_open( $title, $intro, $action = '', $files = false ) {
	echo '<div class="wrap mra"><h1>' . esc_html( $title ) . '</h1>';
	$notes = get_transient( 'mra_notes_' . get_current_user_id() );
	delete_transient( 'mra_notes_' . get_current_user_id() );
	foreach ( (array) ( $notes ? $notes : array() ) as $n ) {
		echo '<div class="notice notice-' . esc_attr( $n[0] ) . ' is-dismissible"><p>' . esc_html( $n[1] ) . '</p></div>';
	}
	echo '<p class="mra-intro">' . esc_html( $intro ) . '</p>';
	if ( $action ) {
		mra_form_open( $action, $files );
	}
}
function mra_form_open( $action, $files = false ) {
	echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"' . ( $files ? ' enctype="multipart/form-data"' : '' ) . '><input type="hidden" name="action" value="mra_' . esc_attr( $action ) . '">';
	wp_nonce_field( 'mra_' . $action );
}
/** Registers a save handler with its permission and nonce checks. */
function mra_handler( $action, $page, $fn, $cap = MRA_CAP ) {
	add_action( 'admin_post_mra_' . $action, function () use ( $action, $page, $fn, $cap ) {
		if ( ! current_user_can( $cap ) ) {
			wp_die( 'You don’t have permission to change this.', 403 );
		}
		check_admin_referer( 'mra_' . $action );
		$notes = $fn();
		do_action( 'litespeed_purge_all' ); // The live host runs LiteSpeed. Show changes right away.
		set_transient( 'mra_notes_' . get_current_user_id(), $notes, 60 );
		wp_safe_redirect( admin_url( 'admin.php?page=' . $page ) );
		exit;
	} );
}

/** Cleans a pasted link. Returns an empty string when it can't be used. */
function mra_clean_url( $url ) {
	$url = trim( $url );
	if ( preg_match( '#^/(?!/)#', $url ) ) {
		return esc_url_raw( $url );
	}
	if ( $url && ! preg_match( '#^[a-z][a-z0-9+.-]*:#i', $url ) ) {
		$url = 'https://' . $url;
	}
	$url = esc_url_raw( $url, array( 'http', 'https' ) );
	if ( false === strpos( (string) wp_parse_url( $url, PHP_URL_HOST ), '.' ) ) {
		return '';
	}
	// The edit address of a Google Form asks visitors for access. Use the public one.
	return preg_replace( '#^(https://docs\.google\.com/forms/d/(?:e/)?[^/]+)/edit.*$#', '$1/viewform', $url );
}

/* ---------- photos ---------- */

function mra_photos_screen() {
	mra_open( 'Photos', 'Each photo has a named spot. Change it here and it changes on every page that uses it. Large uploads are resized for you.', 'photos' );
	echo '<div class="mra-photos">';
	foreach ( mra_photo_slots() as $key => $slot ) {
		$p   = mra_photo( $key );
		$alt = $p['id'] ? get_post_meta( $p['id'], '_wp_attachment_image_alt', true ) : '';
		$src = $p['id'] ? wp_get_attachment_image_url( $p['id'], 'medium_large' ) : ''; ?>
		<div class="mra-card mra-photo mra-pick">
			<div class="mra-preview"><img src="<?php echo esc_url( $src ); ?>" alt=""<?php echo $src ? '' : ' hidden'; ?>><span<?php echo $src ? ' hidden' : ''; ?>>No photo yet</span></div>
			<div class="mra-body"><h2><?php echo esc_html( $slot['label'] ); ?></h2><p>Used on: <?php echo esc_html( $slot['used'] ); ?></p>
			<input type="hidden" class="mra-id" name="photos[<?php echo esc_attr( $key ); ?>][id]" value="<?php echo (int) $p['id']; ?>">
			<p><button type="button" class="button mra-choose">Change photo</button> <button type="button" class="button-link mra-clear"<?php echo $p['id'] ? '' : ' hidden'; ?>>Remove</button></p>
			<label>Description for screen readers<input type="text" class="mra-alt" name="photos[<?php echo esc_attr( $key ); ?>][alt]" value="<?php echo esc_attr( $alt ); ?>"></label>
				<label>If it gets cropped, keep the<select name="photos[<?php echo esc_attr( $key ); ?>][focus]"><?php foreach ( array( 'auto' => 'Usual area', 'top' => 'Top', 'center' => 'Middle', 'bottom' => 'Bottom' ) as $v => $t ) { printf( '<option value="%s"%s>%s</option>', esc_attr( $v ), selected( $v, $p['focus'], false ), esc_html( $t ) ); } ?></select></label></div>
		</div>
	<?php }
	echo '</div><p class="mra-save"><button class="button button-primary button-hero">Save photos</button></p></form></div>';
}
mra_handler( 'photos', 'mra-photos', function () {
	$in    = (array) wp_unslash( $_POST['photos'] ?? array() );
	$out   = get_option( 'mra_photos', array() );
	$notes = array( array( 'success', 'Photos saved.' ) );
	foreach ( mra_photo_slots() as $key => $slot ) {
		if ( ! isset( $in[ $key ] ) ) { continue; }
		$row = $in[ $key ];
		$id  = absint( $row['id'] ?? 0 );
		if ( $id && ! wp_attachment_is_image( $id ) ) {
			$notes[] = array( 'error', $slot['label'] . ': that file is not a photo, so it was not changed.' );
			continue;
		}
		$old         = (int) ( $out[ $key ]['id'] ?? 0 );
		$focus       = sanitize_key( $row['focus'] ?? 'auto' );
		$out[ $key ] = array( 'id' => $id, 'focus' => in_array( $focus, array( 'auto', 'top', 'center', 'bottom' ), true ) ? $focus : 'auto' );
		if ( ! $id ) { continue; }
		if ( current_user_can( 'edit_post', $id ) ) {
			update_post_meta( $id, '_wp_attachment_image_alt', wp_slash( sanitize_text_field( $row['alt'] ?? '' ) ) );
		}
		if ( empty( trim( $row['alt'] ?? '' ) ) ) {
			$notes[] = array( 'warning', $slot['label'] . ' has no description. Add one so people using screen readers know what it shows.' );
		}
		if ( $id !== $old ) { mra_make_sizes( $id ); }
	}
	update_option( 'mra_photos', $out );
	return $notes;
} );
/** Makes the brand guide sizes for photos uploaded before this theme. */
function mra_make_sizes( $id ) {
	require_once ABSPATH . 'wp-admin/includes/image.php';
	wp_update_image_subsizes( $id );
}

/* ---------- forms, rounds and links ---------- */

function mra_field( $key, $i, $name, $f, $value ) {
	$id   = "mra-$key-$i-$name";
	$attr = 'id="' . esc_attr( $id ) . '" name="' . esc_attr( "items[$i][$name]" ) . '"';
	echo '<div class="mra-field f-' . esc_attr( $name ) . '">';
	if ( 'check' === $f[1] ) {
		echo "<label><input type=\"checkbox\" $attr value=\"1\"" . checked( (bool) $value, true, false ) . '> ' . esc_html( $f[0] ) . '</label></div>';
		return;
	}
	if ( 'image' === $f[1] ) {
		$src = $value ? wp_get_attachment_image_url( (int) $value, 'medium' ) : '';
		$src = $src ? $src : ( $value ? wp_get_attachment_url( (int) $value ) : '' );
		echo '<div class="mra-pick' . ( 'sponsors' === $key ? ' dark' : '' ) . '"><strong>' . esc_html( $f[0] ) . '</strong><div class="mra-preview"><img src="' . esc_url( $src ) . '" alt=""' . ( $src ? '' : ' hidden' ) . '><span' . ( $src ? ' hidden' : '' ) . '>None yet</span></div>'
			. "<input type=\"hidden\" class=\"mra-id\" $attr value=\"" . (int) $value . '"><button type="button" class="button mra-choose">Choose</button> <button type="button" class="button-link mra-clear"' . ( $value ? '' : ' hidden' ) . '>Remove</button></div></div>';
		return;
	}
	echo '<label for="' . esc_attr( $id ) . '">' . esc_html( $f[0] ) . '</label>';
	if ( 'area' === $f[1] ) {
		echo "<textarea rows=\"4\" $attr>" . esc_textarea( $value ) . '</textarea></div>';
		return;
	}
	if ( 'select' === $f[1] ) {
		echo "<select $attr>";
		foreach ( $f[2] as $v => $t ) { printf( '<option value="%s"%s>%s</option>', esc_attr( $v ), selected( $v, $value, false ), esc_html( $t ) ); }
		echo '</select>';
	} else {
		echo "<input type=\"" . ( 'date' === $f[1] ? 'date' : 'text' ) . "\" $attr value=\"" . esc_attr( $value ) . '">';
		if ( ! empty( $f[2] ) ) { echo '<span class="description">' . esc_html( $f[2] ) . '</span>'; }
	}
	echo '</div>';
}
/** Values carried along unseen: page addresses, and the file name Setup looks for. */
function mra_hidden( $key ) {
	$all = array( 'forms' => array( 'id' ), 'board' => array( 'id', 'find' ), 'sponsors' => array( 'find' ) );
	return $all[ $key ] ?? array();
}
function mra_row( $key, $i, $row ) {
	$s = mra_schemas()[ $key ];
	echo '<div class="mra-card mra-row"><div class="mra-fields">';
	foreach ( mra_hidden( $key ) as $name ) { echo '<input type="hidden" name="' . esc_attr( "items[$i][$name]" ) . '" value="' . esc_attr( $row[ $name ] ?? '' ) . '">'; }
	foreach ( $s['fields'] as $name => $f ) { mra_field( $key, $i, $name, $f, $row[ $name ] ?? '' ); }
	echo '</div><div class="mra-tools">';
	if ( 'rounds' !== $key ) { echo '<button type="button" class="button mra-up">Move up</button><button type="button" class="button mra-down">Move down</button>'; }
	echo '<button type="button" class="button-link button-link-delete mra-remove">Remove</button>';
	if ( 'forms' === $key && ! empty( $row['id'] ) && 'embed' === $row['show'] ) {
		$url = mra_form_url( $row );
		echo '<span class="mra-address">Page address: <a href="' . esc_url( $url ) . '" target="_blank">' . esc_html( $url ) . '</a></span>';
	}
	echo '</div></div>';
}
function mra_list_screen( $key ) {
	$s    = mra_schemas()[ $key ];
	$rows = mra_list( $key );
	if ( 'rounds' === $key ) { usort( $rows, function ( $a, $b ) { return strcmp( $b['date'], $a['date'] ); } ); }
	mra_open( $s['title'], $s['intro'], $key );
	echo '<p><button type="button" class="button mra-add">Add ' . ( preg_match( '/^[aeiou]/', $s['item'] ) ? 'an ' : 'a ' ) . esc_html( $s['item'] ) . '</button></p><div class="mra-rows">';
	foreach ( array_values( $rows ) as $i => $row ) { mra_row( $key, $i, $row ); }
	echo '</div><template>';
	mra_row( $key, '__i__', array( 'on' => 1, 'stage' => 'during' ) );
	echo '</template><p class="mra-save"><button class="button button-primary button-hero">Save changes</button></p><input type="hidden" name="end" value="1"></form></div>';
}
foreach ( array( 'forms', 'rounds', 'board', 'sponsors', 'membership', 'links', 'archive' ) as $mra_key ) {
	mra_handler( $mra_key, 'mra-' . $mra_key, function () use ( $mra_key ) { return mra_save_list( $mra_key ); } );
}
function mra_save_list( $key ) {
	if ( empty( $_POST['end'] ) ) { // The server cut the submission short. Saving would lose rows.
		return array( array( 'error', 'Not everything arrived, so nothing was changed. Ask your web host to raise PHP max_input_vars.' ) );
	}
	$s     = mra_schemas()[ $key ];
	$out   = array();
	$used  = array();
	$notes = array( array( 'success', $s['title'] . ' saved.' ) );
	foreach ( (array) wp_unslash( $_POST['items'] ?? array() ) as $in ) {
		$row = array();
		foreach ( $s['fields'] as $name => $f ) {
			$v = is_string( $in[ $name ] ?? null ) ? $in[ $name ] : '';
			switch ( $f[1] ) {
				case 'url':
					$row[ $name ] = mra_clean_url( $v );
					if ( trim( $v ) && ! $row[ $name ] ) { $notes[] = array( 'error', '“' . sanitize_text_field( $v ) . '” is not a usable link, so it was left out of ' . sanitize_text_field( $in[ $s['name'] ?? 'title' ] ?? 'an entry' ) . '.' ); }
					break;
				case 'select': $row[ $name ] = isset( $f[2][ $v ] ) ? $v : array_key_first( $f[2] ); break;
				case 'image': $row[ $name ] = 0 === strpos( (string) get_post_mime_type( absint( $v ) ), 'image/' ) ? absint( $v ) : 0; break;
				case 'area': $row[ $name ] = str_replace( "\r\n", "\n", sanitize_textarea_field( $v ) ); break;
				case 'check': $row[ $name ] = $v ? 1 : 0; break;
				case 'date': $row[ $name ] = mra_valid_date( $v ) ? $v : ''; break;
				default: $row[ $name ] = sanitize_text_field( $v );
			}
		}
		if ( ! array_filter( array_diff_key( $row, array_filter( $s['fields'], function ( $f ) { return in_array( $f[1], array( 'select', 'check' ), true ); } ) ) ) ) { continue; }
		if ( 'board' === $key ) {
			if ( $row['email'] && ! is_email( $row['email'] ) ) { $notes[] = array( 'error', '“' . $row['email'] . '” is not a full email address, so it was left out of ' . $row['role'] . '.' ); $row['email'] = ''; }
			$row['id'] = mra_unique_id( $in['id'] ?? '', $row['role'], $used );
		}
		if ( in_array( 'find', mra_hidden( $key ), true ) ) { $row['find'] = $row['image'] ? '' : sanitize_file_name( is_string( $in['find'] ?? null ) ? $in['find'] : '' ); }
		if ( isset( $row['title'] ) && '' === $row['title'] ) { $row['title'] = 'Untitled ' . $s['item']; $notes[] = array( 'warning', 'One ' . $s['item'] . ' had no name. It is saved as “' . $row['title'] . '”.' ); }
		if ( 'rounds' === $key ) {
			if ( ! $row['date'] ) { $row['date'] = wp_date( 'Y' ) . '-12-31'; $notes[] = array( 'error', $row['title'] . ' needs a date. It is saved as December 31 until you change it.' ); }
			$row['label'] = mb_substr( $row['label'] ? $row['label'] : 'MRA', 0, 3 );
		}
		if ( 'forms' === $key ) {
			$row['id'] = mra_unique_id( $in['id'] ?? '', $row['title'], $used );
			if ( $row['on'] && ! $row['url'] ) { $row['on'] = 0; $notes[] = array( 'warning', $row['title'] . ' has no link yet, so it is turned off.' ); }
		}
		$out[] = $row;
	}
	update_option( 'mra_' . $key, $out );
	return $notes;
}
/** A short name for web addresses that stays the same once set. */
function mra_unique_id( $id, $title, &$used ) {
	$id = sanitize_title( is_string( $id ) ? $id : '' );
	$id = $id ? $id : ( sanitize_title( $title ) ? sanitize_title( $title ) : 'item' );
	for ( $base = $id, $n = 2; isset( $used[ $id ] ); $n++ ) { $id = "$base-$n"; }
	$used[ $id ] = 1;
	return $id;
}
function mra_valid_date( $d ) {
	return preg_match( '/^(\d{4})-(\d\d)-(\d\d)$/', $d, $m ) && checkdate( (int) $m[2], (int) $m[3], (int) $m[1] );
}

/* ---------- track records ---------- */

const MRA_COLS = array( 'track', 'group', 'cls', 'num', 'rider', 'time', 'date', 'official' );
const MRA_HEAD = array( 'Track', 'Race type', 'Class', 'Number', 'Rider', 'Lap time', 'Date', 'Official' );

function mra_records_screen() {
	$records = mra_records();
	mra_open( 'Track records', count( $records ) . ' records. When a record falls, enter the new one here. It replaces the old time for that track, race type and class.', 'record' ); ?>
	<div class="mra-card"><div class="mra-fields mra-pad">
		<?php foreach ( array( 'track' => 'Track', 'group' => 'Race type', 'cls' => 'Class' ) as $n => $l ) : ?>
		<div class="mra-field"><label for="r-<?php echo esc_attr( $n ); ?>"><?php echo esc_html( $l ); ?></label><input type="text" id="r-<?php echo esc_attr( $n ); ?>" name="r[<?php echo esc_attr( $n ); ?>]" list="l-<?php echo esc_attr( $n ); ?>" required><datalist id="l-<?php echo esc_attr( $n ); ?>"><?php foreach ( array_unique( array_column( $records, $n ) ) as $v ) { echo '<option value="' . esc_attr( $v ) . '">'; } ?></datalist></div>
		<?php endforeach; ?>
		<div class="mra-field"><label for="r-rider">Rider</label><input type="text" id="r-rider" name="r[rider]" required></div>
		<div class="mra-field"><label for="r-num">Number</label><input type="text" id="r-num" name="r[num]" required></div>
		<div class="mra-field"><label for="r-time">Lap time</label><input type="text" id="r-time" name="r[time]" placeholder="1:43.972" pattern="\d+:\d\d\.\d{3}" title="Minutes, seconds and thousandths, like 1:43.972" required></div>
		<div class="mra-field"><label for="r-date">Date</label><input type="date" id="r-date" name="r[date]" required></div>
		<div class="mra-field"><label><input type="checkbox" name="r[official]" value="1"> Official (fastest ever) record for this track</label></div>
	</div></div>
	<p><button class="button button-primary">Save record</button></p></form>
	<h2>Edit many at once</h2>
	<p class="mra-intro">Download the list, edit it, and upload it again. The upload replaces the whole list. Excel can change lap times when it opens the file, so set the Lap time column to Text first. Any time it can’t read stops the upload.</p>
	<p><a class="button" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=mra_records_csv' ), 'mra_records_csv' ) ); ?>">Download records (CSV)</a></p>
	<?php mra_form_open( 'records_upload', true ); ?><p><label>Upload an edited CSV <input type="file" name="csv" accept=".csv,text/csv" required></label> <button class="button">Replace all records</button></p></form>
	<?php if ( is_array( get_option( 'mra_records_prev' ) ) ) : mra_form_open( 'records_undo' ); ?><p><button class="button">Undo the last change to records</button></p></form><?php endif; ?></div>
	<?php
}
function mra_save_records( $new ) {
	update_option( 'mra_records_prev', mra_records(), false );
	update_option( 'mra_records', array_values( $new ), false );
}
/** Cleans one record. Returns an error message as a string if something is wrong. */
function mra_clean_record( $r, $time = '/^\d+:\d\d\.\d{3}$/' ) {
	$out = array();
	foreach ( MRA_COLS as $c ) { $out[ $c ] = sanitize_text_field( is_string( $r[ $c ] ?? null ) ? $r[ $c ] : '' ); }
	foreach ( array( 'track', 'group', 'cls', 'rider' ) as $c ) { if ( '' === $out[ $c ] ) { return 'track, race type, class and rider are all needed'; } }
	if ( ! preg_match( $time, $out['time'] ) ) { return 'the lap time “' . $out['time'] . '” should look like 1:43.972'; }
	if ( ! mra_valid_date( $out['date'] ) ) { return 'the date “' . $out['date'] . '” should look like 2026-05-10'; }
	$out['official'] = in_array( strtolower( $out['official'] ), array( '1', 'yes', 'y', 'true' ), true ) ? 1 : 0;
	return $out;
}
mra_handler( 'record', 'mra-records', function () {
	$r = mra_clean_record( (array) wp_unslash( $_POST['r'] ?? array() ) );
	if ( is_string( $r ) ) { return array( array( 'error', 'Not saved: ' . $r . '.' ) ); }
	$all  = mra_records();
	$key  = function ( $x ) { return strtolower( $x['track'] . '|' . $x['group'] . '|' . $x['cls'] ); };
	$note = 'New record added: ';
	$at   = null;
	$last = count( $all );
	foreach ( $all as $i => $x ) {
		if ( $x['track'] === $r['track'] && $x['group'] === $r['group'] ) { $last = $i + 1; }
		if ( $key( $x ) === $key( $r ) ) { $at = $i; }
		if ( $r['official'] && $x['track'] === $r['track'] ) { $all[ $i ]['official'] = 0; }
	}
	if ( null !== $at ) {
		$note = 'Replaced ' . $all[ $at ]['rider'] . ', ' . $all[ $at ]['time'] . ', with ';
		if ( ! $r['official'] && ! empty( mra_records()[ $at ]['official'] ) ) { $r['official'] = 1; }
		$all[ $at ] = $r;
	} else {
		array_splice( $all, $last, 0, array( $r ) );
	}
	mra_save_records( $all );
	return array( array( 'success', $note . $r['rider'] . ', ' . $r['time'] . ' (' . $r['cls'] . ', ' . $r['track'] . ').' ) );
} );
mra_handler( 'records_undo', 'mra-records', function () {
	$prev = get_option( 'mra_records_prev' );
	if ( is_array( $prev ) ) { mra_save_records( $prev ); }
	return array( array( 'success', 'The last change was undone.' ) );
} );
mra_handler( 'records_upload', 'mra-records', function () {
	$file = $_FILES['csv'] ?? array();
	if ( ! empty( $file['error'] ) || empty( $file['tmp_name'] ) || ! is_uploaded_file( $file['tmp_name'] ) ) { return array( array( 'error', 'The file did not arrive. Try again.' ) ); }
	return mra_import_records( file_get_contents( $file['tmp_name'] ) );
} );
function mra_import_records( $text ) {
	$h = fopen( 'php://temp', 'r+' );
	fwrite( $h, preg_replace( '/^\xEF\xBB\xBF/', '', $text ) );
	rewind( $h );
	$head = fgetcsv( $h, 0, ',', '"', '' );
	if ( array_map( 'trim', (array) $head ) !== MRA_HEAD ) { return array( array( 'error', 'Nothing changed. The first row must be: ' . implode( ', ', MRA_HEAD ) . '.' ) ); }
	$new  = array();
	$bad  = array();
	$line = 1;
	while ( false !== ( $c = fgetcsv( $h, 0, ',', '"', '' ) ) ) {
		$line++;
		if ( ! array_filter( $c, 'strlen' ) ) { continue; }
		// Two older times are published in slightly different forms, so allow those here.
		$r = count( $c ) === count( MRA_COLS ) ? mra_clean_record( array_combine( MRA_COLS, $c ), '/^\d+[:.]\d\d\.\d{3,4}$/' ) : 'it should have ' . count( MRA_COLS ) . ' columns';
		if ( is_string( $r ) ) { $bad[] = "Row $line: $r."; } else { $new[] = $r; }
	}
	if ( $bad || ! $new ) {
		return array( array( 'error', 'Nothing changed. ' . ( $bad ? implode( ' ', array_slice( $bad, 0, 5 ) ) . ( count( $bad ) > 5 ? ' And ' . ( count( $bad ) - 5 ) . ' more.' : '' ) : 'The file has no records.' ) ) );
	}
	mra_save_records( $new );
	return array( array( 'success', count( $new ) . ' records uploaded.' ) );
}
function mra_export_records() {
	$h = fopen( 'php://temp', 'r+' );
	fputcsv( $h, MRA_HEAD, ',', '"', '' );
	foreach ( mra_records() as $r ) {
		fputcsv( $h, array_map( function ( $c ) use ( $r ) { return 'official' === $c ? ( $r[ $c ] ? 'yes' : '' ) : $r[ $c ]; }, MRA_COLS ), ',', '"', '' );
	}
	rewind( $h );
	return stream_get_contents( $h );
}
add_action( 'admin_post_mra_records_csv', function () {
	if ( ! current_user_can( MRA_CAP ) ) { wp_die( 'You don’t have permission to do this.', 403 ); }
	check_admin_referer( 'mra_records_csv' );
	nocache_headers();
	header( 'Content-Type: text/csv; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename="mra-track-records-' . wp_date( 'Y-m-d' ) . '.csv"' );
	echo "\xEF\xBB\xBF" . mra_export_records(); // phpcs:ignore WordPress.Security.EscapeOutput
	exit;
} );

/* ---------- setup ---------- */

function mra_setup_screen() {
	mra_open( 'Setup', 'Run this once after turning the theme on. It creates any missing pages and fills empty photo spots from your media library. It never changes or deletes existing pages.', 'setup' ); ?>
	<table class="widefat striped" style="max-width:760px"><tbody>
	<?php foreach ( mra_setup_pages() as $slug => $title ) : $p = get_page_by_path( $slug ); ?>
		<tr><td><?php echo esc_html( $title ); ?> page</td><td><?php echo $p ? 'Ready' . ( 'publish' === $p->post_status ? '' : ' (not published)' ) : 'Missing'; ?></td></tr>
	<?php endforeach; ?>
		<tr><td>Photo spots filled</td><td><?php echo count( array_filter( array_keys( mra_photo_slots() ), function ( $k ) { return mra_photo( $k )['id']; } ) ) . ' of ' . count( mra_photo_slots() ); ?></td></tr>
		<tr><td>Logo</td><td><?php echo get_theme_mod( 'custom_logo' ) ? 'Set' : 'Missing'; ?></td></tr>
	</tbody></table>
	<p><button class="button button-primary">Run setup</button></p></form>
	<h2>Old page addresses</h2>
	<p class="mra-intro">When this is on, visitors to these old pages go to the new ones. Turn it on once you are happy with the new pages. The old pages stay in WordPress.</p>
	<ul><?php foreach ( mra_redirect_map() as $from => $to ) { echo '<li><code>/' . esc_html( $from ) . '/</code> goes to <code>/' . esc_html( $to ) . '/</code></li>'; } ?></ul>
	<?php mra_form_open( 'redirects' ); ?><p><label><input type="checkbox" name="on" value="1"<?php checked( get_option( 'mra_redirects' ) ); ?>> Send old addresses to the new pages</label></p><p><button class="button">Save</button></p></form></div>
	<?php
}
function mra_setup_pages() {
	return array( 'race-day' => 'Race day', 'schedule' => 'Schedule', 'history' => 'History' );
}
mra_handler( 'setup', 'mra-setup', function () {
	$made = array();
	foreach ( mra_setup_pages() as $slug => $title ) {
		if ( ! get_page_by_path( $slug ) ) {
			wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => $title, 'post_name' => $slug ) );
			$made[] = $title;
		}
	}
	$photos = get_option( 'mra_photos', array() );
	$filled = 0;
	foreach ( mra_photo_slots() as $key => $slot ) {
		if ( ! mra_photo( $key )['id'] && ( $id = mra_find_upload( $slot['find'] ) ) ) {
			$photos[ $key ] = array( 'id' => $id, 'focus' => 'auto' );
			mra_make_sizes( $id );
			$filled++;
		}
		$id = (int) ( $photos[ $key ]['id'] ?? 0 );
		if ( $id && mra_find_upload( $slot['find'] ) === $id && ! get_post_meta( $id, '_wp_attachment_image_alt', true ) ) {
			update_post_meta( $id, '_wp_attachment_image_alt', $slot['alt'] );
		}
	}
	update_option( 'mra_photos', $photos );
	foreach ( array( 'board', 'sponsors' ) as $key ) {
		$rows = mra_list( $key );
		foreach ( $rows as &$row ) {
			if ( ! $row['image'] && ! empty( $row['find'] ) && ( $id = mra_find_upload( $row['find'] ) ) ) {
				$row['image'] = $id;
				$row['find']  = '';
				$filled++;
			}
		}
		unset( $row );
		update_option( 'mra_' . $key, $rows );
	}
	if ( ! get_theme_mod( 'custom_logo' ) && ( $id = mra_find_upload( 'logo-sharing.png' ) ) ) { set_theme_mod( 'custom_logo', $id ); }
	flush_rewrite_rules( false );
	return array( array( 'success', 'Setup finished. ' . ( $made ? 'Created: ' . implode( ', ', $made ) . '. ' : 'All pages were already there. ' ) . $filled . ' photos and logos filled in.' ) );
}, 'manage_options' );
/** Finds a file in the media library by name, in any month folder. WordPress adds "-scaled" to large uploads. */
function mra_find_upload( $file ) {
	global $wpdb;
	foreach ( array( $file, preg_replace( '/(\.\w+)$/', '-scaled$1', $file ) ) as $name ) {
		$id = (int) $wpdb->get_var( $wpdb->prepare( "SELECT post_id FROM $wpdb->postmeta WHERE meta_key = '_wp_attached_file' AND ( meta_value = %s OR meta_value LIKE %s ) ORDER BY post_id DESC LIMIT 1", $name, '%/' . $wpdb->esc_like( $name ) ) );
		if ( $id ) { return $id; }
	}
	return 0;
}
mra_handler( 'redirects', 'mra-setup', function () {
	update_option( 'mra_redirects', empty( $_POST['on'] ) ? 0 : 1 );
	return array( array( 'success', empty( $_POST['on'] ) ? 'Old addresses show the old pages.' : 'Old addresses now go to the new pages.' ) );
}, 'manage_options' );

/** Tells editors where to change pages that are run from the MRA site screens. */
add_action( 'enqueue_block_editor_assets', function () {
	$post   = get_post();
	$screen = $post && 'page' === $post->post_type ? ( mra_managed_pages()[ get_page_uri( $post ) ] ?? '' ) : '';
	if ( $screen ) {
		$text = 'This page is run from MRA site > ' . $screen . '. Text typed here is kept but does not show on the website.';
		wp_add_inline_script( 'wp-edit-post', 'wp.domReady(function(){wp.data.dispatch("core/notices").createWarningNotice(' . wp_json_encode( $text ) . ',{isDismissible:false});});' );
	}
} );
