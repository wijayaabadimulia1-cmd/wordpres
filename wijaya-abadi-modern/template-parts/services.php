<?php
/**
 * Key benefits.
 *
 * @package WijayaAbadiModern
 */

$icons = array(
	'<path d="M3 11 12 3l9 8v9a1 1 0 0 1-1 1h-6v-6h-4v6H4a1 1 0 0 1-1-1z"/><path d="M9 21v-6h6v6"/>',
	'<path d="m12 3 8 4v5c0 5-3.5 8-8 9-4.5-1-8-4-8-9V7z"/><path d="m8 12 2.5 2.5L16 9"/>',
	'<circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/><path d="M11 8v6M8 11h6"/>',
	'<path d="M4 5h16v12H4z"/><path d="M8 21h8M12 17v4M8 9h8M8 13h5"/>',
);
?>
<section class="trust-strip" id="layanan" aria-label="<?php esc_attr_e( 'Keunggulan layanan', 'wijaya-abadi-modern' ); ?>">
	<div class="container trust-grid">
		<?php for ( $i = 1; $i <= 4; $i++ ) : ?>
			<div class="trust-item">
				<span class="icon-box"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><?php echo $icons[ $i - 1 ]; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG paths. ?></svg></span>
				<p><?php echo esc_html( get_theme_mod( "wam_trust_{$i}", array( 'Pilihan motor Honda', 'Informasi harga transparan', 'Konsultasi pembelian', 'Dukungan layanan' )[ $i - 1 ] ) ); ?></p>
			</div>
		<?php endfor; ?>
	</div>
</section>
