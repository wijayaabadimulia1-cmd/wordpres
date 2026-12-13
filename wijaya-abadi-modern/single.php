<?php
/**
 * Single post and theme-managed item detail.
 *
 * @package WijayaAbadiModern
 */

get_header();
wam_breadcrumbs();
?>
<main id="main-content" class="section container content-layout">
	<?php while ( have_posts() ) : the_post(); ?>
		<article <?php post_class( 'entry-content-wrap' ); ?>><header class="page-heading"><p class="eyebrow eyebrow--red"><?php echo esc_html( get_post_type_object( get_post_type() )->labels->singular_name ); ?></p><h1><?php the_title(); ?></h1><?php if ( 'wam_promo' === get_post_type() && get_post_meta( get_the_ID(), '_wam_period', true ) ) : ?><p class="post-meta"><?php echo esc_html( get_post_meta( get_the_ID(), '_wam_period', true ) ); ?></p><?php endif; ?></header><?php if ( has_post_thumbnail() ) : ?><div class="entry-featured-image"><?php the_post_thumbnail( 'large', array( 'loading' => 'eager' ) ); ?></div><?php endif; ?><?php if ( 'wam_motor' === get_post_type() && get_post_meta( get_the_ID(), '_wam_price', true ) ) : ?><p class="product-price"><?php echo esc_html( wam_format_price( get_post_meta( get_the_ID(), '_wam_price', true ) ) ); ?></p><?php endif; ?><div class="entry-content"><?php the_content(); ?></div><?php if ( 'wam_promo' === get_post_type() || 'wam_motor' === get_post_type() ) : ?><div class="entry-cta"><?php wam_whatsapp_button( __( 'Konsultasikan via WhatsApp', 'wijaya-abadi-modern' ), 'button button--primary', sprintf( __( 'Halo, saya ingin bertanya mengenai %s. Halaman: %s', 'wijaya-abadi-modern' ), get_the_title(), get_permalink() ) ); ?></div><?php endif; ?></article>
	<?php endwhile; ?>
</main>
<?php get_footer(); ?>
