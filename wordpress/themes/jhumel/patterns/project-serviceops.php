<?php
/**
 * Title: ServiceOps project page
 * Slug: jhumel/project-serviceops
 * Categories: jhumel
 * Inserter: no
 *
 * Follows one job from the office to the crew to the invoice, for a manager with several crews. ServiceOps is a demo project, so
 * the page claims no client results.
 *
 * @package Jhumel
 */

$jhumel_calendar   = jhumel_screenshot( 'serviceops-calendar.webp', 1440, 900, __( 'A week calendar of jobs, each showing the service and the assigned technicians.', 'jhumel' ), __( 'The office calendar for one week.', 'jhumel' ) );
$jhumel_technician = jhumel_screenshot( 'serviceops-technician.webp', 780, 1688, __( 'The technician’s phone: today’s jobs with times, customers, and addresses.', 'jhumel' ), __( 'What the technician sees on their phone.', 'jhumel' ) );
$jhumel_invoice    = jhumel_screenshot( 'serviceops-invoice.webp', 1440, 900, __( 'The invoice list with one unpaid invoice open beside it, offering a PDF and a payment link.', 'jhumel' ), __( 'Unpaid demo invoice 1478, with its payment page one click away.', 'jhumel' ) );
$jhumel_payment    = jhumel_screenshot( 'serviceops-payment.webp', 780, 1688, __( 'The customer’s payment page for a 125 dollar invoice, with a Pay button.', 'jhumel' ), __( 'Test mode. The customer’s view of the same invoice, 1478.', 'jhumel' ) );

$jhumel_details = array(
	__( 'App', 'jhumel' )      => __( 'Next.js and TypeScript, with separate views for the office and the technicians.', 'jhumel' ),
	__( 'Schedule', 'jhumel' ) => __( 'Supabase (Postgres). The database refuses overlapping jobs for the same technician.', 'jhumel' ),
	__( 'Invoices', 'jhumel' ) => __( 'The amount is locked when an invoice is issued.', 'jhumel' ),
	__( 'Payments', 'jhumel' ) => __( 'Stripe in test mode. No real money moves.', 'jhumel' ),
);
?>
<!-- wp:html -->
<section class="hero project-hero">
	<?php jhumel_print_window_light(); ?>
	<div class="wrap">
		<div class="hero__copy">
			<?php jhumel_print_project_trail( 'ServiceOps' ); ?>
			<h1><?php esc_html_e( 'Follow one job from the office to the crew to the invoice.', 'jhumel' ); ?></h1>
			<p class="hero__lead"><?php esc_html_e( 'I built ServiceOps for a fictional plumbing and heating company. The same handoff happens when a roofing office assigns an inspection or a cleaning crew finishes a job.', 'jhumel' ); ?></p>
			<div class="actions">
				<?php jhumel_print_external_link( 'https://service-ops-nine.vercel.app/', __( 'Try ServiceOps', 'jhumel' ), 'button' ); ?>
				<a class="link" href="#views"><?php esc_html_e( 'See how the handoff works', 'jhumel' ); ?></a>
			</div>
			<p class="hero__note"><?php esc_html_e( 'All figures are examples. Payments run in test mode. Other visitors can see what you type, so please don’t enter real details.', 'jhumel' ); ?></p>
		</div>
		<div class="stage"><div class="frame"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/serviceops-dashboard.webp' ) ); ?>" alt="<?php esc_attr_e( 'The ServiceOps dashboard: money received, unpaid invoices, upcoming and completed jobs, and a chart.', 'jhumel' ); ?>" width="1440" height="900" decoding="async"></div></div>
	</div>
</section>

<section id="views" class="section job" data-gallery>
	<div class="wrap">
		<h2><?php esc_html_e( 'Choose a view.', 'jhumel' ); ?></h2>
		<div class="job__office">
			<?php jhumel_print_screenshot_link( $jhumel_calendar ); ?>
			<div>
				<h3><?php esc_html_e( 'Office', 'jhumel' ); ?></h3>
				<p><?php esc_html_e( 'Open the calendar, pick a technician and check the day’s jobs.', 'jhumel' ); ?></p>
			</div>
		</div>
		<div class="job__phones">
			<div>
				<div class="phone"><div class="phone__screen"><?php jhumel_print_screenshot_link( $jhumel_technician ); ?></div></div>
				<h3><?php esc_html_e( 'Technician', 'jhumel' ); ?></h3>
				<p><?php esc_html_e( 'Open Today and choose a job to see the address and instructions.', 'jhumel' ); ?></p>
			</div>
			<div>
				<p class="job__warning"><strong><?php esc_html_e( 'Test mode.', 'jhumel' ); ?></strong> <?php esc_html_e( 'Please don’t enter real card details.', 'jhumel' ); ?></p>
				<div class="phone"><div class="phone__screen"><?php jhumel_print_screenshot_link( $jhumel_payment ); ?></div></div>
				<h3><?php esc_html_e( 'Customer', 'jhumel' ); ?></h3>
				<p><?php esc_html_e( 'From an unpaid demo invoice, choose Open payment page to preview what the customer sees.', 'jhumel' ); ?></p>
			</div>
		</div>

		<h2 class="job__second"><?php esc_html_e( 'What’s still open?', 'jhumel' ); ?></h2>
		<div class="job__office job__office--after">
			<?php jhumel_print_screenshot_link( $jhumel_invoice ); ?>
			<div>
				<p><?php esc_html_e( 'The office can see outstanding invoices and which jobs still need an assignment.', 'jhumel' ); ?></p>
				<p><?php esc_html_e( 'This is invoice 1478, the same one the customer sees above.', 'jhumel' ); ?></p>
			</div>
		</div>
	</div>
	<?php jhumel_print_screenshot_viewer(); ?>
</section>

<section id="crews" class="section split split--pale">
	<div class="wrap">
		<h2><?php esc_html_e( 'For several crews or locations.', 'jhumel' ); ?></h2>
		<div>
			<p><?php esc_html_e( 'Where does a job change hands? Tell me who takes the request, who assigns it and which tools you want to keep. I’ll suggest one handoff to fix first.', 'jhumel' ); ?></p>
			<?php jhumel_print_custom_note(); ?>
			<div class="actions">
				<a class="button" href="<?php echo esc_url( jhumel_plan_url() ); ?>"><?php esc_html_e( 'Get a free plan', 'jhumel' ); ?></a>
				<a class="link" href="<?php echo esc_url( jhumel_page_url( 'work/lead-engine', home_url( '/#lead-engine' ) ) ); ?>"><?php esc_html_e( 'See Lead Engine', 'jhumel' ); ?></a>
			</div>
		</div>
	</div>
</section>

<?php jhumel_print_project_details( $jhumel_details ); ?>
<!-- /wp:html -->
