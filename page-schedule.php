<?php get_header();
$season = mra_season();
$ask    = isset( $_GET['season'] ) ? sanitize_text_field( wp_unslash( $_GET['season'] ) ) : '';
$year   = in_array( $ask, mra_seasons(), true ) ? $ask : $season;
$photo  = mra_photo_html( 'school', 'mra-lead', array( 'sizes' => '(max-width:820px) 100vw, 50vw', 'loading' => false ) );
$reg    = mra_form( 'register' ); ?>
<section class="split sky<?php echo $photo ? '' : ' solo'; ?>"><?php echo $photo; ?><div><h1><?php echo esc_html( $year ); ?> season schedule</h1>
	<p>Spectators get in free at every MRA race.</p>
	<div class="row"><?php if ( $reg ) : ?><a class="btn main" <?php echo mra_link_attrs( $reg['url'] ); ?>>Register</a><?php endif; ?>
	<a class="btn" href="https://calendar.google.com/calendar/ical/mra.racing.org%40gmail.com/public/basic.ics">Add to my calendar</a></div></div></section>
<section class="band"><ul><?php array_map( 'mra_round_row', mra_rounds( $year ) ); ?></ul>
	<?php $others = array_diff( mra_seasons(), array( $year ) ); if ( $others ) : ?>
	<div class="row" style="margin-top:24px"><?php foreach ( $others as $y ) : ?><a class="btn" href="<?php echo esc_url( add_query_arg( 'season', $y, get_permalink() ) ); ?>"><?php echo esc_html( $y ); ?> schedule</a><?php endforeach; ?></div><?php endif; ?></section>
<?php get_footer();
