<?php
/**
 * Template Name: How We Deliver
 *
 * How We Deliver page. Header, enquiry band, and footer are the shared theme sections.
 *
 * @package StreamlineConnect
 */

get_header();
?>
<main id="main">
	<!-- Hero: shared header stays above this. Photograph, navy scrim, breadcrumb, and headline. -->
	<section class="hero deliver-hero" aria-label="<?php esc_attr_e( 'How We Deliver', 'streamlineconnect' ); ?>">
		<?php
		echo slc_picture(
			array(
				'field'         => 'deliver_hero_image',
				'file'          => 'images/deliver/hero.jpg',
				'width'         => 2400,
				'height'        => 1800,
				'alt'           => slc_plain( 'deliver_hero_alt', __( 'A Streamline MAN truck carrying a modular room.', 'streamlineconnect' ) ),
				'class'         => 'hero-photo',
				'loading'       => 'eager',
				'fetchpriority' => 'high',
			)
		);
		?>
		<div class="hero-scrim" aria-hidden="true"></div>
		<div class="hero-body">
			<nav class="deliver-crumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'streamlineconnect' ); ?>">
				<a href="<?php echo esc_url( slc_url( '/' ) ); ?>"><?php echo esc_html( slc_plain( 'deliver_breadcrumb_home', __( 'Home', 'streamlineconnect' ) ) ); ?></a>
				<span aria-hidden="true">/</span>
				<a href="<?php echo esc_url( slc_url( '/about/' ) ); ?>"><?php echo esc_html( slc_plain( 'deliver_breadcrumb_parent', __( 'About', 'streamlineconnect' ) ) ); ?></a>
				<span aria-hidden="true">/</span>
				<span aria-current="page"><?php echo esc_html( slc_plain( 'deliver_breadcrumb_current', __( 'How We Deliver', 'streamlineconnect' ) ) ); ?></span>
			</nav>
			<div class="hero-copy">
				<div class="hero-text" data-reveal data-reveal-on="load" style="--i:0">
					<h1><?php echo slc_inline( 'deliver_heading', __( 'How We Deliver', 'streamlineconnect' ) ); ?></h1>
					<div class="hero-intro"><?php echo slc_rich( 'deliver_standfirst', __( 'Whether you engage us for a single stage or the whole project, Streamline involves the people responsible for delivery in planning the work. Our own crews undertake the core stages, supported by trusted contractors under our management where required. We remain your single point of accountability. On projects involving both site construction and manufacturing, these activities proceed in parallel.', 'streamlineconnect' ) ); ?></div>
				</div>
			</div>
		</div>
	</section>
	<!-- Stages: six icon cards, from design through to support. -->
	<section class="section" aria-label="<?php esc_attr_e( 'How we deliver', 'streamlineconnect' ); ?>">
		<div class="wrap">
			<ul class="deliver-cards">
				<?php foreach ( slc_deliver_stages() as $index => $stage ) : ?>
					<li class="deliver-card" data-reveal style="--i:<?php echo esc_attr( (string) min( 3, (int) $index ) ); ?>">
						<div class="deliver-card-mark">
							<?php slc_icon( $stage['icon'], 'stage-icon' ); ?>
							<p class="deliver-index"><?php echo esc_html( $stage['index'] ); ?></p>
						</div>
						<h2><?php echo esc_html( $stage['title'] ); ?></h2>
						<div class="deliver-card-text"><?php echo $stage['text']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>
	<!-- Equipped to deliver: heading and body, then the road-train photograph. -->
	<section class="section section--navy equipped" aria-labelledby="<?php echo esc_attr( slc_content_id( 'deliver_equipped_heading', 'deliver_equipped' ) ); ?>">
		<div class="wrap equipped-layout">
			<div class="equipped-copy" data-reveal>
				<h2<?php echo slc_attr_html( 'deliver_equipped_heading', 'section-heading', 'deliver_equipped' ); ?> tabindex="-1"><?php echo slc_inline( 'deliver_equipped_heading', __( 'Equipped to deliver,<br>wherever the work<br>takes us', 'streamlineconnect' ) ); ?></h2>
				<div<?php echo slc_attr_html( 'deliver_equipped_body' ); ?>><?php echo slc_rich( 'deliver_equipped_body', __( 'Streamline has the people, specialist plant and experience to mobilise and deliver infrastructure across metropolitan, regional and remote Australia. From major operating sites to some of the country’s most isolated locations, we understand the planning, logistics and practical challenges involved in getting people, equipment and materials where they’re needed.', 'streamlineconnect' ) ); ?></div>
			</div>
			<div class="equipped-photo-frame" data-reveal="fade" style="--i:1"><?php
			echo slc_picture(
				array(
					'field'      => 'deliver_equipped_image',
					'file'       => 'images/capabilities/equipped.jpg',
					'width'      => 1361,
					'height'     => 644,
					'alt'        => slc_plain( 'deliver_equipped_alt', __( 'A Streamline road train carrying containers and cable reels on a red dirt road, with two workers standing nearby.', 'streamlineconnect' ) ),
					'class'      => 'equipped-photo',
					'attr_field' => 'deliver_equipped_image',
				)
			);
			?></div>
		</div>
	</section>
</main>
<?php
get_footer();
