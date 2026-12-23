<?php
/**
 * Title: Local business page
 * Slug: jhumel/local-business
 * Categories: jhumel
 * Inserter: no
 *
 * For roofers, pressure washers, window cleaners, and other local service businesses who open an emailed link on a phone: what they get, what
 * it costs, and a form for a free plan. The pictures are screenshots of the sample site, not of client work.
 *
 * @package Jhumel
 */

$jhumel_chosen_trade = jhumel_chosen_trade();
$jhumel_shown_trade  = $jhumel_chosen_trade ?? JHUMEL_DEFAULT_TRADE;
$jhumel_example      = jhumel_trades()[ $jhumel_shown_trade ];
$jhumel_sample_link  = jhumel_sample_link( $jhumel_chosen_trade );

// The visitor's own trade comes first.
$jhumel_samples = array_merge( array_intersect_key( jhumel_samples(), array( $jhumel_shown_trade => true ) ), jhumel_samples() );

$jhumel_pieces = array(
	array(
		'name'   => 'form',
		'image'  => 'sample-form.webp',
		'width'  => 638,
		'height' => 966,
		'alt'    => __( 'A sample quote form asking what needs cleaning, with four answers to tap.', 'jhumel' ),
		'title'  => __( 'Quote requests get lost in calls and texts', 'jhumel' ),
		'text'   => __( 'Customers answer a few quick questions, and you get an alert with their answers. Every request is in one place.', 'jhumel' ),
	),
	array(
		'name'   => 'call',
		'image'  => 'sample-call.webp',
		'width'  => 750,
		'height' => 1320,
		'alt'    => __( 'A sample site on a phone, with a call button at the bottom of the screen.', 'jhumel' ),
		'title'  => __( 'People look, then call someone else', 'jhumel' ),
		'text'   => __( 'The call button stays at the bottom of their screen the whole time. One tap and your phone rings.', 'jhumel' ),
	),
	array(
		'name'   => 'work',
		'image'  => 'sample-work.webp',
		'width'  => 1400,
		'height' => 587,
		'alt'    => __( 'Two services on a sample roofing site, each with a job photo.', 'jhumel' ),
		'title'  => __( 'Your good work is hard to see', 'jhumel' ),
		'text'   => __( 'Photos of your real jobs go right on the page, with a place for your real customer reviews.', 'jhumel' ),
	),
	array(
		'name'   => 'area',
		'image'  => 'sample-area.webp',
		'width'  => 1120,
		'height' => 436,
		'alt'    => __( 'The towns a sample window cleaning company serves, beside a photo of a house.', 'jhumel' ),
		'title'  => __( 'People nearby can’t find you', 'jhumel' ),
		'text'   => __( 'Your site says where you work. With the Main package I also set up your Google Business Profile, the listing people see on Google and Maps.', 'jhumel' ),
	),
);

$jhumel_custom_examples = array(
	__( 'Customers book their own time', 'jhumel' )  => __( 'They pick an open slot, and it lands on your calendar.', 'jhumel' ),
	__( 'Customers pay online', 'jhumel' )           => __( 'Send an invoice they can pay by card from their phone.', 'jhumel' ),
	__( 'A login for customers or staff', 'jhumel' ) => __( 'Each person sees their own jobs, files, or orders.', 'jhumel' ),
	__( 'Something only you do', 'jhumel' )          => __( 'A price calculator, a special form, or a link to an app you already use.', 'jhumel' ),
);

$jhumel_steps = array(
	__( 'A quick call', 'jhumel' )                 => __( 'Tell me about your business and what you want more of.', 'jhumel' ),
	__( 'A plan and a price', 'jhumel' )           => __( 'You get both in writing before any work starts.', 'jhumel' ),
	__( 'You see it and give feedback', 'jhumel' ) => __( 'Open your new site on your own phone and tell me what to change. The second half is due only after that, before launch.', 'jhumel' ),
	__( 'We launch', 'jhumel' )                    => __( 'Your site goes live. The website, the code, and the domain are yours.', 'jhumel' ),
);

$jhumel_questions = array(
	__( 'What is in the free plan?', 'jhumel' )    => __( 'A short written reply for your business: what I’d build, the pages it needs, how customers would reach you, and what it would cost. The website itself is not free. If you don’t want to go ahead, you owe nothing.', 'jhumel' ),
	__( 'What do you need from me?', 'jhumel' )    => __( 'Photos of your work and the details of your business: what you do, where you work, and how customers reach you.', 'jhumel' ),
	__( 'Is the monthly fee required?', 'jhumel' ) => __( 'No. Without monthly care, you look after the hosting, backups, and edits yourself.', 'jhumel' ),
	__( 'Can it be changed later?', 'jhumel' )     => __( 'Yes. Small edits are part of monthly care. For anything bigger, I give you a price before I start.', 'jhumel' ),
	__( 'How does working with someone in the Philippines work?', 'jhumel' ) => __( 'You deal directly with me, the person building your site, not an agency. I set my hours around your time zone and reply within one business day.', 'jhumel' ),
);
?>
<!-- wp:html -->
<section class="hero" data-phone-story>
	<?php jhumel_print_window_light(); ?>
	<div class="wrap">
		<div class="hero__copy">
			<h1><?php esc_html_e( 'A website that gets your phone ringing.', 'jhumel' ); ?></h1>
			<p class="hero__lead" data-role="lead"><?php echo esc_html( jhumel_local_business_lead( $jhumel_chosen_trade ) ); ?></p>
			<div class="actions">
				<a class="button" href="<?php echo esc_url( $jhumel_sample_link['url'] ); ?>" data-role="sample-link"><?php echo esc_html( $jhumel_sample_link['label'] ); ?></a>
				<a class="link" href="#free-plan"><?php esc_html_e( 'Get a free plan', 'jhumel' ); ?></a>
			</div>
			<p class="hero__note"><?php esc_html_e( 'From $900. Ready 2 weeks after I have your photos and details.', 'jhumel' ); ?></p>
		</div>
		<div class="stage">
			<div class="stage__side">
				<div class="stage__card">
					<p class="stage__title" id="trade-title"><?php esc_html_e( 'What’s your trade?', 'jhumel' ); ?></p>
					<nav class="trades" aria-labelledby="trade-title">
						<?php foreach ( jhumel_trades() as $jhumel_key => $jhumel_trade ) : ?>
							<a href="<?php echo esc_url( add_query_arg( 'trade', $jhumel_key, get_permalink() ) ); ?>"<?php echo $jhumel_key === $jhumel_shown_trade ? ' aria-current="true"' : ''; ?> data-trade="<?php echo esc_attr( wp_json_encode( $jhumel_trade + array(
								'lead'   => jhumel_local_business_lead( $jhumel_key ),
								'sample' => jhumel_sample_link( $jhumel_key ),
							) ) ); ?>"><?php echo esc_html( $jhumel_trade['name'] ); ?></a>
						<?php endforeach; ?>
					</nav>
				</div>
				<p class="stage__note"><?php esc_html_e( 'Not listed? It works the same way.', 'jhumel' ); ?> <button class="link" type="button" data-role="replay" data-needs-script><?php esc_html_e( 'Play it again', 'jhumel' ); ?></button></p>
				<p class="visually-hidden" role="status" data-role="status"></p>
			</div>
			<p class="visually-hidden"><?php esc_html_e( 'An example: a customer named Maria fills in a quote form on her phone, and the owner’s phone shows the request with a button to call her.', 'jhumel' ); ?></p>
			<div class="phone" aria-hidden="true">
				<div class="phone__screen phone__screen--lock">
					<span class="phone__camera"></span>
					<p class="phone__clock"><span><?php esc_html_e( 'Tuesday', 'jhumel' ); ?></span><b>10:42</b></p>
					<?php jhumel_print_phone_alert( __( 'New quote request', 'jhumel' ), $jhumel_example['alert'], __( 'Call Maria', 'jhumel' ) ); ?>
					<div class="story__site">
						<p class="story__brand"><?php esc_html_e( 'Your business', 'jhumel' ); ?></p>
						<p class="story__title"><?php esc_html_e( 'Get a free quote', 'jhumel' ); ?></p>
						<p class="story__field"><?php esc_html_e( 'Name', 'jhumel' ); ?><b data-story-answer><?php esc_html_e( 'Maria', 'jhumel' ); ?></b></p>
						<p class="story__field"><?php esc_html_e( 'Place', 'jhumel' ); ?><b data-story-answer="place"><?php echo esc_html( $jhumel_example['place'] ); ?></b></p>
						<p class="story__field"><?php esc_html_e( 'Job', 'jhumel' ); ?><b data-story-answer="job"><?php echo esc_html( $jhumel_example['job'] ); ?></b></p>
						<p class="story__send"><?php esc_html_e( 'Send my request', 'jhumel' ); ?></p>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<section id="sample" class="section sample">
	<div class="wrap">
		<h2><?php esc_html_e( 'Try one like a customer would', 'jhumel' ); ?></h2>
		<p class="section__intro"><?php esc_html_e( 'Three complete sites for made-up companies. Open one, ask for a quote, and see the alert the owner gets.', 'jhumel' ); ?></p>
		<ul class="samples">
			<?php foreach ( $jhumel_samples as $jhumel_key => $jhumel_sample ) : ?>
				<li>
					<a href="<?php echo esc_url( jhumel_page_url( "samples/{$jhumel_key}", '#sample' ) ); ?>">
						<span class="samples__screens">
							<span class="frame"><img src="<?php echo esc_url( jhumel_sample_image( $jhumel_key, 'desktop-small' ) ); ?>" alt="" width="800" height="500" loading="lazy" decoding="async"></span>
							<span class="phone"><span class="phone__screen"><img src="<?php echo esc_url( jhumel_sample_image( $jhumel_key, 'phone-small' ) ); ?>" alt="" width="300" height="616" loading="lazy" decoding="async"></span></span>
						</span>
						<span class="samples__name"><?php echo esc_html( $jhumel_sample['open_label'] ); ?></span>
					</a>
					<p><?php echo esc_html( $jhumel_sample['feature'] ); ?></p>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<section id="what-you-get" class="section pieces">
	<div class="wrap">
		<h2><?php esc_html_e( 'What your site fixes', 'jhumel' ); ?></h2>
		<p class="section__intro"><?php esc_html_e( 'The pictures are from the sample sites. Yours would have your name, your photos, and your colors.', 'jhumel' ); ?></p>
		<div class="pieces__grid">
			<?php foreach ( $jhumel_pieces as $jhumel_piece ) : ?>
				<article class="piece piece--<?php echo esc_attr( $jhumel_piece['name'] ); ?>">
					<div class="piece__picture"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/' . $jhumel_piece['image'] ) ); ?>" alt="<?php echo esc_attr( $jhumel_piece['alt'] ); ?>" width="<?php echo (int) $jhumel_piece['width']; ?>" height="<?php echo (int) $jhumel_piece['height']; ?>" loading="lazy" decoding="async"></div>
					<div>
						<h3><?php echo esc_html( $jhumel_piece['title'] ); ?></h3>
						<p><?php echo esc_html( $jhumel_piece['text'] ); ?></p>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
		<div class="next-step">
			<p><?php esc_html_e( 'See what this would look like for your business. The plan is free.', 'jhumel' ); ?></p>
			<div class="actions">
				<a class="button" href="#free-plan"><?php esc_html_e( 'Get a free plan', 'jhumel' ); ?></a>
				<a class="link" href="#prices"><?php esc_html_e( 'See prices', 'jhumel' ); ?></a>
			</div>
		</div>
	</div>
</section>

<section id="prices" class="section prices">
	<div class="wrap">
		<h2><?php esc_html_e( 'Prices', 'jhumel' ); ?></h2>
		<?php jhumel_print_website_prices( '#free-plan' ); ?>
	</div>
</section>

<section id="custom" class="section custom">
	<div class="wrap">
		<div>
			<h2><?php esc_html_e( 'Need something custom?', 'jhumel' ); ?></h2>
			<p class="section__intro"><?php esc_html_e( 'If the packages don’t fit, I design and build the site around your idea, for any kind of business. You get a written plan and a fixed price before any work starts.', 'jhumel' ); ?></p>
			<div class="actions">
				<a class="button" href="<?php echo esc_url( home_url( '/#contact' ) ); ?>"><?php esc_html_e( 'Start a project', 'jhumel' ); ?></a>
				<a class="link" href="<?php echo esc_url( jhumel_page_url( 'work/serviceops', home_url( '/#serviceops' ) ) ); ?>"><?php esc_html_e( 'See my demo booking app', 'jhumel' ); ?></a>
			</div>
		</div>
		<dl>
			<?php foreach ( $jhumel_custom_examples as $jhumel_title => $jhumel_text ) : ?>
				<div><dt><?php echo esc_html( $jhumel_title ); ?></dt><dd><?php echo esc_html( $jhumel_text ); ?></dd></div>
			<?php endforeach; ?>
		</dl>
	</div>
</section>

<section id="how-it-works" class="section stages">
	<div class="wrap">
		<h2><?php esc_html_e( 'How it works', 'jhumel' ); ?></h2>
		<ol>
			<?php foreach ( $jhumel_steps as $jhumel_title => $jhumel_text ) : ?>
				<li><h3><?php echo esc_html( $jhumel_title ); ?></h3><p><?php echo esc_html( $jhumel_text ); ?></p></li>
			<?php endforeach; ?>
		</ol>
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

<section id="free-plan" class="section plan">
	<?php jhumel_print_window_light(); ?>
	<div class="wrap">
		<div>
			<h2><?php esc_html_e( 'Get a free plan', 'jhumel' ); ?></h2>
			<p class="section__intro"><?php esc_html_e( 'Tell me about your business. I’ll write back with what I’d build for you and what it would cost. No charge.', 'jhumel' ); ?></p>
			<?php jhumel_print_contact_details(); ?>
		</div>
		<div class="form-card">
			<?php
			echo do_shortcode( '[quote_form organization="jhumel" type="plan" success_message="Your request is in. I read every one myself and will reply within one business day."]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- the shortcode escapes its own output.
			?>
		</div>
	</div>
</section>
<!-- /wp:html -->
