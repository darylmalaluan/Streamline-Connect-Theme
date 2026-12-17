<?php
/**
 * Template Name: Power and Energy
 *
 * Power and Energy page. Header, enquiry band, and footer are the shared theme sections.
 *
 * @package StreamlineConnect
 */

get_header();
?>
<main id="main">
	<section class="hero power-hero" aria-label="<?php esc_attr_e( 'Power and Energy', 'streamlineconnect' ); ?>">
		<?php
		echo slc_picture(
			array(
				'field'         => 'power_hero_image',
				'file'          => 'images/power/hero.jpg',
				'width'         => 1920,
				'height'        => 800,
				'alt'           => slc_plain( 'power_hero_alt', __( 'Solar array beside a communications tower and equipment building.', 'streamlineconnect' ) ),
				'class'         => 'hero-photo',
				'loading'       => 'eager',
				'fetchpriority' => 'high',
			)
		);
		?>
		<div class="hero-scrim" aria-hidden="true"></div>
		<div class="hero-body">
			<nav class="power-crumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'streamlineconnect' ); ?>">
				<a href="<?php echo esc_url( slc_url( '/' ) ); ?>"><?php echo esc_html( slc_plain( 'power_breadcrumb_home', __( 'Home', 'streamlineconnect' ) ) ); ?></a>
				<span aria-hidden="true">/</span>
				<a href="<?php echo esc_url( slc_url( '/capabilities/' ) ); ?>"><?php echo esc_html( slc_plain( 'power_breadcrumb_parent', __( 'Capabilities', 'streamlineconnect' ) ) ); ?></a>
				<span aria-hidden="true">/</span>
				<span aria-current="page"><?php echo esc_html( slc_plain( 'power_breadcrumb_current', __( 'Power & Energy', 'streamlineconnect' ) ) ); ?></span>
			</nav>
			<div class="hero-copy">
				<div class="hero-text" data-reveal data-reveal-on="load" style="--i:0">
					<h1><?php echo slc_inline( 'power_heading', __( 'Power infrastructure<br>for critical operations', 'streamlineconnect' ) ); ?></h1>
					<div class="hero-intro"><?php echo slc_rich( 'power_standfirst', __( 'Streamline delivers electrical, renewable, hybrid and stand-alone power systems for communications infrastructure, modular facilities and operational sites. Our teams bring together electrical, civil and manufacturing capability to deliver practical systems designed around site conditions, reliability requirements and long-term operation.', 'streamlineconnect' ) ); ?></div>
				</div>
				<nav class="jump" data-reveal data-reveal-on="load" style="--i:1" aria-label="<?php echo esc_attr( slc_plain( 'power_jump_label', __( 'On this page', 'streamlineconnect' ) ) ); ?>">
					<p><?php echo esc_html( slc_plain( 'power_jump_label', __( 'On this page', 'streamlineconnect' ) ) ); ?></p>
					<ul>
						<?php foreach ( slc_power_jumps() as $jump ) : ?>
							<li><a href="<?php echo esc_url( $jump['url'] ); ?>"><?php echo esc_html( $jump['label'] ); ?><?php slc_icon( 'arrow.svg' ); ?></a></li>
						<?php endforeach; ?>
					</ul>
					<a class="btn btn--block" href="<?php echo esc_url( slc_url( '/contact/?capability=power-and-energy' ) ); ?>"><?php echo esc_html( slc_plain( 'power_hero_button', __( 'Discuss your power project', 'streamlineconnect' ) ) ); ?><?php slc_icon( 'plus.svg' ); ?></a>
				</nav>
			</div>
		</div>
	</section>

	<section class="section power-services" id="power_solutions" aria-labelledby="power_services_intro">
		<div class="wrap">
			<div class="power-intro" id="power_services_intro" data-reveal><?php echo slc_rich( 'power_services_intro', __( 'From grid-connected electrical infrastructure to remote solar, battery and hybrid systems, Streamline delivers power solutions matched to the operating requirements of the site.', 'streamlineconnect' ) ); ?></div>
			<ul class="power-grid" data-reveal="fade" style="--i:1">
				<?php foreach ( slc_power_services() as $service ) : ?>
					<li class="power-card<?php echo ! empty( $service['feature'] ) ? ' power-card--feature' : ''; ?>" id="<?php echo esc_attr( $service['anchor'] ); ?>" tabindex="-1">
						<?php
						echo slc_picture(
							array(
								'field'  => $service['image'],
								'file'   => $service['file'],
								'width'  => ! empty( $service['feature'] ) ? 1726 : 812,
								'height' => ! empty( $service['feature'] ) ? 680 : 540,
								'alt'    => $service['alt'],
								'class'  => 'power-card-photo',
							)
						);
						?>
						<?php if ( ! empty( $service['feature'] ) ) : ?>
							<div class="power-feature">
						<?php endif; ?>
						<div class="power-card-copy">
							<p class="power-kicker"><?php echo esc_html( $service['kicker'] ); ?></p>
							<h2><?php echo wp_kses( $service['title'], array( 'br' => array(), 'em' => array(), 'strong' => array() ) ); ?></h2>
							<div class="power-card-text"><?php echo wp_kses_post( $service['text'] ); ?></div>
							<?php if ( ! empty( $service['links'] ) ) : ?>
								<div class="power-card-links">
									<?php foreach ( $service['links'] as $link ) : ?>
										<a class="text-link" href="<?php echo esc_url( $link['url'] ); ?>"><?php echo esc_html( $link['label'] ); ?><?php slc_icon( 'arrow-link.svg' ); ?></a>
									<?php endforeach; ?>
								</div>
							<?php endif; ?>
						</div>
						<?php if ( ! empty( $service['feature'] ) ) : ?>
							<img class="power-feature-logo" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/facilities/zer-logo.svg' ) ); ?>" alt="" width="304" height="200">
							</div>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>

	<section class="section section--grey power-projects" aria-labelledby="related_projects">
		<div class="wrap">
			<div class="section-intro" data-reveal>
				<h2 class="section-heading" id="related_projects" tabindex="-1"><?php echo slc_inline( 'power_projects_heading', __( 'Power Projects', 'streamlineconnect' ) ); ?></h2>
				<div><?php echo slc_rich( 'power_projects_intro', __( 'Explore Streamline’s electrical, renewable energy and remote power projects. See how our teams install power systems around the equipment, site services and operating conditions they need to support.', 'streamlineconnect' ) ); ?></div>
			</div>
		</div>
		<?php slc_the_featured_projects( true, 'Power & Energy' ); ?>
		<div class="section-bar" data-reveal style="--i:1"><a class="bar-link" href="<?php echo esc_url( slc_href( 'power_projects_url', slc_url( '/projects/' ) ) ); ?>"><?php echo esc_html( slc_plain( 'power_projects_bar', __( 'View our projects', 'streamlineconnect' ) ) ); ?><?php slc_icon( 'plus-orange.svg' ); ?></a></div>
	</section>

	<section class="section delivery" aria-labelledby="how_we_deliver">
		<div class="wrap">
			<div class="section-intro" data-reveal>
				<h2 class="section-heading" id="how_we_deliver" tabindex="-1"><?php echo slc_inline( 'delivery_heading', __( 'How We Deliver', 'streamlineconnect' ) ); ?></h2>
				<div><?php echo slc_rich( 'delivery_intro', __( 'From design to support, engage us for a single stage or the whole project. We’ll work with you to find the most effective way to deliver it.', 'streamlineconnect' ) ); ?></div>
			</div>
			<ol class="stage-grid" data-reveal style="--i:1">
				<?php foreach ( slc_stages() as $stage ) : ?>
					<li class="stage" tabindex="0">
						<div class="stage-top">
							<p><span class="stage-index"><?php echo esc_html( $stage['index'] ); ?></span><?php if ( $stage['parallel'] ) : ?><span class="parallel"><?php slc_icon( 'parallel.svg' ); ?><?php esc_html_e( 'Runs in parallel', 'streamlineconnect' ); ?></span><?php endif; ?></p>
							<?php slc_icon( 'arrow-stage.svg' ); ?>
						</div>
						<h3><?php echo esc_html( $stage['title'] ); ?></h3>
						<div><?php echo slc_rich( $stage['text_field'], $stage['text'] ); ?></div>
					</li>
				<?php endforeach; ?>
			</ol>
		</div>
		<div class="section-bar" data-reveal style="--i:1"><a class="bar-link" href="<?php echo esc_url( slc_discuss_url() ); ?>"><?php echo esc_html( slc_discuss_label( 'discuss_delivery_label' ) ); ?><?php slc_icon( 'plus-orange.svg' ); ?></a></div>
	</section>

	<section class="section section--navy why" aria-labelledby="why_streamline">
		<div class="wrap">
			<h2 class="section-heading" id="why_streamline" data-reveal tabindex="-1"><?php echo slc_inline( 'why_heading', __( 'Why Streamline', 'streamlineconnect' ) ); ?></h2>
			<ol class="reason-grid" data-reveal style="--i:1">
				<?php foreach ( slc_reasons() as $reason ) : ?>
					<li>
						<?php slc_icon( $reason['icon'], 'reason-icon' ); ?>
						<h3><?php echo esc_html( $reason['title'] ); ?></h3>
						<div><?php echo slc_rich( $reason['text_field'], $reason['text'] ); ?></div>
					</li>
				<?php endforeach; ?>
			</ol>
		</div>
	</section>
</main>
<?php
get_footer();
