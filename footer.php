</main>
<footer class="band">
	<div class="foot">
		<div><h2>Motorcycle Roadracing Association</h2><p>Promoting safe roadracing events for enthusiasts in Colorado and the surrounding area. AMA sanctioned.</p>
			<?php if ( function_exists( 'mc4wp_show_form' ) ) { echo '<div style="margin-top:20px">'; mc4wp_show_form(); echo '</div>'; } ?></div>
		<div><h3>Racers</h3><ul><?php mra_page_links( array(
			'race-day' => 'Race day forms', 'membership/license-membership-info' => 'License and membership', 'racers/race-preregistration' => 'Registration and fees', 'racers/new-racers-school' => 'New Racers’ School', 'racers/classes-rules' => 'Rulebook and classes', 'racers/contingency' => 'Contingency', 'novicehours' => 'Novice hours', 'racers/racer-directory' => 'Racer directory', 'racers/colorado-race-tracks' => 'Race tracks' ) ); ?></ul></div>
		<div><h3>Club</h3><ul><?php mra_page_links( array(
			'schedule/motorcycle-racing-events' => 'Monthly meetings', 'mra-board-election-information' => 'Board elections', 'mra-by-laws' => 'By-laws', 'the-mra-is-sanctioned-by-the-ama' => 'AMA sanctioning', 'social-media-policy' => 'Social media policy', 'membership/legacy-license' => 'Legacy license', 'sponsors/sponsorship-information' => 'Become a sponsor', 'advertising' => 'Advertising', 'contact-us' => 'Contact the board' ) ); ?></ul></div>
		<div><h3>Fans and volunteers</h3><ul><?php mra_page_links( array(
			'fans-volunteers/become-a-volunteer' => 'Volunteer', 'support-the-safety-crew' => 'Support the safety crew', 'fans-volunteers/donate-to-mra' => 'Donate to the safety fund', 'fans-volunteers/videos' => 'Videos' ) ); ?>
			<li><a href="https://www.facebook.com/groups/OfficialMRAGroup">Facebook group</a></li>
			<li><a href="https://www.instagram.com/MRA_Racing/">Instagram</a></li>
			<li><a href="https://youtube.com/@MRA_Racing">YouTube</a></li></ul></div>
	</div>
	<p class="fine">&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> Motorcycle Roadracing Association</p>
</footer>
<?php wp_footer(); ?>
</body>
</html>
