<?php
/**
 * Contact prompt.
 *
 * @package WijayaAbadiModern
 */
?>
<section class="contact-section" id="kontak">
	<div class="container contact-inner"><div><p class="eyebrow"><?php esc_html_e( 'LANGKAH BERIKUTNYA', 'wijaya-abadi-modern' ); ?></p><h2><?php esc_html_e( 'Temukan perjalananmu berikutnya.', 'wijaya-abadi-modern' ); ?></h2><p><?php esc_html_e( 'Tanyakan ketersediaan, harga terbaru, atau pilihan pembiayaan kepada tim kami.', 'wijaya-abadi-modern' ); ?></p></div><div class="contact-actions"><?php wam_whatsapp_button( __( 'Hubungi kami via WhatsApp', 'wijaya-abadi-modern' ), 'button button--light' ); ?><a class="button button--outline-light" href="tel:<?php echo esc_attr( preg_replace( '/[^+\d]/', '', wam_get_phone_number() ) ); ?>"><?php echo esc_html( sprintf( __( 'Telepon %s', 'wijaya-abadi-modern' ), wam_get_phone_number() ) ); ?></a></div></div>
</section>
