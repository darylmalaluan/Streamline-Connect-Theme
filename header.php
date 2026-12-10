<?php
/**
 * Site header and primary navigation.
 *
 * @package StreamlineConnect
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$slc_menus = slc_nav_menus();
?><!DOCTYPE html>
<html <?php language_attributes(); ?> class="no-js">
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<script>document.documentElement.className=document.documentElement.className.replace('no-js','js');</script>
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<!-- Skip link: first focusable control, jumps to #main. -->
<a class="skip-link" href="#main"><?php esc_html_e( 'Skip to content', 'streamlineconnect' ); ?></a>
<?php if ( ! function_exists( 'slc_project_chrome_hidden' ) || ! slc_project_chrome_hidden() ) : ?>
<!-- Header: logo, the mobile menu button, then the primary navigation. -->
<header class="site-header" id="top" tabindex="-1" data-header>
	<div class="header-bar">
		<a class="logo" href="<?php echo esc_url( slc_url( '/' ) ); ?>"><?php
			echo slc_picture(
				array(
					'field'      => 'header_logo',
					'file'       => 'images/logo.svg',
					'width'      => 240,
					'height'     => 31,
					'alt'        => 'Streamline Connect',
					'attr_field' => 'header_logo',
					'loading'    => 'eager',
				)
			);
		?></a>
		<button class="menu-toggle" type="button" data-menu-toggle aria-expanded="false" aria-controls="site_nav"><?php esc_html_e( 'Menu', 'streamlineconnect' ); ?></button>
		<!-- Primary nav: menu Discuss button, each item, then the bar Discuss button. -->
		<nav class="site-nav" id="site_nav" aria-label="<?php esc_attr_e( 'Primary', 'streamlineconnect' ); ?>">
			<a<?php echo slc_attr_html( 'discuss_menu_label', 'btn nav-cta nav-cta--menu' ); ?> href="<?php echo esc_url( slc_discuss_url() ); ?>"><?php echo esc_html( slc_discuss_label( 'discuss_menu_label' ) ); ?><?php slc_icon( 'plus.svg' ); ?></a>
			<?php foreach ( slc_nav_items() as $item ) : ?>
				<?php if ( ! empty( $item['panel'] ) && isset( $slc_menus[ $item['panel'] ] ) ) : ?>
					<?php
					$slc_menu = $slc_menus[ $item['panel'] ];
					?>
					<div class="nav-group">
						<button<?php echo slc_attr_html( $item['field'], 'nav-button' . ( slc_nav_is_current( $item['root'] ) ? ' is-current' : '' ) ); ?> type="button" data-nav-toggle aria-expanded="false" aria-controls="<?php echo esc_attr( $slc_menu['id'] ); ?>"<?php echo slc_nav_is_current( $item['root'] ) ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $item['label'] ); ?><?php slc_icon( 'chevron.svg' ); ?></button>
						<?php // Clip under the bar. The panel slides out of it on a wide screen. ?>
						<div class="mega-clip">
							<?php slc_render_mega_menu( $slc_menu ); ?>
						</div>
					</div>
				<?php else : ?>
					<a<?php echo slc_attr_html( $item['field'], 'nav-link' . ( empty( $item['chevron'] ) ? ' nav-link--plain' : '' ) . ( slc_nav_is_current( $item['root'] ) ? ' is-current' : '' ) ); ?> href="<?php echo esc_url( $item['url'] ); ?>"<?php echo slc_nav_is_current( $item['root'] ) ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $item['label'] ); ?><?php
					if ( ! empty( $item['chevron'] ) ) {
						slc_icon( 'chevron.svg' );
					}
					?></a>
				<?php endif; ?>
			<?php endforeach; ?>
			<a<?php echo slc_attr_html( 'discuss_header_label', 'btn nav-cta nav-cta--bar' ); ?> href="<?php echo esc_url( slc_discuss_url() ); ?>"><?php echo esc_html( slc_discuss_label( 'discuss_header_label' ) ); ?><?php slc_icon( 'plus.svg' ); ?></a>
		</nav>
	</div>
</header>
<div class="header-spacer" data-header-spacer hidden></div>
<!-- Scrim: covers the page while the menu is open. -->
<div class="scrim" data-scrim hidden></div>
<?php endif; ?>
