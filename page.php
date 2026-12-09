<?php
/**
 * Interior pages.
 *
 * @package StreamlineConnect
 */

get_header();
?>
<main id="main">
	<?php
	while ( have_posts() ) :
		the_post();
		slc_entry_hero();
		?>
	<div class="page-main entry-page">
		<!-- Interior page: classic editor content. -->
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
</main>
<?php
get_footer();
