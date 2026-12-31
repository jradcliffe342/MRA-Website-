<?php
/** MRA theme setup. */
defined( 'ABSPATH' ) || exit;

define( 'MRA_VERSION', '1.1.0' );
require __DIR__ . '/inc/data.php';
require __DIR__ . '/inc/parts.php';
require __DIR__ . '/inc/legacy.php';
if ( is_admin() ) {
	require __DIR__ . '/inc/admin.php';
}

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'custom-logo', array( 'flex-width' => true, 'flex-height' => true ) );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'editor-color-palette', array(
		array( 'name' => 'MRA Blue', 'slug' => 'mra-blue', 'color' => '#0071ad' ),
		array( 'name' => 'MRA Yellow', 'slug' => 'mra-yellow', 'color' => '#fac319' ),
		array( 'name' => 'Ink', 'slug' => 'mra-ink', 'color' => '#001622' ),
		array( 'name' => 'Light blue', 'slug' => 'mra-sky', 'color' => '#e5f0f6' ),
	) );
	// Sizes from the branding guide: lead photos 2000px, content 800px, medium 400px.
	add_image_size( 'mra-lead', 2000 );
	add_image_size( 'mra-content', 800 );
	add_image_size( 'mra-medium', 400 );
	register_nav_menus( array( 'mra-main' => 'Main menu (top of every page)' ) );
} );

add_filter( 'big_image_size_threshold', function () { return 2000; } );
add_filter( 'wp_editor_set_quality', function ( $quality, $mime ) { return 'image/jpeg' === $mime ? 70 : $quality; }, 10, 2 );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'mra-fonts', 'https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&family=Open+Sans:wght@400;600;700&display=swap', array(), null );
	wp_enqueue_style( 'mra', get_stylesheet_uri(), array( 'mra-fonts' ), MRA_VERSION );
	wp_enqueue_script( 'mra', get_theme_file_uri( 'assets/site.js' ), array(), MRA_VERSION, array( 'strategy' => 'defer' ) );
} );

/* Each form has its own address, such as /forms/protest/, for links and QR codes. */
add_action( 'init', function () {
	add_rewrite_rule( '^forms/([a-z0-9-]+)/?$', 'index.php?mra_form=$matches[1]', 'top' );
} );
add_filter( 'query_vars', function ( $vars ) { $vars[] = 'mra_form'; return $vars; } );
add_action( 'after_switch_theme', function () { flush_rewrite_rules( false ); } );
add_filter( 'template_include', function ( $template ) {
	if ( ! get_query_var( 'mra_form' ) ) {
		return $template;
	}
	if ( ! mra_form( get_query_var( 'mra_form' ) ) ) {
		status_header( 404 );
		nocache_headers();
	}
	return get_theme_file_path( 'form.php' );
} );
/* Matched by full address, because more than one page can share a last part such as "class-sponsors". */
add_filter( 'page_template', function ( $template ) {
	$files = array( 'contact-us' => 'contact', 'sponsors/class-sponsors' => 'sponsors', 'membership/license-membership-info' => 'licenses', 'racers/come-race-with-us' => 'start' );
	$file  = $files[ get_page_uri( get_queried_object_id() ) ] ?? '';
	return $file ? get_theme_file_path( "pages/$file.php" ) : $template;
} );
add_filter( 'document_title_parts', function ( $parts ) {
	if ( get_query_var( 'mra_form' ) ) {
		$form = mra_form( get_query_var( 'mra_form' ) );
		$parts = array( 'title' => $form ? $form['title'] : 'Form not available', 'site' => get_bloginfo( 'name' ) );
	}
	return $parts;
} );

/* Old addresses. Off until switched on under MRA site > Setup. */
add_action( 'template_redirect', function () {
	if ( ! get_option( 'mra_redirects' ) || ! is_page() ) {
		return;
	}
	$to = mra_redirect_map()[ get_page_uri( get_queried_object_id() ) ] ?? '';
	if ( $to && get_page_by_path( $to ) && 'publish' === get_post_status( get_page_by_path( $to ) ) ) {
		wp_safe_redirect( get_permalink( get_page_by_path( $to ) ), 301 );
		exit;
	}
} );
function mra_redirect_map() {
	return array(
		'racers/schedule-grids-results' => 'race-day',
		'schedule/season-schedule'      => 'schedule',
		'racers/track-records-archives' => 'history',
		'race-results-standings'        => 'history',
	);
}
