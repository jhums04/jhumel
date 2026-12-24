<?php
/**
 * Title: Automation page
 * Slug: jhumel/automation
 * Categories: jhumel
 * Inserter: no
 *
 * For owners who already have a website or an office process. It sells one defined task, so it names no tools. The examples are
 * what can be built, not client results, and the page says so.
 *
 * @package Jhumel
 */

use QuoteForm\Catalog;

// In sorted order, which is what visitors see without JavaScript. "arrived" is the order the emails came in.
$jhumel_emails = array(
	array(
		'from'    => 'Dana Reed',
		'subject' => __( 'Water came in under the door', 'jhumel' ),
		'result'  => __( 'Needs you', 'jhumel' ),
		'arrived' => 5,
	),
	array(
		'from'    => 'Luis Ortega',
		'subject' => __( 'Can we move Thursday?', 'jhumel' ),
		'result'  => __( 'Needs you', 'jhumel' ),
		'arrived' => 3,
	),
	array(
		'from'    => 'Priya Shah',
		'subject' => __( 'Can I get a quote?', 'jhumel' ),
		'result'  => __( 'Reply drafted', 'jhumel' ),
		'arrived' => 1,
	),
	array(
		'from'    => 'Tom Alvarez',
		'subject' => __( 'Is my quote still good?', 'jhumel' ),
		'result'  => __( 'Reply drafted', 'jhumel' ),
		'arrived' => 4,
	),
	array(
		'from'    => __( 'Harbor Supply', 'jhumel' ),
		'subject' => __( 'Invoice 2041', 'jhumel' ),
		'result'  => __( 'Filed', 'jhumel' ),
		'arrived' => 2,
	),
	array(
		'from'    => __( 'Trade Show News', 'jhumel' ),
		'subject' => __( 'Spring booths are open', 'jhumel' ),
		'result'  => __( 'Filed', 'jhumel' ),
		'arrived' => 6,
	),
);

$jhumel_examples = array(
	__( 'Invoice entry', 'jhumel' )   => __( 'Flag unclear amounts before they reach your books.', 'jhumel' ),
	__( 'Quote follow-up', 'jhumel' ) => __( 'Prepare a reminder for you to review.', 'jhumel' ),
	__( 'Bookings', 'jhumel' )        => __( 'Prepare a reminder and flag requests to reschedule.', 'jhumel' ),
	__( 'Inbox sorting', 'jhumel' )   => __( 'Separate new work from routine mail.', 'jhumel' ),
);

$jhumel_questions = array(
	__( 'Can I keep my tools?', 'jhumel' )     => __( 'Tell me what you use. I’ll check which connections are available before I quote.', 'jhumel' ),
	__( 'What if a step fails?', 'jhumel' )    => __( 'I’ll show you where to see a failed item and how to review it before trying again.', 'jhumel' ),
	__( 'What does it cost to run?', 'jhumel' ) => __( 'I’ll list any subscription, message and AI usage costs separately.', 'jhumel' ),
	__( 'Who sends a reply?', 'jhumel' )       => __( 'You review and approve it.', 'jhumel' ),
);
?>
<!-- wp:html -->
<section class="hero">
	<?php jhumel_print_window_light(); ?>
	<div class="wrap">
		<div class="hero__copy">
			<h1><?php esc_html_e( 'Stop copying quote requests from one place to another.', 'jhumel' ); ?></h1>
			<p class="hero__lead"><?php esc_html_e( 'I can connect your form, inbox and job list so the details arrive together and a reply is ready for you to check.', 'jhumel' ); ?></p>
			<div class="actions">
				<a class="button" href="#contact"><?php esc_html_e( 'Get a free plan', 'jhumel' ); ?></a>
				<a class="link" href="#inbox"><?php esc_html_e( 'Try the inbox example', 'jhumel' ); ?></a>
			</div>
			<p class="hero__note"><?php /* translators: 1: starting price, 2: how long it takes and what I need first. */ echo esc_html( sprintf( __( 'One automation starts at %1$s and %2$s', 'jhumel' ), Catalog::amount( 'automation' ), Catalog::load()['prerequisites']['automation'] ) ); ?></p>
		</div>
		<div id="inbox" class="inbox" data-inbox>
			<h2 class="inbox__heading"><?php esc_html_e( 'Which emails need you?', 'jhumel' ); ?></h2>
			<p><?php esc_html_e( 'Six fictional emails. Try sorting them.', 'jhumel' ); ?></p>
			<div class="inbox__top">
				<p class="inbox__title" data-role="title" data-unsorted="<?php esc_attr_e( 'Six new emails', 'jhumel' ); ?>" data-sorted="<?php esc_attr_e( 'Two emails need you', 'jhumel' ); ?>" role="status"><?php esc_html_e( 'Two emails need you', 'jhumel' ); ?></p>
				<button class="link" type="button" data-role="sort" data-needs-script data-unsorted="<?php esc_attr_e( 'Sort this inbox', 'jhumel' ); ?>" data-sorted="<?php esc_attr_e( 'Start again', 'jhumel' ); ?>"><?php esc_html_e( 'Start again', 'jhumel' ); ?></button>
			</div>
			<ul>
				<?php foreach ( $jhumel_emails as $jhumel_email ) : ?>
					<li data-arrived="<?php echo (int) $jhumel_email['arrived']; ?>">
						<p><span><?php echo esc_html( $jhumel_email['from'] ); ?></span> <?php echo esc_html( $jhumel_email['subject'] ); ?></p>
						<b><?php echo esc_html( $jhumel_email['result'] ); ?></b>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</div>
</section>

<section id="before-and-after" class="section change">
	<div class="wrap">
		<?php jhumel_print_old_anchors( array( 'what-you-get' ) ); ?>
		<h2><?php esc_html_e( 'A quote comes in after hours.', 'jhumel' ); ?></h2>
		<div class="change__pair">
			<div>
				<h3><?php esc_html_e( 'By hand', 'jhumel' ); ?></h3>
				<p><?php esc_html_e( 'The request waits in your inbox. Someone copies the details and writes a reply.', 'jhumel' ); ?></p>
			</div>
			<div class="change__after">
				<h3><?php esc_html_e( 'With this setup', 'jhumel' ); ?></h3>
				<p><?php esc_html_e( 'The request goes on your list. You get an alert and a draft to check. If nobody answers, a reminder comes back to you.', 'jhumel' ); ?></p>
			</div>
		</div>
	</div>
</section>

<section id="prices" class="section costs">
	<div class="wrap">
		<div>
			<?php jhumel_print_old_anchors( array( 'proof' ) ); ?>
			<h2><?php esc_html_e( 'Start with one job.', 'jhumel' ); ?></h2>
			<p class="costs__intro"><?php esc_html_e( 'If your current site works, I’ll start with the part that takes up your time.', 'jhumel' ); ?></p>
			<a class="link" href="<?php echo esc_url( jhumel_page_url( 'work/lead-engine', home_url( '/#lead-engine' ) ) ); ?>"><?php esc_html_e( 'See Lead Engine', 'jhumel' ); ?></a>
		</div>
		<div>
			<dl>
				<?php foreach ( array( 'automation', 'lead', 'care' ) as $jhumel_key ) : ?>
					<?php $jhumel_offer = Catalog::offer( $jhumel_key ); ?>
					<div>
						<dt><?php echo esc_html( $jhumel_offer['name'] ); ?></dt>
						<dd class="costs__price"><?php echo esc_html( Catalog::price_label( $jhumel_key ) ); ?></dd>
						<dd><?php echo esc_html( 'care' === $jhumel_key ? $jhumel_offer['scope'] : "{$jhumel_offer['scope']} {$jhumel_offer['duration']}." ); ?></dd>
					</div>
				<?php endforeach; ?>
			</dl>
			<?php jhumel_print_price_terms(); ?>
		</div>
	</div>
</section>

<section id="examples" class="section examples">
	<div class="wrap">
		<h2><?php esc_html_e( 'Other tasks I can connect.', 'jhumel' ); ?></h2>
		<p class="section__intro"><?php esc_html_e( 'These are examples of what I can build.', 'jhumel' ); ?></p>
		<dl>
			<?php foreach ( $jhumel_examples as $jhumel_name => $jhumel_text ) : ?>
				<div><dt><?php echo esc_html( $jhumel_name ); ?></dt><dd><?php echo esc_html( $jhumel_text ); ?></dd></div>
			<?php endforeach; ?>
		</dl>
		<p><?php esc_html_e( 'Passing jobs between crews?', 'jhumel' ); ?> <a href="<?php echo esc_url( jhumel_page_url( 'work/serviceops', home_url( '/#serviceops' ) ) ); ?>"><?php esc_html_e( 'See how ServiceOps handles it', 'jhumel' ); ?></a></p>
	</div>
</section>

<section id="control" class="section split">
	<div class="wrap">
		<div>
			<?php jhumel_print_old_anchors( array( 'yours', 'how-it-works' ) ); ?>
			<h2><?php esc_html_e( 'You stay in control.', 'jhumel' ); ?></h2>
		</div>
		<div>
			<p><?php esc_html_e( 'I’ll check your tools, agree on one task and test it with sample data. You’ll see how to change it or stop it. The accounts and the finished setup belong to you.', 'jhumel' ); ?></p>
		</div>
	</div>
</section>

<?php jhumel_print_questions( $jhumel_questions ); ?>

<?php jhumel_print_plan_form( 'contact', __( 'Get a free plan', 'jhumel' ), 'automation', 'task' ); ?>
<!-- /wp:html -->
