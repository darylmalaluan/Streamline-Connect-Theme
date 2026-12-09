<?php
/**
 * Fallback loop.
 *
 * @package StreamlineConnect
 */

get_header();
?>
<main id="main">
	<?php if ( have_posts() ) : ?>
		<?php if ( is_singular() ) : ?>
			<?php
			while ( have_posts() ) :
				the_post();
				slc_entry_hero();
				?>
	<div class="page-main entry-page">
		<!-- Post: classic editor content. -->
		<div class="wrap">
			<article <?php post_class(); ?>>
				<?php if ( ! slc_entry_has_hero() ) : ?>
				<h1><?php the_title(); ?></h1>
				<?php endif; ?>
				<div class="entry"><?php the_content(); ?></div>
			</article>
		</div>
	</div>
				<?php
			endwhile;
			?>
		<?php else : ?>
	<div class="page-main entry-page">
		<!-- Fallback: each post title and content, or the empty heading. -->
		<div class="wrap">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
			<article <?php post_class(); ?>>
				<h1><?php the_title(); ?></h1>
				<div class="entry"><?php the_content(); ?></div>
			</article>
				<?php
			endwhile;
			?>
		</div>
	</div>
		<?php endif; ?>
	<?php else : ?>
	<div class="page-main entry-page">
		<!-- Fallback: empty result. -->
		<div class="wrap">
			<h1><?php esc_html_e( 'Nothing found', 'streamlineconnect' ); ?></h1>
		</div>
	</div>
	<?php endif; ?>
</main>
<?php
get_footer();
