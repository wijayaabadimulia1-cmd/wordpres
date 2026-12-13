<?php
/**
 * Customer testimonials and dealer photo gallery.
 *
 * @package WijayaAbadiModern
 */

$testimonials = get_posts( array( 'post_type' => 'wam_testimonial', 'post_status' => 'publish', 'posts_per_page' => 6, 'orderby' => 'date', 'order' => 'DESC' ) );
$gallery = get_posts( array( 'post_type' => 'wam_gallery', 'post_status' => 'publish', 'posts_per_page' => 8, 'orderby' => 'menu_order date', 'order' => 'ASC' ) );
if ( empty( $testimonials ) && empty( $gallery ) ) {
	return;
}
?>
<?php if ( $testimonials ) : ?>
	<section class="section testimonials-section">
		<div class="container"><div class="section-heading"><div><p class="eyebrow eyebrow--red"><?php esc_html_e( 'PENGALAMAN PELANGGAN', 'wijaya-abadi-modern' ); ?></p><h2><?php esc_html_e( 'Cerita dari pelanggan', 'wijaya-abadi-modern' ); ?></h2></div></div>
			<div class="testimonial-grid"><?php foreach ( $testimonials as $item ) : ?><article class="testimonial-card"><span class="quote-mark" aria-hidden="true">“</span><blockquote><?php echo wp_kses_post( wpautop( $item->post_content ) ); ?></blockquote><p class="testimonial-author"><?php echo esc_html( get_the_title( $item ) ); ?></p></article><?php endforeach; ?></div>
		</div>
	</section>
<?php endif; ?>
<?php if ( $gallery ) : ?>
	<section class="section gallery-section"><div class="container"><div class="section-heading"><div><p class="eyebrow eyebrow--red"><?php esc_html_e( 'MOMEN WIJAYA ABADI', 'wijaya-abadi-modern' ); ?></p><h2><?php esc_html_e( 'Galeri', 'wijaya-abadi-modern' ); ?></h2></div><div class="gallery-controls"><button type="button" data-gallery-prev aria-label="<?php esc_attr_e( 'Foto sebelumnya', 'wijaya-abadi-modern' ); ?>">←</button><button type="button" data-gallery-next aria-label="<?php esc_attr_e( 'Foto berikutnya', 'wijaya-abadi-modern' ); ?>">→</button></div></div><div class="gallery-viewport" data-gallery-viewport><div class="gallery-grid"><?php foreach ( $gallery as $item ) : if ( has_post_thumbnail( $item ) ) : ?><a href="<?php echo esc_url( get_permalink( $item ) ); ?>" class="gallery-item"><?php echo get_the_post_thumbnail( $item, 'large', array( 'loading' => 'lazy', 'alt' => esc_attr( get_the_title( $item ) ) ) ); ?><span><?php echo esc_html( get_the_title( $item ) ); ?></span></a><?php endif; endforeach; ?></div></div></div></section>
<?php endif; ?>
