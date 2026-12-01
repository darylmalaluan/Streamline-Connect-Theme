<?php
/**
 * Template Name: Products
 *
 * Products index. The columns match the Products menu.
 *
 * @package StreamlineConnect
 */

get_header();

$slc_products_menu           = slc_products_menu();
$slc_products_menu['static'] = true;
?>
<main id="main">
	<section class="products-index">
		<div class="wrap">
			<nav class="products-crumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'streamlineconnect' ); ?>">
				<a href="<?php echo esc_url( slc_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'streamlineconnect' ); ?></a>
				<span aria-hidden="true">/</span>
				<span aria-current="page"><?php echo esc_html( slc_plain( 'menu_products_title', $slc_products_menu['title'] ) ); ?></span>
			</nav>
		</div>
		<?php slc_render_mega_menu( $slc_products_menu ); ?>
	</section>
</main>
<?php
get_footer();
