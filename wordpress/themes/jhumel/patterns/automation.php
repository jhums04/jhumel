<?php
/**
 * Title: Automation page
 * Slug: jhumel/automation
 * Categories: jhumel
 * Inserter: no
 *
 * For small business owners and managers whose team loses time to repeat work. It sells what they get and keep, so it
 * names no tools. The automations are examples of what can be built, not client results, and the page says so.
 *
 * @package Jhumel
 */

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

$jhumel_problems = array(
	__( 'Someone types the same details into two or three places.', 'jhumel' ),
	__( 'New requests wait in an inbox until somebody has a minute.', 'jhumel' ),
	__( 'Follow-ups happen when someone remembers.', 'jhumel' ),
	__( 'Evenings and weekends pile up for Monday.', 'jhumel' ),
	__( 'You find out something was missed when a customer calls about it.', 'jhumel' ),
);

$jhumel_by_hand   = array(
	__( 'A request arrives at 9 at night. Nobody sees it until morning.', 'jhumel' ),
	__( 'Someone copies the name, number, and job into a spreadsheet.', 'jhumel' ),
	__( 'Someone writes a reply from scratch, between other jobs.', 'jhumel' ),
	__( 'If the customer goes quiet, the follow-up depends on memory.', 'jhumel' ),
);
$jhumel_automated = array(
	__( 'The request is saved the moment it arrives, at any hour.', 'jhumel' ),
	__( 'The details go straight onto your list. Nobody types them again.', 'jhumel' ),
	__( 'A reply is drafted, and your phone tells you. You check it and press send.', 'jhumel' ),
	__( 'If the customer goes quiet, a follow-up is ready for you to approve.', 'jhumel' ),
);

$jhumel_benefits = array(
	__( 'Your team gets time back', 'jhumel' )      => __( 'Details are entered once and used everywhere. Nobody copies an order from an email into a spreadsheet, and nobody hunts for the typo later.', 'jhumel' ),
	__( 'Customers hear back sooner', 'jhumel' )    => __( 'A question sent on Saturday night gets handled on Saturday night, while that customer is still interested.', 'jhumel' ),
	__( 'Nothing slips through', 'jhumel' )         => __( 'Every request is saved and stays on your list until someone deals with it. Each morning you see who is still waiting.', 'jhumel' ),
	__( 'You stay in control', 'jhumel' )           => __( 'A person approves anything important before it goes out. You can read it, change it, or stop it.', 'jhumel' ),
	__( 'You see what’s happening', 'jhumel' )      => __( 'A short message tells you what came in. If a step fails, you get a warning, so you hear about it before a customer does.', 'jhumel' ),
	__( 'You have room to grow', 'jhumel' )         => __( 'A busy month brings more work without the same rise in admin.', 'jhumel' ),
);

$jhumel_examples = array(
	__( 'Inbox sorting', 'jhumel' )     => array(
		'story'  => __( 'The morning’s emails arrive. Each one is read and sorted: a new customer, a bill, a question, or junk. Simple questions already have an answer drafted.', 'jhumel' ),
		'result' => __( 'You open the few that need you.', 'jhumel' ),
	),
	__( 'Invoice entry', 'jhumel' )     => array(
		'story'  => __( 'A supplier emails an invoice. The number, date, and total are read from the file and added to your books or spreadsheet.', 'jhumel' ),
		'result' => __( 'Anything that looks wrong waits for a person to check.', 'jhumel' ),
	),
	__( 'Lead follow-up', 'jhumel' )    => array(
		'story'  => __( 'Someone asks for a quote, then goes quiet. A few days later a friendly follow-up is written, and your morning message says who it’s for.', 'jhumel' ),
		'result' => __( 'You press send, or let it go.', 'jhumel' ),
	),
	__( 'Booking reminders', 'jhumel' ) => array(
		'story'  => __( 'A job goes on your calendar. The customer gets a reminder the day before, and can confirm or ask for another time.', 'jhumel' ),
		'result' => __( 'You hear about the changes, not every yes.', 'jhumel' ),
	),
);

$jhumel_ownership = array(
	__( 'Built around you', 'jhumel' )              => __( 'It follows the way your business already works. You don’t have to change your day to suit it.', 'jhumel' ),
	__( 'In your own accounts', 'jhumel' )          => __( 'It runs under your name, not mine. If we stop working together, you keep it.', 'jhumel' ),
	__( 'With a guide and the logins', 'jhumel' )   => __( 'You get a short guide in plain English, and every login it uses.', 'jhumel' ),
	__( 'Open to change', 'jhumel' )                => __( 'It can be changed later, by me or by someone else.', 'jhumel' ),
	__( 'No monthly fee to me', 'jhumel' )          => __( 'Monthly care is optional. Some automations have small running costs of their own, and I explain those before work starts.', 'jhumel' ),
);

$jhumel_steps = array(
	__( 'Show me the task', 'jhumel' )    => __( 'Walk me through how it’s done today, on a call or in a screen recording.', 'jhumel' ),
	__( 'Agree on a price', 'jhumel' )    => __( 'You get a written plan and a fixed price. If it isn’t worth automating, I’ll say so.', 'jhumel' ),
	__( 'Try it on real work', 'jhumel' ) => __( 'You test it before it takes over, and tell me what it gets wrong.', 'jhumel' ),
	__( 'Take it over', 'jhumel' )        => __( 'It starts doing the job, and you have the guide and the logins from day one.', 'jhumel' ),
);

$jhumel_questions = array(
	__( 'Will it replace my staff?', 'jhumel' )         => __( 'No. It takes the copying, sorting, and chasing, so your team has more time for customers and for work that needs judgement.', 'jhumel' ),
	__( 'What if it makes a mistake?', 'jhumel' )       => __( 'Sometimes it will, which is why a person approves anything important. Whatever it isn’t sure about waits for you, and you get a warning if a step fails. We also test it on your real work before it takes over.', 'jhumel' ),
	__( 'Do I need to be technical?', 'jhumel' )        => __( 'No. If you can answer an email, you can use it. You get a short guide, and I write it without jargon.', 'jhumel' ),
	__( 'Does it work with what I already use?', 'jhumel' ) => __( 'Usually. Most email, calendar, spreadsheet, and accounting apps can be connected, such as Gmail and Google Sheets. Tell me which ones you use and I’ll check before you pay anything.', 'jhumel' ),
	__( 'What does it cost to run?', 'jhumel' )         => __( 'It depends on the task. Some cost nothing extra. Others need a small subscription, or a small charge each time text is read or written. I list those costs in your plan, so you know them before you decide.', 'jhumel' ),
	__( 'How does working with someone in the Philippines work?', 'jhumel' ) => __( 'You deal directly with me, not an agency. I set my hours around your time zone and reply within one business day.', 'jhumel' ),
);
?>
<!-- wp:html -->
<section class="hero">
	<?php jhumel_print_window_light(); ?>
	<div class="wrap">
		<div class="hero__copy">
			<h1><?php esc_html_e( 'Stop doing the same admin work twice', 'jhumel' ); ?></h1>
			<p class="hero__lead"><?php esc_html_e( 'Small business automation, built around how you already work. Your team spends less time copying, sorting, and chasing, and you keep what I build.', 'jhumel' ); ?></p>
			<div class="actions">
				<a class="button" href="#contact"><?php esc_html_e( 'Start a project', 'jhumel' ); ?></a>
				<a class="link" href="#examples"><?php esc_html_e( 'See examples', 'jhumel' ); ?></a>
			</div>
			<p class="hero__note"><?php esc_html_e( 'From $400. You get a fixed price before I start.', 'jhumel' ); ?></p>
		</div>
		<div class="inbox" data-inbox>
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
			<p class="inbox__note"><?php esc_html_e( 'This is an example. The people in it are made up.', 'jhumel' ); ?></p>
		</div>
	</div>
</section>

<section class="section week">
	<div class="wrap">
		<h2><?php esc_html_e( 'Does this sound like your week?', 'jhumel' ); ?></h2>
		<ul>
			<?php foreach ( $jhumel_problems as $jhumel_problem ) : ?>
				<li><?php echo esc_html( $jhumel_problem ); ?></li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<section id="before-and-after" class="section change">
	<div class="wrap">
		<h2><?php esc_html_e( 'One quote request, before and after', 'jhumel' ); ?></h2>
		<div class="change__pair">
			<div>
				<h3><?php esc_html_e( 'By hand', 'jhumel' ); ?></h3>
				<ol>
					<?php foreach ( $jhumel_by_hand as $jhumel_step ) : ?>
						<li><?php echo esc_html( $jhumel_step ); ?></li>
					<?php endforeach; ?>
				</ol>
			</div>
			<div class="change__after">
				<h3><?php esc_html_e( 'With an automation', 'jhumel' ); ?></h3>
				<ol>
					<?php foreach ( $jhumel_automated as $jhumel_step ) : ?>
						<li><?php echo esc_html( $jhumel_step ); ?></li>
					<?php endforeach; ?>
				</ol>
			</div>
		</div>
		<div class="next-step">
			<p><?php esc_html_e( 'Which job would you hand over first?', 'jhumel' ); ?></p>
			<div class="actions">
				<a class="button" href="#contact"><?php esc_html_e( 'Start a project', 'jhumel' ); ?></a>
				<a class="link" href="#prices"><?php esc_html_e( 'See prices', 'jhumel' ); ?></a>
			</div>
		</div>
	</div>
</section>

<section id="what-you-get" class="section gains">
	<div class="wrap">
		<h2><?php esc_html_e( 'What you get', 'jhumel' ); ?></h2>
		<dl>
			<?php foreach ( $jhumel_benefits as $jhumel_title => $jhumel_text ) : ?>
				<div><dt><?php echo esc_html( $jhumel_title ); ?></dt><dd><?php echo esc_html( $jhumel_text ); ?></dd></div>
			<?php endforeach; ?>
		</dl>
	</div>
</section>

<section id="examples" class="section examples">
	<div class="wrap">
		<h2><?php esc_html_e( 'Four repetitive tasks, automated', 'jhumel' ); ?></h2>
		<p class="section__intro"><?php esc_html_e( 'These are examples of what I can build, not client results. Yours would fit how you already work.', 'jhumel' ); ?></p>
		<div class="stories">
			<?php foreach ( $jhumel_examples as $jhumel_name => $jhumel_example ) : ?>
				<div>
					<h3><?php echo esc_html( $jhumel_name ); ?></h3>
					<p><?php echo esc_html( $jhumel_example['story'] ); ?></p>
					<p class="stories__result"><?php echo esc_html( $jhumel_example['result'] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
		<div class="next-step">
			<p><?php esc_html_e( 'Is your task not here? Tell me how it’s done today, and I’ll tell you if it’s worth automating.', 'jhumel' ); ?></p>
			<div class="actions">
				<a class="button" href="#contact"><?php esc_html_e( 'Start a project', 'jhumel' ); ?></a>
			</div>
		</div>
	</div>
</section>

<section id="proof" class="section proof">
	<div class="wrap">
		<div>
			<h2><?php esc_html_e( 'See one working', 'jhumel' ); ?></h2>
			<p><?php esc_html_e( 'Lead Engine is my own demo project. Send it a test request and watch it get saved, marked, and answered with a draft in a few seconds.', 'jhumel' ); ?></p>
			<div class="actions">
				<a class="button" href="<?php echo esc_url( home_url( '/#demo' ) ); ?>"><?php esc_html_e( 'Try Lead Engine', 'jhumel' ); ?></a>
				<a class="link" href="<?php echo esc_url( jhumel_page_url( 'work/lead-engine', home_url( '/#lead-engine' ) ) ); ?>"><?php esc_html_e( 'How Lead Engine works', 'jhumel' ); ?></a>
			</div>
		</div>
		<div class="frame"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/case-reply.webp' ) ); ?>" alt="<?php esc_attr_e( 'A drafted reply in Lead Engine, ready for the owner to edit and send.', 'jhumel' ); ?>" width="1152" height="864" loading="lazy" decoding="async"></div>
	</div>
</section>

<section id="yours" class="section yours">
	<div class="wrap">
		<h2><?php esc_html_e( 'It’s yours to keep', 'jhumel' ); ?></h2>
		<dl>
			<?php foreach ( $jhumel_ownership as $jhumel_title => $jhumel_text ) : ?>
				<div><dt><?php echo esc_html( $jhumel_title ); ?></dt><dd><?php echo esc_html( $jhumel_text ); ?></dd></div>
			<?php endforeach; ?>
		</dl>
	</div>
</section>

<section id="how-it-works" class="section handover">
	<div class="wrap">
		<h2><?php esc_html_e( 'How it works', 'jhumel' ); ?></h2>
		<ol>
			<?php foreach ( $jhumel_steps as $jhumel_title => $jhumel_text ) : ?>
				<li><h3><?php echo esc_html( $jhumel_title ); ?></h3><p><?php echo esc_html( $jhumel_text ); ?></p></li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>

<section id="prices" class="section costs">
	<div class="wrap">
		<h2><?php esc_html_e( 'Prices', 'jhumel' ); ?></h2>
		<div>
			<dl>
				<div>
					<dt><?php esc_html_e( 'One automation', 'jhumel' ); ?></dt>
					<dd class="costs__price"><?php esc_html_e( 'from $400', 'jhumel' ); ?></dd>
					<dd><?php esc_html_e( 'One task, from start to finish, connected to the apps you use.', 'jhumel' ); ?></dd>
				</div>
				<div>
					<dt><?php esc_html_e( 'A full lead system', 'jhumel' ); ?></dt>
					<dd class="costs__price"><?php esc_html_e( 'from $2,500', 'jhumel' ); ?></dd>
					<dd><?php esc_html_e( 'A website, every request tracked in one list, and automatic follow-up.', 'jhumel' ); ?></dd>
				</div>
			</dl>
			<p><?php esc_html_e( 'You pay half to start and half before launch. Prices are in US dollars.', 'jhumel' ); ?></p>
			<div class="actions">
				<a class="button" href="#contact"><?php esc_html_e( 'Start a project', 'jhumel' ); ?></a>
			</div>
		</div>
	</div>
</section>

<section id="questions" class="section questions">
	<div class="wrap">
		<h2><?php esc_html_e( 'Questions people ask', 'jhumel' ); ?></h2>
		<div>
			<?php foreach ( $jhumel_questions as $jhumel_question => $jhumel_answer ) : ?>
				<details><summary><?php echo esc_html( $jhumel_question ); ?></summary><p><?php echo esc_html( $jhumel_answer ); ?></p></details>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php jhumel_print_contact( __( 'What does your team do by hand every week?', 'jhumel' ), __( 'Describe it the way you’d explain it to a new hire. I’ll tell you whether it’s worth automating, and what that would cost.', 'jhumel' ) ); ?>
<!-- /wp:html -->
