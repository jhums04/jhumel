<?php
/**
 * Title: Lead Engine project page
 * Slug: jhumel/project-lead-engine
 * Categories: jhumel
 * Inserter: no
 *
 * Plain English first, technical details near the end. Lead Engine is a demo project, so the page claims no client
 * results.
 *
 * @package Jhumel
 */

$jhumel_dashboard_url = defined( 'JHUMEL_DASHBOARD_URL' ) ? JHUMEL_DASHBOARD_URL : 'https://app.bongancisojhumel.com';

$jhumel_steps = array(
	array(
		'title' => __( 'A customer asks', 'jhumel' ),
		'text'  => __( 'They tick what they need and see a starting price straight away. The request is saved on the website before anything else happens.', 'jhumel' ),
		'shot'  => jhumel_screenshot( 'case-form.webp', 1200, 900, __( 'The quote form with one service ticked and a starting price of 600 dollars.', 'jhumel' ), __( 'The form shows a starting price as the customer picks services.', 'jhumel' ) ),
	),
	array(
		'title' => __( 'The request is read and marked', 'jhumel' ),
		'text'  => __( 'AI marks it high, medium, or low, and writes one sentence saying why. Then an alert goes to the owner’s phone, usually within a minute.', 'jhumel' ),
		'shot'  => jhumel_screenshot( 'case-request.webp', 1152, 864, __( 'A request in the dashboard: medium score, a 600 dollar estimate, and the reason for the score.', 'jhumel' ), __( 'Each request is marked high, medium, or low, and says why.', 'jhumel' ) ),
	),
	array(
		'title' => __( 'The owner checks the reply', 'jhumel' ),
		'text'  => __( 'A first reply is already drafted. The owner changes what they like and sends it with one click. The AI never sends anything itself.', 'jhumel' ),
		'shot'  => jhumel_screenshot( 'case-reply.webp', 1152, 864, __( 'The drafted reply, ready to edit and send.', 'jhumel' ), __( 'The owner checks the draft before it goes out.', 'jhumel' ) ),
	),
	array(
		'title' => __( 'Everyone sees where it stands', 'jhumel' ),
		'text'  => __( 'Each request is a card that moves from new to won. The screen updates by itself, with the open work and the average reply time on top.', 'jhumel' ),
		'shot'  => jhumel_screenshot( 'lead-engine-board.webp', 1440, 900, __( 'The Lead Engine dashboard: example requests in columns from new to won, with totals above.', 'jhumel' ), __( 'Every request on one board, from new to won.', 'jhumel' ) ),
	),
);

$jhumel_safeguards = array(
	__( 'Part of the system is down', 'jhumel' )     => __( 'The request is already saved. It’s sent again every five minutes, and I get an email if it still fails after five tries.', 'jhumel' ),
	__( 'The same request arrives twice', 'jhumel' ) => __( 'It’s recognized and kept once.', 'jhumel' ),
	__( 'A robot fills in the form', 'jhumel' )      => __( 'A spam check and an hourly limit turn it away.', 'jhumel' ),
	__( 'Someone tries to see another company’s requests', 'jhumel' ) => __( 'The database itself refuses. Automated tests check that it does.', 'jhumel' ),
	__( 'A step fails', 'jhumel' )                   => __( 'I get an alert that says which one and links to what happened.', 'jhumel' ),
);

$jhumel_details = array(
	__( 'Website', 'jhumel' )    => __( 'WordPress with a custom PHP plugin: server-side validation, Cloudflare Turnstile, rate limits, and a retry queue.', 'jhumel' ),
	__( 'Automation', 'jhumel' ) => __( 'n8n workflows for lead intake, follow-up, and error alerts. Requests are signed with HMAC-SHA256 and expire after five minutes.', 'jhumel' ),
	__( 'AI', 'jhumel' )         => __( 'An OpenAI model with a fixed response format, told to treat form text as data and never as instructions.', 'jhumel' ),
	__( 'Database', 'jhumel' )   => __( 'Supabase (Postgres) with row-level security on every table and live updates.', 'jhumel' ),
	__( 'Dashboard', 'jhumel' )  => __( 'React and TypeScript. It works with a keyboard and on a phone.', 'jhumel' ),
	__( 'Tests', 'jhumel' )      => __( 'Automated tests for the plugin, the database rules, and the dashboard run on every change.', 'jhumel' ),
);

$jhumel_next = array(
	__( 'Show which page each request came from, so the owner knows what brings in work.', 'jhumel' ),
	__( 'Send alerts by text message as well.', 'jhumel' ),
	__( 'Run several requests at the same time, for businesses that get many at once.', 'jhumel' ),
);
?>
<!-- wp:html -->
<section class="hero project-hero">
	<?php jhumel_print_window_light(); ?>
	<div class="wrap">
		<div class="hero__copy">
			<?php jhumel_print_project_trail( 'Lead Engine' ); ?>
			<h1><?php esc_html_e( 'Lead Engine', 'jhumel' ); ?></h1>
			<p class="hero__lead"><?php esc_html_e( 'It catches every quote request, tells the owner, and has a reply ready to send.', 'jhumel' ); ?></p>
			<div class="actions">
				<a class="button" href="<?php echo esc_url( home_url( '/#demo' ) ); ?>"><?php esc_html_e( 'Send a test request', 'jhumel' ); ?></a>
				<a class="link" href="<?php echo esc_url( $jhumel_dashboard_url ); ?>"><?php esc_html_e( 'Open the dashboard', 'jhumel' ); ?></a>
			</div>
			<p class="hero__note"><?php esc_html_e( 'This is my own demo project, not client work. The people and numbers in the pictures are made up.', 'jhumel' ); ?></p>
		</div>
		<div class="stage" aria-hidden="true"><?php jhumel_print_lock_screen_phone(); ?></div>
	</div>
</section>

<section class="section brief">
	<div class="wrap">
		<div>
			<h2><?php esc_html_e( 'The problem', 'jhumel' ); ?></h2>
			<p><?php esc_html_e( 'A small business gets requests by form, call, and text. The owner is out on a job. By evening one of them is forgotten, and that customer has hired someone else.', 'jhumel' ); ?></p>
		</div>
		<div>
			<h2><?php esc_html_e( 'What I built', 'jhumel' ); ?></h2>
			<p><?php esc_html_e( 'A quote form, an alert on the owner’s phone, and one screen that holds every request until it’s won or lost. I designed and built all of it.', 'jhumel' ); ?></p>
		</div>
	</div>
</section>

<section class="section walk">
	<div class="wrap">
		<h2><?php esc_html_e( 'How it works', 'jhumel' ); ?></h2>
		<ol data-gallery>
			<?php foreach ( $jhumel_steps as $jhumel_step ) : ?>
				<li>
					<div>
						<h3><?php echo esc_html( $jhumel_step['title'] ); ?></h3>
						<p><?php echo esc_html( $jhumel_step['text'] ); ?></p>
					</div>
					<?php jhumel_print_screenshot_link( $jhumel_step['shot'] ); ?>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
	<?php jhumel_print_screenshot_viewer(); ?>
</section>

<section class="section safeguards">
	<div class="wrap">
		<h2><?php esc_html_e( 'What if something goes wrong?', 'jhumel' ); ?></h2>
		<dl>
			<?php foreach ( $jhumel_safeguards as $jhumel_problem => $jhumel_answer ) : ?>
				<div><dt><?php echo esc_html( $jhumel_problem ); ?></dt><dd><?php echo esc_html( $jhumel_answer ); ?></dd></div>
			<?php endforeach; ?>
		</dl>
	</div>
</section>

<?php jhumel_print_project_details( $jhumel_details, $jhumel_next ); ?>

<?php jhumel_print_project_end( jhumel_page_url( 'work/serviceops', home_url( '/#serviceops' ) ), __( 'See ServiceOps', 'jhumel' ) ); ?>
<!-- /wp:html -->
