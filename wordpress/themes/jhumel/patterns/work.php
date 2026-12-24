<?php
/**
 * Title: Sample sites
 * Slug: jhumel/work
 * Categories: jhumel
 * Inserter: no
 *
 * Three made-up businesses a visitor can try the way a homeowner would.
 *
 * @package Jhumel
 */

?>
<!-- wp:html -->
<section id="work" class="section work">
	<div class="wrap">
		<?php jhumel_print_old_anchors( array( 'sample-site' ) ); ?>
		<h2><?php esc_html_e( 'Try it as a homeowner.', 'jhumel' ); ?></h2>
		<p class="section__intro"><?php esc_html_e( 'These are fictional businesses I built to show how a quote request works.', 'jhumel' ); ?></p>
		<?php jhumel_print_sample_list( null, 'summary' ); ?>
	</div>
</section>
<!-- /wp:html -->
