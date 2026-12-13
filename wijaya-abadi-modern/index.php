<?php
/**
 * Main fallback template.
 *
 * @package WijayaAbadiModern
 */

get_header();
wam_breadcrumbs();
?>
<main id="main-content" class="section container content-layout">
	<?php if ( have_posts() ) : ?>
		<header class="page-heading"><p class="eyebrow eyebrow--red"><?php esc_html_e( 'WIJAYA ABADI MULIA', 'wijaya-abadi-modern' ); ?></p><h1><?php echo esc_html( get_bloginfo( 'name' ) ); ?></h1></header>
		<div class="post-list"><?php while ( have_posts() ) : the_post(); ?><article <?php post_class( 'post-card' ); ?>><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><p class="post-meta"><?php echo esc_html( get_the_date() ); ?></p><?php the_excerpt(); ?><a class="text-link" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Baca selengkapnya', 'wijaya-abadi-modern' ); ?></a></article><?php endwhile; ?></div>
		<?php the_posts_pagination(); ?>
	<?php else : ?><h1><?php esc_html_e( 'Belum ada konten.', 'wijaya-abadi-modern' ); ?></h1><?php endif; ?>
</main>
<?php get_footer(); ?>
