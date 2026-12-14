<?php
/**
 * Theme Customizer settings.
 *
 * @package WijayaAbadiModern
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function wam_customize_register( $wp_customize ) {
	$wp_customize->add_section( 'wam_brand', array( 'title' => __( 'Wijaya Abadi — Identitas & Kontak', 'wijaya-abadi-modern' ), 'priority' => 30 ) );
	$wp_customize->add_setting( 'wam_primary_color', array( 'default' => '#CC0000', 'sanitize_callback' => 'sanitize_hex_color' ) );
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'wam_primary_color', array( 'label' => __( 'Warna utama', 'wijaya-abadi-modern' ), 'section' => 'wam_brand' ) ) );
	$wp_customize->add_setting( 'wam_deep_red', array( 'default' => '#990000', 'sanitize_callback' => 'sanitize_hex_color' ) );
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'wam_deep_red', array( 'label' => __( 'Warna merah gelap', 'wijaya-abadi-modern' ), 'section' => 'wam_brand' ) ) );
	$contact_fields = array(
		'wam_whatsapp'    => array( __( 'Nomor WhatsApp (format internasional)', 'wijaya-abadi-modern' ), 'sanitize_text_field', '6282129358899' ),
		'wam_phone'       => array( __( 'Telepon', 'wijaya-abadi-modern' ), 'sanitize_text_field', '082129358899' ),
		'wam_email'       => array( __( 'Email', 'wijaya-abadi-modern' ), 'sanitize_email' ),
		'wam_address'     => array( __( 'Alamat dealer', 'wijaya-abadi-modern' ), 'sanitize_textarea_field' ),
		'wam_description' => array( __( 'Deskripsi singkat', 'wijaya-abadi-modern' ), 'sanitize_textarea_field' ),
		'wam_instagram'   => array( __( 'URL Instagram', 'wijaya-abadi-modern' ), 'esc_url_raw' ),
		'wam_facebook'    => array( __( 'URL Facebook', 'wijaya-abadi-modern' ), 'esc_url_raw' ),
	);
	foreach ( $contact_fields as $id => $field ) {
		$wp_customize->add_setting( $id, array( 'default' => isset( $field[2] ) ? $field[2] : '', 'sanitize_callback' => $field[1] ) );
		$wp_customize->add_control( $id, array( 'label' => $field[0], 'section' => 'wam_brand', 'type' => ( false !== strpos( $id, 'description' ) || false !== strpos( $id, 'address' ) ) ? 'textarea' : 'text' ) );
	}

	$wp_customize->add_section( 'wam_background', array( 'title' => __( 'Wijaya Abadi — Background Website', 'wijaya-abadi-modern' ), 'priority' => 31 ) );
	$wp_customize->add_setting(
		'wam_site_background_image',
		array(
			'default'           => 'https://wijayaabadimulia.com/wp-content/uploads/2026/09/homebanner-03072026-062047.webp',
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Image_Control(
			$wp_customize,
			'wam_site_background_image',
			array(
				'label'       => __( 'Gambar latar seluruh halaman', 'wijaya-abadi-modern' ),
				'description' => __( 'Pilih gambar dari Media Library. Lapisan terang menjaga teks tetap mudah dibaca.', 'wijaya-abadi-modern' ),
				'section'     => 'wam_background',
			)
		)
	);

	$wp_customize->add_section( 'wam_hero', array( 'title' => __( 'Wijaya Abadi — Hero Banner', 'wijaya-abadi-modern' ), 'priority' => 31 ) );
	for ( $i = 1; $i <= 3; $i++ ) {
		$wp_customize->add_setting( "wam_hero_{$i}_title", array( 'default' => 1 === $i ? 'RIDE BEYOND THE LIMIT' : '', 'sanitize_callback' => 'sanitize_text_field' ) );
		$wp_customize->add_control( "wam_hero_{$i}_title", array( 'label' => sprintf( __( 'Judul banner %d', 'wijaya-abadi-modern' ), $i ), 'section' => 'wam_hero', 'type' => 'text' ) );
		$wp_customize->add_setting( "wam_hero_{$i}_subtitle", array( 'default' => 1 === $i ? 'Temukan motor Honda impianmu dengan harga terbaik dan proses pembelian mudah.' : '', 'sanitize_callback' => 'sanitize_textarea_field' ) );
		$wp_customize->add_control( "wam_hero_{$i}_subtitle", array( 'label' => sprintf( __( 'Deskripsi banner %d', 'wijaya-abadi-modern' ), $i ), 'section' => 'wam_hero', 'type' => 'textarea' ) );
		$wp_customize->add_setting( "wam_hero_{$i}_image", array( 'default' => 1 === $i ? 'https://wijayaabadimulia.com/wp-content/uploads/2026/09/homebanner-03072026-062047.webp' : '', 'sanitize_callback' => 'esc_url_raw' ) );
		$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, "wam_hero_{$i}_image", array( 'label' => sprintf( __( 'Gambar banner %d', 'wijaya-abadi-modern' ), $i ), 'section' => 'wam_hero' ) ) );
	}

	$wp_customize->add_section( 'wam_catalog', array( 'title' => __( 'Wijaya Abadi — Katalog, Promo & Simulasi', 'wijaya-abadi-modern' ), 'priority' => 32, 'description' => __( 'Harga motor, promo, dan paket DP/cicilan diambil dari API terkonfigurasi.', 'wijaya-abadi-modern' ) ) );
	$catalog_settings = array(
		'wam_catalog_endpoint' => array( 'https://kreditmotorhonda.tech/api/motors', __( 'URL endpoint API katalog', 'wijaya-abadi-modern' ), 'url' ),
		'wam_promo_endpoint' => array( 'https://kreditmotorhonda.tech/api/promos', __( 'URL endpoint API promo', 'wijaya-abadi-modern' ), 'url' ),
		'wam_financing_endpoint' => array( 'https://kreditmotorhonda.tech/api/fif-price-list', __( 'URL endpoint API skema DP dan cicilan', 'wijaya-abadi-modern' ), 'url' ),
		'wam_catalog_cache'    => array( 15, __( 'Cache API (menit)', 'wijaya-abadi-modern' ), 'number' ),
	);
	foreach ( $catalog_settings as $id => $field ) {
		$sanitize = in_array( $id, array( 'wam_catalog_endpoint', 'wam_promo_endpoint', 'wam_financing_endpoint' ), true ) ? 'esc_url_raw' : 'absint';
		$wp_customize->add_setting( $id, array( 'default' => $field[0], 'sanitize_callback' => $sanitize ) );
		$wp_customize->add_control( $id, array( 'label' => $field[1], 'section' => 'wam_catalog', 'type' => $field[2], 'input_attrs' => 'number' === $field[2] ? array( 'min' => 1, 'max' => 1440, 'step' => '1' ) : array() ) );
	}

	$wp_customize->add_section( 'wam_trust', array( 'title' => __( 'Wijaya Abadi — Keunggulan', 'wijaya-abadi-modern' ), 'priority' => 33 ) );
	$trust_defaults = array( 'Pilihan motor Honda', 'Informasi harga transparan', 'Konsultasi pembelian', 'Dukungan layanan' );
	for ( $i = 1; $i <= 4; $i++ ) {
		$wp_customize->add_setting( "wam_trust_{$i}", array( 'default' => $trust_defaults[ $i - 1 ], 'sanitize_callback' => 'sanitize_text_field' ) );
		$wp_customize->add_control( "wam_trust_{$i}", array( 'label' => sprintf( __( 'Keunggulan %d', 'wijaya-abadi-modern' ), $i ), 'section' => 'wam_trust', 'type' => 'text' ) );
	}
	$wp_customize->add_setting( 'wam_about_title', array( 'default' => __( 'Pilihan tepat untuk perjalananmu', 'wijaya-abadi-modern' ), 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'wam_about_title', array( 'label' => __( 'Judul tentang kami', 'wijaya-abadi-modern' ), 'section' => 'wam_trust', 'type' => 'text' ) );
	$wp_customize->add_setting( 'wam_about_text', array( 'default' => __( 'Jelajahi pilihan motor Honda dan dapatkan informasi pembelian yang membantu Anda menentukan pilihan sesuai kebutuhan.', 'wijaya-abadi-modern' ), 'sanitize_callback' => 'sanitize_textarea_field' ) );
	$wp_customize->add_control( 'wam_about_text', array( 'label' => __( 'Deskripsi tentang kami', 'wijaya-abadi-modern' ), 'section' => 'wam_trust', 'type' => 'textarea' ) );
}
add_action( 'customize_register', 'wam_customize_register' );

