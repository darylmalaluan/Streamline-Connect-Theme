<?php
/**
 * Template Name: About
 *
 * About page. Header, enquiry band, and footer are the shared theme sections.
 *
 * @package StreamlineConnect
 */

get_header();

$slc_people  = slc_about_people();
$slc_explore = slc_about_explore();
?>
<main id="main">
	<!-- Hero: shared header stays above this. Photograph, navy scrim, breadcrumb, headline, and the jump panel. -->
	<section class="hero about-hero" aria-label="<?php esc_attr_e( 'About', 'streamlineconnect' ); ?>">
		<?php
		echo slc_picture(
			array(
				'field'         => 'about_hero_image',
				'file'          => 'images/about/hero.jpg',
				'width'         => 1920,
				'height'        => 800,
				'alt'           => slc_plain( 'about_hero_alt', __( 'Operator in a tracked machine beside a truck on a construction site at dusk.', 'streamlineconnect' ) ),
				'class'         => 'hero-photo',
				'loading'       => 'eager',
				'fetchpriority' => 'high',
			)
		);
		?>
		<div class="hero-scrim" aria-hidden="true"></div>
		<div class="hero-body">
			<nav class="about-crumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'streamlineconnect' ); ?>">
				<a href="<?php echo esc_url( slc_url( '/' ) ); ?>"><?php echo esc_html( slc_plain( 'about_breadcrumb_home', __( 'Home', 'streamlineconnect' ) ) ); ?></a>
				<span aria-hidden="true">/</span>
				<span aria-current="page"><?php echo esc_html( slc_plain( 'about_breadcrumb_current', __( 'About', 'streamlineconnect' ) ) ); ?></span>
			</nav>
			<div class="hero-copy">
				<div class="hero-text">
					<h1 class="about-hero-title"><?php echo slc_inline( 'about_heading', __( 'About Streamline', 'streamlineconnect' ) ); ?></h1>
					<div class="hero-intro"><?php echo slc_rich( 'about_standfirst', __( 'Streamline Connect is an Australian infrastructure company delivering communications, power and modular infrastructure across metropolitan, regional and remote Australia. We bring together design, construction, manufacturing and integration capability within one organisation.', 'streamlineconnect' ) ); ?></div>
				</div>
				<nav class="jump" aria-label="<?php esc_attr_e( 'On this page', 'streamlineconnect' ); ?>">
					<p><?php echo esc_html( slc_plain( 'about_jump_label', __( 'On this page', 'streamlineconnect' ) ) ); ?></p>
					<ul>
						<?php foreach ( slc_about_jumps() as $jump ) : ?>
							<li><a href="<?php echo esc_url( $jump['url'] ); ?>"><?php echo esc_html( $jump['label'] ); ?><?php slc_icon( 'arrow.svg' ); ?></a></li>
						<?php endforeach; ?>
					</ul>
					<a class="btn btn--block" href="<?php echo esc_url( slc_discuss_url() ); ?>"><?php echo esc_html( slc_discuss_label( 'discuss_hero_label' ) ); ?><?php slc_icon( 'plus.svg' ); ?></a>
				</nav>
			</div>
		</div>
	</section>
	<section class="section section--grey about-quote" aria-label="<?php esc_attr_e( 'Quote', 'streamlineconnect' ); ?>">
		<div class="wrap about-quote-row">
			<p class="about-quote-mark" aria-hidden="true">“</p>
			<div class="about-quote-copy">
				<p class="about-quote-text"><?php echo slc_inline( 'about_quote', __( 'Good work speaks for itself.', 'streamlineconnect' ) ); ?></p>
				<div class="about-quote-body"><?php echo slc_rich( 'about_quote_body', __( 'We focus on delivering what we promise, doing the work well and building relationships that last beyond the project.', 'streamlineconnect' ) ); ?></div>
			</div>
		</div>
	</section>
	<!-- Explore: three cards. Id hook: #explore_streamline. -->
	<section class="section section--navy" aria-labelledby="explore_streamline">
		<div class="wrap">
			<h2 class="section-heading about-explore-heading" id="explore_streamline" tabindex="-1"><?php echo slc_inline( 'about_explore_heading', __( 'Explore Streamline', 'streamlineconnect' ) ); ?></h2>
			<ul class="about-cards">
				<?php foreach ( $slc_explore as $card ) : ?>
					<li>
						<a class="about-card" href="<?php echo esc_url( $card['url'] ); ?>">
							<?php
							echo slc_picture(
								array(
									'field'  => $card['image'],
									'file'   => $card['file'],
									'width'  => 640,
									'height' => 320,
									'alt'    => $card['alt'],
									'class'  => 'about-card-photo',
								)
							);
							?>
							<span class="about-card-copy">
								<span class="about-card-kicker"><?php echo esc_html( $card['kicker'] ); ?></span>
								<span class="about-card-title"><?php echo wp_kses( $card['title'], array( 'br' => array() ) ); ?></span>
								<span class="about-card-text"><?php echo wp_strip_all_tags( $card['text'] ); ?></span>
							</span>
							<span class="text-link text-link--light"><?php echo esc_html( $card['link'] ); ?><?php slc_icon( 'arrow-light.svg' ); ?></span>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>
	<!-- People: heading row, then nine photographs in reading order. -->
	<section class="section section--grey" aria-labelledby="the_people_behind_the_work">
		<div class="wrap">
			<div class="section-intro">
				<h2 class="section-heading" id="the_people_behind_the_work" tabindex="-1"><?php echo slc_inline( 'about_people_heading', __( 'The people behind the work', 'streamlineconnect' ) ); ?></h2>
				<div><?php echo slc_rich( 'about_people_body', __( "Our capability comes from the people who deliver the work. Across construction, electrical, communications, manufacturing and project delivery, our teams bring practical experience to the projects we undertake.\n\nWe want good people to build long-term careers at Streamline, developing their expertise, taking on greater responsibility and helping us build the capability we need for the future.", 'streamlineconnect' ) ); ?></div>
			</div>
			<div class="about-mosaic">
				<div class="about-band">
					<figure class="about-shot about-shot--feature"><?php echo slc_about_shot( $slc_people[0] ); ?></figure>
					<div class="about-band__split">
						<div class="about-stack">
							<figure class="about-shot"><?php echo slc_about_shot( $slc_people[1] ); ?></figure>
							<figure class="about-shot"><?php echo slc_about_shot( $slc_people[2] ); ?></figure>
						</div>
						<figure class="about-shot"><?php echo slc_about_shot( $slc_people[3] ); ?></figure>
					</div>
				</div>
				<div class="about-band">
					<div class="about-band__split">
						<div class="about-stack">
							<figure class="about-shot"><?php echo slc_about_shot( $slc_people[4] ); ?></figure>
							<figure class="about-shot"><?php echo slc_about_shot( $slc_people[5] ); ?></figure>
						</div>
						<figure class="about-shot"><?php echo slc_about_shot( $slc_people[6] ); ?></figure>
					</div>
					<div class="about-stack">
						<figure class="about-shot"><?php echo slc_about_shot( $slc_people[7] ); ?></figure>
						<figure class="about-shot"><?php echo slc_about_shot( $slc_people[8] ); ?></figure>
					</div>
				</div>
			</div>
		</div>
	</section>
</main>
<?php
get_footer();
