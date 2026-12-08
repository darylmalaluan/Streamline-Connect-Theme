<?php
/**
 * Template Name: Leadership
 *
 * Leadership page. Header, enquiry band, and footer are the shared theme sections.
 *
 * @package StreamlineConnect
 */

get_header();

$slc_groups = slc_leadership_groups();
$slc_links  = slc_leadership_links();
?>
<main id="main">
	<section class="hero leadership-hero" aria-label="<?php esc_attr_e( 'Leadership', 'streamlineconnect' ); ?>">
		<?php
		echo slc_picture(
			array(
				'field'         => 'leadership_hero_image',
				'file'          => 'images/our-story/roots.jpg',
				'width'         => 2752,
				'height'        => 1536,
				'alt'           => slc_plain( 'leadership_hero_alt', __( 'Two people walking a rocky site toward a tower and a crane.', 'streamlineconnect' ) ),
				'class'         => 'hero-photo',
				'loading'       => 'eager',
				'fetchpriority' => 'high',
			)
		);
		?>
		<div class="hero-scrim" aria-hidden="true"></div>
		<div class="hero-body">
			<nav class="leadership-crumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'streamlineconnect' ); ?>">
				<a href="<?php echo esc_url( slc_url( '/' ) ); ?>"><?php echo esc_html( slc_plain( 'leadership_breadcrumb_home', __( 'Home', 'streamlineconnect' ) ) ); ?></a>
				<span aria-hidden="true">/</span>
				<a href="<?php echo esc_url( slc_url( '/about/' ) ); ?>"><?php echo esc_html( slc_plain( 'leadership_breadcrumb_parent', __( 'About', 'streamlineconnect' ) ) ); ?></a>
				<span aria-hidden="true">/</span>
				<span aria-current="page"><?php echo esc_html( slc_plain( 'leadership_breadcrumb_current', __( 'Leadership', 'streamlineconnect' ) ) ); ?></span>
			</nav>
			<div class="hero-copy">
				<div class="hero-text" data-reveal data-reveal-on="load" style="--i:0">
					<h1><?php echo slc_inline( 'leadership_heading', __( 'Leadership', 'streamlineconnect' ) ); ?></h1>
					<div class="hero-intro"><?php echo slc_rich( 'leadership_standfirst', __( 'Streamline remains founder-led, supported by an experienced leadership team drawn from across construction, communications, power, manufacturing and project delivery. Their combined experience reflects the breadth of the business we have become.', 'streamlineconnect' ) ); ?></div>
				</div>
			</div>
		</div>
	</section>

	<?php foreach ( $slc_groups as $group ) : ?>
		<section class="section leadership-group <?php echo esc_attr( $group['tone'] ); ?>" aria-labelledby="<?php echo esc_attr( $group['id'] ); ?>">
			<div class="wrap leadership-group-row">
				<div class="leadership-group-intro" data-reveal>
					<h2 id="<?php echo esc_attr( $group['id'] ); ?>" tabindex="-1"><?php echo wp_kses( $group['heading'], array( 'br' => array() ) ); ?></h2>
					<?php if ( '' !== $group['intro'] ) : ?>
						<div class="leadership-group-text"><?php echo wp_kses_post( $group['intro'] ); ?></div>
					<?php endif; ?>
				</div>
				<ul class="leadership-cards" data-reveal="fade" style="--i:1">
					<?php foreach ( $group['people'] as $person ) : ?>
						<li class="leader-card">
							<?php
							echo slc_picture(
								array(
									'field'  => $person['image'],
									'file'   => $person['file'],
									'width'  => 587,
									'height' => 733,
									'alt'    => $person['alt'],
									'class'  => 'leader-photo',
								)
							);
							?>
							<div class="leader-copy">
								<h3><?php echo esc_html( $person['name'] ); ?></h3>
								<?php if ( '' !== $person['role'] ) : ?>
									<p class="leader-role"><?php echo esc_html( $person['role'] ); ?></p>
								<?php endif; ?>
								<div class="leader-bio"><?php echo wp_kses_post( '' !== $person['summary'] ? $person['summary'] : $person['bio'] ); ?></div>
								<button class="text-link leader-more" type="button" aria-expanded="false"<?php echo '' !== $person['summary'] ? ' data-always="true"' : ''; ?>><?php esc_html_e( 'Read more', 'streamlineconnect' ); ?><?php slc_icon( 'arrow-link.svg' ); ?></button>
							</div>
							<div class="leader-overlay" hidden>
								<div class="leader-overlay-panel">
									<div class="leader-overlay-head">
										<h3><?php echo esc_html( $person['name'] ); ?></h3>
										<button class="text-link text-link--light leader-close" type="button"><?php esc_html_e( 'Close', 'streamlineconnect' ); ?><?php slc_icon( 'arrow-light.svg' ); ?></button>
									</div>
									<?php if ( '' !== $person['role'] ) : ?>
										<p class="leader-role"><?php echo esc_html( $person['role'] ); ?></p>
									<?php endif; ?>
									<div class="leader-overlay-bio"><?php echo wp_kses_post( $person['bio'] ); ?></div>
								</div>
							</div>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</section>
	<?php endforeach; ?>

	<section class="section section--navy" aria-labelledby="explore_streamline">
		<div class="wrap">
			<h2 class="section-heading leadership-explore-heading" id="explore_streamline" data-reveal tabindex="-1"><?php echo slc_inline( 'leadership_explore_heading', __( 'Explore Streamline', 'streamlineconnect' ) ); ?></h2>
			<ul class="leadership-explore" data-reveal="fade" style="--i:1">
				<?php foreach ( $slc_links as $link ) : ?>
					<li>
						<a class="leadership-explore-card" href="<?php echo esc_url( $link['url'] ); ?>">
							<?php
							echo slc_picture(
								array(
									'field'  => $link['image'],
									'file'   => $link['file'],
									'width'  => 824,
									'height' => 548,
									'alt'    => $link['alt'],
									'class'  => 'leadership-explore-photo',
								)
							);
							?>
							<span class="leadership-explore-copy">
								<span class="leadership-kicker"><?php echo esc_html( $link['kicker'] ); ?></span>
								<span class="leadership-explore-title"><?php echo wp_kses( $link['title'], array( 'br' => array() ) ); ?></span>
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
