<?php
/**
 * Template Name: Modular Infrastructure
 *
 * Modular Infrastructure. Header, How we deliver, Why Streamline, and the footer are shared.
 *
 * @package StreamlineConnect
 */

get_header();
?>
<main id="main">
	<section class="hero modular-hero" aria-label="<?php esc_attr_e( 'Modular Infrastructure', 'streamlineconnect' ); ?>">
		<?php
		echo slc_picture(
			array(
				'field'         => 'modular_hero_image',
				'file'          => 'images/modular/hero.jpg',
				'width'         => 1920,
				'height'        => 800,
				'alt'           => slc_plain( 'modular_hero_alt', __( 'Zero Emission Rooms in front of the Streamline Connect shed.', 'streamlineconnect' ) ),
				'class'         => 'hero-photo',
				'loading'       => 'eager',
				'fetchpriority' => 'high',
			)
		);
		?>
		<div class="hero-scrim" aria-hidden="true"></div>
		<div class="hero-body">
			<nav class="modular-crumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'streamlineconnect' ); ?>">
				<a href="<?php echo esc_url( slc_url( '/' ) ); ?>"><?php echo esc_html( slc_plain( 'modular_breadcrumb_home', __( 'Home', 'streamlineconnect' ) ) ); ?></a>
				<span aria-hidden="true">/</span>
				<a href="<?php echo esc_url( slc_url( '/capabilities/' ) ); ?>"><?php echo esc_html( slc_plain( 'modular_breadcrumb_parent', __( 'Capabilities', 'streamlineconnect' ) ) ); ?></a>
				<span aria-hidden="true">/</span>
				<span aria-current="page"><?php echo esc_html( slc_plain( 'modular_breadcrumb_current', __( 'Modular Infrastructure', 'streamlineconnect' ) ) ); ?></span>
			</nav>
			<div class="hero-copy">
				<div class="hero-text">
					<h1><?php echo slc_inline( 'modular_heading', __( 'Modular Infrastructure', 'streamlineconnect' ) ); ?></h1>
					<div class="hero-intro"><?php echo slc_rich( 'modular_standfirst', __( 'Streamline Connect designs and manufactures modular facilities for people, communications, computing and electrical infrastructure from our facility in Embleton, Western Australia. We integrate and test the required systems before dispatch, then transport, install and commission the modules on site. Where required, Streamline Connect can also deliver the supporting civil works and service connections, providing a complete end-to-end solution.', 'streamlineconnect' ) ); ?></div>
				</div>
				<nav class="jump" aria-label="<?php esc_attr_e( 'On this page', 'streamlineconnect' ); ?>">
					<p><?php echo esc_html( slc_plain( 'modular_jump_label', __( 'On this page', 'streamlineconnect' ) ) ); ?></p>
					<ul>
						<?php foreach ( slc_modular_jumps() as $jump ) : ?>
							<li><a href="<?php echo esc_url( $jump['url'] ); ?>"><?php echo esc_html( $jump['label'] ); ?><?php slc_icon( 'arrow.svg' ); ?></a></li>
						<?php endforeach; ?>
					</ul>
					<a class="btn btn--block" href="<?php echo esc_url( slc_discuss_url() ); ?>"><?php echo esc_html( slc_plain( 'modular_hero_button', __( 'Discuss your modular project', 'streamlineconnect' ) ) ); ?><?php slc_icon( 'plus.svg' ); ?></a>
				</nav>
			</div>
		</div>
	</section>

	<section class="modular-accordion-section" id="modular_facilities" aria-label="<?php esc_attr_e( 'Modular facilities', 'streamlineconnect' ); ?>">
		<div class="wrap">
			<div class="modular-accordion" data-modular-accordion>
				<?php foreach ( slc_modular_rows() as $index => $row ) : ?>
					<?php $slc_open = 0 === $index; ?>
					<article class="modular-panel<?php echo $slc_open ? ' is-open' : ''; ?>" id="<?php echo esc_attr( $row['anchor'] ); ?>" data-modular-panel>
						<?php
						echo slc_picture(
							array(
								'field'  => $row['image'],
								'file'   => $row['file'],
								'width'  => 1200,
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
	</section>

	<section class="modular-embleton" id="manufactured_at_embleton" aria-labelledby="modular_embleton_heading">
		<?php
		echo slc_picture(
			array(
				'field'   => 'modular_embleton_image',
				'file'    => 'images/modular/embleton.png',
				'width'   => 1920,
				'height'  => 720,
				'alt'     => '',
				'class'   => 'modular-embleton-photo',
			)
		);
		?>
		<div class="modular-embleton-scrim" aria-hidden="true"></div>
		<div class="wrap modular-embleton-body">
			<h2 id="modular_embleton_heading"><?php echo slc_inline( 'modular_embleton_heading', __( 'Manufactured<br>at Embleton', 'streamlineconnect' ) ); ?></h2>
			<div class="modular-embleton-copy">
				<div><?php echo slc_rich( 'modular_embleton_text', __( 'Streamline Connect\'s modular facilities are manufactured, fitted out and integrated at our Embleton facility in Western Australia. From the outset, we consider the internal layout, equipment interfaces, services, access, transport and the connections required at the final site. Where Streamline Connect is delivering the broader package, site preparation and civil works can progress in parallel with off-site manufacturing, including foundations, conduits and service connections. This helps reduce work on site and allows the facility to arrive ready for installation and final connection. Factory inspections and testing allow systems, equipment and interfaces to be verified before dispatch. For technical facilities such as Communication Equipment Rooms and Modular Data Centres, Factory Acceptance Testing can be completed against the agreed requirements before delivery. Streamline Connect then coordinates transport, installation, site connections, testing and commissioning to bring the completed facility into operation.', 'streamlineconnect' ) ); ?></div>
				<a class="text-link text-link--light" href="<?php echo esc_url( slc_href( 'modular_embleton_url', '#how_we_deliver' ) ); ?>"><?php echo esc_html( slc_plain( 'modular_embleton_link', __( 'See how we manufacture and deliver', 'streamlineconnect' ) ) ); ?><?php slc_icon( 'plus.svg' ); ?></a>
			</div>
		</div>
	</section>

	<section class="section section--grey modular-project" aria-labelledby="modular_projects">
		<div class="wrap">
			<div class="section-intro">
				<h2 class="section-heading" id="modular_projects" tabindex="-1"><?php echo slc_inline( 'modular_projects_heading', __( 'Modular projects', 'streamlineconnect' ) ); ?></h2>
				<div><?php echo slc_rich( 'modular_projects_intro', __( 'Explore modular facilities Streamline Connect has delivered for remote operations and critical infrastructure. See the customer requirement, the solution we developed, how it was manufactured and integrated, and how the completed facility was delivered and installed on site.', 'streamlineconnect' ) ); ?></div>
			</div>
		</div>
		<article class="project">
			<?php
			echo slc_picture(
				array(
					'field'  => 'modular_project_image',
					'file'   => 'images/facilities/project.jpg',
					'width'  => 716,
					'height' => 477,
					'alt'    => slc_plain( 'modular_project_alt', __( 'Zero Emission Rooms lined along a red-dirt track at sunset.', 'streamlineconnect' ) ),
					'class'  => 'modular-project-photo',
				)
			);
			?>
			<div class="project-copy">
				<h3><?php echo esc_html( slc_plain( 'modular_project_title', __( 'Rio Tinto rail operations', 'streamlineconnect' ) ) ); ?></h3>
				<div class="project-summary"><?php echo slc_rich( 'modular_project_summary', __( 'ZER supplied 20-foot office configurations to support rail operations, providing relocatable infrastructure that meets the changing requirements of regional rail environments.', 'streamlineconnect' ) ); ?></div>
				<ul class="chips">
					<li><?php echo esc_html( slc_plain( 'modular_project_chip_1', __( 'Facilities', 'streamlineconnect' ) ) ); ?></li>
					<li><?php echo esc_html( slc_plain( 'modular_project_chip_2', __( 'Power', 'streamlineconnect' ) ) ); ?></li>
				</ul>
			</div>
			<div class="project-spec">
				<dl>
					<div><dt><?php esc_html_e( 'Sector', 'streamlineconnect' ); ?></dt><dd><?php echo esc_html( slc_plain( 'modular_project_sector', __( 'Mining and resources', 'streamlineconnect' ) ) ); ?></dd></div>
					<div><dt><?php esc_html_e( 'Client', 'streamlineconnect' ); ?></dt><dd><?php echo esc_html( slc_plain( 'modular_project_client', __( 'Mining operator', 'streamlineconnect' ) ) ); ?></dd></div>
					<div><dt><?php esc_html_e( 'Location', 'streamlineconnect' ); ?></dt><dd><?php echo esc_html( slc_plain( 'modular_project_location', __( 'Pilbara, WA', 'streamlineconnect' ) ) ); ?></dd></div>
				</dl>
			</div>
		</article>
		<div class="section-bar"><a class="bar-link" href="<?php echo esc_url( slc_href( 'modular_projects_url', slc_url( '/projects/' ) ) ); ?>"><?php echo esc_html( slc_plain( 'modular_projects_bar', __( 'Explore our projects.', 'streamlineconnect' ) ) ); ?><?php slc_icon( 'plus-orange.svg' ); ?></a></div>
	</section>

	<section class="section delivery" aria-labelledby="how_we_deliver">
		<div class="wrap">
			<div class="section-intro">
				<h2 class="section-heading" id="how_we_deliver" tabindex="-1"><?php echo slc_inline( 'delivery_heading', __( 'How We Deliver', 'streamlineconnect' ) ); ?></h2>
				<div><?php echo slc_rich( 'delivery_intro', __( 'From design to support, engage us for a single stage or the whole project. We’ll work with you to find the most effective way to deliver it.', 'streamlineconnect' ) ); ?></div>
			</div>
			<ol class="stage-grid">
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
		<div class="section-bar"><a class="bar-link" href="<?php echo esc_url( slc_discuss_url() ); ?>"><?php echo esc_html( slc_discuss_label( 'discuss_delivery_label' ) ); ?><?php slc_icon( 'plus-orange.svg' ); ?></a></div>
	</section>

	<section class="section section--navy why" aria-labelledby="why_streamline">
		<div class="wrap">
			<h2 class="section-heading" id="why_streamline" tabindex="-1"><?php echo slc_inline( 'why_heading', __( 'Why Streamline', 'streamlineconnect' ) ); ?></h2>
			<ol class="reason-grid">
				<?php foreach ( slc_reasons() as $reason ) : ?>
					<li>
						<p class="reason-index"><span aria-hidden="true">›</span> <?php echo esc_html( $reason['index'] ); ?></p>
						<h3><?php echo esc_html( $reason['title'] ); ?></h3>
						<div><?php echo slc_rich( $reason['text_field'], $reason['text'] ); ?></div>
					</li>
				<?php endforeach; ?>
			</ol>
			<dl class="stats">
				<?php foreach ( slc_stats() as $stat ) : ?>
					<div>
						<dt><?php echo esc_html( $stat['label'] ); ?></dt>
						<dd>
							<?php if ( '' !== $stat['prefix'] ) : ?><span class="stat-prefix"><?php echo esc_html( $stat['prefix'] ); ?></span><?php endif; ?>
							<span class="stat-figure"><?php echo esc_html( $stat['figure'] ); ?></span>
							<?php if ( '' !== $stat['suffix'] ) : ?><span class="stat-suffix"><?php echo esc_html( $stat['suffix'] ); ?></span><?php endif; ?>
						</dd>
					</div>
				<?php endforeach; ?>
			</dl>
		</div>
	</section>
</main>
<?php
get_footer();
