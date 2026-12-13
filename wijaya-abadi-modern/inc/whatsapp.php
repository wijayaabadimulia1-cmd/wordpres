<?php
/**
 * WhatsApp links and contact buttons.
 *
 * @package WijayaAbadiModern
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function wam_get_whatsapp_number() {
	$number = preg_replace( '/\D+/', '', (string) get_theme_mod( 'wam_whatsapp', '6282129358899' ) );
	return $number ? $number : '6282129358899';
}

function wam_get_phone_number() {
	$phone = trim( (string) get_theme_mod( 'wam_phone', '082129358899' ) );
	return $phone ? $phone : '082129358899';
}

function wam_contact_url() {
	$whatsapp_url = wam_whatsapp_url();
	return $whatsapp_url ? $whatsapp_url : home_url( '/#kontak' );
}

function wam_whatsapp_url( $message = '' ) {
	$number = wam_get_whatsapp_number();
	if ( ! $number ) {
		return '';
	}
	$request_uri = wp_unslash( $_SERVER['REQUEST_URI'] ?? '/' );
	$request_path = (string) wp_parse_url( $request_uri, PHP_URL_PATH );
	$home_path = untrailingslashit( (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ) );
	if ( $home_path && ( $request_path === $home_path || 0 === strpos( $request_path, trailingslashit( $home_path ) ) ) ) {
		$request_path = substr( $request_path, strlen( $home_path ) );
	}
	$source_url = home_url( $request_path ? $request_path : '/' );
	$message = $message ? $message : sprintf( __( 'Halo Wijaya Abadi Mulia, saya ingin berkonsultasi. Sumber: %s', 'wijaya-abadi-modern' ), $source_url );
	return 'https://wa.me/' . rawurlencode( $number ) . '?text=' . rawurlencode( $message );
}

function wam_whatsapp_button( $label, $class = 'button button--primary', $message = '' ) {
	$url = wam_whatsapp_url( $message );
	if ( ! $url ) {
		return;
	}
	printf( '<a class="%1$s" href="%2$s" target="_blank" rel="noopener noreferrer" data-wa-link>%3$s</a>', esc_attr( $class ), esc_url( $url ), esc_html( $label ) );
}

function wam_floating_whatsapp() {
	?>
	<a class="floating-whatsapp" href="<?php echo esc_url( wam_whatsapp_url() ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Chat dengan Wijaya Abadi Mulia melalui WhatsApp', 'wijaya-abadi-modern' ); ?>" data-wa-link>
		<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20.5 3.5A11.8 11.8 0 0 0 12.1 0C5.5 0 .2 5.3.2 11.9c0 2.1.6 4.1 1.6 5.9L0 24l6.3-1.7a12 12 0 0 0 5.8 1.5h.1c6.6 0 11.9-5.3 11.9-11.9a11.8 11.8 0 0 0-3.6-8.4ZM12.1 21.8c-1.8 0-3.6-.5-5.1-1.4l-.4-.2-3.8 1 1-3.7-.2-.4a9.9 9.9 0 1 1 8.5 4.7Zm5.4-7.4c-.3-.1-1.7-.8-2-.9-.3-.1-.5-.1-.7.2-.2.3-.7.9-.9 1.1-.2.2-.3.2-.6.1-.3-.1-1.2-.5-2.3-1.4-.8-.7-1.4-1.6-1.6-1.9-.2-.3 0-.5.1-.6l.5-.6.3-.5c.1-.2 0-.4 0-.5l-.9-2.1c-.2-.5-.5-.4-.7-.4h-.6c-.2 0-.5.1-.8.4-.3.3-1 1-1 2.4s1 2.8 1.1 3c.1.2 2 3.1 4.9 4.4.7.3 1.2.5 1.7.6.7.2 1.3.2 1.8.1.5-.1 1.7-.7 1.9-1.3.2-.7.2-1.2.1-1.3-.1-.1-.3-.2-.6-.3Z"/></svg>
		<span><?php esc_html_e( 'Chat WhatsApp', 'wijaya-abadi-modern' ); ?></span>
	</a>
	<?php
}
add_action( 'wp_footer', 'wam_floating_whatsapp' );
