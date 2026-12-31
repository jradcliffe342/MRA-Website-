<?php get_header(); while ( have_posts() ) : the_post(); ?>
<article class="band"><div class="text"><h1><?php the_title(); ?></h1><?php mra_the_content(); ?></div></article>
<?php endwhile; get_footer();
