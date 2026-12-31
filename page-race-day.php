<?php get_header(); $photo = mra_photo_html( 'raceday', 'mra-lead', array( 'sizes' => '(max-width:820px) 100vw, 50vw', 'loading' => false ) ); ?>
<section class="split blue<?php echo $photo ? '' : ' solo'; ?>"><?php echo $photo; ?><div><h1>Race day</h1><p>Forms, grids and results for the weekend, all on one page.</p>
	<div class="quick" style="grid-template-columns:1fr 1fr"><?php mra_quick_links( mra_list( 'links' ) ); ?></div></div></section>
<section class="band"><?php foreach ( array( 'during' => 'During the weekend', 'before' => 'Before you come', 'after' => 'After the race' ) as $stage => $title ) :
	$forms = mra_forms( $stage );
	if ( $forms ) : ?>
	<div class="stage"><h2><?php echo esc_html( $title ); ?></h2><div class="forms"><?php array_map( 'mra_form_card', $forms ); ?></div></div>
<?php endif; endforeach; ?></section>
<?php get_footer();
