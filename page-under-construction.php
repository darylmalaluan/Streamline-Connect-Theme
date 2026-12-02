<?php
/**
 * Template Name: Under Construction
 *
 * Temporary front page. The home template remains for when Home is the front page again.
 *
 * @package StreamlineConnect
 */

get_header();
?>
<main id="main">
	<section class="holding" aria-labelledby="under-construction-title">
		<img class="holding-photo" src="<?php echo esc_url( slc_asset( 'images/home/hero.jpg' ) ); ?>" alt="" width="2752" height="1536">
		<div class="holding-scrim" aria-hidden="true"></div>
		<div class="holding-card">
			<img class="holding-logo" src="<?php echo esc_url( slc_asset( 'images/logo.svg' ) ); ?>" alt="<?php esc_attr_e( 'Streamline Connect', 'streamlineconnect' ); ?>" width="240" height="31">
			<img class="stripes" src="<?php echo esc_url( slc_asset( 'icons/stripes.svg' ) ); ?>" alt="" width="24" height="8">
			<h1 class="heading-1" id="under-construction-title" data-reveal data-reveal-on="load" style="--i:0"><?php esc_html_e( 'Under construction', 'streamlineconnect' ); ?></h1>
			<p class="lede" data-reveal data-reveal-on="load" style="--i:1"><?php esc_html_e( 'Streamline Connect’s website is being prepared. Please check back soon.', 'streamlineconnect' ); ?></p>
		</div>
	</section>
</main>
<?php
get_footer();
