<?php
/** Pieces of page shared by several templates, and shortcodes. */
defined( 'ABSPATH' ) || exit;

function mra_plate( $label ) {
	return '<span class="plate' . ( mb_strlen( $label ) > 1 ? ' word' : '' ) . '" aria-hidden="true">' . esc_html( $label ) . '</span>';
}

function mra_round_row( $r ) {
	$off = 'on' !== $r['status']; ?>
	<li class="event<?php echo $r['date'] < wp_date( 'Y-m-d' ) ? ' past' : '', $off ? ' off' : ''; ?>">
		<?php echo mra_plate( $r['label'] ); ?>
		<time datetime="<?php echo esc_attr( $r['date'] ); ?>"><?php echo esc_html( mra_date( $r['date'], 'l, F j' ) ); ?></time>
		<div><h3><?php echo esc_html( $r['title'] . ( $r['track'] ? ', ' . $r['track'] : '' ) ); ?></h3>
			<?php if ( $off ) : ?><p class="event-status"><?php echo 'postponed' === $r['status'] ? 'Postponed' : 'Cancelled'; ?></p><?php endif; ?>
			<p><?php echo esc_html( $r['details'] ); ?></p></div>
		<div class="acts"><?php if ( ! $off && $r['date'] >= wp_date( 'Y-m-d' ) ) {
			if ( $r['register'] ) { echo '<a class="btn main" ' . mra_link_attrs( $r['register'] ) . '>Register</a>'; }
			if ( $r['rv'] ) { echo '<a class="btn" ' . mra_link_attrs( $r['rv'] ) . '>RV and carports</a>'; }
		} ?></div>
	</li>
	<?php
}

function mra_form_card( $f ) {
	$url  = mra_form_url( $f );
	$away = mra_is_external( $url ); ?>
	<a class="form<?php echo 'during' === $f['stage'] ? ' urgent' : ''; ?>" <?php echo mra_link_attrs( $url ); ?>>
		<h3><?php echo esc_html( $f['title'] ); ?></h3><?php if ( $f['note'] ) : ?><p><?php echo esc_html( $f['note'] ); ?></p><?php endif; ?>
		<?php if ( $away ) : ?><small>Opens <?php echo esc_html( preg_replace( '/^www\./', '', (string) wp_parse_url( $url, PHP_URL_HOST ) ) ); ?></small><?php endif; ?></a>
	<?php
}

function mra_quick_links( $links ) {
	foreach ( $links as $l ) {
		if ( $l['url'] ) {
			echo '<a ' . mra_link_attrs( $l['url'] ) . '><b>' . esc_html( $l['title'] ) . '</b>' . esc_html( $l['note'] ) . '</a>';
		}
	}
}

function mra_news_row( $post ) {
	printf( '<li data-year="%s" data-find="%s"><time datetime="%s">%s</time><a href="%s">%s</a></li>',
		esc_attr( get_the_date( 'Y', $post ) ), esc_attr( mra_search_text( wp_strip_all_tags( get_the_title( $post ) ) ) ),
		esc_attr( get_the_date( 'Y-m-d', $post ) ), esc_html( get_the_date( 'M j, Y', $post ) ),
		esc_url( get_permalink( $post ) ), esc_html( html_entity_decode( wp_strip_all_tags( get_the_title( $post ) ), ENT_QUOTES, 'UTF-8' ) ) );
}

/** Embeddable address. Google Forms needs its embedded view. */
function mra_embed_url( $url ) {
	return preg_match( '#^https://docs\.google\.com/forms/#', $url ) ? strtok( $url, '?' ) . '?embedded=true' : mra_url( $url );
}
function mra_form_frame( $f ) {
	return '<iframe class="frame" title="' . esc_attr( $f['title'] ) . ' form" src="' . esc_url( mra_embed_url( $f['url'] ) ) . '"></iframe>';
}

/** Links to pages that exist here. Missing pages are left out, so nothing leads to a dead end. */
function mra_page_links( $links ) {
	foreach ( $links as $path => $label ) {
		$page = get_page_by_path( $path );
		if ( $page && 'publish' === $page->post_status ) {
			$here = is_page( $page->ID ) ? ' aria-current="page"' : '';
			echo '<li><a href="' . esc_url( get_permalink( $page ) ) . '"' . $here . '>' . esc_html( $label ) . '</a></li>';
		}
	}
}
function mra_default_menu() {
	echo '<ul>';
	mra_page_links( array( 'race-day' => 'Race day', 'schedule' => 'Schedule', 'history' => 'History', 'racers/come-race-with-us' => 'Start racing', 'sponsors/class-sponsors' => 'Sponsors', 'contact-us' => 'Contact' ) );
	echo '</ul>';
}

/** Page link for a path, or an empty string when the page is not there. */
function mra_page_url( $path ) {
	$page = get_page_by_path( $path, OBJECT, array( 'page', 'post' ) );
	return $page && 'publish' === $page->post_status ? get_permalink( $page ) : '';
}

/* [mra_forms stage="during"], [mra_form id="protest"] and [mra_photo spot="school"] work in any page or post. */
add_shortcode( 'mra_forms', function ( $a ) {
	$a = shortcode_atts( array( 'stage' => 'during' ), $a );
	ob_start();
	echo '<div class="forms">';
	array_map( 'mra_form_card', mra_forms( $a['stage'] ) );
	echo '</div>';
	return ob_get_clean();
} );
add_shortcode( 'mra_form', function ( $a ) {
	$f = mra_form( shortcode_atts( array( 'id' => '' ), $a )['id'] );
	if ( ! $f ) { return ''; }
	if ( 'embed' === $f['show'] ) { return mra_form_frame( $f ); }
	ob_start();
	mra_form_card( $f );
	return ob_get_clean();
} );
add_shortcode( 'mra_photo', function ( $a ) {
	$spot = shortcode_atts( array( 'spot' => '' ), $a )['spot'];
	return isset( mra_photo_slots()[ $spot ] ) ? mra_photo_html( $spot, 'mra-content' ) : '';
} );

/** Turns [words](address) into a link, with everything else escaped. */
function mra_inline( $line ) {
	return preg_replace_callback( '/\[([^\]]+)\]\(([^)\s]+)\)/', function ( $m ) {
		$url = esc_url( wp_specialchars_decode( $m[2], ENT_QUOTES ), array( 'http', 'https', 'mailto', 'tel' ) );
		return $url ? '<a href="' . $url . '">' . $m[1] . '</a>' : $m[1];
	}, esc_html( $line ) );
}
/** Plain text from the editor screens. Lines starting with a dash become bullets. */
function mra_text( $text ) {
	$list = false;
	foreach ( preg_split( '/\R/', trim( $text ) ) as $line ) {
		$line = trim( $line );
		if ( '' === $line ) { continue; }
		$bullet = preg_match( '/^[-•·]\s*/u', $line );
		if ( $bullet && ! $list ) { echo '<ul class="ticks">'; }
		if ( ! $bullet && $list ) { echo '</ul>'; }
		$list = $bullet;
		echo $bullet ? '<li>' . mra_inline( preg_replace( '/^[-•·]\s*/u', '', $line ) ) . '</li>' : '<p>' . mra_inline( $line ) . '</p>';
	}
	if ( $list ) { echo '</ul>'; }
}
function mra_button( $row, $class = 'btn' ) {
	if ( $row['button'] && $row['url'] ) {
		echo '<a class="' . esc_attr( $class ) . '" ' . mra_link_attrs( $row['url'] ) . '>' . esc_html( $row['button'] ) . '</a>';
	}
}
function mra_sponsor_logo( $s, $size = 'mra-medium' ) {
	$logo = mra_image( $s['image'], $s['name'], $size );
	return $logo ? $logo : '<b class="wordmark">' . esc_html( $s['name'] ) . '</b>';
}
/** Phone link from however the number was typed. */
function mra_tel( $phone ) {
	return '<a href="tel:' . esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ) . '">' . esc_html( $phone ) . '</a>';
}
/** "Questions?" strip that always names the person now holding a role. */
function mra_ask( $id, $lead ) {
	$p = mra_group( 'board', 'id', $id )[0] ?? null;
	if ( ! $p || ! $p['email'] ) { return; }
	echo '<section class="band ask"><div><h2>' . esc_html( $lead ) . '</h2><p>' . esc_html( trim( ( $p['name'] ? $p['name'] . ', ' : '' ) . $p['role'] ) ) . '</p></div><div class="row"><a class="btn main" href="mailto:' . esc_attr( antispambot( $p['email'] ) ) . '">Send an email</a>';
	if ( mra_page_url( 'contact-us' ) ) { echo '<a class="btn" href="' . esc_url( mra_page_url( 'contact-us' ) ) . '">All contacts</a>'; }
	echo '</div></section>';
}
