<?php
/**
 * Homepage.
 *
 * @package WijayaAbadiModern
 */

get_header();
?>
<main id="main-content">
	<?php get_template_part( 'template-parts/hero' ); ?>
	<?php get_template_part( 'template-parts/services' ); ?>
	<?php get_template_part( 'template-parts/about' ); ?>
	<?php get_template_part( 'template-parts/catalog' ); ?>
	<?php get_template_part( 'template-parts/promo' ); ?>
	<?php get_template_part( 'template-parts/simulator' ); ?>
	<?php get_template_part( 'template-parts/testimonials' ); ?>
	<?php get_template_part( 'template-parts/contact' ); ?>
</main>
<?php get_footer(); ?>
