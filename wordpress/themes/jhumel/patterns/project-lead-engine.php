<?php
/**
 * Title: Lead Engine project page
 * Slug: jhumel/project-lead-engine
 * Categories: jhumel
 * Inserter: no
 *
 * Follows one made-up request to the owner's decision. The steps are a labelled walkthrough written in HTML, so the same person
 * and request stay the same from start to end. Lead Engine is a demo project, so the page claims no client results.
 *
 * @package Jhumel
 */

use QuoteForm\Catalog;

$jhumel_dashboard_url = defined( 'JHUMEL_DASHBOARD_URL' ) ? JHUMEL_DASHBOARD_URL : 'https://app.bongancisojhumel.com';

$jhumel_stages = array( __( 'New', 'jhumel' ), __( 'Contacted', 'jhumel' ), __( 'Proposal sent', 'jhumel' ), __( 'Won', 'jhumel' ), __( 'Lost', 'jhumel' ) );
$jhumel_board  = jhumel_screenshot( 'lead-engine-board.webp', 1440, 900, __( 'The Lead Engine dashboard: example requests in columns from new to won, with totals above.', 'jhumel' ), __( 'Sample figures. Every request on one board, from new to won.', 'jhumel' ) );

$jhumel_checks = array(
	__( 'The same request arrives twice', 'jhumel' ) => __( 'It’s recognized and saved once.', 'jhumel' ),
	__( 'A handoff fails', 'jhumel' )                => __( 'The request is already saved on the website and is sent again. If it keeps failing, the website emails me.', 'jhumel' ),
	__( 'Someone opens the wrong account', 'jhumel' ) => __( 'The database refuses to show another company’s requests.', 'jhumel' ),
);

$jhumel_details = array(
	__( 'Website', 'jhumel' )    => __( 'WordPress with a custom PHP plugin: server-side validation, a spam check, an hourly limit and a retry queue.', 'jhumel' ),
	__( 'Automation', 'jhumel' ) => __( 'n8n. The website signs each request, and an unsigned or old one is refused.', 'jhumel' ),
	__( 'AI', 'jhumel' )         => __( 'An OpenAI model suggests a priority and a draft in a fixed format. A person decides what to send.', 'jhumel' ),
	__( 'Database', 'jhumel' )   => __( 'Supabase (Postgres) with access rules on every table.', 'jhumel' ),
	__( 'Dashboard', 'jhumel' )  => __( 'React and TypeScript.', 'jhumel' ),
);
?>
<!-- wp:html -->
<section class="hero project-hero">
	<?php jhumel_print_window_light(); ?>
	<div class="wrap">
		<div class="hero__copy">
			<?php jhumel_print_project_trail( 'Lead Engine' ); ?>
			<h1><?php esc_html_e( 'Lead Engine shows what happens after a quote request.', 'jhumel' ); ?></h1>
			<p class="hero__lead"><?php esc_html_e( 'A request lands on one list. The owner gets an alert and a draft to review.', 'jhumel' ); ?></p>
			<div class="actions">
				<a class="button" href="<?php echo esc_url( home_url( '/#demo' ) ); ?>"><?php esc_html_e( 'Run a sample request', 'jhumel' ); ?></a>
				<?php jhumel_print_external_link( $jhumel_dashboard_url, __( 'Open demo dashboard', 'jhumel' ), 'link' ); ?>
			</div>
			<p class="hero__note"><?php esc_html_e( 'I built this demo with fictional people and figures. It isn’t client work. In the dashboard, choose “Fill in demo login”, then “Sign in”. Use the shared demo only.', 'jhumel' ); ?></p>
		</div>
		<div class="stage" aria-hidden="true"><?php jhumel_print_lock_screen_phone( __( 'Alex · Example Roofing · Lead system. “I want inspection requests in one list.”', 'jhumel' ) ); ?></div>
	</div>
</section>

<section id="how-it-works" class="section walk">
	<div class="wrap">
		<h2><?php esc_html_e( 'Follow one request.', 'jhumel' ); ?></h2>
		<p class="section__intro"><?php esc_html_e( 'A walkthrough with a made-up customer. Your own drafts and priorities would differ.', 'jhumel' ); ?></p>
		<ol>
			<li>
				<div>
					<h3><?php esc_html_e( 'Alex asks', 'jhumel' ); ?></h3>
					<p><?php esc_html_e( 'Alex at Example Roofing wants inspection requests in one list.', 'jhumel' ); ?></p>
				</div>
				<div class="walk__panel">
					<dl>
						<div><dt><?php esc_html_e( 'Name', 'jhumel' ); ?></dt><dd><?php esc_html_e( 'Alex, Example Roofing', 'jhumel' ); ?></dd></div>
						<div><dt><?php esc_html_e( 'Service', 'jhumel' ); ?></dt><dd><?php echo esc_html( Catalog::offer( 'lead' )['name'] ); ?></dd></div>
						<div><dt><?php esc_html_e( 'Message', 'jhumel' ); ?></dt><dd><?php esc_html_e( 'I want inspection requests in one list.', 'jhumel' ); ?></dd></div>
					</dl>
				</div>
			</li>
			<li>
				<div>
					<h3><?php esc_html_e( 'The owner is told', 'jhumel' ); ?></h3>
					<p><?php esc_html_e( 'The request appears as New. The owner can see the service and read the reason for its priority.', 'jhumel' ); ?></p>
				</div>
				<div class="walk__panel">
					<p><strong><?php esc_html_e( 'Alex, Example Roofing', 'jhumel' ); ?></strong></p>
					<p class="walk__tags"><span><?php esc_html_e( 'New', 'jhumel' ); ?></span> <span><?php esc_html_e( 'High priority', 'jhumel' ); ?></span> <span><?php echo esc_html( Catalog::offer( 'lead' )['name'] ); ?></span></p>
					<p><?php esc_html_e( 'Why: a clear need that a Lead system covers.', 'jhumel' ); ?></p>
				</div>
			</li>
			<li>
				<div>
					<h3><?php esc_html_e( 'The owner checks the draft', 'jhumel' ); ?></h3>
					<p><?php esc_html_e( 'The draft asks, “Where do inspection requests arrive today?” The owner can edit it before sending.', 'jhumel' ); ?></p>
				</div>
				<div class="walk__panel">
					<p><?php esc_html_e( 'Hi Alex,', 'jhumel' ); ?></p>
					<p><?php esc_html_e( 'One list for inspection requests makes sense. Where do inspection requests arrive today?', 'jhumel' ); ?></p>
					<p><?php esc_html_e( 'Jhumel', 'jhumel' ); ?></p>
				</div>
			</li>
			<li>
				<div>
					<h3><?php esc_html_e( 'The card moves', 'jhumel' ); ?></h3>
					<p><?php esc_html_e( 'The card can move from New to Contacted, Proposal sent, Won or Lost.', 'jhumel' ); ?></p>
				</div>
				<fieldset class="walk__panel walk__stages">
					<legend><?php esc_html_e( 'Choose a stage for Alex', 'jhumel' ); ?></legend>
					<?php foreach ( $jhumel_stages as $jhumel_index => $jhumel_stage ) : ?>
						<label><input type="radio" name="stage"<?php checked( 0, $jhumel_index ); ?>> <b><?php echo esc_html( $jhumel_stage ); ?></b> <span><?php esc_html_e( 'Alex, Example Roofing', 'jhumel' ); ?></span></label>
					<?php endforeach; ?>
				</fieldset>
			</li>
		</ol>
		<figure class="walk__board" data-gallery>
			<?php jhumel_print_screenshot_link( $jhumel_board ); ?>
			<figcaption><?php esc_html_e( 'Sample figures', 'jhumel' ); ?></figcaption>
		</figure>
	</div>
	<?php jhumel_print_screenshot_viewer(); ?>
</section>

<section class="section safeguards">
	<div class="wrap">
		<div>
			<h2><?php esc_html_e( 'What if something goes wrong?', 'jhumel' ); ?></h2>
			<p><?php esc_html_e( 'I check for repeat submissions, failed handoffs and access to the wrong account.', 'jhumel' ); ?></p>
		</div>
		<dl>
			<?php foreach ( $jhumel_checks as $jhumel_problem => $jhumel_answer ) : ?>
				<div><dt><?php echo esc_html( $jhumel_problem ); ?></dt><dd><?php echo esc_html( $jhumel_answer ); ?></dd></div>
			<?php endforeach; ?>
		</dl>
	</div>
</section>

<?php jhumel_print_project_details( $jhumel_details ); ?>

<section class="section project-end">
	<?php jhumel_print_window_light(); ?>
	<div class="wrap">
		<h2><?php esc_html_e( 'Want this for your own requests?', 'jhumel' ); ?></h2>
		<p class="section__intro"><?php /* translators: %s: starting price, such as $3,500. */ echo esc_html( sprintf( __( 'A Lead system starts at %s. It includes a website, a request list and follow-up prepared for approval. If you only need one task, I’ll scope that separately.', 'jhumel' ), Catalog::amount( 'lead' ) ) ); ?></p>
		<div class="actions">
			<a class="button" href="<?php echo esc_url( jhumel_plan_url() ); ?>"><?php esc_html_e( 'Get a free plan', 'jhumel' ); ?></a>
			<a class="link" href="<?php echo esc_url( jhumel_page_url( 'work/serviceops', home_url( '/#serviceops' ) ) ); ?>"><?php esc_html_e( 'See ServiceOps', 'jhumel' ); ?></a>
		</div>
	</div>
</section>
<!-- /wp:html -->
