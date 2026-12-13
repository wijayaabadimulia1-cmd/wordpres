<?php
/**
 * Search results.
 *
 * @package WijayaAbadiModern
 */

get_header();
wam_breadcrumbs();
?>
<main id="main-content" class="section container content-layout"><header class="page-heading"><p class="eyebrow eyebrow--red"><?php esc_html_e( 'PENCARIAN', 'wijaya-abadi-modern' ); ?></p><h1><?php printf( esc_html__( 'Hasil untuk: %s', 'wijaya-abadi-modern' ), esc_html( get_search_query() ) ); ?></h1><?php get_search_form(); ?></header><?php if ( have_posts() ) : ?><div class="post-list"><?php while ( have_posts() ) : the_post(); ?><article class="post-card"><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><p class="post-meta"><?php echo esc_html( get_the_date() ); ?></p><?php the_excerpt(); ?></article><?php endwhile; ?></div><?php the_posts_pagination(); ?><?php else : ?><p><?php esc_html_e( 'Tidak ada hasil yang cocok. Coba kata kunci lain.', 'wijaya-abadi-modern' ); ?></p><?php endif; ?></main>
<?php get_footer(); ?>
