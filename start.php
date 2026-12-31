<?php get_header();
$photo  = mra_photo_html( 'start', 'mra-lead', array( 'sizes' => '(max-width:820px) 100vw, 50vw', 'loading' => false ) );
$school = array_filter( mra_list( 'rounds' ), function ( $r ) { return 'NRS' === strtoupper( $r['label'] ) && 'on' === $r['status'] && $r['date'] >= wp_date( 'Y-m-d' ); } );
usort( $school, function ( $a, $b ) { return strcmp( $a['date'], $b['date'] ); } );
$fees   = mra_group( 'membership', 'group', 'fees' );
$fnotes = implode( ' ', array_filter( array_column( $fees, 'text' ) ) );
$next   = array_filter( array( 'membership/license-membership-info' => 'Licenses and membership', 'racers/race-preregistration' => 'How to register for a race', 'racers/classes-rules' => 'Rulebook and classes', 'racers/colorado-race-tracks' => 'Race tracks', 'novicehours' => 'Novice hours', 'the-mra-is-sanctioned-by-the-ama' => 'What AMA sanctioning means' ), 'mra_page_url', ARRAY_FILTER_USE_KEY ); ?>
<section class="split blue<?php echo $photo ? '' : ' solo'; ?>"><?php echo $photo; ?><div><h1>Start racing</h1><p>You don’t need the fastest bike. You need track time, and we’ll help you get it.</p>
	<?php if ( $school ) : $s = $school[0]; ?><div class="next"><?php echo mra_plate( $s['label'] ); ?><div><h2 class="small">Next <?php echo esc_html( $s['title'] ); ?></h2><p style="margin-bottom:0"><?php echo esc_html( mra_date( $s['date'], 'l, F j' ) ); ?><br><?php echo esc_html( $s['track'] ); ?></p></div></div><?php endif; ?></div></section>
<section class="band"><h2>Pick your way in</h2><ul class="cols"><?php foreach ( mra_group( 'membership', 'group', 'start' ) as $m ) : ?>
	<li><h3><?php echo esc_html( $m['title'] ); ?></h3><?php mra_text( $m['text'] ); mra_button( $m ); ?></li>
<?php endforeach; ?></ul>
	<?php if ( mra_page_url( 'membership/license-membership-info' ) ) : ?><p class="note" style="margin:30px 0 0"><b>Finished the school, or done 2 or more SuperStreet events in the past year?</b> You’re ready for your license. <a href="<?php echo esc_url( mra_page_url( 'membership/license-membership-info' ) ); ?>#membershipchecklist">Go to the license checklist</a></p><?php endif; ?></section>
<?php if ( $fees ) : ?>
<section class="band yellow"><h2>What a race day costs</h2><ul class="fees"><?php foreach ( $fees as $m ) : ?><li><b><?php echo esc_html( $m['price'] ); ?></b><?php echo esc_html( $m['title'] ); ?></li><?php endforeach; ?></ul><?php if ( $fnotes ) : ?><p><?php echo esc_html( $fnotes ); ?></p><?php endif; ?></section>
<?php endif; if ( $next ) : ?>
<section class="band"><h2>Before your first race</h2><ul class="nextlinks"><?php mra_page_links( $next ); ?></ul></section>
<?php endif; mra_ask( 'newriderdirector', 'Not sure where to start?' ); get_footer();
