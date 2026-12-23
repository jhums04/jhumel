<?php
/**
 * Title: Work
 * Slug: jhumel/work
 * Categories: jhumel
 * Inserter: no
 *
 * The sample sites and two demo projects, each with one plain-English benefit and the buttons to try it, then the
 * automations.
 *
 * Lead Engine's demo opens in a panel under its buttons (assets/js/demo-panel.js): the steps and the demo
 * login on one side, the demo form on the other. A PHP pattern because the dashboard address and the demo password differ between local and production
 * (JHUMEL_DASHBOARD_URL, JHUMEL_DEMO_EMAIL, and JHUMEL_DEMO_PASSWORD in wp-config.php).
 *
 * @package Jhumel
 */

$jhumel_dashboard_url = defined( 'JHUMEL_DASHBOARD_URL' ) ? JHUMEL_DASHBOARD_URL : 'https://app.bongancisojhumel.com';
$jhumel_demo_email    = defined( 'JHUMEL_DEMO_EMAIL' ) ? JHUMEL_DEMO_EMAIL : 'demo@jhumel.dev';
$jhumel_demo_password = defined( 'JHUMEL_DEMO_PASSWORD' ) ? JHUMEL_DEMO_PASSWORD : 'demo-password';

$jhumel_sample_url = jhumel_page_url( 'samples/' . JHUMEL_DEFAULT_TRADE, '#work' );

$jhumel_automations = array(
	array(
		'name'  => __( 'Email replies', 'jhumel' ),
		'steps' => array(
			__( 'A customer replies to your email', 'jhumel' ),
			__( 'It’s sorted: interested, a question, not now, or please stop', 'jhumel' ),
			__( 'An answer is drafted in your inbox', 'jhumel' ),
			__( 'Your phone tells you, and you press send', 'jhumel' ),
		),
	),
	array(
		'name'  => __( 'New requests', 'jhumel' ),
		'steps' => array(
			__( 'Someone fills in your form', 'jhumel' ),
			__( 'The request is saved to one list', 'jhumel' ),
			__( 'The most promising ones are marked', 'jhumel' ),
			__( 'Your phone tells you within seconds', 'jhumel' ),
		),
	),
	array(
		'name'  => __( 'Morning summary', 'jhumel' ),
		'steps' => array(
			__( 'It’s 8:30 on a weekday', 'jhumel' ),
			__( 'Your customer list is checked', 'jhumel' ),
			__( 'Anyone still waiting after 4 days is picked out', 'jhumel' ),
			__( 'You get one message with who to follow up', 'jhumel' ),
		),
	),
);
?>
<!-- wp:html -->
<section id="work" class="section work">
	<div class="wrap">
		<div class="work__heading">
			<h2><?php esc_html_e( 'Three things you can use right now', 'jhumel' ); ?></h2>
			<p class="section__intro"><?php esc_html_e( 'All three are my own demo projects. There is nothing to install and no account to make.', 'jhumel' ); ?></p>
		</div>

		<article id="sample-site" class="project sample-site">
			<div class="sample-site__screens">
				<a class="frame" href="<?php echo esc_url( $jhumel_sample_url ); ?>" tabindex="-1" aria-hidden="true"><img src="<?php echo esc_url( jhumel_sample_image( JHUMEL_DEFAULT_TRADE, 'desktop' ) ); ?>" alt="" width="1600" height="1000" loading="lazy" decoding="async"></a>
				<div class="phone"><div class="phone__screen"><img src="<?php echo esc_url( jhumel_sample_image( JHUMEL_DEFAULT_TRADE, 'phone' ) ); ?>" alt="<?php echo esc_attr( jhumel_samples()[ JHUMEL_DEFAULT_TRADE ]['phone_alt'] ); ?>" width="600" height="1232" loading="lazy" decoding="async"></div></div>
			</div>
			<div>
				<h3 class="project__title"><?php esc_html_e( 'Websites for local businesses', 'jhumel' ); ?></h3>
				<p class="project__benefit"><?php esc_html_e( 'Open a roofer’s site, ask for a quote, and see the alert the owner gets.', 'jhumel' ); ?></p>
				<div class="actions">
					<a class="button" href="<?php echo esc_url( $jhumel_sample_url ); ?>"><?php esc_html_e( 'Open the roofing site', 'jhumel' ); ?></a>
					<a class="link" href="<?php echo esc_url( jhumel_page_url( 'local-business', '#contact' ) ); ?>"><?php esc_html_e( 'What a site like this costs', 'jhumel' ); ?></a>
				</div>
				<p class="project__note"><?php esc_html_e( 'More samples:', 'jhumel' ); ?> <a href="<?php echo esc_url( jhumel_page_url( 'samples/pressure-washing', '#work' ) ); ?>"><?php esc_html_e( 'pressure washing', 'jhumel' ); ?></a>, <a href="<?php echo esc_url( jhumel_page_url( 'samples/window-cleaning', '#work' ) ); ?>"><?php esc_html_e( 'window cleaning', 'jhumel' ); ?></a></p>
				<p class="project__note"><?php esc_html_e( 'The companies are made up. Your site would have your name, photos, and colors.', 'jhumel' ); ?></p>
			</div>
		</article>

		<article id="lead-engine" class="project">
			<div class="lead-engine__details">
				<h3 class="project__title">Lead Engine</h3>
				<div>
					<p class="project__benefit"><?php esc_html_e( 'Every request reaches your phone and stays on one list until you answer it.', 'jhumel' ); ?></p>
				</div>
				<div class="actions">
					<button class="button" type="button" aria-expanded="false" aria-controls="demo" data-open-demo data-needs-script><?php esc_html_e( 'Send a test request', 'jhumel' ); ?></button>
					<a class="link" href="<?php echo esc_url( $jhumel_dashboard_url ); ?>"><?php esc_html_e( 'Open the dashboard', 'jhumel' ); ?></a>
					<a class="link" href="<?php echo esc_url( jhumel_page_url( 'work/lead-engine', '#case-study' ) ); ?>"><?php esc_html_e( 'How Lead Engine works', 'jhumel' ); ?></a>
				</div>
			</div>

			<div id="demo" class="demo-panel" role="region" aria-labelledby="demo-panel-title" tabindex="-1" hidden data-demo-panel>
			<div class="demo-panel__header">
				<h4 class="demo-panel__title" id="demo-panel-title"><?php esc_html_e( 'Try Lead Engine', 'jhumel' ); ?></h4>
				<button class="text-button" type="button" data-close-demo><?php esc_html_e( 'Close the demo', 'jhumel' ); ?></button>
			</div>
			<div class="demo-panel__columns">
				<div class="demo-panel__guide">
					<ol class="demo-steps" data-demo-steps>
						<li class="is-current">
							<strong><?php esc_html_e( 'Send a test lead.', 'jhumel' ); ?></strong>
							<?php esc_html_e( 'Any name and a test email will do. Demo leads post with your first name only.', 'jhumel' ); ?>
						</li>
						<li>
							<strong><?php esc_html_e( 'Watch it arrive.', 'jhumel' ); ?></strong>
							<?php
							/* translators: %s: link to the public Telegram channel. */
							printf( esc_html__( 'Within about five seconds an alert with its AI score lands in the %s.', 'jhumel' ), '<a href="https://t.me/s/jhumelbuilds_demo">' . esc_html__( 'public Telegram channel', 'jhumel' ) . '</a>' );
							?>
						</li>
						<li>
							<strong><?php esc_html_e( 'Find it on the dashboard.', 'jhumel' ); ?></strong>
							<?php esc_html_e( 'Log in, open your lead to read the AI’s draft reply, and drag it through the pipeline.', 'jhumel' ); ?>
							<span class="demo-login">
								<?php esc_html_e( 'Email:', 'jhumel' ); ?> <?php echo esc_html( $jhumel_demo_email ); ?><br>
								<?php esc_html_e( 'Password:', 'jhumel' ); ?> <?php echo esc_html( $jhumel_demo_password ); ?>
							</span>
							<span><a class="button" href="<?php echo esc_url( $jhumel_dashboard_url ); ?>"><?php esc_html_e( 'Open the dashboard', 'jhumel' ); ?></a></span>
						</li>
					</ol>
					<p class="project__note"><?php esc_html_e( 'The demo resets every night.', 'jhumel' ); ?></p>
				</div>
				<div class="demo-panel__form">
					<?php
					// Patterns are not passed through the shortcode filter, so the form is rendered here directly.
					echo do_shortcode( '[quote_form organization="demo" success_message="Your lead is in. Follow steps 2 and 3 to watch it arrive: it takes about five seconds."]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- the shortcode escapes its own output.
					?>
				</div>
			</div>
		</div>

			<div class="lead-engine">
				<div class="frame"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/lead-engine-board.webp' ) ); ?>" alt="<?php esc_attr_e( 'The Lead Engine dashboard: example requests in columns from new to won, with totals above.', 'jhumel' ); ?>" width="1440" height="900" loading="lazy" decoding="async"></div>
			</div>
		</article>
	</div>

	<article id="serviceops" class="project serviceops">
		<?php jhumel_print_window_light(); ?>
		<div class="wrap">
			<div class="serviceops__screens">
				<div class="frame"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/serviceops-calendar.webp' ) ); ?>" alt="<?php esc_attr_e( 'A week calendar of jobs, each showing the service and the assigned technicians.', 'jhumel' ); ?>" width="1440" height="900" loading="lazy" decoding="async"></div>
				<div class="phone"><div class="phone__screen"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/serviceops-technician.webp' ) ); ?>" alt="<?php esc_attr_e( 'The technician’s phone: today’s jobs with times, customers, and addresses.', 'jhumel' ); ?>" width="780" height="1688" loading="lazy" decoding="async"></div></div>
			</div>
			<div class="serviceops__text">
				<h3 class="project__title">ServiceOps</h3>
				<p class="project__benefit"><?php esc_html_e( 'Book the job, send the crew, get paid by card. One place for all of it.', 'jhumel' ); ?></p>
				<div class="actions">
					<a class="button" href="https://service-ops-nine.vercel.app/"><?php esc_html_e( 'Try ServiceOps', 'jhumel' ); ?></a>
					<a class="link" href="<?php echo esc_url( jhumel_page_url( 'work/serviceops', '#contact' ) ); ?>"><?php esc_html_e( 'How ServiceOps works', 'jhumel' ); ?></a>
				</div>
				<p class="project__note"><?php esc_html_e( 'One tap signs you in as the owner or a technician. No real money moves, and the demo resets every hour.', 'jhumel' ); ?></p>
			</div>
		</div>
	</article>

	<article id="automations" class="section automations">
		<div class="wrap">
			<div class="work__heading">
				<h2><?php esc_html_e( 'Done by hand every week? It can probably run itself.', 'jhumel' ); ?></h2>
				<p class="section__intro"><?php esc_html_e( 'I built these three for my own work. Yours would fit the tools you already use.', 'jhumel' ); ?></p>
			</div>
			<div class="flows flows--wide">
				<?php array_map( 'jhumel_print_flow', $jhumel_automations ); ?>
			</div>
			<div class="actions">
				<a class="button" href="#contact"><?php esc_html_e( 'Tell me what to automate', 'jhumel' ); ?></a>
				<a class="link" href="#case-study"><?php esc_html_e( 'See a case study', 'jhumel' ); ?></a>
				<a class="link" href="<?php echo esc_url( jhumel_page_url( 'automation', '#contact' ) ); ?>"><?php esc_html_e( 'More about automation', 'jhumel' ); ?></a>
			</div>
		</div>
	</article>
</section>
<!-- /wp:html -->
