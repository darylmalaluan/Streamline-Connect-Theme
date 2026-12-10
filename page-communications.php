<?php
/**
 * Template Name: Communications
 *
 * Communications and Infrastructure. Header, How we deliver, Why Streamline, and the footer are shared.
 *
 * @package StreamlineConnect
 */

get_header();
?>
<main id="main">
	<section class="hero comms-hero" aria-label="<?php esc_attr_e( 'Communications and infrastructure', 'streamlineconnect' ); ?>">
		<?php
		echo slc_picture(
			array(
				'field'         => 'comms_hero_image',
				'file'          => 'images/communications/hero.jpg',
				'width'         => 1920,
				'height'        => 800,
				'alt'           => slc_plain( 'comms_hero_alt', __( 'Communications tower and crane on an industrial site.', 'streamlineconnect' ) ),
				'class'         => 'hero-photo',
				'loading'       => 'eager',
				'fetchpriority' => 'high',
			)
		);
		?>
		<div class="hero-scrim" aria-hidden="true"></div>
		<div class="hero-body">
			<nav class="comms-crumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'streamlineconnect' ); ?>">
				<a href="<?php echo esc_url( slc_url( '/' ) ); ?>"><?php echo esc_html( slc_plain( 'comms_breadcrumb_home', __( 'Home', 'streamlineconnect' ) ) ); ?></a>
				<span aria-hidden="true">/</span>
				<a href="<?php echo esc_url( slc_url( '/capabilities/' ) ); ?>"><?php echo esc_html( slc_plain( 'comms_breadcrumb_parent', __( 'Capabilities', 'streamlineconnect' ) ) ); ?></a>
				<span aria-hidden="true">/</span>
				<span aria-current="page"><?php echo esc_html( slc_plain( 'comms_breadcrumb_current', __( 'Communications', 'streamlineconnect' ) ) ); ?></span>
			</nav>
			<div class="hero-copy">
				<div class="hero-text" data-reveal data-reveal-on="load" style="--i:0">
					<h1><?php echo slc_inline( 'comms_heading', __( 'One team for the<br>site and the network', 'streamlineconnect' ) ); ?></h1>
					<div class="hero-intro"><?php echo slc_rich( 'comms_standfirst', __( 'Streamline designs and constructs the infrastructure that keeps critical communications networks connected and powered. From fibre and wireless infrastructure through to network equipment, electrical systems and commissioning, our teams bring together the site and network capability needed to put communications into service.', 'streamlineconnect' ) ); ?></div>
				</div>
				<nav class="jump" data-reveal data-reveal-on="load" style="--i:1" aria-label="<?php esc_attr_e( 'On this page', 'streamlineconnect' ); ?>">
					<p><?php echo esc_html( slc_plain( 'comms_jump_label', __( 'On this page', 'streamlineconnect' ) ) ); ?></p>
					<ul>
						<?php foreach ( slc_communications_jumps() as $jump ) : ?>
							<li><a href="<?php echo esc_url( $jump['url'] ); ?>"><?php echo esc_html( $jump['label'] ); ?><?php slc_icon( 'arrow.svg' ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				</nav>
			</div>
		</div>
	</section>

	<section class="section comms-services" id="solutions" aria-labelledby="comms_services_heading">
		<div class="wrap">
			<div class="section-intro" data-reveal>
				<h2 class="section-heading" id="comms_services_heading"><?php echo slc_inline( 'comms_services_heading', __( 'Communications<br>infrastructure solutions', 'streamlineconnect' ) ); ?></h2>
				<div><?php echo slc_rich( 'comms_services_intro', __( 'Across mine sites, rail corridors, utility networks and industrial facilities, dependable communications support operational continuity, worker safety and remote operations. Your groundworks are planned with the technicians who will install and commission the network, so cable routes, foundations and site connections are prepared for the equipment arriving on site.', 'streamlineconnect' ) ); ?></div>
			</div>
			<div class="modular-accordion" data-modular-accordion data-reveal="fade" style="--i:1">
				<?php foreach ( slc_communications_services() as $index => $row ) : ?>
					<?php $slc_open = 0 === $index; ?>
					<article class="modular-panel<?php echo $slc_open ? ' is-open' : ''; ?>" id="<?php echo esc_attr( $row['anchor'] ); ?>" data-modular-panel>
						<?php
						echo slc_picture(
							array(
								'field'  => $row['image'],
								'file'   => $row['file'],
								'width'  => 1350,
								'height' => 680,
								'alt'    => '',
								'class'  => 'modular-panel-photo',
							)
						);
						?>
						<span class="modular-panel-scrim" aria-hidden="true"></span>
						<span class="modular-panel-bar" aria-hidden="true"></span>
						<button class="modular-panel-toggle" type="button" aria-expanded="<?php echo $slc_open ? 'true' : 'false'; ?>" aria-controls="<?php echo esc_attr( $row['anchor'] . '_copy' ); ?>">
							<span class="modular-panel-index"><?php echo esc_html( $row['number'] ); ?></span>
							<span class="modular-panel-side"><?php echo esc_html( $row['title'] ); ?></span>
						</button>
						<div class="modular-panel-copy" id="<?php echo esc_attr( $row['anchor'] . '_copy' ); ?>">
							<h2 class="modular-panel-title"><?php echo esc_html( $row['title'] ); ?></h2>
							<div class="modular-panel-text"><?php echo wp_kses_post( $row['text'] ); ?></div>
							<?php if ( ! empty( $row['links'] ) ) : ?>
								<div class="modular-panel-links">
									<?php foreach ( $row['links'] as $link ) : ?>
										<a class="modular-panel-link" href="<?php echo esc_url( $link['url'] ); ?>"><?php echo esc_html( $link['label'] ); ?><?php slc_icon( 'plus.svg' ); ?></a>
									<?php endforeach; ?>
								</div>
							<?php endif; ?>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
		<div class="section-bar" data-reveal style="--i:1"><a class="bar-link" href="<?php echo esc_url( slc_discuss_url() ); ?>"><?php echo esc_html( slc_plain( 'comms_services_bar', __( 'Discuss your project', 'streamlineconnect' ) ) ); ?><?php slc_icon( 'plus-orange.svg' ); ?></a></div>
	</section>

	<section class="comms-remote" data-reveal="fade" aria-labelledby="comms_remote_heading">
		<?php
		echo slc_picture(
			array(
				'field'  => 'comms_remote_image',
				'file'   => 'images/communications/remote-river.png',
				'width'  => 1920,
				'height' => 720,
				'alt'    => slc_plain( 'comms_remote_alt', __( 'A Streamline ute and trailer at a river crossing.', 'streamlineconnect' ) ),
				'class'  => 'comms-remote-photo',
			)
		);
		?>
		<div class="comms-remote-scrim" aria-hidden="true"></div>
		<div class="wrap comms-remote-copy">
			<h2 id="comms_remote_heading"><?php echo slc_inline( 'comms_remote_heading', __( 'Built for remote<br>and operational<br>environments', 'streamlineconnect' ) ); ?></h2>
			<div>
				<div class="comms-remote-text"><?php echo slc_rich( 'comms_remote_body', __( 'Streamline delivers infrastructure across metropolitan, regional and remote Australia, from capital cities and regional centres to traditional communities and some of the country\'s most remote operating environments.

Our extensive remote experience means we understand the additional challenges that distance, access, logistics and limited local resources can bring. Wherever the project is located, we bring the people, equipment and practical delivery experience needed to work safely and effectively in the conditions on the ground.', 'streamlineconnect' ) ); ?></div>
				<a class="text-link text-link--light" href="<?php echo esc_url( slc_href( 'comms_remote_url', slc_url( '/about/how-we-deliver/' ) ) ); ?>"><?php echo esc_html( slc_plain( 'comms_remote_link', __( 'See how we deliver', 'streamlineconnect' ) ) ); ?><?php slc_icon( 'arrow-light.svg' ); ?></a>
			</div>
		</div>
	</section>

	<section class="section delivery" aria-labelledby="<?php echo esc_attr( slc_content_id( 'delivery_heading', 'how_we_deliver' ) ); ?>">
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
