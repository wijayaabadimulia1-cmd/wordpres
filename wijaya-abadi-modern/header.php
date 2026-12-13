<?php
/**
 * Site header.
 *
 * @package WijayaAbadiModern
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main-content"><?php esc_html_e( 'Lewati ke konten', 'wijaya-abadi-modern' ); ?></a>
<header class="site-header" data-site-header>
	<div class="header-inner container">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) . ' - Beranda' ); ?>">
			<?php if ( has_custom_logo() ) : ?>
				<?php echo wp_get_attachment_image( get_theme_mod( 'custom_logo' ), 'full', false, array( 'class' => 'custom-logo', 'alt' => get_bloginfo( 'name' ) ) ); ?>
			<?php else : ?>
				<img class="brand-mark" src="<?php echo esc_url( WAM_THEME_URI . '/assets/images/honda-logo.jpg' ); ?>" alt="" aria-hidden="true" width="44" height="42">
				<span class="brand-name"><?php echo esc_html( get_bloginfo( 'name' ) ? get_bloginfo( 'name' ) : 'Wijaya Abadi Mulia' ); ?><small>HONDA MOTORCYCLE</small></span>
			<?php endif; ?>
		</a>
		<button class="nav-toggle" type="button" aria-expanded="false" aria-controls="primary-navigation" data-nav-toggle>
			<span></span><span></span><span></span><span class="screen-reader-text"><?php esc_html_e( 'Buka menu', 'wijaya-abadi-modern' ); ?></span>
		</button>
		<nav class="primary-navigation" id="primary-navigation" aria-label="<?php esc_attr_e( 'Navigasi utama', 'wijaya-abadi-modern' ); ?>" data-primary-navigation>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'menu-list',
					'fallback_cb'    => 'wam_fallback_menu',
					'depth'          => 2,
				)
			);
			?>
		</nav>
		<?php wam_whatsapp_button( __( 'Konsultasi', 'wijaya-abadi-modern' ), 'button button--primary header-cta' ); ?>
	</div>
</header>
