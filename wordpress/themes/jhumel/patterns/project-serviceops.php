<?php
/**
 * Title: ServiceOps project page
 * Slug: jhumel/project-serviceops
 * Categories: jhumel
 * Inserter: no
 *
 * Follows one job from booking to payment. ServiceOps is a demo project, so the page claims no client results.
 *
 * @package Jhumel
 */

$jhumel_calendar   = jhumel_screenshot( 'serviceops-calendar.webp', 1440, 900, __( 'A week calendar of jobs, each showing the service and the assigned technicians.', 'jhumel' ), __( 'The week at a glance. A technician can’t be booked on two jobs at once.', 'jhumel' ) );
$jhumel_technician = jhumel_screenshot( 'serviceops-technician.webp', 780, 1688, __( 'The technician’s phone: today’s jobs with times, customers, and addresses.', 'jhumel' ), __( 'The technician sees today’s jobs, with nothing else to learn.', 'jhumel' ) );
$jhumel_invoice    = jhumel_screenshot( 'serviceops-invoice.webp', 1440, 900, __( 'The invoice list with one unpaid invoice open beside it, offering a PDF and a payment link.', 'jhumel' ), __( 'Download the invoice, or copy a payment link to send.', 'jhumel' ) );
$jhumel_payment    = jhumel_screenshot( 'serviceops-payment.webp', 780, 1688, __( 'The customer’s payment page for a 125 dollar invoice, with a Pay button.', 'jhumel' ), __( 'The customer pays by card, and the invoice marks itself paid.', 'jhumel' ) );

$jhumel_details = array(
	__( 'App', 'jhumel' )      => __( 'Next.js and TypeScript, with separate views for the owner and the technicians.', 'jhumel' ),
	__( 'Schedule', 'jhumel' ) => __( 'Supabase (Postgres). The database refuses overlapping jobs, so no screen can get it wrong.', 'jhumel' ),
	__( 'Payments', 'jhumel' ) => __( 'Stripe. Each payment is recorded exactly once, even if Stripe sends the notice twice. The demo runs in test mode.', 'jhumel' ),
	__( 'Invoices', 'jhumel' ) => __( 'The amount is locked when the invoice is issued, so customers always pay what they were sent.', 'jhumel' ),
	__( 'Tests', 'jhumel' )    => __( 'Every change is tested automatically, with full walkthroughs in a real browser and accessibility checks.', 'jhumel' ),
);

$jhumel_next = array(
	__( 'Repeat jobs, such as a tune-up every spring.', 'jhumel' ),
	__( 'A text to the customer when the technician is on the way.', 'jhumel' ),
	__( 'A page where customers can ask for a time themselves.', 'jhumel' ),
);
?>
<!-- wp:html -->
<section class="hero project-hero">
	<?php jhumel_print_window_light(); ?>
	<div class="wrap">
		<div class="hero__copy">
			<?php jhumel_print_project_trail( 'ServiceOps' ); ?>
			<h1><?php esc_html_e( 'ServiceOps', 'jhumel' ); ?></h1>
			<p class="hero__lead"><?php esc_html_e( 'It runs a repair company’s day: book the job, send the technician, get paid.', 'jhumel' ); ?></p>
			<div class="actions">
				<a class="button" href="https://service-ops-nine.vercel.app/"><?php esc_html_e( 'Try ServiceOps', 'jhumel' ); ?></a>
			</div>
			<p class="hero__note"><?php esc_html_e( 'This is my own demo project, not client work. The company, people, and numbers are made up, and no real money moves.', 'jhumel' ); ?></p>
		</div>
		<div class="stage"><div class="frame"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/serviceops-dashboard.webp' ) ); ?>" alt="<?php esc_attr_e( 'The ServiceOps dashboard: money received, unpaid invoices, upcoming and completed jobs, and a chart.', 'jhumel' ); ?>" width="1440" height="900" decoding="async"></div></div>
	</div>
</section>

<section class="section brief">
	<div class="wrap">
		<div>
			<h2><?php esc_html_e( 'The problem', 'jhumel' ); ?></h2>
			<p><?php esc_html_e( 'A small plumbing or heating company keeps its schedule in one place, addresses in another, and invoices in a third. Technicians call the office to ask where to go next.', 'jhumel' ); ?></p>
		</div>
		<div>
			<h2><?php esc_html_e( 'What I built', 'jhumel' ); ?></h2>
			<p><?php esc_html_e( 'One system for customers, jobs, and invoices. The owner works from a computer, technicians get a simple phone screen, and customers pay from a link.', 'jhumel' ); ?></p>
		</div>
	</div>
</section>

<section class="section job" data-gallery>
	<div class="wrap">
		<h2><?php esc_html_e( 'One job, from booking to paid', 'jhumel' ); ?></h2>
		<div class="job__office">
			<?php jhumel_print_screenshot_link( $jhumel_calendar ); ?>
			<div>
				<h3><?php esc_html_e( 'The office books it', 'jhumel' ); ?></h3>
				<p><?php esc_html_e( 'The owner picks a customer, a time, and a technician. If that technician is already busy, the booking is refused.', 'jhumel' ); ?></p>
			</div>
		</div>
		<div class="job__phones">
			<div>
				<div class="phone"><div class="phone__screen"><?php jhumel_print_screenshot_link( $jhumel_technician ); ?></div></div>
				<h3><?php esc_html_e( 'The technician goes', 'jhumel' ); ?></h3>
				<p><?php esc_html_e( 'Their phone shows today’s jobs in order, with the time, the customer, and the address.', 'jhumel' ); ?></p>
			</div>
			<div>
				<div class="phone"><div class="phone__screen"><?php jhumel_print_screenshot_link( $jhumel_payment ); ?></div></div>
				<h3><?php esc_html_e( 'The customer pays', 'jhumel' ); ?></h3>
				<p><?php esc_html_e( 'They open a link and pay by card. The invoice marks itself paid.', 'jhumel' ); ?></p>
			</div>
		</div>
		<div class="job__office job__office--after">
			<?php jhumel_print_screenshot_link( $jhumel_invoice ); ?>
			<div>
				<h3><?php esc_html_e( 'The owner sees what’s owed', 'jhumel' ); ?></h3>
				<p><?php esc_html_e( 'Each unpaid invoice has a PDF and a payment link ready to send.', 'jhumel' ); ?></p>
			</div>
		</div>
	</div>
	<?php jhumel_print_screenshot_viewer(); ?>
</section>

<?php jhumel_print_project_details( $jhumel_details, $jhumel_next ); ?>

<?php jhumel_print_project_end( jhumel_page_url( 'work/lead-engine', home_url( '/#lead-engine' ) ), __( 'See Lead Engine', 'jhumel' ) ); ?>
<!-- /wp:html -->
