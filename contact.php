<?php get_header();
$topics = array();
foreach ( mra_list( 'board' ) as $p ) {
	foreach ( array_filter( array_map( 'trim', explode( ',', $p['handles'] ) ) ) as $t ) { $topics[] = array( $t, $p['id'], $p['role'] ); }
}
$times = array_count_values( array_map( 'strtolower', array_column( $topics, 0 ) ) );
usort( $topics, function ( $a, $b ) { return strcasecmp( $a[0], $b[0] ); } ); ?>
<section class="band blue"><h1>Contact the board</h1><p class="lead">The MRA is run by volunteers. Pick what you need and we’ll take you to the right person.</p>
	<h2 class="small">Who do you need?</h2>
	<ul class="topics"><?php foreach ( $topics as $t ) { echo '<li><a href="#' . esc_attr( $t[1] ) . '">' . esc_html( $t[0] . ( $times[ strtolower( $t[0] ) ] > 1 ? ' (' . $t[2] . ')' : '' ) ) . '</a></li>'; } ?></ul></section>
<?php foreach ( array( 'officers' => 'Officers', 'riderreps' => 'Rider representatives' ) as $group => $title ) : $people = mra_group( 'board', 'group', $group ); if ( ! $people ) { continue; } ?>
<section class="band<?php echo 'riderreps' === $group ? ' sky' : ''; ?>" id="<?php echo esc_attr( $group ); ?>"><h2><?php echo esc_html( $title ); ?></h2>
	<ul class="people"><?php foreach ( $people as $p ) : $photo = mra_image( $p['image'], '', 'medium' ); ?>
		<li id="<?php echo esc_attr( $p['id'] ); ?>"><?php echo $photo ? $photo : '<span class="initials" aria-hidden="true">' . esc_html( implode( '', array_map( function ( $w ) { return mb_substr( $w, 0, 1 ); }, array_slice( preg_split( '/[\s-]+/', $p['name'] ? $p['name'] : 'MRA' ), 0, 3 ) ) ) ) . '</span>'; ?>
			<div><h3><?php echo esc_html( $p['name'] ? $p['name'] : 'Open seat' ); ?></h3><p class="role"><?php echo esc_html( $p['role'] ); ?></p><p><?php echo esc_html( $p['handles'] ); ?></p>
			<?php if ( $p['email'] ) : ?><p class="mail"><a href="mailto:<?php echo esc_attr( antispambot( $p['email'] ) ); ?>"><?php echo preg_replace( '/(@|&#0?64;|&#x40;)/i', '<wbr>$1', antispambot( $p['email'] ), 1 ); // phpcs:ignore ?></a></p><?php endif; ?>
			<?php if ( $p['phone'] ) : ?><p><?php echo mra_tel( $p['phone'] ); ?></p><?php endif; ?></div></li>
	<?php endforeach; ?></ul></section>
<?php endforeach; get_footer();
