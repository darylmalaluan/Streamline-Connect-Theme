<?php
/**
 * Template Name: Locations
 *
 * Locations page. Header, enquiry band, and footer are the shared theme sections.
 *
 * @package StreamlineConnect
 */

get_header();
?>
<main id="main">
	<!-- Hero: shared header stays above this. Photograph, navy scrim, breadcrumb, and headline. -->
	<section class="hero locations-hero" aria-label="<?php esc_attr_e( 'Locations', 'streamlineconnect' ); ?>">
		<?php
		echo slc_picture(
			array(
				'field'         => 'locations_hero_image',
				'file'          => 'images/locations/hero.jpg',
				'width'         => 2400,
				'height'        => 1600,
				'alt'           => slc_plain( 'locations_hero_alt', __( 'A Streamline ute parked among white modular rooms, with a crew member walking through the yard.', 'streamlineconnect' ) ),
				'class'         => 'hero-photo',
				'loading'       => 'eager',
				'fetchpriority' => 'high',
			)
		);
		?>
		<div class="hero-scrim" aria-hidden="true"></div>
		<div class="hero-body">
			<nav class="locations-crumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'streamlineconnect' ); ?>">
				<a href="<?php echo esc_url( slc_url( '/' ) ); ?>"><?php echo esc_html( slc_plain( 'locations_breadcrumb_home', __( 'Home', 'streamlineconnect' ) ) ); ?></a>
				<span aria-hidden="true">/</span>
				<a href="<?php echo esc_url( slc_url( '/contact/' ) ); ?>"><?php echo esc_html( slc_plain( 'locations_breadcrumb_parent', __( 'Contact', 'streamlineconnect' ) ) ); ?></a>
				<span aria-hidden="true">/</span>
				<span aria-current="page"><?php echo esc_html( slc_plain( 'locations_breadcrumb_current', __( 'Locations', 'streamlineconnect' ) ) ); ?></span>
			</nav>
			<div class="hero-copy">
				<div class="hero-text" data-reveal data-reveal-on="load" style="--i:0">
					<h1><?php echo slc_inline( 'locations_heading', __( 'Locations', 'streamlineconnect' ) ); ?></h1>
					<div class="hero-intro"><?php echo slc_rich( 'locations_standfirst', __( 'Streamline’s projects across Australia are supported by three Perth locations, each serving a different part of our business.', 'streamlineconnect' ) ); ?></div>
				</div>
			</div>
		</div>
	</section>
	<!-- Location cards: head office, manufacturing facility, then the plant yard. -->
	<section class="section section--grey" aria-label="<?php esc_attr_e( 'Our locations', 'streamlineconnect' ); ?>">
		<div class="wrap">
			<ul class="location-cards">
				<?php foreach ( slc_location_cards() as $index => $card ) : ?>
					<li class="location-card" data-reveal style="--i:<?php echo esc_attr( (string) min( 3, (int) $index ) ); ?>">
						<div class="location-card-copy">
							<h2><?php echo esc_html( $card['title'] ); ?></h2>
							<div class="location-place"><?php echo $card['place']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
							<?php if ( '' !== $card['phone'] ) : ?>
								<?php
								$slc_tel = preg_replace( '/[^0-9+]/', '', $card['phone'] );
								if ( is_string( $slc_tel ) && 0 === strpos( $slc_tel, '0' ) ) {
									$slc_tel = '+61' . substr( $slc_tel, 1 );
								}
								?>
								<p class="location-line"><span><?php esc_html_e( 'Phone:', 'streamlineconnect' ); ?></span> <a href="tel:<?php echo esc_attr( (string) $slc_tel ); ?>"><?php echo esc_html( $card['phone'] ); ?></a></p>
							<?php endif; ?>
							<?php if ( '' !== $card['email'] ) : ?>
								<p class="location-line"><span><?php esc_html_e( 'Email:', 'streamlineconnect' ); ?></span> <a href="mailto:<?php echo esc_attr( $card['email'] ); ?>"><?php echo esc_html( $card['email'] ); ?></a></p>
							<?php endif; ?>
							<?php if ( '' !== $card['text'] ) : ?>
								<div class="location-text"><?php echo $card['text']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
							<?php endif; ?>
						</div>
						<?php if ( '' !== $card['link'] && '' !== $card['url'] ) : ?>
							<a class="text-link" href="<?php echo esc_url( $card['url'] ); ?>"<?php echo ( 0 === strpos( $card['url'], 'http' ) && false === strpos( $card['url'], wp_parse_url( home_url(), PHP_URL_HOST ) ) ) ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>><?php echo esc_html( $card['link'] ); ?><?php slc_icon( 'arrow.svg' ); ?></a>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>
</main>
<?php
get_footer();
