<?php
/**
 * Keeps older pages readable once Avada's builder plugin is switched off.
 * Without this, visitors would see its layout codes, such as [fusion_text], as text.
 */
defined( 'ABSPATH' ) || exit;

add_filter( 'the_content', 'mra_clean_fusion', 5 );
add_filter( 'get_the_excerpt', 'mra_clean_fusion', 5 );
function mra_clean_fusion( $html ) {
	if ( shortcode_exists( 'fusion_text' ) || false === strpos( $html, '[fusion_' ) && false === strpos( $html, '[/fusion_' ) ) {
		return $html;
	}
	$attr = function ( $s, $name ) { return preg_match( '/\b' . $name . '="([^"]*)"/', $s, $m ) ? $m[1] : ''; };
	$html = preg_replace_callback( '/\[fusion_code\b[^\]]*\](.*?)\[\/fusion_code\]/s', function ( $m ) {
		$code = base64_decode( trim( $m[1] ), true );
		return false === $code ? $m[1] : $code;
	}, $html );
	$html = preg_replace_callback( '/\[fusion_(youtube|vimeo)\b([^\]]*?)\/?\]/', function ( $m ) use ( $attr ) {
		$id = $attr( $m[2], 'id' );
		return "\n\n" . ( preg_match( '#^https?://#', $id ) ? $id : ( 'vimeo' === $m[1] ? 'https://vimeo.com/' : 'https://www.youtube.com/watch?v=' ) . $id ) . "\n\n";
	}, $html );
	$html = preg_replace_callback( '/\[fusion_button\b([^\]]*)\](.*?)\[\/fusion_button\]/s', function ( $m ) use ( $attr ) {
		return '<a class="btn" href="' . esc_url( $attr( $m[1], 'link' ) ) . '">' . $m[2] . '</a>';
	}, $html );
	$html = preg_replace_callback( '/\[fusion_imageframe\b([^\]]*)\](.*?)\[\/fusion_imageframe\]/s', function ( $m ) use ( $attr ) {
		$img = false === strpos( $m[2], '<img' ) && preg_match( '#^(https?:)?//#', trim( $m[2] ) )
			? '<img src="' . esc_url( trim( $m[2] ) ) . '" alt="' . esc_attr( $attr( $m[1], 'alt' ) ) . '">' : $m[2];
		$link = $attr( $m[1], 'link' );
		return $link ? '<a href="' . esc_url( $link ) . '">' . $img . '</a>' : $img;
	}, $html );
	$html = preg_replace_callback( '/\[fusion_title\b([^\]]*)\](.*?)\[\/fusion_title\]/s', function ( $m ) { return '<h2>' . wp_strip_all_tags( $m[2] ) . '</h2>'; }, $html );
	$html = preg_replace_callback( '/\[fusion_(tab|toggle)\b([^\]]*)\]/', function ( $m ) use ( $attr ) { return '<h3>' . esc_html( $attr( $m[2], 'title' ) ) . '</h3>'; }, $html );
	return preg_replace( '/\[\/?fusion_[^\]]*\]/', '', $html );
}

/** The page title is the only H1, as the branding guide asks. H1s inside older content become H2s. */
add_filter( 'the_content', function ( $html ) {
	return is_singular() ? preg_replace( '#<(/?)h1(?=[\s>])#i', '<$1h2', $html ) : $html;
}, 20 );

/** Older pages were written for a dark site. Their white or yellow text and light logos need a dark panel to be seen. */
function mra_needs_dark( $html ) {
	return (bool) preg_match( '/(?<![-\w])color:\s*(#fff\b|#ffffff\b|white\b|#ffff00\b|#d3d3d3\b)/i', $html )
		|| (bool) preg_match( '#<img[^>]+src="[^"]*/[^"/]*(white|wht|reverse|[-_]light)(?=[-_.\d])[^"/]*"#i', $html );
}
function mra_the_content() {
	ob_start();
	the_content();
	$html = ob_get_clean();
	echo '<div class="content' . ( mra_needs_dark( $html ) ? ' on-dark' : '' ) . '">' . $html; // phpcs:ignore WordPress.Security.EscapeOutput -- filtered post content.
	wp_link_pages();
	echo '</div>';
}
