<?php
/**
 * Configurable three-slide hero.
 *
 * @package WijayaAbadiModern
 */

$slides = array();
for ( $i = 1; $i <= 3; $i++ ) {
	$title = trim( (string) get_theme_mod( "wam_hero_{$i}_title", 1 === $i ? 'RIDE BEYOND THE LIMIT' : '' ) );
	$image = trim( (string) get_theme_mod( "wam_hero_{$i}_image", 1 === $i ? 'https://wijayaabadimulia.com/wp-content/uploads/2026/09/homebanner-03072026-062047.webp' : '' ) );
	if ( $title && $image ) {
		$slides[] = array(
			'title'    => $title,
			'subtitle' => get_theme_mod( "wam_hero_{$i}_subtitle", 1 === $i ? 'Temukan motor Honda impianmu dengan harga terbaik dan proses pembelian mudah.' : '' ),
			'image'    => $image,
		);
	}
}
if ( empty( $slides ) ) {
	$slides[] = array(
		'title'    => __( 'RIDE BEYOND THE LIMIT', 'wijaya-abadi-modern' ),
		'subtitle' => __( 'Temukan motor Honda impianmu dengan harga terbaik dan proses pembelian mudah.', 'wijaya-abadi-modern' ),
		'image'    => '',
	);
}
?>
<section class="hero" aria-label="<?php esc_attr_e( 'Pilihan motor Honda', 'wijaya-abadi-modern' ); ?>" data-hero>
	<?php foreach ( $slides as $index => $slide ) : ?>
		<div class="hero-slide<?php echo 0 === $index ? ' is-active' : ''; ?>" data-hero-slide aria-hidden="<?php echo 0 === $index ? 'false' : 'true'; ?>">
			<?php if ( $slide['image'] ) : ?><img class="hero-image" src="<?php echo esc_url( $slide['image'] ); ?>" alt="" <?php echo 0 === $index ? 'fetchpriority="high" decoding="async"' : 'loading="lazy" decoding="async"'; ?>><?php endif; ?>
			<div class="hero-overlay"></div>
			<div class="container hero-content">
				<p class="eyebrow"><?php esc_html_e( 'WIJAYA ABADI MULIA / HONDA MOTORCYCLE', 'wijaya-abadi-modern' ); ?></p>
				<h1><?php echo esc_html( $slide['title'] ); ?></h1>
				<p class="hero-subtitle"><?php echo esc_html( $slide['subtitle'] ); ?></p>
				<div class="hero-actions">
					<a class="button button--light" href="#katalog"><?php esc_html_e( 'Lihat katalog', 'wijaya-abadi-modern' ); ?><span aria-hidden="true">↗</span></a>
					<a class="button button--outline-light" href="<?php echo esc_url( wam_contact_url() ); ?>"<?php echo 0 === strpos( wam_contact_url(), 'https://wa.me/' ) ? ' target="_blank" rel="noopener noreferrer" data-wa-link' : ''; ?>><?php esc_html_e( 'Hubungi kami', 'wijaya-abadi-modern' ); ?></a>
				</div>
			</div>
			<span class="hero-index"><?php echo esc_html( sprintf( '%02d / %02d', $index + 1, count( $slides ) ) ); ?></span>
		</div>
	<?php endforeach; ?>
	<?php if ( count( $slides ) > 1 ) : ?>
		<div class="hero-controls" aria-label="<?php esc_attr_e( 'Kontrol banner', 'wijaya-abadi-modern' ); ?>">
			<button type="button" data-hero-prev aria-label="<?php esc_attr_e( 'Banner sebelumnya', 'wijaya-abadi-modern' ); ?>">←</button>
			<button type="button" data-hero-next aria-label="<?php esc_attr_e( 'Banner berikutnya', 'wijaya-abadi-modern' ); ?>">→</button>
		</div>
	<?php endif; ?>
</section>
