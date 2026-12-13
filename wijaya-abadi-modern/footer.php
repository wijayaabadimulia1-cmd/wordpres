<?php
/**
 * Site footer.
 *
 * @package WijayaAbadiModern
 */
?>
<footer class="site-footer">
	<div class="container footer-grid">
		<div class="footer-brand">
			<a class="brand brand--footer" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<?php if ( has_custom_logo() ) : echo wp_get_attachment_image( get_theme_mod( 'custom_logo' ), 'full', false, array( 'class' => 'custom-logo', 'alt' => get_bloginfo( 'name' ) ) ); else : ?>
					<img class="brand-mark" src="<?php echo esc_url( WAM_THEME_URI . '/assets/images/honda-logo.jpg' ); ?>" alt="" aria-hidden="true" width="44" height="42"><span class="brand-name"><?php echo esc_html( get_bloginfo( 'name' ) ? get_bloginfo( 'name' ) : 'Wijaya Abadi Mulia' ); ?><small>HONDA MOTORCYCLE</small></span>
				<?php endif; ?>
			</a>
			<p><?php echo esc_html( get_theme_mod( 'wam_description', __( 'Temukan pilihan motor Honda dan konsultasikan kebutuhan pembelian Anda bersama Wijaya Abadi Mulia.', 'wijaya-abadi-modern' ) ) ); ?></p>
			<div class="social-links">
				<?php foreach ( array( 'Instagram' => get_theme_mod( 'wam_instagram' ), 'Facebook' => get_theme_mod( 'wam_facebook' ) ) as $social => $url ) : ?>
					<?php if ( $url ) : ?><a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $social ); ?></a><?php endif; ?>
				<?php endforeach; ?>
			</div>
		</div>
		<div class="footer-links">
			<h2><?php esc_html_e( 'Jelajahi', 'wijaya-abadi-modern' ); ?></h2>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer',
					'container'      => false,
					'menu_class'     => 'footer-menu',
					'fallback_cb'    => 'wam_fallback_menu',
					'depth'          => 1,
				)
			);
			?>
		</div>
		<div class="footer-contact">
			<h2><?php esc_html_e( 'Hubungi kami', 'wijaya-abadi-modern' ); ?></h2>
			<?php if ( get_theme_mod( 'wam_address' ) ) : ?><p><?php echo nl2br( esc_html( get_theme_mod( 'wam_address' ) ) ); ?></p><?php endif; ?>
			<p><a href="tel:<?php echo esc_attr( preg_replace( '/[^+\d]/', '', wam_get_phone_number() ) ); ?>"><?php echo esc_html( wam_get_phone_number() ); ?></a></p>
			<?php if ( get_theme_mod( 'wam_email' ) ) : ?><p><a href="mailto:<?php echo esc_attr( get_theme_mod( 'wam_email' ) ); ?>"><?php echo esc_html( get_theme_mod( 'wam_email' ) ); ?></a></p><?php endif; ?>
			<?php if ( ! get_theme_mod( 'wam_address' ) && ! get_theme_mod( 'wam_email' ) ) : ?>
				<?php wam_whatsapp_button( __( 'Chat WhatsApp', 'wijaya-abadi-modern' ), 'text-link' ); ?>
			<?php endif; ?>
		</div>
	</div>
	<div class="footer-bottom">
		<div class="container"><p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( get_bloginfo( 'name' ) ? get_bloginfo( 'name' ) : 'Wijaya Abadi Mulia' ); ?>. <?php esc_html_e( 'Seluruh hak cipta dilindungi.', 'wijaya-abadi-modern' ); ?></p></div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
