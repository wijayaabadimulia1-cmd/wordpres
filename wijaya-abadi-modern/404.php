<?php
/**
 * Not found.
 *
 * @package WijayaAbadiModern
 */

get_header();
?>
<main id="main-content" class="section container not-found"><p class="eyebrow eyebrow--red">404</p><h1><?php esc_html_e( 'Halaman tidak ditemukan', 'wijaya-abadi-modern' ); ?></h1><p><?php esc_html_e( 'Halaman yang Anda cari mungkin telah dipindahkan atau alamatnya tidak tersedia.', 'wijaya-abadi-modern' ); ?></p><a class="button button--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Kembali ke beranda', 'wijaya-abadi-modern' ); ?></a></main>
<?php get_footer(); ?>
