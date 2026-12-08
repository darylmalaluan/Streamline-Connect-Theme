<?php
/**
 * Template Name: Facilities
 *
 * Facilities page. Header, How we deliver, Why Streamline, and the footer are shared.
 *
 * @package StreamlineConnect
 */

get_header();
?>
<main id="main">
	<section class="hero facility-hero" aria-label="<?php esc_attr_e( 'Facilities', 'streamlineconnect' ); ?>">
		<?php
		echo slc_picture(
			array(
				'field'         => 'facility_hero_image',
				'file'          => 'images/facilities/hero.jpg',
				'width'         => 1920,
				'height'        => 800,
				'alt'           => slc_plain( 'facility_hero_alt', __( 'A row of white Zero Emission Rooms with air conditioners.', 'streamlineconnect' ) ),
				'class'         => 'hero-photo',
				'loading'       => 'eager',
				'fetchpriority' => 'high',
			)
		);
		?>
		<div class="hero-scrim" aria-hidden="true"></div>
		<div class="hero-body">
			<nav class="facility-crumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'streamlineconnect' ); ?>">
				<a href="<?php echo esc_url( slc_url( '/' ) ); ?>"><?php echo esc_html( slc_plain( 'facility_breadcrumb_home', __( 'Home', 'streamlineconnect' ) ) ); ?></a>
				<span aria-hidden="true">/</span>
				<?php if ( slc_link_is_live( slc_url( '/products/' ) ) ) : ?>
					<a href="<?php echo esc_url( slc_url( '/products/' ) ); ?>"><?php echo esc_html( slc_plain( 'facility_breadcrumb_parent', __( 'Products', 'streamlineconnect' ) ) ); ?></a>
				<?php else : ?>
					<span><?php echo esc_html( slc_plain( 'facility_breadcrumb_parent', __( 'Products', 'streamlineconnect' ) ) ); ?></span>
				<?php endif; ?>
				<span aria-hidden="true">/</span>
				<span aria-current="page"><?php echo esc_html( slc_plain( 'facility_breadcrumb_current', __( 'Facilities', 'streamlineconnect' ) ) ); ?></span>
			</nav>
			<div class="hero-copy">
				<div class="hero-text">
					<h1><?php echo slc_inline( 'facility_heading', __( 'Modular facilities built<br>for people and operations', 'streamlineconnect' ) ); ?></h1>
					<div class="hero-intro"><?php echo slc_rich( 'facility_standfirst', __( 'Off-grid and grid-connected solutions for remote and operational sites.', 'streamlineconnect' ) ); ?></div>
				</div>
				<nav class="jump" aria-label="<?php esc_attr_e( 'Explore facilities', 'streamlineconnect' ); ?>">
					<p><?php echo esc_html( slc_plain( 'facility_jump_label', __( 'Explore facilities', 'streamlineconnect' ) ) ); ?></p>
					<ul>
						<?php foreach ( slc_facilities_jumps() as $jump ) : ?>
							<li><a href="<?php echo esc_url( $jump['url'] ); ?>"><?php echo esc_html( $jump['label'] ); ?><?php slc_icon( 'arrow.svg' ); ?></a></li>
						<?php endforeach; ?>
					</ul>
					<a class="btn btn--block" href="<?php echo esc_url( slc_discuss_url() ); ?>"><?php echo esc_html( slc_plain( 'facility_hero_button', __( 'Discuss your facilities project', 'streamlineconnect' ) ) ); ?><?php slc_icon( 'plus.svg' ); ?></a>
				</nav>
			</div>
		</div>
	</section>

	<section class="section facility-overview">
		<div class="wrap facility-overview-row">
			<div class="facility-overview-text"><?php echo slc_rich( 'facility_overview', __( 'Streamline manufactures modular facilities for project and operational teams, including offices, crib rooms, ablutions, accommodation and customised solutions.

Facilities can be supplied for connection to existing site services or configured as Zero Emission Rooms, incorporating solar generation, battery storage and intelligent power management.

The first people to use Streamline’s Zero Emission Rooms were our own crews.

We needed offices and amenities that could be deployed without permanent mains power or a separate diesel generator, so we developed our own. That solution became ZER.', 'streamlineconnect' ) ); ?></div>
			<?php
			echo slc_picture(
				array(
					'field'  => 'facility_logo',
					'file'   => 'images/facilities/zer-logo.svg',
					'width'  => 304,
					'height' => 200,
					'alt'    => slc_plain( 'facility_logo_alt', __( 'Zero Emission Rooms', 'streamlineconnect' ) ),
					'class'  => 'facility-logo',
				)
			);
			?>
		</div>
	</section>

	<section class="section section--navy facility-explore" aria-labelledby="explore_our_facilities">
		<div class="wrap">
			<div class="section-intro">
				<h2 class="section-heading" id="explore_our_facilities" tabindex="-1"><?php echo slc_inline( 'facility_explore_heading', __( 'Explore our facilities', 'streamlineconnect' ) ); ?></h2>
				<div><?php echo slc_rich( 'facility_explore_intro', __( 'Explore our range of modular facilities, with layouts and fit-outs tailored to your site, workforce and operational requirements.', 'streamlineconnect' ) ); ?></div>
			</div>
			<ul class="facility-cards">
				<?php foreach ( slc_facilities_cards() as $card ) : ?>
					<li class="facility-card" id="<?php echo esc_attr( $card['anchor'] ); ?>" tabindex="-1">
						<?php
						echo slc_picture(
							array(
								'field'  => $card['image'],
								'file'   => $card['file'],
								'width'  => 371,
								'height' => 235,
								'alt'    => $card['alt'],
								'class'  => 'facility-card-photo',
							)
						);
						?>
						<div class="facility-card-copy">
							<h3><?php echo wp_kses_post( $card['title'] ); ?></h3>
							<div><?php echo wp_kses_post( $card['text'] ); ?></div>
						</div>
						<a class="text-link text-link--light" href="<?php echo esc_url( $card['url'] ); ?>"><?php echo esc_html( $card['link'] ); ?><?php slc_icon( 'arrow-light.svg' ); ?></a>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
		<div class="section-bar"><a class="bar-link" href="<?php echo esc_url( slc_discuss_url() ); ?>"><?php echo esc_html( slc_plain( 'facility_explore_bar', __( 'Discuss your project', 'streamlineconnect' ) ) ); ?><?php slc_icon( 'plus-orange.svg' ); ?></a></div>
	</section>

	<section class="section facility-project" aria-labelledby="related_projects">
		<div class="wrap">
			<div class="section-intro">
				<h2 class="section-heading" id="related_projects" tabindex="-1"><?php echo slc_inline( 'facility_projects_heading', __( 'Related projects', 'streamlineconnect' ) ); ?></h2>
				<div><?php echo slc_rich( 'facility_projects_intro', __( 'Streamline’s Zero Emission offices, crib rooms and ablution blocks supported crews installing a major wireless network at a Pilbara mine site. Powered by integrated solar and battery systems, they provided the project team with offices and amenities without separate diesel generators.', 'streamlineconnect' ) ); ?></div>
			</div>
		</div>
		<article class="project">
			<?php
			echo slc_picture(
				array(
					'field'  => 'facility_project_image',
					'file'   => 'images/facilities/project.jpg',
					'width'  => 716,
					'height' => 477,
					'alt'    => slc_plain( 'facility_project_alt', __( 'Zero Emission Rooms lined along a red-dirt track at sunset.', 'streamlineconnect' ) ),
					'class'  => 'facility-project-photo',
				)
			);
			?>
			<div class="project-copy">
				<h3><?php echo esc_html( slc_plain( 'facility_project_title', __( 'Rio Tinto rail operations', 'streamlineconnect' ) ) ); ?></h3>
				<div class="project-summary"><?php echo slc_rich( 'facility_project_summary', __( 'ZER supplied 20-foot office configurations to support rail operations, providing relocatable infrastructure that meets the changing requirements of regional rail environments.', 'streamlineconnect' ) ); ?></div>
				<ul class="chips">
					<li><?php echo esc_html( slc_plain( 'facility_project_chip_1', __( 'Facilities', 'streamlineconnect' ) ) ); ?></li>
					<li><?php echo esc_html( slc_plain( 'facility_project_chip_2', __( 'Power', 'streamlineconnect' ) ) ); ?></li>
				</ul>
			</div>
			<div class="project-spec">
				<dl>
					<div><dt><?php esc_html_e( 'Sector', 'streamlineconnect' ); ?></dt><dd><?php echo esc_html( slc_plain( 'facility_project_sector', __( 'Mining and resources', 'streamlineconnect' ) ) ); ?></dd></div>
					<div><dt><?php esc_html_e( 'Client', 'streamlineconnect' ); ?></dt><dd><?php echo esc_html( slc_plain( 'facility_project_client', __( 'Mining operator', 'streamlineconnect' ) ) ); ?></dd></div>
					<div><dt><?php esc_html_e( 'Location', 'streamlineconnect' ); ?></dt><dd><?php echo esc_html( slc_plain( 'facility_project_location', __( 'Pilbara, WA', 'streamlineconnect' ) ) ); ?></dd></div>
				</dl>
			</div>
		</article>
		<div class="section-bar"><a class="bar-link" href="<?php echo esc_url( slc_href( 'facility_projects_url', slc_url( '/projects/' ) ) ); ?>"><?php echo esc_html( slc_plain( 'facility_projects_bar', __( 'Explore projects', 'streamlineconnect' ) ) ); ?><?php slc_icon( 'plus-orange.svg' ); ?></a></div>
	</section>

	<section class="facility-built" aria-labelledby="facility_built_heading">
		<?php
		echo slc_picture(
			array(
				'field'  => 'facility_built_image',
				'file'   => 'images/facilities/built-yard.jpg',
				'width'  => 1920,
				'height' => 720,
				'alt'    => slc_plain( 'facility_built_alt', __( 'A Zero Emission Room and an Ora Banda Mining room in the yard outside the factory.', 'streamlineconnect' ) ),
				'class'  => 'facility-built-photo',
			)
		);
		?>
		<div class="facility-built-scrim" aria-hidden="true"></div>
		<div class="wrap facility-built-copy">
			<h2 id="facility_built_heading"><?php echo slc_inline( 'facility_built_heading', __( 'Built here.<br>Delivered with confidence.', 'streamlineconnect' ) ); ?></h2>
			<div>
				<div class="facility-built-text"><?php echo slc_rich( 'facility_built_body', __( 'We manufacture and fit out our modular facilities in Western Australia, completing electrical, mechanical and other integrated systems before they leave our facility. This reduces work on site and provides greater control over quality before delivery.', 'streamlineconnect' ) ); ?></div>
				<a class="text-link text-link--light" href="<?php echo esc_url( slc_href( 'facility_built_url', slc_url( '/capabilities/modular-infrastructure/' ) ) ); ?>"><?php echo esc_html( slc_plain( 'facility_built_link', __( 'Explore our modular infrastructure capability', 'streamlineconnect' ) ) ); ?><?php slc_icon( 'arrow-light.svg' ); ?></a>
			</div>
		</div>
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
