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

$jhumel_samples         = jhumel_samples();
$jhumel_featured_trade  = isset( $jhumel_samples[ $jhumel_shown_trade ] ) ? $jhumel_shown_trade : JHUMEL_DEFAULT_TRADE;
$jhumel_featured_sample = $jhumel_samples[ $jhumel_featured_trade ];
$jhumel_other_samples   = array_diff_key( $jhumel_samples, array( $jhumel_featured_trade => true ) );

$jhumel_pieces = array(
	array(
		'name'   => 'form',
		'image'  => 'sample-form.webp',
		'width'  => 640,
		'height' => 925,
		'alt'    => __( 'The sample site’s quote form, asking what is wrong with the roof.', 'jhumel' ),
		'title'  => __( 'Quote requests on your phone', 'jhumel' ),
		'text'   => __( 'Customers answer a few quick questions. You get an alert with their answers, so nothing gets lost in calls and texts.', 'jhumel' ),
	),
	array(
		'name'   => 'call',
		'image'  => 'sample-call.webp',
		'width'  => 750,
		'height' => 1320,
		'alt'    => __( 'The sample site on a phone, with an orange call button at the bottom of the screen.', 'jhumel' ),
		'title'  => __( 'One tap to call you', 'jhumel' ),
		'text'   => __( 'The call button stays at the bottom of the screen the whole time.', 'jhumel' ),
	),
	array(
		'name'   => 'work',
		'image'  => 'sample-work.webp',
		'width'  => 1400,
		'height' => 587,
		'alt'    => __( 'The sample site’s two main services, each with a job photo: roof repair and new roofs.', 'jhumel' ),
		'title'  => __( 'Your work and your reviews, easy to see', 'jhumel' ),
		'text'   => __( 'Photos of your real jobs, and a place for your real customer reviews, right on the page.', 'jhumel' ),
	),
	array(
		'name'   => 'area',
		'image'  => 'sample-area.webp',
		'width'  => 1000,
		'height' => 546,
		'alt'    => __( 'The sample site’s list of the towns the company serves.', 'jhumel' ),
		'title'  => __( 'Easier to find nearby', 'jhumel' ),
		'text'   => __( 'Your site says where you work. With the Main package I also set up your Google Business Profile, the listing people see on Google and Maps.', 'jhumel' ),
	),
);

$jhumel_steps = array(
	__( 'A quick call', 'jhumel' )                 => __( 'You tell me about your business and what you want more of.', 'jhumel' ),
	__( 'You see it and give feedback', 'jhumel' ) => __( 'You open your new site on your own phone and tell me what to change.', 'jhumel' ),
	__( 'We launch', 'jhumel' )                    => __( 'Your site goes live, and it’s yours.', 'jhumel' ),
);

$jhumel_promises = array(
	__( 'The price is agreed first', 'jhumel' )           => __( 'You get a plan and a price in writing before any work starts.', 'jhumel' ),
	__( 'You see it before you finish paying', 'jhumel' ) => __( 'The second half is due before launch, once you’ve seen your site and given feedback.', 'jhumel' ),
	__( 'It belongs to you', 'jhumel' )                   => __( 'The website, the code, and the domain are yours.', 'jhumel' ),
	__( 'You get an answer', 'jhumel' )                   => __( 'You talk to the person building your site, and hear back within one business day.', 'jhumel' ),
);

$jhumel_questions = array(
	__( 'Do I own it?', 'jhumel' )                 => __( 'Yes. The website, the code, and the domain are yours.', 'jhumel' ),
	__( 'What do you need from me?', 'jhumel' )    => __( 'Photos of your work and the details of your business: what you do, where you work, and how customers reach you.', 'jhumel' ),
	__( 'Is the monthly fee required?', 'jhumel' ) => __( 'No. Monthly care is optional. It’s $79 a month and covers hosting, backups, and small edits. Without it, you look after those yourself.', 'jhumel' ),
	__( 'How does working with someone in the Philippines work?', 'jhumel' ) => __( 'You deal directly with me, not an agency. I set my hours around your time zone and reply within one business day. Prices are in US dollars.', 'jhumel' ),
	__( 'Can it be changed later?', 'jhumel' )     => __( 'Yes. Small edits are part of monthly care. For anything bigger, I give you a price before I start.', 'jhumel' ),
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
				<a class="button" href="#free-plan"><?php esc_html_e( 'Get a free plan', 'jhumel' ); ?></a>
				<a class="link" href="#sample"><?php esc_html_e( 'See sample sites', 'jhumel' ); ?></a>
			</div>
			<p class="hero__note"><?php esc_html_e( 'From $900. Ready 2 weeks after I have your photos and details.', 'jhumel' ); ?></p>
		</div>
		<div class="stage">
			<div class="stage__side">
				<div class="stage__card">
					<p class="stage__title" id="trade-title"><?php esc_html_e( 'What’s your trade?', 'jhumel' ); ?></p>
					<nav class="trades" aria-labelledby="trade-title">
						<?php foreach ( jhumel_trades() as $jhumel_key => $jhumel_trade ) : ?>
							<a href="<?php echo esc_url( add_query_arg( 'trade', $jhumel_key, get_permalink() ) ); ?>"<?php echo $jhumel_key === $jhumel_shown_trade ? ' aria-current="true"' : ''; ?> data-trade="<?php echo esc_attr( wp_json_encode( $jhumel_trade + array( 'lead' => jhumel_local_business_lead( $jhumel_key ) ) ) ); ?>"><?php echo esc_html( $jhumel_trade['name'] ); ?></a>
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

<section class="section troubles">
	<div class="wrap">
		<h2><?php esc_html_e( 'Sound familiar?', 'jhumel' ); ?></h2>
		<ul>
			<li><?php esc_html_e( 'People can’t find you online.', 'jhumel' ); ?></li>
			<li><?php esc_html_e( 'Quote requests get lost in calls and texts.', 'jhumel' ); ?></li>
			<li><?php esc_html_e( 'Your good reviews are hard to see.', 'jhumel' ); ?></li>
		</ul>
	</div>
</section>

<section id="what-you-get" class="section pieces">
	<div class="wrap">
		<h2><?php esc_html_e( 'Here’s what you get', 'jhumel' ); ?></h2>
		<p class="section__intro"><?php esc_html_e( 'These are real pieces of a sample site for a roofer. Yours is built around your trade, with your name, your photos, and your colors.', 'jhumel' ); ?></p>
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
	</div>
</section>

<section id="sample" class="section sample">
	<?php jhumel_print_window_light(); ?>
	<div class="wrap">
		<div class="sample__text">
			<h2><?php esc_html_e( 'Try one like a customer would', 'jhumel' ); ?></h2>
			<div>
				<p><?php esc_html_e( 'Three complete sites for made-up companies. Open one on your phone, ask for a quote, and see the alert the owner gets.', 'jhumel' ); ?></p>
				<a class="button" href="<?php echo esc_url( jhumel_page_url( "samples/{$jhumel_featured_trade}", '#sample' ) ); ?>"><?php /* translators: %s: trade, such as "Roofing". */ printf( esc_html__( 'Open the %s site', 'jhumel' ), esc_html( strtolower( $jhumel_featured_sample['name'] ) ) ); ?></a>
			</div>
		</div>
		<div class="sample__screens">
			<div class="frame"><img src="<?php echo esc_url( jhumel_sample_image( $jhumel_featured_trade, 'desktop' ) ); ?>" alt="<?php echo esc_attr( $jhumel_featured_sample['desktop_alt'] ); ?>" width="1600" height="1000" loading="lazy" decoding="async"></div>
			<div class="phone"><div class="phone__screen"><img src="<?php echo esc_url( jhumel_sample_image( $jhumel_featured_trade, 'phone' ) ); ?>" alt="<?php echo esc_attr( $jhumel_featured_sample['phone_alt'] ); ?>" width="600" height="1232" loading="lazy" decoding="async"></div></div>
		</div>
		<div class="sample__others">
			<?php foreach ( $jhumel_other_samples as $jhumel_key => $jhumel_sample ) : ?>
				<a href="<?php echo esc_url( jhumel_page_url( "samples/{$jhumel_key}", '#sample' ) ); ?>">
					<span class="frame"><img src="<?php echo esc_url( jhumel_sample_image( $jhumel_key, 'desktop' ) ); ?>" alt="" width="1600" height="1000" loading="lazy" decoding="async"></span>
					<span class="sample__name"><?php /* translators: %s: trade, such as "Roofing". */ printf( esc_html__( '%s site', 'jhumel' ), esc_html( $jhumel_sample['name'] ) ); ?></span>
				</a>
			<?php endforeach; ?>
		</div>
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

<section id="prices" class="section prices">
	<div class="wrap">
		<h2><?php esc_html_e( 'Prices', 'jhumel' ); ?></h2>
		<?php jhumel_print_website_prices( '#free-plan' ); ?>
	</div>
</section>

<section id="promises" class="section promises">
	<div class="wrap">
		<h2><?php esc_html_e( 'What you can count on', 'jhumel' ); ?></h2>
		<dl>
			<?php foreach ( $jhumel_promises as $jhumel_title => $jhumel_text ) : ?>
				<div><dt><?php echo esc_html( $jhumel_title ); ?></dt><dd><?php echo esc_html( $jhumel_text ); ?></dd></div>
			<?php endforeach; ?>
		</dl>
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
		</div>
		<div class="form-card">
			<?php
			echo do_shortcode( '[quote_form organization="jhumel" type="plan" success_message="Your request is in. I read every one myself and will reply within one business day."]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- the shortcode escapes its own output.
			?>
		</div>
	</div>
</section>
<!-- /wp:html -->
