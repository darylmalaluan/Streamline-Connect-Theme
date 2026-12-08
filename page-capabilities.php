<?php
/**
 * Template Name: Capabilities
 *
 * Capabilities page. Header, enquiry band, and footer are the shared theme sections.
 *
 * @package StreamlineConnect
 */

get_header();

$slc_cards = slc_capabilities_cards();
?>
<main id="main">
	<!-- Hero: shared header stays above this. Photograph, navy scrim, breadcrumb, headline, and the jump panel. -->
	<section class="hero cap-hero" aria-label="<?php esc_attr_e( 'Capabilities', 'streamlineconnect' ); ?>">
		<?php
		echo slc_picture(
			array(
				'field'         => 'capabilities_hero_image',
				'file'          => 'images/capabilities/hero.png',
				'width'         => 1920,
				'height'        => 800,
				'alt'           => slc_plain( 'capabilities_hero_alt', __( 'Cable reel and bulldozer on a red-earth construction site.', 'streamlineconnect' ) ),
				'class'         => 'hero-photo',
				'loading'       => 'eager',
				'fetchpriority' => 'high',
			)
		);
		?>
		<div class="hero-scrim" aria-hidden="true"></div>
		<div class="hero-body">
			<nav class="cap-crumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'streamlineconnect' ); ?>">
				<a href="<?php echo esc_url( slc_url( '/' ) ); ?>"><?php echo esc_html( slc_plain( 'capabilities_breadcrumb_home', __( 'Home', 'streamlineconnect' ) ) ); ?></a>
				<span aria-hidden="true">/</span>
				<span aria-current="page"><?php echo esc_html( slc_plain( 'capabilities_breadcrumb_current', __( 'Capabilities', 'streamlineconnect' ) ) ); ?></span>
			</nav>
			<div class="hero-copy">
				<div class="hero-text" data-reveal data-reveal-on="load" style="--i:0">
					<h1><?php echo slc_inline( 'capabilities_page_heading', __( 'Capabilities', 'streamlineconnect' ) ); ?></h1>
					<div class="hero-intro"><?php echo slc_rich( 'capabilities_standfirst', __( 'Streamline brings together communications, power and modular infrastructure capability within one team. From design and construction through to manufacturing and commissioning, we provide a single point of accountability throughout delivery.', 'streamlineconnect' ) ); ?></div>
				</div>
				<nav class="jump" data-reveal data-reveal-on="load" style="--i:1" aria-label="<?php esc_attr_e( 'Jump to a capability', 'streamlineconnect' ); ?>">
					<p><?php echo esc_html( slc_plain( 'capabilities_jump_label', __( 'Jump to a capability', 'streamlineconnect' ) ) ); ?></p>
					<ul>
						<?php foreach ( slc_capabilities_jumps() as $jump ) : ?>
							<li><a href="<?php echo esc_url( $jump['url'] ); ?>"><?php echo esc_html( $jump['label'] ); ?><?php slc_icon( 'arrow.svg' ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				</nav>
			</div>
		</div>
	</section>
	<!-- Three capability cards. Each photograph, title, and link open the same page. -->
	<section class="section cap-section" aria-label="<?php esc_attr_e( 'Capabilities', 'streamlineconnect' ); ?>">
		<div class="wrap">
			<ul class="cap-cards">
				<?php foreach ( $slc_cards as $card_index => $card ) : ?>
					<li data-reveal="fade" style="--i:<?php echo esc_attr( (string) $card_index ); ?>">
						<a class="cap-card" href="<?php echo esc_url( $card['url'] ); ?>">
							<?php
							echo slc_picture(
								array(
									'field'  => $card['image'],
									'file'   => $card['file'],
									'width'  => 880,
									'height' => 1164,
									'alt'    => $card['alt'],
									'class'  => 'cap-card-photo',
								)
							);
							?>
							<h2 id="<?php echo esc_attr( $card['anchor'] ); ?>" tabindex="-1"><?php echo slc_inline( 'capabilities_card_' . $card['number'] . '_title', $card['heading'] ); ?></h2>
							<div class="cap-card-text"><?php echo wp_kses_post( $card['text'] ); ?></div>
							<span class="text-link text-link--light"><?php echo esc_html( $card['link'] ); ?><?php slc_icon( 'arrow-light.svg' ); ?></span>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>
	<!-- Equipped to deliver: heading and body, then the road-train photograph. -->
	<section class="section section--navy equipped" aria-labelledby="<?php echo esc_attr( slc_content_id( 'capabilities_equipped_heading', 'equipped_to_deliver' ) ); ?>">
		<div class="wrap equipped-layout">
			<div class="equipped-copy" data-reveal>
				<h2<?php echo slc_attr_html( 'capabilities_equipped_heading', 'section-heading', 'equipped_to_deliver' ); ?> tabindex="-1"><?php echo slc_inline( 'capabilities_equipped_heading', __( 'Equipped to deliver,<br>wherever the work<br>takes us', 'streamlineconnect' ) ); ?></h2>
				<div<?php echo slc_attr_html( 'capabilities_equipped_body' ); ?>><?php echo slc_rich( 'capabilities_equipped_body', __( 'Streamline has the people, specialist plant and experience to mobilise and deliver infrastructure across metropolitan, regional and remote Australia. From major operating sites to some of the country’s most isolated locations, we understand the planning, logistics and practical challenges involved in getting people, equipment and materials where they’re needed.', 'streamlineconnect' ) ); ?></div>
			</div>
			<div class="equipped-photo-frame" data-reveal="fade" style="--i:1"><?php
			echo slc_picture(
				array(
					'field'      => 'capabilities_equipped_image',
					'file'       => 'images/capabilities/equipped.jpg',
					'width'      => 1361,
					'height'     => 644,
					'alt'        => slc_plain( 'capabilities_equipped_alt', __( 'A Streamline road train carrying containers and cable reels on a red dirt road, with two workers standing nearby.', 'streamlineconnect' ) ),
					'class'      => 'equipped-photo',
					'attr_field' => 'capabilities_equipped_image',
				)
			);
			?></div>
		</div>
	</section>
</main>
<?php
get_footer();
