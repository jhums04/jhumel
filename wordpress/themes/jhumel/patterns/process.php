<?php
/**
 * Title: How I work
 * Slug: jhumel/process
 * Categories: jhumel
 * Inserter: no
 *
 * Answers what a client worries about before hiring: what it costs, whether they stay in the loop, what they get
 * at the end, and who helps afterwards.
 *
 * @package Jhumel
 */

$jhumel_steps = array(
	array(
		'title'  => __( 'A call and a fixed price', 'jhumel' ),
		'text'   => __( 'Tell me what is slowing you down. Before any work starts, you get a written plan.', 'jhumel' ),
		'result' => __( 'You get a plan and a price, in writing.', 'jhumel' ),
	),
	array(
		'title'  => __( 'Progress you can click', 'jhumel' ),
		'text'   => __( 'I build in small pieces and tell you what changed in plain English, so you can steer early.', 'jhumel' ),
		'result' => __( 'You get a working link every few days.', 'jhumel' ),
	),
	array(
		'title'  => __( 'Launch and handover', 'jhumel' ),
		'text'   => __( 'I put it live and hand over the code, the logins, and a short guide.', 'jhumel' ),
		'result' => __( 'You own everything, in your name.', 'jhumel' ),
	),
	array(
		'title'  => __( 'Help after launch', 'jhumel' ),
		'text'   => __( 'Need a change or a fix later? Send me a message.', 'jhumel' ),
		'result' => __( 'You deal with someone who already knows your system.', 'jhumel' ),
	),
);
?>
<!-- wp:html -->
<section id="process" class="section process">
	<div class="wrap">
		<div class="process__heading">
			<h2><?php esc_html_e( 'How I work', 'jhumel' ); ?></h2>
			<p class="section__intro"><?php esc_html_e( 'At every step you know what is being built, what it costs, and when it lands.', 'jhumel' ); ?></p>
		</div>
		<ol class="steps">
			<?php foreach ( $jhumel_steps as $jhumel_step ) : ?>
				<li>
					<h3><?php echo esc_html( $jhumel_step['title'] ); ?></h3>
					<p><?php echo esc_html( $jhumel_step['text'] ); ?></p>
					<p class="steps__result"><?php echo esc_html( $jhumel_step['result'] ); ?></p>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>
<!-- /wp:html -->
