<?php
/**
 * Credit estimate calculator.
 *
 * @package WijayaAbadiModern
 */

$motors = wam_get_local_motors();
?>
<section class="section simulator-section" id="simulasi">
	<div class="container simulator-layout">
		<div class="simulator-intro"><p class="eyebrow eyebrow--red"><?php esc_html_e( 'RENCANAKAN PEMBELIAN', 'wijaya-abadi-modern' ); ?></p><h2><?php esc_html_e( 'Simulasi kredit', 'wijaya-abadi-modern' ); ?></h2><p><?php esc_html_e( 'Pilih motor, DP, dan tenor berdasarkan skema cicilan yang tersedia.', 'wijaya-abadi-modern' ); ?></p></div>
		<form class="simulator-card" data-credit-simulator>
			<label for="credit-motor"><?php esc_html_e( 'Pilih motor', 'wijaya-abadi-modern' ); ?></label>
			<select id="credit-motor" data-credit-motor required><option value=""><?php esc_html_e( 'Pilih dari katalog', 'wijaya-abadi-modern' ); ?></option>
				<?php foreach ( $motors as $motor ) : ?><option value="<?php echo esc_attr( $motor['id'] ); ?>" data-name="<?php echo esc_attr( $motor['name'] ); ?>" data-price="<?php echo esc_attr( $motor['numericPrice'] ); ?>"><?php echo esc_html( $motor['name'] . ' — ' . wam_format_price( $motor['numericPrice'] ) ); ?></option><?php endforeach; ?>
			</select>
			<div class="form-row">
				<div><label for="credit-dp"><?php esc_html_e( 'Pilihan uang muka', 'wijaya-abadi-modern' ); ?></label><select id="credit-dp" data-credit-dp required disabled><option value=""><?php esc_html_e( 'Pilih motor terlebih dahulu', 'wijaya-abadi-modern' ); ?></option></select></div>
				<div><label for="credit-tenor"><?php esc_html_e( 'Tenor', 'wijaya-abadi-modern' ); ?></label><select id="credit-tenor" data-credit-tenor required disabled><option value=""><?php esc_html_e( 'Pilih DP terlebih dahulu', 'wijaya-abadi-modern' ); ?></option></select></div>
			</div>
			<p class="credit-status" data-credit-status aria-live="polite"><?php esc_html_e( 'Mengambil skema DP dan cicilan terbaru…', 'wijaya-abadi-modern' ); ?></p>
			<button class="button button--primary button--wide" type="submit"><?php esc_html_e( 'Hitung estimasi', 'wijaya-abadi-modern' ); ?></button>
			<div class="estimate-result" data-credit-result aria-live="polite" hidden></div>
			<p class="form-note"><?php esc_html_e( 'Cicilan ditampilkan sesuai paket pembiayaan yang tersedia dari sumber data. Ini simulasi, bukan persetujuan kredit; konfirmasi kembali ketersediaan, biaya, dan ketentuan kepada dealer.', 'wijaya-abadi-modern' ); ?></p>
		</form>
	</div>
</section>
