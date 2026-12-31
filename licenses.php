<?php get_header(); ?>
<section class="band blue"><h1>Licenses and membership</h1><p class="lead">Pick the one that fits, check that you qualify, then follow the checklist to buy it.</p>
	<div class="row"><a class="btn main" href="#membershipchecklist">Go to the checklist</a></div></section>
<section class="band"><ul class="types"><?php foreach ( mra_group( 'membership', 'group', 'types' ) as $m ) : ?>
	<li><h2><?php echo esc_html( $m['title'] ); ?></h2><p class="price"><?php echo esc_html( $m['price'] ); ?></p><?php mra_text( $m['text'] ); mra_button( $m ); ?></li>
<?php endforeach; ?></ul>
<?php if ( mra_page_url( 'membership/legacy-license' ) ) : ?><p class="note" style="margin:28px 0 0"><b>Raced with us for 15 years or more?</b> You may qualify for a Legacy License Membership. <a href="<?php echo esc_url( mra_page_url( 'membership/legacy-license' ) ); ?>">See how it works</a></p><?php endif; ?></section>
<section class="band sky"><h2>Who can get a competition license</h2><ul class="cols"><?php foreach ( mra_group( 'membership', 'group', 'qualify' ) as $m ) : ?>
	<li><h3><?php echo esc_html( $m['title'] ); ?></h3><?php mra_text( $m['text'] ); mra_button( $m ); ?></li>
<?php endforeach; ?></ul></section>
<section class="band" id="membershipchecklist"><h2>Checklist to buy or renew</h2><ol class="steps"><?php foreach ( mra_group( 'membership', 'group', 'steps' ) as $n => $m ) : ?>
	<li><?php echo mra_plate( (string) ( $n + 1 ) ); ?><div><h3><?php echo esc_html( $m['title'] ); ?></h3><?php mra_text( $m['text'] ); ?></div><?php mra_button( $m ); ?></li>
<?php endforeach; ?></ol></section>
<?php mra_ask( 'vicepresident', 'Trouble with your license or membership?' ); get_footer();
