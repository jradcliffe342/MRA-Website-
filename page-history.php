<?php get_header();
$records = mra_records();
$tracks  = array_unique( array_column( $records, 'track' ) );
$groups  = array_unique( array_column( $records, 'group' ) );
$news    = get_posts( array( 'numberposts' => -1, 'update_post_meta_cache' => false ) );
$years   = array_unique( array_map( function ( $p ) { return get_the_date( 'Y', $p ); }, $news ) );
$links   = mra_list( 'archive' );
$in      = function ( $g ) use ( $links ) { return array_filter( $links, function ( $l ) use ( $g ) { return $l['group'] === $g && $l['url']; } ); };
$photo   = mra_photo_html( 'history', 'mra-lead', array( 'sizes' => '(max-width:820px) 100vw, 50vw', 'loading' => false ) );
$founder = mra_page_url( 'mra-founder-trautman-g-woody-witte-r-i-p' ); ?>
<section class="split sky<?php echo $photo ? '' : ' solo'; ?>"><?php echo $photo; ?><div><h1>MRA history</h1>
	<div class="search" style="margin-top:20px"><label for="q">Search riders, classes and headlines</label><input id="q" type="search" placeholder="Try Gagne, Supermoto or banquet" autocomplete="off"><p id="found" role="status" style="margin:10px 0 0;min-height:1.6em"></p></div>
	<?php if ( $founder ) : ?><p style="margin-bottom:0"><a href="<?php echo esc_url( $founder ); ?>">Read about MRA founder Woody Witte</a></p><?php endif; ?></div></section>
<section class="band" id="records"><h2 style="margin-bottom:18px">Track records</h2>
	<div class="filters"><div><label for="track">Track</label><select id="track"><option value="">All tracks</option><?php foreach ( $tracks as $t ) { echo '<option>' . esc_html( $t ) . '</option>'; } ?></select></div>
	<div><label for="group">Race type</label><select id="group"><option value="">All types</option><?php foreach ( $groups as $t ) { echo '<option>' . esc_html( $t ) . '</option>'; } ?></select></div>
	<div><label for="sort">Order</label><select id="sort"><option value="n">As listed</option><option value="time">Fastest first</option><option value="date">Newest first</option></select></div></div>
	<p class="count" id="rc" role="status"></p>
	<div class="wrap"><table class="recs"><thead><tr><th>Class</th><th>Rider</th><th>Lap time</th><th>Date</th><th>Track</th></tr></thead><tbody id="rows"><?php foreach ( $records as $n => $r ) : ?>
	<tr<?php echo empty( $r['official'] ) ? '' : ' class="best"'; ?> data-n="<?php echo (int) $n; ?>" data-track="<?php echo esc_attr( $r['track'] ); ?>" data-group="<?php echo esc_attr( $r['group'] ); ?>" data-time="<?php echo esc_attr( mra_seconds( $r['time'] ) ); ?>" data-date="<?php echo esc_attr( $r['date'] ); ?>" data-find="<?php echo esc_attr( mra_search_text( "{$r['cls']} {$r['rider']} {$r['num']} {$r['group']} {$r['track']}" ) ); ?>"><td class="c"><?php echo esc_html( $r['cls'] ); echo empty( $r['official'] ) ? '' : '<small>Official track record</small>'; ?></td><td class="r"><?php echo esc_html( $r['rider'] ); ?> <span class="num">#<?php echo esc_html( $r['num'] ); ?></span></td><td class="t"><?php echo esc_html( $r['time'] ); ?></td><td class="d"><?php echo esc_html( mra_date( $r['date'] ) ); ?></td><td class="k"><?php echo esc_html( $r['track'] ); ?></td></tr>
	<?php endforeach; ?></tbody></table></div>
	<p class="note" style="margin:22px 0 0">In 2026, GTO became Open and GTU became Middleweight, and older records were renamed to match. Searching for GTO or GTU still works. Heavyweight SuperBike(1) is the class of that name that ran before 2021.</p></section>
<section class="band blue"><h2 style="margin-bottom:22px">Results and lap times</h2><div class="quick"><?php mra_quick_links( $in( 'results' ) ); ?></div></section>
<section class="band" id="news"><div class="filters" style="grid-template-columns:1fr minmax(0,220px);align-items:end"><h2>News archive</h2><div><label for="year">Year</label><select id="year"><option value="">All years</option><?php foreach ( $years as $y ) { echo '<option>' . esc_html( $y ) . '</option>'; } ?></select></div></div>
	<p class="count" id="nc" role="status"></p><ul class="news" id="stories"><?php array_map( 'mra_news_row', $news ); ?></ul>
	<button id="more" type="button" style="margin-top:20px" hidden>Show more stories</button>
	<div style="margin-top:24px"><p>Looking for a name inside a story? Search the full text.</p><?php get_search_form(); ?></div></section>
<section class="band sky"><div class="docs"><?php foreach ( array( 'programs' => 'Season programs', 'rulebooks' => 'Past rulebooks' ) as $g => $title ) : ?>
	<div><h2><?php echo esc_html( $title ); ?></h2><div class="years"><?php foreach ( $in( $g ) as $l ) { echo '<a class="btn" ' . mra_link_attrs( $l['url'] ) . ' aria-label="' . esc_attr( $l['title'] . ' ' . $title ) . '">' . esc_html( $l['title'] ) . '</a>'; } ?></div></div>
<?php endforeach; ?></div></section>
<?php get_footer();
