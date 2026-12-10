<?php
/**
 * Template Name: Our Story
 *
 * Our Story page. Header, enquiry band, and footer are the shared theme sections.
 *
 * @package StreamlineConnect
 */

get_header();

$slc_cards = slc_story_cards();
$slc_links = slc_story_links();
?>
<main id="main">
	<!-- Hero: shared header stays above this. Photograph, navy scrim, breadcrumb, and headline. No jump panel. -->
	<section class="hero story-hero" aria-label="<?php esc_attr_e( 'Our Story', 'streamlineconnect' ); ?>">
		<?php
		echo slc_picture(
			array(
				'field'         => 'story_hero_image',
				'file'          => 'images/our-story/hero-team.jpg',
				'width'         => 1663,
				'height'        => 1247,
				'alt'           => slc_plain( 'story_hero_alt', __( 'The Streamline crew gathered in front of Zero Emission Rooms.', 'streamlineconnect' ) ),
				'class'         => 'hero-photo',
				'loading'       => 'eager',
				'fetchpriority' => 'high',
			)
		);
		?>
		<div class="hero-scrim" aria-hidden="true"></div>
		<div class="hero-body">
			<nav class="story-crumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'streamlineconnect' ); ?>">
				<a href="<?php echo esc_url( slc_url( '/' ) ); ?>"><?php echo esc_html( slc_plain( 'story_breadcrumb_home', __( 'Home', 'streamlineconnect' ) ) ); ?></a>
				<span aria-hidden="true">/</span>
				<a href="<?php echo esc_url( slc_url( '/about/' ) ); ?>"><?php echo esc_html( slc_plain( 'story_breadcrumb_parent', __( 'About', 'streamlineconnect' ) ) ); ?></a>
				<span aria-hidden="true">/</span>
				<span aria-current="page"><?php echo esc_html( slc_plain( 'story_breadcrumb_current', __( 'Our Story', 'streamlineconnect' ) ) ); ?></span>
			</nav>
			<div class="hero-copy">
				<div class="hero-text" data-reveal data-reveal-on="load" style="--i:0">
					<h1><?php echo slc_inline( 'story_heading', __( 'Our Story', 'streamlineconnect' ) ); ?></h1>
					<div class="hero-intro"><?php echo slc_rich( 'story_standfirst', __( 'Streamline Connect was established in 2018 with a clear ambition: to build a broader infrastructure business capable of delivering the communications networks and critical infrastructure required by modern industry.', 'streamlineconnect' ) ); ?></div>
				</div>
			</div>
		</div>
	</section>
	<section class="section story-rows" aria-label="<?php esc_attr_e( 'Our story', 'streamlineconnect' ); ?>">
		<div class="wrap">
			<?php foreach ( $slc_cards as $index => $card ) : ?>
				<article class="story-row<?php echo ( 1 === $index % 2 ) ? ' story-row--reverse' : ''; ?>" data-reveal="fade">
					<?php
					echo slc_picture(
						array(
							'field'  => $card['image'],
							'file'   => $card['file'],
							'width'  => 892,
							'height' => 596,
							'alt'    => $card['alt'],
							'class'  => 'story-row-photo' . ( empty( $card['photo_class'] ) ? '' : ' ' . $card['photo_class'] ),
						)
					);
					?>
					<div class="story-row-copy">
						<p class="story-kicker"><?php echo esc_html( $card['kicker'] ); ?></p>
						<h2><?php echo wp_kses( $card['title'], array( 'br' => array() ) ); ?></h2>
						<?php if ( '' !== $card['lead'] ) : ?>
							<p class="story-lead"><?php echo wp_kses( $card['lead'], array( 'br' => array(), 'em' => array(), 'strong' => array() ) ); ?></p>
						<?php endif; ?>
						<div class="story-row-text"><?php echo wp_kses_post( $card['text'] ); ?></div>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</section>
	<section class="section section--navy" aria-labelledby="explore_streamline">
		<div class="wrap">
			<h2 class="section-heading story-explore-heading" id="explore_streamline" data-reveal tabindex="-1"><?php echo slc_inline( 'story_links_heading', __( 'Explore Streamline', 'streamlineconnect' ) ); ?></h2>
			<ul class="story-explore" data-reveal="fade" style="--i:1">
				<?php foreach ( $slc_links as $link ) : ?>
					<li>
						<a class="story-explore-card" href="<?php echo esc_url( $link['url'] ); ?>">
							<?php
							echo slc_picture(
								array(
									'field'  => $link['image'],
									'file'   => $link['file'],
									'width'  => 824,
									'height' => 548,
									'alt'    => $link['alt'],
									'class'  => 'story-explore-photo',
								)
							);
							?>
							<span class="story-explore-copy">
								<span class="story-kicker"><?php echo esc_html( $link['kicker'] ); ?></span>
								<span class="story-explore-title"><?php echo wp_kses( $link['title'], array( 'br' => array() ) ); ?></span>
							</span>
							<span class="text-link text-link--light"><?php echo esc_html( $link['link'] ); ?><?php slc_icon( 'arrow-light.svg' ); ?></span>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>
</main>
<?php
get_footer();
