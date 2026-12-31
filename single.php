<?php get_header(); while ( have_posts() ) : the_post(); ?>
<article class="band"><div class="text"><h1><?php the_title(); ?></h1><p class="meta"><time datetime="<?php echo esc_attr( get_the_date( 'Y-m-d' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></p>
	<?php mra_the_content(); ?>
	<div class="headrow" style="margin:40px 0 0"><span><?php previous_post_link( 'Older: %link' ); ?></span><span><?php next_post_link( 'Newer: %link' ); ?></span></div></div></article>
<?php endwhile; get_footer();
