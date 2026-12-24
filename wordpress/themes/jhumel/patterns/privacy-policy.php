<?php
/**
 * Title: Privacy policy
 * Slug: jhumel/privacy-policy
 * Categories: jhumel
 * Inserter: no
 *
 * The privacy policy lives in the theme, under version control, so it changes together with the system it describes.
 * Shown by templates/page-privacy-policy.html on the page with the slug privacy-policy.
 *
 * @package Jhumel
 */

?>
<!-- wp:group {"align":"wide","layout":{"type":"constrained","justifyContent":"left"}} -->
<div class="wp-block-group alignwide">
	<!-- wp:heading {"level":1} -->
	<h1 class="wp-block-heading">Privacy policy</h1>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"textColor":"gray-600"} -->
	<p class="has-gray-600-color has-text-color">Last updated 24 December 2026.</p>
	<!-- /wp:paragraph -->

	<!-- wp:html -->
	<nav class="jump-links" aria-label="On this page"><a href="#project-requests">Project requests</a><a href="#demos">Demos</a><a href="#retention">Retention</a><a href="#your-choices">Your choices</a></nav>
	<!-- /wp:html -->

	<!-- wp:heading {"anchor":"who","style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}}} -->
	<h2 id="who" class="wp-block-heading" style="margin-top:var(--wp--preset--spacing--50)">Who handles your request?</h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph -->
	<p>I’m Jhumel Bonganciso. I run Jhumel Builds from the Philippines. For privacy questions, email <?php jhumel_print_email_link(); ?>.</p>
	<!-- /wp:paragraph -->

	<!-- wp:heading {"anchor":"project-requests","style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}}} -->
	<h2 id="project-requests" class="wp-block-heading" style="margin-top:var(--wp--preset--spacing--50)">Private project requests</h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph -->
	<p>I use your name, email, request and any business details you choose to share to answer you, prepare a quote and follow up on that request. I also receive the page you sent it from and any trade, package or service you chose. I don’t sell your details or add you to a marketing list.</p>
	<!-- /wp:paragraph -->

	<!-- wp:paragraph -->
	<p>The optional details are your business name, website, trade, city or service area, the size of your operation, whether you have several locations, when you’d like to start, your budget, the tools you use and where work slows down. Requests sent before 24 December 2026 may also include a phone number.</p>
	<!-- /wp:paragraph -->

	<!-- wp:paragraph -->
	<p>To stop spam, the form uses Cloudflare Turnstile, which checks that a person is sending it. Your IP address is used to limit how many requests one visitor can send per hour. It is stored only in a scrambled form and only for that hour.</p>
	<!-- /wp:paragraph -->

	<!-- wp:paragraph -->
	<p>This site has no analytics, no advertising trackers, and no tracking cookies.</p>
	<!-- /wp:paragraph -->

	<!-- wp:heading {"anchor":"handling","style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}}} -->
	<h2 id="handling" class="wp-block-heading" style="margin-top:var(--wp--preset--spacing--50)">How I handle it</h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph -->
	<p>WordPress receives the request and keeps a copy, so it isn’t lost if the next step is down. I use n8n to move it to my private Supabase records. OpenAI helps me review the request and prepare a draft. OpenAI’s API terms say this data is not used to train their models. I check the reply before I send it through Gmail. Telegram alerts me privately with your name, email, company and what you need.</p>
	<!-- /wp:paragraph -->

	<!-- wp:paragraph -->
	<p>WordPress and n8n run on my own server. If a request can’t be moved after several tries, the website emails me your name and email address so I can answer you directly.</p>
	<!-- /wp:paragraph -->

	<!-- wp:heading {"anchor":"demos","style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}}} -->
	<h2 id="demos" class="wp-block-heading" style="margin-top:var(--wp--preset--spacing--50)">Samples and shared demos</h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph -->
	<p>The three trade quote examples run in your browser. They don’t send your answers to me. The sample request on the homepage runs in your browser too. It uses made-up details, and nothing is sent or stored.</p>
	<!-- /wp:paragraph -->

	<!-- wp:paragraph -->
	<p>Lead Engine uses fictional requests in a shared demo. Anyone with demo access may see those examples, and others can see it when you move a card. The demo is reset every night.</p>
	<!-- /wp:paragraph -->

	<!-- wp:paragraph -->
	<p>In ServiceOps, other visitors can see what you type. The payment example uses test mode. Please don’t enter real details or real card details.</p>
	<!-- /wp:paragraph -->

	<!-- wp:heading {"anchor":"retention","style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}}} -->
	<h2 id="retention" class="wp-block-heading" style="margin-top:var(--wp--preset--spacing--50)">How long I keep information</h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph -->
	<p>I keep a real request for as long as we are talking or working together, and delete it within two years of our last contact. The n8n log of each step is deleted automatically after 14 days. The scrambled IP address is kept for up to one hour.</p>
	<!-- /wp:paragraph -->

	<!-- wp:heading {"anchor":"your-choices","style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}}} -->
	<h2 id="your-choices" class="wp-block-heading" style="margin-top:var(--wp--preset--spacing--50)">Your choices</h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph -->
	<p>Email me to ask for a copy, a correction or deletion of your information. I will reply within 30 days, usually much sooner. You can also ask me to stop contacting you at any time. I handle personal data in line with the Philippine Data Privacy Act of 2012.</p>
	<!-- /wp:paragraph -->

	<!-- wp:html -->
	<p><a class="button" href="<?php echo esc_url( 'mailto:' . JHUMEL_EMAIL ); ?>">Email Jhumel</a></p>
	<!-- /wp:html -->
</div>
<!-- /wp:group -->
