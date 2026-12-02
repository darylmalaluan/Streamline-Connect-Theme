<?php
/**
 * Capability archive.
 *
 * @package StreamlineConnect
 */

get_header();

$slc_term = get_queried_object();
?>
<main id="main" class="page-main">
	<div class="wrap narrow">
		<p class="case-kicker"><?php esc_html_e( 'Capability', 'streamlineconnect' ); ?></p>
		<h1><?php echo esc_html( $slc_term instanceof WP_Term ? $slc_term->name : '' ); ?></h1>
		<?php if ( $slc_term instanceof WP_Term && '' !== trim( $slc_term->description ) ) : ?>
			<div class="entry"><?php echo wp_kses_post( wpautop( $slc_term->description ) ); ?></div>
		<?php endif; ?>
		<?php if ( have_posts() ) : ?>
			<ul class="project-index">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<li>
						<a class="project-index-title" href="<?php echo esc_url( get_permalink() ); ?>"><?php the_title(); ?></a>
						<?php $slc_names = function_exists( 'slc_project_capability_names' ) ? slc_project_capability_names( get_the_ID() ) : array(); ?>
						<?php if ( $slc_names ) : ?>
							<p class="project-index-cats"><?php echo esc_html( implode( ' / ', $slc_names ) ); ?></p>
						<?php endif; ?>
					</li>
					<?php
				endwhile;
				?>
			</ul>
		<?php else : ?>
			<p class="entry"><?php esc_html_e( 'No projects in this capability.', 'streamlineconnect' ); ?></p>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
