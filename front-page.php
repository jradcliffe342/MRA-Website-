<?php
get_header();
$next     = mra_next_round();
$season   = mra_season();
$news     = get_posts( array( 'numberposts' => 5 ) );
$register = mra_form( 'register' );
$reg_url  = $next && $next['register'] ? $next['register'] : ( $register ? $register['url'] : '' );
$best     = array_filter( mra_records(), function ( $r ) { return ! empty( $r['official'] ); } );
$sponsor  = mra_group( 'sponsors', 'level', 'presenting' )[0] ?? null;
$ways     = array(
	array( 'school', 'Learn to race', 'The New Racers’ School is the fastest way to a race license.', 'racers/new-racers-school', 'About the school' ),
	array( 'volunteer', 'Join the safety crew', 'Volunteers keep the racing safe, and see it from up close.', 'safetycrew', 'How to volunteer' ),
	array( 'spectate', 'Come and watch', 'Admission is free at every MRA race. Pick a round and bring a chair.', 'schedule', 'Pick a round' ),
);
?>
<section class="hero"><?php echo mra_photo_html( 'home', 'mra-lead', array( 'sizes' => '100vw', 'loading' => false, 'fetchpriority' => 'high' ) ); ?>
	<div class="words band"><div><h1>Motorcycle roadracing in Colorado</h1><p>Promoting safe roadracing events for enthusiasts in Colorado and the surrounding area.</p></div>
	<?php if ( $next ) : ?>
		<div class="next"><?php echo mra_plate( $next['label'] ); ?><div><h3>Next: <?php echo esc_html( $next['title'] ); ?></h3>
			<p><?php echo esc_html( mra_date( $next['date'], 'l, F j' ) ); ?><br><?php echo esc_html( $next['track'] ); ?></p>
			<?php if ( $reg_url ) : ?><div class="row"><a class="btn main" <?php echo mra_link_attrs( $reg_url ); ?>>Register</a></div><?php endif; ?></div></div>
	<?php elseif ( mra_page_url( 'schedule' ) ) : ?><div><a class="btn main" href="<?php echo esc_url( mra_page_url( 'schedule' ) ); ?>">See the schedule</a></div><?php endif; ?>
	</div></section>

<section class="band"><div class="headrow"><h2>At the track right now?</h2><?php if ( mra_page_url( 'race-day' ) ) : ?><a href="<?php echo esc_url( mra_page_url( 'race-day' ) ); ?>">Everything for race day</a><?php endif; ?></div>
	<div class="forms"><?php
		array_map( 'mra_form_card', mra_forms( 'during' ) );
		foreach ( array_slice( mra_list( 'links' ), 0, 2 ) as $l ) {
			echo '<a class="form" ' . mra_link_attrs( $l['url'] ) . '><h3>' . esc_html( $l['title'] ) . '</h3><p>' . esc_html( $l['note'] ) . '</p></a>';
		} ?></div></section>

<section class="band sky"><div class="headrow"><h2><?php echo esc_html( $season ); ?> season</h2><?php if ( mra_page_url( 'schedule' ) ) : ?><a href="<?php echo esc_url( mra_page_url( 'schedule' ) ); ?>">Full schedule</a><?php endif; ?></div>
	<ul><?php array_map( 'mra_round_row', mra_rounds( $season ) ); ?></ul></section>

<?php if ( $sponsor && $sponsor['name'] ) : ?>
<section class="sponsor band"><p>Presenting sponsor</p><?php
	$logo = mra_sponsor_logo( $sponsor, 'mra-content' );
	echo $sponsor['url'] ? '<a ' . mra_link_attrs( $sponsor['url'] ) . '>' . $logo . '</a>' : $logo; ?></section>
<?php endif; ?>

<section class="band"><div class="ways"><?php foreach ( $ways as $w ) : ?>
	<div><?php echo mra_photo_html( $w[0], 'mra-content', array( 'sizes' => '(max-width:820px) 92vw, 400px' ) ); ?><h3><?php echo esc_html( $w[1] ); ?></h3><p><?php echo esc_html( $w[2] ); ?></p>
	<?php if ( mra_page_url( $w[3] ) ) : ?><a href="<?php echo esc_url( mra_page_url( $w[3] ) ); ?>"><?php echo esc_html( $w[4] ); ?></a><?php endif; ?></div>
<?php endforeach; ?></div></section>

<?php $history = mra_page_url( 'history' ); if ( $best ) : ?>
<section class="band blue"><div class="headrow"><h2>Track records</h2><?php if ( $history ) : ?><a href="<?php echo esc_url( $history ); ?>">Search all <?php echo count( mra_records() ); ?> records</a><?php endif; ?></div>
	<div class="quick"><?php foreach ( $best as $r ) : ?><a href="<?php echo esc_url( add_query_arg( 'track', rawurlencode( $r['track'] ), $history ? $history : home_url( '/' ) ) ); ?>#records"><b><?php echo esc_html( $r['time'] ); ?></b><?php echo esc_html( $r['rider'] ); ?><br><?php echo esc_html( $r['track'] ); ?></a><?php endforeach; ?></div></section>
<?php endif; ?>

<?php if ( $news ) : ?>
<section class="band"><div class="headrow"><h2>Latest news</h2><?php if ( $history ) : ?><a href="<?php echo esc_url( $history ); ?>#news">All <?php echo esc_html( number_format_i18n( wp_count_posts()->publish ) ); ?> stories</a><?php endif; ?></div>
	<ul class="news"><?php array_map( 'mra_news_row', $news ); ?></ul></section>
<?php endif; ?>
<?php get_footer();
