<?php
/**
 * Archive template.
 *
 * @package WijayaAbadiModern
 */

get_header();
wam_breadcrumbs();
?>
<main id="main-content" class="section container content-layout">
	<header class="page-heading"><p class="eyebrow eyebrow--red"><?php esc_html_e( 'JELAJAHI', 'wijaya-abadi-modern' ); ?></p><h1><?php the_archive_title(); ?></h1><?php the_archive_description( '<div class="archive-description">', '</div>' ); ?></header>
	<?php if ( have_posts() ) : ?><div class="<?php echo is_post_type_archive( 'wam_motor' ) ? 'product-grid' : 'post-list'; ?>"><?php while ( have_posts() ) : the_post(); ?>
		<?php if ( is_post_type_archive( 'wam_motor' ) ) : ?>
			<article <?php post_class( 'product-card' ); ?>><?php if ( has_post_thumbnail() ) : ?><a class="product-image-wrap" href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'large', array( 'loading' => 'lazy' ) ); ?></a><?php endif; ?><div class="product-info"><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><p class="product-price"><?php echo esc_html( wam_format_price( get_post_meta( get_the_ID(), '_wam_price', true ) ) ); ?></p><a class="button button--dark" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Detail', 'wijaya-abadi-modern' ); ?></a></div></article>
		<?php else : ?><article <?php post_class( 'post-card' ); ?>><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><p class="post-meta"><?php echo esc_html( get_the_date() ); ?></p><?php the_excerpt(); ?><a class="text-link" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Baca selengkapnya', 'wijaya-abadi-modern' ); ?></a></article><?php endif; ?>
	<?php endwhile; ?></div><?php the_posts_pagination(); ?><?php else : ?><p><?php esc_html_e( 'Belum ada konten untuk ditampilkan.', 'wijaya-abadi-modern' ); ?></p><?php endif; ?>
</main>
<?php get_footer(); ?>
