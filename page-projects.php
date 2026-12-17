<?php
/**
 * Template Name: Projects
 *
 * Projects listing. Header, enquiry band, and footer are shared.
 *
 * @package StreamlineConnect
 */

get_header();
?>
<main id="main">
	<section class="hero projects-hero" aria-label="<?php esc_attr_e( 'Projects', 'streamlineconnect' ); ?>">
		<?php
		echo slc_picture(
			array(
				'field'         => 'projects_hero_image',
				'file'          => 'images/projects/hero-outback.jpg',
				'width'         => 1920,
				'height'        => 729,
				'alt'           => slc_plain( 'projects_hero_alt', __( 'Modular buildings, a solar array, and a communications tower on red outback ground.', 'streamlineconnect' ) ),
				'class'         => 'hero-photo',
				'loading'       => 'eager',
				'fetchpriority' => 'high',
			)
		);
		?>
		<div class="hero-scrim" aria-hidden="true"></div>
		<div class="hero-body">
			<nav class="projects-crumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'streamlineconnect' ); ?>">
				<a href="<?php echo esc_url( slc_url( '/' ) ); ?>"><?php echo esc_html( slc_plain( 'projects_breadcrumb_home', __( 'Home', 'streamlineconnect' ) ) ); ?></a>
				<span aria-hidden="true">/</span>
				<span aria-current="page"><?php echo esc_html( slc_plain( 'projects_breadcrumb_current', __( 'Projects', 'streamlineconnect' ) ) ); ?></span>
			</nav>
			<div class="hero-copy">
				<div class="hero-text" data-reveal data-reveal-on="load" style="--i:0">
					<h1><?php echo slc_inline( 'projects_heading', __( 'Projects', 'streamlineconnect' ) ); ?></h1>
					<div class="hero-intro"><?php echo slc_rich( 'projects_intro', __( 'Explore projects across communications, power and modular infrastructure, from metropolitan and regional sites to some of Australia’s most remote operating environments.', 'streamlineconnect' ) ); ?></div>
				</div>
			</div>
		</div>
	</section>

	<section class="section" aria-labelledby="project_case_studies">
		<div class="wrap">
			<h2 class="section-heading" id="project_case_studies" data-reveal tabindex="-1"><?php echo slc_inline( 'projects_list_heading', __( 'Our Projects', 'streamlineconnect' ) ); ?></h2>
			<?php $slc_active = slc_requested_project_filter(); ?>
			<div class="project-filters" data-project-filters data-reveal style="--i:1" role="group" aria-label="<?php esc_attr_e( 'Project filters', 'streamlineconnect' ); ?>">
				<?php foreach ( slc_project_filters() as $slc_filter => $slc_label ) : ?>
					<button class="project-filter<?php echo $slc_active === $slc_filter ? ' is-selected' : ''; ?>" type="button" data-project-filter="<?php echo esc_attr( $slc_filter ); ?>" aria-pressed="<?php echo $slc_active === $slc_filter ? 'true' : 'false'; ?>"><?php echo esc_html( slc_plain( $slc_label[0], $slc_label[1] ) ); ?></button>
				<?php endforeach; ?>
			</div>
			<?php
			$slc_cards   = slc_project_listing_cards();
			$slc_visible = 0;
			?>
			<div class="project-grid" data-reveal="fade" style="--i:2">
				<?php foreach ( $slc_cards as $card ) : ?>
					<?php $slc_show = 'all' === $slc_active || in_array( $slc_active, $card['filters'], true ); ?>
					<?php if ( $slc_show ) { $slc_visible++; } ?>
					<a class="project-card" href="<?php echo esc_url( $card['url'] ); ?>" data-project-capabilities="<?php echo esc_attr( implode( '|', $card['filters'] ) ); ?>"<?php echo $slc_show ? '' : ' hidden'; ?>>
						<div class="project-card-media">
							<?php if ( $card['image'] ) : ?>
								<?php echo wp_get_attachment_image( $card['image'], 'large', false, array( 'alt' => $card['alt'] ) ); ?>
							<?php endif; ?>
						</div>
						<div class="project-card-copy">
							<?php if ( '' !== $card['capability'] ) : ?>
								<p class="project-card-capability"><?php echo esc_html( $card['capability'] ); ?></p>
							<?php endif; ?>
							<p class="project-card-title"><?php echo esc_html( $card['title'] ); ?></p>
						</div>
						<dl class="project-card-meta">
							<div>
								<dt><?php echo esc_html( slc_plain( 'projects_client_label', __( 'Client', 'streamlineconnect' ) ) ); ?></dt>
								<dd><?php echo esc_html( $card['client'] ); ?></dd>
							</div>
							<div>
								<dt><?php echo esc_html( slc_plain( 'projects_region_label', __( 'Region', 'streamlineconnect' ) ) ); ?></dt>
								<dd><?php echo esc_html( $card['region'] ); ?></dd>
							</div>
						</dl>
						<span class="project-card-action"><span class="bar-link"><?php echo esc_html( slc_plain( 'projects_view_label', __( 'View project', 'streamlineconnect' ) ) ); ?><?php slc_icon( 'plus-orange.svg' ); ?></span></span>
					</a>
				<?php endforeach; ?>
				<p class="project-empty" id="project_empty" data-project-empty role="status"<?php echo $slc_visible ? ' hidden' : ''; ?>><?php esc_html_e( 'No projects available.', 'streamlineconnect' ); ?></p>
			</div>
		</div>
	</section>
</main>
<?php
get_footer();
