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
		'title'  => __( 'You tell me what’s slowing you down', 'jhumel' ),
		'text'   => __( 'Plain words are fine. I ask the questions.', 'jhumel' ),
		'result' => __( 'You get a written plan and a fixed price.', 'jhumel' ),
	),
	array(
		'title'  => __( 'You watch it take shape', 'jhumel' ),
		'text'   => __( 'I build in small pieces and tell you what changed, so you can steer early.', 'jhumel' ),
		'result' => __( 'You get a working link every few days.', 'jhumel' ),
	),
	array(
		'title'  => __( 'You own it', 'jhumel' ),
		'text'   => __( 'I put it live and hand over the code, the logins, and a short guide. If you need a change later, send me a message.', 'jhumel' ),
		'result' => __( 'You deal with someone who already knows your system.', 'jhumel' ),
	),
);
?>
<!-- wp:html -->
<section id="process" class="section process">
	<div class="wrap">
		<div class="process__heading">
			<h2><?php esc_html_e( 'How I work', 'jhumel' ); ?></h2>
			<p class="section__intro"><?php esc_html_e( 'You deal with me from the first message to the last. There is no agency in between.', 'jhumel' ); ?></p>
			<a class="button" href="#contact"><?php esc_html_e( 'Start a project', 'jhumel' ); ?></a>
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
