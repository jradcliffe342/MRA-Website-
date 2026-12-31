<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width,initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip" href="#main">Skip to content</a>
<header class="top band">
	<a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php
		$logo = get_theme_mod( 'custom_logo' ) ? wp_get_attachment_image( get_theme_mod( 'custom_logo' ), 'medium', false, array( 'alt' => 'Motorcycle Roadracing Association home', 'loading' => false ) ) : '';
		echo $logo ? $logo : '<span>Motorcycle Roadracing Association</span>';
	?></a>
	<button id="menu" type="button" aria-expanded="false" aria-controls="nav">Menu</button>
	<nav id="nav" aria-label="Main"><?php
		wp_nav_menu( array( 'theme_location' => 'mra-main', 'container' => false, 'depth' => 1, 'fallback_cb' => 'mra_default_menu', 'items_wrap' => '<ul>%3$s</ul>' ) );
	?></nav>
</header>
<main id="main" tabindex="-1">
