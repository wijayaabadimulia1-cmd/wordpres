<?php
/**
 * Theme setup and asset loading.
 *
 * @package WijayaAbadiModern
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function wam_theme_setup() {
	load_theme_textdomain( 'wijaya-abadi-modern', WAM_THEME_DIR . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo', array( 'height' => 80, 'width' => 240, 'flex-height' => true, 'flex-width' => true ) );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/editor.css' );
	register_nav_menus(
		array(
			'primary' => __( 'Primary navigation', 'wijaya-abadi-modern' ),
			'footer'  => __( 'Footer navigation', 'wijaya-abadi-modern' ),
		)
	);
}
add_action( 'after_setup_theme', 'wam_theme_setup' );

function wam_fallback_menu() {
	$links = array(
		'Beranda'        => home_url( '/' ),
		'Motor Honda'    => home_url( '/#katalog' ),
		'Promo'          => home_url( '/#promo' ),
		'Simulasi Kredit' => home_url( '/#simulasi' ),
		'Layanan'        => home_url( '/#layanan' ),
		'Tentang Kami'   => home_url( '/#tentang' ),
		'Kontak'         => wam_contact_url(),
	);
	echo '<ul class="menu-list">';
	foreach ( $links as $label => $url ) {
		printf( '<li><a href="%1$s">%2$s</a></li>', esc_url( $url ), esc_html( $label ) );
	}
	echo '</ul>';
}

function wam_fix_legacy_menu_links( $items ) {
	$legacy_routes = array(
		home_url( '/produk/' )       => home_url( '/#katalog' ),
		home_url( '/promo-kredit/' ) => home_url( '/#promo' ),
		home_url( '/hubungi/' )      => wam_contact_url(),
	);
	foreach ( $items as $item ) {
		$parsed_url = wp_parse_url( $item->url );
		if ( isset( $parsed_url['host'] ) && in_array( strtolower( $parsed_url['host'] ), array( 'wa.me', 'www.wa.me', 'api.whatsapp.com', 'web.whatsapp.com' ), true ) ) {
			$query = array();
			if ( isset( $parsed_url['query'] ) ) {
				parse_str( $parsed_url['query'], $query );
			}
			$message = isset( $query['text'] ) ? sanitize_text_field( $query['text'] ) : '';
			$item->url = wam_whatsapp_url( $message );
			continue;
		}
		foreach ( $legacy_routes as $legacy_url => $section_url ) {
			if ( untrailingslashit( $item->url ) === untrailingslashit( $legacy_url ) ) {
				$item->url = $section_url;
				break;
			}
		}
		if ( preg_match( '/kontak|hubungi/i', (string) $item->title ) ) {
			$item->url = wam_contact_url();
		}
	}
	return $items;
}
add_filter( 'wp_nav_menu_objects', 'wam_fix_legacy_menu_links' );

function wam_enqueue_assets() {
	wp_enqueue_style( 'wam-theme', get_stylesheet_uri(), array(), WAM_THEME_VERSION );
	wp_enqueue_style( 'wam-main', WAM_THEME_URI . '/assets/css/theme.css', array( 'wam-theme' ), WAM_THEME_VERSION );
	$background_image = esc_url_raw( (string) get_theme_mod( 'wam_site_background_image', 'https://wijayaabadimulia.com/wp-content/uploads/2026/09/homebanner-03072026-062047.webp' ) );
	if ( $background_image ) {
		wp_add_inline_style(
			'wam-main',
			'body{background-image:linear-gradient(rgba(255,255,255,.84),rgba(255,255,255,.84)),url(' . wp_json_encode( $background_image ) . ');background-position:center top;background-size:cover;background-attachment:fixed;}@media(max-width:720px){body{background-attachment:scroll;}}'
		);
	}
	wp_enqueue_script( 'wam-theme', WAM_THEME_URI . '/assets/js/theme.js', array(), WAM_THEME_VERSION, true );
	wp_localize_script(
		'wam-theme',
		'wamTheme',
		array(
			'apiUrl'     => esc_url_raw( rest_url( 'wam/v1/motors' ) ),
			'nonce'      => wp_create_nonce( 'wp_rest' ),
			'whatsapp'   => wam_get_whatsapp_number(),
			'financingUrl' => esc_url_raw( rest_url( 'wam/v1/financing' ) ),
			'promosUrl'  => esc_url_raw( rest_url( 'wam/v1/promos' ) ),
			'currency'   => 'IDR',
			'locale'     => 'id-ID',
			'strings'    => array(
				'loading' => __( 'Memuat katalog motor…', 'wijaya-abadi-modern' ),
				'empty'   => __( 'Belum ada data motor yang tersedia.', 'wijaya-abadi-modern' ),
				'error'   => __( 'Katalog belum dapat dimuat. Silakan coba beberapa saat lagi.', 'wijaya-abadi-modern' ),
				'fallback' => __( 'Katalog ditampilkan dari data WordPress karena API belum tersedia.', 'wijaya-abadi-modern' ),
				'financingLoading' => __( 'Memuat skema pembiayaan…', 'wijaya-abadi-modern' ),
				'financingUnavailable' => __( 'Skema cicilan untuk motor ini belum tersedia. Hubungi dealer untuk konfirmasi.', 'wijaya-abadi-modern' ),
				'financingError' => __( 'Data skema cicilan belum dapat dimuat. Silakan coba lagi atau hubungi dealer.', 'wijaya-abadi-modern' ),
				'chooseMotor' => __( 'Pilih motor terlebih dahulu.', 'wijaya-abadi-modern' ),
				'chooseDownPayment' => __( 'Pilih DP dari skema pembiayaan yang tersedia.', 'wijaya-abadi-modern' ),
				'chooseTenor' => __( 'Pilih tenor yang tersedia pada skema pembiayaan.', 'wijaya-abadi-modern' ),
				'promosLoading' => __( 'Memuat promo terbaru…', 'wijaya-abadi-modern' ),
				'promosEmpty' => __( 'Belum ada promo aktif. Hubungi kami untuk menanyakan informasi terbaru.', 'wijaya-abadi-modern' ),
				'promosError' => __( 'Promo belum dapat dimuat. Silakan hubungi kami untuk informasi terbaru.', 'wijaya-abadi-modern' ),
				'promoConsult' => __( 'Konsultasikan promo ini', 'wijaya-abadi-modern' ),
			),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'wam_enqueue_assets' );

function wam_format_price( $price ) {
	$amount = absint( $price );
	return $amount ? 'Rp ' . number_format_i18n( $amount, 0 ) : '';
}

function wam_get_local_motors() {
	$posts = get_posts(
		array(
			'post_type'      => 'wam_motor',
			'post_status'    => 'publish',
			'posts_per_page' => 100,
			'orderby'        => 'menu_order title',
			'order'          => 'ASC',
		)
	);
	$motors = array();
	foreach ( $posts as $post ) {
		$price = absint( get_post_meta( $post->ID, '_wam_price', true ) );
		if ( ! $price ) {
			continue;
		}
		$image = get_the_post_thumbnail_url( $post, 'large' );
		$gallery = get_post_meta( $post->ID, '_wam_gallery', true );
		$gallery = is_array( $gallery ) ? $gallery : array();
		$images = array_filter( array_merge( $image ? array( $image ) : array(), array_map( 'esc_url_raw', $gallery ) ) );
		$motors[] = array(
			'id'          => (string) $post->ID,
			'name'        => get_the_title( $post ),
			'category'    => sanitize_text_field( get_post_meta( $post->ID, '_wam_category', true ) ),
			'price'       => (string) $price,
			'numericPrice'=> $price,
			'image'       => $image ? esc_url_raw( $image ) : '',
			'images'      => array_values( $images ),
			'description' => wp_strip_all_tags( get_the_excerpt( $post ) ),
			'url'         => get_permalink( $post ),
		);
	}
	return $motors;
}

function wam_theme_customizer_css() {
	$primary = sanitize_hex_color( get_theme_mod( 'wam_primary_color', '#CC0000' ) );
	$accent  = sanitize_hex_color( get_theme_mod( 'wam_deep_red', '#990000' ) );
	if ( ! $primary ) {
		$primary = '#CC0000';
	}
	if ( ! $accent ) {
		$accent = '#990000';
	}
	echo '<style id="wam-custom-colors">:root{--color-primary:' . esc_attr( $primary ) . ';--color-deep-red:' . esc_attr( $accent ) . ';}</style>';
}
add_action( 'wp_head', 'wam_theme_customizer_css', 20 );
