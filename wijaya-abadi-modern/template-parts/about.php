<?php
/**
 * About the dealership.
 *
 * @package WijayaAbadiModern
 */
?>
<section class="section about-section" id="tentang">
	<div class="container about-layout">
		<div class="about-mark"><img class="about-mark-logo" src="<?php echo esc_url( WAM_THEME_URI . '/assets/images/honda-logo.jpg' ); ?>" alt="<?php esc_attr_e( 'Logo Honda', 'wijaya-abadi-modern' ); ?>" width="144" height="136"><small>WIJAYA<br>ABADI MULIA</small></div>
		<div><p class="eyebrow eyebrow--red"><?php esc_html_e( 'TENTANG KAMI', 'wijaya-abadi-modern' ); ?></p><h2><?php echo esc_html( get_theme_mod( 'wam_about_title', __( 'Pilihan tepat untuk perjalananmu', 'wijaya-abadi-modern' ) ) ); ?></h2><p><?php echo esc_html( get_theme_mod( 'wam_about_text', __( 'Jelajahi pilihan motor Honda dan dapatkan informasi pembelian yang membantu Anda menentukan pilihan sesuai kebutuhan.', 'wijaya-abadi-modern' ) ) ); ?></p><a class="text-link" href="#kontak"><?php esc_html_e( 'Bicarakan kebutuhanmu', 'wijaya-abadi-modern' ); ?> <span aria-hidden="true">↗</span></a></div>
	</div>
</section>
