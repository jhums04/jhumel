<?php
/**
 * Title: Automation page
 * Slug: jhumel/automation
 * Categories: jhumel
 * Inserter: no
 *
 * For small business owners and teams who want to hire someone to automate their work. The automations are examples
 * of what can be built, not client results, and the page says so.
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
	__( 'You type the same details into two apps.', 'jhumel' )          => __( 'You type them once. The other app fills itself in.', 'jhumel' ),
	__( 'New customers wait until someone checks the inbox.', 'jhumel' ) => __( 'Your phone tells you, and a reply is ready to check and send.', 'jhumel' ),
	__( 'Follow-ups depend on somebody remembering.', 'jhumel' )        => __( 'Each morning you get a short list of who is still waiting.', 'jhumel' ),
	__( 'You learn something broke when a customer complains.', 'jhumel' ) => __( 'If a step fails, an alert says which one, so it can be fixed.', 'jhumel' ),
);

$jhumel_examples = array(
	array(
		'name'  => __( 'Inbox sorting', 'jhumel' ),
		'steps' => array(
			__( 'An email arrives', 'jhumel' ),
			__( 'It’s read and sorted: a new customer, a bill, a question, or junk', 'jhumel' ),
			__( 'Simple questions get a drafted answer', 'jhumel' ),
			__( 'You only see the ones that need you', 'jhumel' ),
		),
	),
	array(
		'name'  => __( 'Invoice entry', 'jhumel' ),
		'steps' => array(
			__( 'A supplier emails you an invoice', 'jhumel' ),
			__( 'The number, date, and total are read from the file', 'jhumel' ),
			__( 'They’re added to your books or spreadsheet', 'jhumel' ),
			__( 'Anything that looks wrong waits for you to check', 'jhumel' ),
		),
	),
	array(
		'name'  => __( 'Lead follow-up', 'jhumel' ),
		'steps' => array(
			__( 'Someone asks for a quote', 'jhumel' ),
			__( 'They’re saved to your list, and your phone tells you', 'jhumel' ),
			__( 'A few quiet days later, a follow-up is drafted', 'jhumel' ),
			__( 'You press send, or let it go', 'jhumel' ),
		),
	),
	array(
		'name'  => __( 'Booking reminders', 'jhumel' ),
		'steps' => array(
			__( 'A job goes on your calendar', 'jhumel' ),
			__( 'The customer gets a reminder the day before', 'jhumel' ),
			__( 'They confirm, or ask for another time', 'jhumel' ),
			__( 'You hear about the changes, not the yeses', 'jhumel' ),
		),
	),
);

$jhumel_steps = array(
	__( 'Show me the task', 'jhumel' )    => __( 'Walk me through how it’s done today, on a call or in a screen recording.', 'jhumel' ),
	__( 'Agree on a price', 'jhumel' )    => __( 'You get a written plan and a fixed price. If it isn’t worth automating, I’ll say so.', 'jhumel' ),
	__( 'Try it on real work', 'jhumel' ) => __( 'You test it before it takes over, and tell me what it gets wrong.', 'jhumel' ),
	__( 'Take it over', 'jhumel' )        => __( 'It’s handed over in your name, with the logins and a short guide.', 'jhumel' ),
);

$jhumel_questions = array(
	__( 'What is n8n?', 'jhumel' )                        => __( 'It’s a tool that connects the apps you already use and runs the steps between them. You can see every step on one screen, so your automation isn’t a mystery that only I understand.', 'jhumel' ),
	__( 'Will it work with the tools I have?', 'jhumel' ) => __( 'Usually. Most email, calendar, spreadsheet, and accounting tools can be connected. Tell me which ones you use and I’ll check before you pay anything.', 'jhumel' ),
	__( 'Will it send things without asking me?', 'jhumel' ) => __( 'Only if you want it to. I usually have it write a draft that you check and send yourself.', 'jhumel' ),
	__( 'What does it cost to run?', 'jhumel' )           => __( 'n8n needs a server or a subscription, and tools that read or write text charge a little for each use. I’ll list those costs in the plan, so you know them before you decide.', 'jhumel' ),
	__( 'Who owns it?', 'jhumel' )                        => __( 'You do. It’s set up in your name, and another n8n developer could take it over.', 'jhumel' ),
	__( 'How does hiring an n8n freelancer in the Philippines work?', 'jhumel' ) => __( 'You deal directly with me, not an agency. I set my hours around your time zone and reply within one business day. You pay half to start and half before launch, in US dollars.', 'jhumel' ),
);
?>
<!-- wp:html -->
<section class="hero">
	<?php jhumel_print_window_light(); ?>
	<div class="wrap">
		<div class="hero__copy">
			<h1><?php esc_html_e( 'An n8n automation developer for small businesses', 'jhumel' ); ?></h1>
			<p class="hero__lead"><?php esc_html_e( 'I take the work your team repeats every week and make it run by itself.', 'jhumel' ); ?></p>
			<div class="actions">
				<a class="button" href="#contact"><?php esc_html_e( 'Tell me what to automate', 'jhumel' ); ?></a>
				<a class="link" href="#examples"><?php esc_html_e( 'See examples', 'jhumel' ); ?></a>
			</div>
			<p class="hero__note"><?php esc_html_e( 'From $400, at a price fixed before I start.', 'jhumel' ); ?></p>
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

<section class="section by-hand">
	<div class="wrap">
		<h2><?php esc_html_e( 'What changes when it runs itself', 'jhumel' ); ?></h2>
		<dl>
			<?php foreach ( $jhumel_problems as $jhumel_today => $jhumel_after ) : ?>
				<div><dt><?php echo esc_html( $jhumel_today ); ?></dt><dd><?php echo esc_html( $jhumel_after ); ?></dd></div>
			<?php endforeach; ?>
		</dl>
	</div>
</section>

<section id="examples" class="section examples">
	<div class="wrap">
		<h2><?php esc_html_e( 'Four automations I can build for you', 'jhumel' ); ?></h2>
		<p class="section__intro"><?php esc_html_e( 'These are examples, not client projects. Yours would fit how you already work.', 'jhumel' ); ?></p>
		<div class="flows">
			<?php array_map( 'jhumel_print_flow', $jhumel_examples ); ?>
		</div>
	</div>
</section>

<section id="proof" class="section proof">
	<div class="wrap">
		<div>
			<h2><?php esc_html_e( 'See one running', 'jhumel' ); ?></h2>
			<p><?php esc_html_e( 'Lead Engine is my own demo project, and n8n does the work inside it. Send a test request and it’s saved, scored, and answered with a draft in a few seconds.', 'jhumel' ); ?></p>
			<div class="actions">
				<a class="button" href="<?php echo esc_url( home_url( '/#lead-engine' ) ); ?>"><?php esc_html_e( 'Try Lead Engine', 'jhumel' ); ?></a>
				<a class="link" href="<?php echo esc_url( jhumel_page_url( 'work/lead-engine', home_url( '/#case-study' ) ) ); ?>"><?php esc_html_e( 'How it works', 'jhumel' ); ?></a>
			</div>
		</div>
		<div class="frame"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/case-request.webp' ) ); ?>" alt="<?php esc_attr_e( 'A request in Lead Engine, marked medium, with a sentence saying why.', 'jhumel' ); ?>" width="1152" height="864" loading="lazy" decoding="async"></div>
	</div>
</section>

<section id="how-i-work" class="section handover">
	<div class="wrap">
		<h2><?php esc_html_e( 'How I work', 'jhumel' ); ?></h2>
		<ol>
			<?php foreach ( $jhumel_steps as $jhumel_title => $jhumel_text ) : ?>
				<li><h3><?php echo esc_html( $jhumel_title ); ?></h3><p><?php echo esc_html( $jhumel_text ); ?></p></li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>

<section id="prices" class="section costs">
	<div class="wrap">
		<h2><?php esc_html_e( 'What it costs', 'jhumel' ); ?></h2>
		<div>
			<dl>
				<div>
					<dt><?php esc_html_e( 'One automation', 'jhumel' ); ?></dt>
					<dd class="costs__price"><?php esc_html_e( 'from $400', 'jhumel' ); ?></dd>
					<dd><?php esc_html_e( 'One task, from start to finish, connected to the tools you use.', 'jhumel' ); ?></dd>
				</div>
				<div>
					<dt><?php esc_html_e( 'A full lead system', 'jhumel' ); ?></dt>
					<dd class="costs__price"><?php esc_html_e( 'from $2,500', 'jhumel' ); ?></dd>
					<dd><?php esc_html_e( 'A website, every request tracked in one list, and automatic follow-up.', 'jhumel' ); ?></dd>
				</div>
			</dl>
			<p><?php esc_html_e( 'You pay half to start and half before launch. Prices are in US dollars.', 'jhumel' ); ?></p>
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

<?php jhumel_print_contact( __( 'What do you do by hand every week?', 'jhumel' ), __( 'Describe it the way you’d explain it to a new hire. I’ll tell you if it can run by itself, and what that would cost.', 'jhumel' ) ); ?>
<!-- /wp:html -->
