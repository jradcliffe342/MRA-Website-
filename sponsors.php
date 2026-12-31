<?php get_header();
$info = mra_page_url( 'sponsors/sponsorship-information' );
$open = array_filter( mra_list( 'sponsors' ), function ( $s ) { return ! $s['name']; } );
$top  = mra_group( 'sponsors', 'level', 'presenting' )[0] ?? null; ?>
<section class="band dark sponsors"><div class="top-sponsor"><div><h1>Our sponsors</h1><p class="lead">These businesses keep the MRA racing. Please support the people who support us.</p>
	<?php if ( $info ) : ?><a class="btn main" href="<?php echo esc_url( $info ); ?>">Become a sponsor</a><?php endif; ?></div>
	<?php if ( $top && $top['name'] ) : ?><div class="presenting"><p>Presenting sponsor</p><?php echo $top['url'] ? '<a ' . mra_link_attrs( $top['url'] ) . '>' . mra_sponsor_logo( $top, 'mra-content' ) . '</a>' : mra_sponsor_logo( $top, 'mra-content' ); ?></div><?php endif; ?></div>
	<?php foreach ( array_slice( mra_sponsor_levels(), 1, null, true ) as $level => $title ) :
		$named = array_filter( mra_group( 'sponsors', 'level', $level ), function ( $s ) { return $s['name']; } );
		if ( ! $named ) { continue; } ?>
	<h2><?php echo esc_html( $title ); ?></h2><ul class="logos l-<?php echo esc_attr( $level ); ?>"><?php foreach ( $named as $s ) :
		$in = '<span class="mark">' . mra_sponsor_logo( $s ) . '</span>' . ( $s['cls'] ? '<span class="cls">' . esc_html( $s['cls'] ) . '</span>' : '' ); ?>
		<li><?php echo $s['url'] ? '<a ' . mra_link_attrs( $s['url'] ) . '>' . $in . '</a>' : '<div>' . $in . '</div>'; ?></li>
	<?php endforeach; ?></ul><?php endforeach; ?></section>
<?php if ( $open ) : ?>
<section class="band yellow"><div class="headrow"><h2>Open for sponsorship</h2><?php if ( $info ) : ?><a href="<?php echo esc_url( $info ); ?>">Sponsorship information</a><?php endif; ?></div>
	<ul class="open"><?php foreach ( $open as $s ) { echo '<li>' . esc_html( $s['cls'] ? $s['cls'] : mra_sponsor_levels()[ $s['level'] ] ) . '</li>'; } ?></ul></section>
<?php endif; mra_ask( 'sponsorship', 'Want to back a class?' ); get_footer();
