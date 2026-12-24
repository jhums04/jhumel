<?php
/**
 * Title: Local business page
 * Slug: jhumel/local-business
 * Categories: jhumel
 * Inserter: no
 *
 * For roofers, pressure washers, window cleaners, and other local service businesses who open an emailed link on a phone:
 * samples to try, what it costs, and a form for a free plan.
 *
 * @package Jhumel
 */

use QuoteForm\Catalog;

$jhumel_chosen_trade = jhumel_chosen_trade();
$jhumel_shown_trade  = $jhumel_chosen_trade ?? JHUMEL_DEFAULT_TRADE;
$jhumel_example      = jhumel_trades()[ $jhumel_shown_trade ];
$jhumel_sample_link  = jhumel_sample_link( $jhumel_chosen_trade );

$jhumel_questions = array(
	__( 'What’s in the free plan?', 'jhumel' )            => __( 'A short email with the pages or features I’d start with, how people would contact you and an estimated cost. A detailed map of a larger operation is scoped separately.', 'jhumel' ),
	__( 'What do you need from me?', 'jhumel' )           => __( 'Your services, working area, business details, photos and an invitation to any accounts I need.', 'jhumel' ),
	__( 'Do I need monthly care?', 'jhumel' )             => __( 'No. You can handle hosting, backups and edits yourself.', 'jhumel' ),
	__( 'Can I change things later?', 'jhumel' )          => __( 'Yes. Care covers up to 30 minutes of small edits each month. I’ll price larger changes before I start.', 'jhumel' ),
	__( 'How will I work with you from the US?', 'jhumel' ) => __( 'I’m in the Philippines. You’ll email me directly. I’ll send a preview you can check on your own time and arrange a call if it helps.', 'jhumel' ),
);
?>
<!-- wp:html -->
<section class="hero" data-phone-story>
	<?php jhumel_print_window_light(); ?>
	<div class="wrap">
		<div class="hero__copy">
			<h1><?php esc_html_e( 'A website that makes it easy to ask for a quote.', 'jhumel' ); ?></h1>
			<p class="hero__lead"><?php esc_html_e( 'I build websites for roofers, pressure washers and window cleaners. Homeowners can check your service area, see your work and ask for a price from their phone.', 'jhumel' ); ?></p>
			<div class="actions">
				<a class="button" href="#free-plan"><?php esc_html_e( 'Get a free plan', 'jhumel' ); ?></a>
				<a class="link" href="<?php echo esc_url( $jhumel_sample_link['url'] ); ?>" data-role="sample-link"><?php echo esc_html( $jhumel_sample_link['label'] ); ?></a>
			</div>
			<p class="hero__note"><?php /* translators: 1: starting price, 2: how long it takes and what I need first. */ echo esc_html( sprintf( __( 'Websites from %1$s. %2$s', 'jhumel' ), Catalog::amount( 'starter' ), Catalog::load()['prerequisites']['website'] ) ); ?></p>
		</div>
		<div class="stage">
			<div class="stage__side">
				<div class="stage__card">
					<p class="stage__title" id="trade-title"><?php esc_html_e( 'What’s your trade?', 'jhumel' ); ?></p>
					<nav class="trades" aria-labelledby="trade-title">
						<?php foreach ( jhumel_trades() as $jhumel_key => $jhumel_trade ) : ?>
							<a href="<?php echo esc_url( add_query_arg( 'trade', $jhumel_key, get_permalink() ) ); ?>"<?php echo $jhumel_key === $jhumel_shown_trade ? ' aria-current="true"' : ''; ?> data-trade-key="<?php echo esc_attr( $jhumel_key ); ?>" data-trade="<?php echo esc_attr( wp_json_encode( $jhumel_trade + array(
								'sample'    => jhumel_sample_link( $jhumel_key ),
								'planTitle' => jhumel_plan_title( $jhumel_key ),
							) ) ); ?>"><?php echo esc_html( $jhumel_trade['name'] ); ?></a>
						<?php endforeach; ?>
					</nav>
				</div>
				<p class="stage__note"><?php esc_html_e( 'Not listed? It works the same way.', 'jhumel' ); ?> <button class="link" type="button" data-role="replay" data-needs-script><?php esc_html_e( 'Replay the example', 'jhumel' ); ?></button></p>
				<p class="visually-hidden" role="status" data-role="status"></p>
			</div>
			<p class="visually-hidden"><?php esc_html_e( 'An example: a customer named Maria fills in a quote form on her phone, and the owner’s phone shows the request.', 'jhumel' ); ?></p>
			<div class="phone" aria-hidden="true">
				<div class="phone__screen phone__screen--lock">
					<span class="phone__camera"></span>
					<p class="phone__clock"><span><?php esc_html_e( 'Tuesday', 'jhumel' ); ?></span><b>10:42</b></p>
					<?php jhumel_print_phone_alert( $jhumel_example['alert'] ); ?>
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
		<?php jhumel_print_old_anchors( array( 'what-you-get' ) ); ?>
		<h2><?php esc_html_e( 'Try a site like yours.', 'jhumel' ); ?></h2>
		<p class="section__intro"><?php esc_html_e( 'These are examples I built for fictional companies. Your site would use your own service area, photos and reviews.', 'jhumel' ); ?></p>
		<?php jhumel_print_sample_list( $jhumel_chosen_trade, 'action' ); ?>
	</div>
</section>

<section id="prices" class="section prices">
	<div class="wrap">
		<h2><?php esc_html_e( 'Choose what happens after a homeowner visits.', 'jhumel' ); ?></h2>
		<?php jhumel_print_website_prices( $jhumel_chosen_trade ); ?>
		<p class="prices__more"><a class="link" href="<?php echo esc_url( jhumel_page_url( 'work/lead-engine', home_url( '/#lead-engine' ) ) ); ?>"><?php esc_html_e( 'See a tracked request', 'jhumel' ); ?></a></p>
	</div>
</section>

<section id="custom" class="section split split--pale">
	<div class="wrap">
		<h2><?php esc_html_e( 'Already have a website or several crews?', 'jhumel' ); ?></h2>
		<div>
			<p><?php esc_html_e( 'Tell me where a request goes after it arrives. I can check whether a booking step, price calculator or connection to your current tools would be enough.', 'jhumel' ); ?></p>
			<?php jhumel_print_custom_note(); ?>
			<a class="link" href="<?php echo esc_url( jhumel_page_url( 'work/serviceops', home_url( '/#serviceops' ) ) ); ?>"><?php esc_html_e( 'See a job move from booking to payment', 'jhumel' ); ?></a>
		</div>
	</div>
</section>

<section id="how-it-works" class="section split">
	<div class="wrap">
		<h2><?php esc_html_e( 'From first email to launch', 'jhumel' ); ?></h2>
		<div>
			<p><?php esc_html_e( 'I’ll recommend a scope and price. Once I have the deposit and materials, I’ll build a preview. You can check it on your phone and send feedback.', 'jhumel' ); ?></p>
			<p><?php esc_html_e( 'After your written approval and final payment, I’ll launch it and hand it over.', 'jhumel' ); ?></p>
		</div>
	</div>
</section>

<?php jhumel_print_questions( $jhumel_questions ); ?>

<?php jhumel_print_plan_form( 'free-plan', jhumel_plan_title( $jhumel_chosen_trade ), 'websites', 'website' ); ?>
<!-- /wp:html -->
