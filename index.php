<?php get_header(); ?>
<section class="band"><div class="text"><h1><?php echo is_search() ? 'Search results' : ( is_archive() ? wp_kses_post( get_the_archive_title() ) : 'News' ); ?></h1>
	<?php if ( is_search() ) { get_search_form(); } ?>
	<?php if ( have_posts() ) : ?><ul class="news"><?php while ( have_posts() ) { the_post(); mra_news_row( get_post() ); } ?></ul><div class="pages"><?php echo paginate_links(); ?></div>
	<?php else : ?><p>Nothing found. Try a shorter search, or look in the <?php $h = mra_page_url( 'history' ); echo $h ? '<a href="' . esc_url( $h ) . '">history section</a>' : 'history section'; ?>.</p><?php endif; ?></div></section>
<?php get_footer();
