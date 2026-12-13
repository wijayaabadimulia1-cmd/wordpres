<?php
/**
 * Pages retain their existing content and URLs.
 *
 * @package WijayaAbadiModern
 */

get_header();
wam_breadcrumbs();
?>
<main id="main-content" class="section container content-layout">
	<?php while ( have_posts() ) : the_post(); ?>
		<article <?php post_class( 'entry-content-wrap' ); ?>><header class="page-heading"><p class="eyebrow eyebrow--red"><?php esc_html_e( 'WIJAYA ABADI MULIA', 'wijaya-abadi-modern' ); ?></p><h1><?php the_title(); ?></h1></header><?php if ( has_post_thumbnail() ) : ?><div class="entry-featured-image"><?php the_post_thumbnail( 'large', array( 'loading' => 'eager' ) ); ?></div><?php endif; ?><div class="entry-content"><?php the_content(); ?></div><?php wp_link_pages(); ?></article>
	<?php endwhile; ?>
</main>
<?php get_footer(); ?>
