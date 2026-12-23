<?php
/**
 * Title: What I do
 * Slug: jhumel/what-i-do
 * Categories: jhumel
 * Inserter: no
 *
 * Problems in the client's words, each with what I do about it and a link to where it is shown.
 *
 * @package Jhumel
 */

$jhumel_problems = array(
	array(
		'problem'    => __( 'Your website doesn’t bring in business', 'jhumel' ),
		'fix'        => __( 'I build fast, simple websites that turn visitors into calls, bookings, and quote requests.', 'jhumel' ),
		'link_url'   => home_url( '/local-business/#sample' ),
		'link_label' => __( 'See sample sites', 'jhumel' ),
	),
	array(
		'problem'    => __( 'Quote requests get lost', 'jhumel' ),
		'fix'        => __( 'Every request is saved, sorted, and sent to your phone, so you can reply in minutes instead of days.', 'jhumel' ),
		'link_url'   => '#lead-engine',
		'link_label' => __( 'See Lead Engine', 'jhumel' ),
	),
	array(
		'problem'    => __( 'Your team copies data between apps', 'jhumel' ),
		'fix'        => __( 'I connect the tools you already use, so the repeat work runs by itself.', 'jhumel' ),
		'link_url'   => jhumel_page_url( 'automation', '#automations' ),
		'link_label' => __( 'See the automations', 'jhumel' ),
	),
	array(
		'problem'    => __( 'You can’t see what’s going on', 'jhumel' ),
		'fix'        => __( 'One screen with the numbers that matter, always up to date, with no spreadsheet to export.', 'jhumel' ),
		'link_url'   => '#serviceops',
		'link_label' => __( 'See ServiceOps', 'jhumel' ),
	),
	array(
		'problem'    => __( 'You’re not sure what you need', 'jhumel' ),
		'fix'        => __( 'Tell me how the work happens today. I’ll suggest the simplest fix and design the screens for you to review first.', 'jhumel' ),
		'link_url'   => '#process',
		'link_label' => __( 'See how I work', 'jhumel' ),
	),
);
?>
<!-- wp:html -->
<section id="what-i-do" class="section problems">
	<div class="wrap">
		<h2><?php esc_html_e( 'Problems I fix', 'jhumel' ); ?></h2>
		<ul class="problem-list">
			<?php foreach ( $jhumel_problems as $jhumel_problem ) : ?>
				<li>
					<h3><?php echo esc_html( $jhumel_problem['problem'] ); ?></h3>
					<p><?php echo esc_html( $jhumel_problem['fix'] ); ?></p>
					<a class="link" href="<?php echo esc_url( $jhumel_problem['link_url'] ); ?>"><?php echo esc_html( $jhumel_problem['link_label'] ); ?></a>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
<!-- /wp:html -->
