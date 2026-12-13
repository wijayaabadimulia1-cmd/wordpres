<?php
/**
 * API-powered catalog with WordPress content fallback.
 *
 * @package WijayaAbadiModern
 */

$motors = wam_get_local_motors();
?>
<section class="section catalog-section" id="katalog" data-catalog>
	<div class="container">
		<div class="section-heading">
			<div><p class="eyebrow eyebrow--red"><?php esc_html_e( 'PILIHAN UNTUK SETIAP PERJALANAN', 'wijaya-abadi-modern' ); ?></p><h2><?php esc_html_e( 'Temukan motor Honda pilihanmu', 'wijaya-abadi-modern' ); ?></h2></div>
			<p><?php esc_html_e( 'Jelajahi pilihan motor, bandingkan harga, lalu konsultasikan detail terbaru dengan tim kami.', 'wijaya-abadi-modern' ); ?></p>
		</div>
		<div class="catalog-toolbar">
			<label class="search-control"><span class="screen-reader-text"><?php esc_html_e( 'Cari motor', 'wijaya-abadi-modern' ); ?></span><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg><input type="search" placeholder="<?php esc_attr_e( 'Cari nama motor…', 'wijaya-abadi-modern' ); ?>" data-catalog-search></label>
			<label class="select-control"><span class="screen-reader-text"><?php esc_html_e( 'Filter kategori', 'wijaya-abadi-modern' ); ?></span><select data-catalog-category><option value=""><?php esc_html_e( 'Semua kategori', 'wijaya-abadi-modern' ); ?></option></select></label>
			<label class="select-control"><span class="screen-reader-text"><?php esc_html_e( 'Urutkan harga', 'wijaya-abadi-modern' ); ?></span><select data-catalog-sort><option value=""><?php esc_html_e( 'Urutkan harga', 'wijaya-abadi-modern' ); ?></option><option value="asc"><?php esc_html_e( 'Harga terendah', 'wijaya-abadi-modern' ); ?></option><option value="desc"><?php esc_html_e( 'Harga tertinggi', 'wijaya-abadi-modern' ); ?></option></select></label>
		</div>
		<p class="catalog-status" aria-live="polite" data-catalog-status><?php echo $motors ? esc_html( sprintf( __( '%d pilihan motor', 'wijaya-abadi-modern' ), count( $motors ) ) ) : esc_html__( 'Memuat katalog motor…', 'wijaya-abadi-modern' ); ?></p>
		<div class="product-grid" data-product-grid>
			<?php foreach ( $motors as $motor ) : ?>
				<article class="product-card" data-motor-card data-name="<?php echo esc_attr( $motor['name'] ); ?>" data-category="<?php echo esc_attr( $motor['category'] ); ?>" data-price="<?php echo esc_attr( $motor['numericPrice'] ); ?>">
					<div class="product-image-wrap">
						<?php if ( $motor['image'] ) : ?><img src="<?php echo esc_url( $motor['image'] ); ?>" alt="<?php echo esc_attr( $motor['name'] ); ?>" loading="lazy" decoding="async"><?php else : ?><div class="product-image-placeholder" aria-hidden="true">HONDA</div><?php endif; ?>
						<span class="product-category"><?php echo esc_html( $motor['category'] ); ?></span>
					</div>
					<div class="product-info"><h3><?php echo esc_html( $motor['name'] ); ?></h3><p class="product-price-label"><?php esc_html_e( 'Harga OTR', 'wijaya-abadi-modern' ); ?></p><p class="product-price"><?php echo esc_html( wam_format_price( $motor['numericPrice'] ) ); ?></p>
						<div class="product-actions"><button class="button button--dark" type="button" data-product-detail><?php esc_html_e( 'Detail', 'wijaya-abadi-modern' ); ?></button><?php wam_whatsapp_button( __( 'Konsultasi', 'wijaya-abadi-modern' ), 'button button--outline-red', sprintf( __( 'Halo, saya ingin konsultasi tentang %s. Halaman: %s', 'wijaya-abadi-modern' ), $motor['name'], home_url( wp_unslash( $_SERVER['REQUEST_URI'] ?? '/' ) ) ) ); ?></div>
					</div>
					<script type="application/json" data-motor-json><?php echo wp_json_encode( $motor, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT ); ?></script>
				</article>
			<?php endforeach; ?>
		</div>
		<dialog class="product-dialog" data-product-dialog aria-labelledby="product-dialog-title"><button class="dialog-close" type="button" data-dialog-close aria-label="<?php esc_attr_e( 'Tutup detail', 'wijaya-abadi-modern' ); ?>">×</button><div data-dialog-content></div></dialog>
	</div>
</section>
