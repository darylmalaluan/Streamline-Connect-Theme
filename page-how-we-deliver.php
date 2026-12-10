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
	<!-- Stages: design through to support, alternating the photograph side. -->
	<section class="section deliver-rows" aria-label="<?php esc_attr_e( 'How we deliver', 'streamlineconnect' ); ?>">
		<div class="wrap">
			<?php foreach ( slc_deliver_stages() as $index => $stage ) : ?>
				<article class="deliver-row<?php echo ( 1 === $index % 2 ) ? ' deliver-row--reverse' : ''; ?>" data-reveal="fade">
					<?php
					echo slc_picture(
						array(
							'field'  => $stage['image'],
							'file'   => $stage['file'],
							'width'  => 892,
							'height' => 596,
							'alt'    => $stage['alt'],
							'class'  => 'deliver-row-photo',
						)
					);
					?>
					<div class="deliver-row-copy">
						<?php slc_icon( $stage['icon'], 'stage-icon' ); ?>
						<p class="deliver-kicker"><?php echo esc_html( $stage['index'] ); ?></p>
						<h2><?php echo esc_html( $stage['title'] ); ?></h2>
						<div class="deliver-row-text"><?php echo $stage['text']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</section>
</main>
<?php
get_footer();
