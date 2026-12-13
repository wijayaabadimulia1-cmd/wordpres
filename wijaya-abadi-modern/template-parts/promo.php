<?php
/**
 * Promos loaded from the configured API.
 *
 * @package WijayaAbadiModern
 */

?>
<section class="section promo-section" id="promo">
	<div class="container">
		<div class="section-heading section-heading--light">
			<div><p class="eyebrow"><?php esc_html_e( 'INFO TERBARU', 'wijaya-abadi-modern' ); ?></p><h2><?php esc_html_e( 'Promo & penawaran', 'wijaya-abadi-modern' ); ?></h2></div>
			<p><?php esc_html_e( 'Hubungi kami untuk memastikan detail dan periode penawaran.', 'wijaya-abadi-modern' ); ?></p>
		</div>
		<p class="promo-status" data-promo-status aria-live="polite"><?php esc_html_e( 'Memuat promo terbaru…', 'wijaya-abadi-modern' ); ?></p>
		<div class="promo-grid" data-promo-grid></div>
	</div>
</section>
