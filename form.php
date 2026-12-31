<?php get_header(); $f = mra_form( get_query_var( 'mra_form' ) ); $back = mra_page_url( 'race-day' ); ?>
<section class="band"><?php if ( ! $f ) : ?>
	<h1>That form isn’t available</h1><p style="margin:14px 0 22px">It may have been turned off for this event.</p><?php if ( $back ) : ?><a class="btn" href="<?php echo esc_url( $back ); ?>">All race day forms</a><?php endif; ?>
<?php else : ?>
	<?php if ( $back ) : ?><a class="back" href="<?php echo esc_url( $back ); ?>">Back to race day</a><?php endif; ?>
	<h1><?php echo esc_html( $f['title'] ); ?></h1>
	<p style="margin:12px 0 0"><?php echo esc_html( $f['note'] ); ?> <a href="<?php echo esc_url( mra_url( $f['url'] ) ); ?>" target="_blank" rel="noopener">Open the form in its own tab</a> if it doesn’t load.</p>
	<?php echo mra_form_frame( $f ); ?>
<?php endif; ?></section>
<?php get_footer();
