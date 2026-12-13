<?php
/**
 * Theme-managed catalog and editorial content.
 *
 * @package WijayaAbadiModern
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function wam_register_content_types() {
	$types = array(
		'wam_motor'       => array( __( 'Motor Honda', 'wijaya-abadi-modern' ), __( 'Motor Honda', 'wijaya-abadi-modern' ), 'dashicons-motorcycle', true ),
		'wam_promo'       => array( __( 'Promo', 'wijaya-abadi-modern' ), __( 'Promo', 'wijaya-abadi-modern' ), 'dashicons-megaphone', true ),
		'wam_testimonial' => array( __( 'Testimoni', 'wijaya-abadi-modern' ), __( 'Testimoni', 'wijaya-abadi-modern' ), 'dashicons-format-quote', false ),
		'wam_gallery'     => array( __( 'Galeri', 'wijaya-abadi-modern' ), __( 'Galeri', 'wijaya-abadi-modern' ), 'dashicons-format-gallery', false ),
	);
	foreach ( $types as $slug => $details ) {
		register_post_type(
			$slug,
			array(
				'labels'        => array( 'name' => $details[0], 'singular_name' => $details[1], 'add_new_item' => sprintf( __( 'Tambah %s', 'wijaya-abadi-modern' ), $details[1] ), 'edit_item' => sprintf( __( 'Edit %s', 'wijaya-abadi-modern' ), $details[1] ) ),
				'public'        => true,
				'show_in_rest'  => true,
				'has_archive'   => $details[3],
				'rewrite'       => array( 'slug' => 'wam-' . str_replace( 'wam_', '', $slug ) ),
				'menu_icon'     => $details[2],
				'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions', 'page-attributes' ),
				'show_in_menu'  => true,
			)
		);
	}
	register_taxonomy(
		'wam_motor_category',
		'wam_motor',
		array(
			'labels'       => array( 'name' => __( 'Kategori motor', 'wijaya-abadi-modern' ), 'singular_name' => __( 'Kategori motor', 'wijaya-abadi-modern' ) ),
			'hierarchical' => true,
			'show_in_rest' => true,
			'rewrite'      => array( 'slug' => 'kategori-motor' ),
		)
	);
}
add_action( 'init', 'wam_register_content_types' );

function wam_register_meta_fields() {
	$fields = array(
		'_wam_price'    => 'integer',
		'_wam_category' => 'string',
		'_wam_gallery'  => 'array',
		'_wam_period'   => 'string',
	);
	foreach ( $fields as $key => $type ) {
		$post_types = '_wam_period' === $key ? array( 'wam_promo' ) : array( 'wam_motor' );
		register_post_meta(
			$post_types[0],
			$key,
			array(
				'type'              => $type,
				'single'            => true,
				'show_in_rest'      => 'array' === $type ? array( 'schema' => array( 'type' => 'array', 'items' => array( 'type' => 'string', 'format' => 'uri' ) ) ) : true,
				'sanitize_callback' => 'integer' === $type ? 'absint' : ( 'array' === $type ? 'wam_sanitize_gallery_urls' : 'sanitize_text_field' ),
				'auth_callback'     => static function () {
					return current_user_can( 'edit_posts' );
				},
			)
		);
	}
}
add_action( 'init', 'wam_register_meta_fields' );

function wam_sanitize_gallery_urls( $value ) {
	if ( ! is_array( $value ) ) {
		return array();
	}
	$urls = array_map( 'esc_url_raw', array_slice( $value, 0, 10 ) );
	return array_values( array_filter( $urls, static function ( $url ) {
		return 0 === strpos( $url, 'https://' );
	} ) );
}

function wam_add_meta_boxes() {
	add_meta_box( 'wam_motor_data', __( 'Detail Motor', 'wijaya-abadi-modern' ), 'wam_motor_meta_box', 'wam_motor', 'normal', 'high' );
	add_meta_box( 'wam_promo_data', __( 'Periode Promo', 'wijaya-abadi-modern' ), 'wam_promo_meta_box', 'wam_promo', 'side', 'default' );
}
add_action( 'add_meta_boxes', 'wam_add_meta_boxes' );

function wam_motor_meta_box( $post ) {
	wp_nonce_field( 'wam_save_content_meta', 'wam_content_meta_nonce' );
	$price    = get_post_meta( $post->ID, '_wam_price', true );
	$category = get_post_meta( $post->ID, '_wam_category', true );
	$gallery  = get_post_meta( $post->ID, '_wam_gallery', true );
	?>
	<p><label for="wam-price"><?php esc_html_e( 'Harga OTR (angka Rupiah)', 'wijaya-abadi-modern' ); ?></label><br><input id="wam-price" name="wam_price" type="number" min="0" step="1000" value="<?php echo esc_attr( $price ); ?>" class="widefat"></p>
	<p><label for="wam-category"><?php esc_html_e( 'Kategori motor', 'wijaya-abadi-modern' ); ?></label><br><select id="wam-category" name="wam_category" class="widefat">
		<?php foreach ( array( 'Matic', 'Cub', 'Sport', 'EV' ) as $option ) : ?>
			<option value="<?php echo esc_attr( $option ); ?>" <?php selected( $category, $option ); ?>><?php echo esc_html( $option ); ?></option>
		<?php endforeach; ?>
	</select></p>
	<p><label for="wam-gallery"><?php esc_html_e( 'URL foto galeri tambahan, satu URL per baris (HTTPS)', 'wijaya-abadi-modern' ); ?></label><br><textarea id="wam-gallery" name="wam_gallery" rows="4" class="widefat"><?php echo esc_textarea( is_array( $gallery ) ? implode( "\n", $gallery ) : $gallery ); ?></textarea></p>
	<?php
}

function wam_promo_meta_box( $post ) {
	wp_nonce_field( 'wam_save_content_meta', 'wam_content_meta_nonce' );
	?>
	<p><label for="wam-period"><?php esc_html_e( 'Periode promo (teks)', 'wijaya-abadi-modern' ); ?></label><br><input id="wam-period" name="wam_period" type="text" value="<?php echo esc_attr( get_post_meta( $post->ID, '_wam_period', true ) ); ?>" class="widefat"></p>
	<p class="description"><?php esc_html_e( 'Promo yang diterbitkan akan tampil sebagai aktif. Perbarui atau pindahkan ke draf saat periode selesai.', 'wijaya-abadi-modern' ); ?></p>
	<?php
}

function wam_save_content_meta( $post_id ) {
	if ( ! isset( $_POST['wam_content_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['wam_content_meta_nonce'] ) ), 'wam_save_content_meta' ) || ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	if ( 'wam_motor' === get_post_type( $post_id ) ) {
		if ( isset( $_POST['wam_price'] ) ) {
			update_post_meta( $post_id, '_wam_price', absint( wp_unslash( $_POST['wam_price'] ) ) );
		}
		if ( isset( $_POST['wam_category'] ) ) {
			$category = sanitize_text_field( wp_unslash( $_POST['wam_category'] ) );
			if ( in_array( $category, array( 'Matic', 'Cub', 'Sport', 'EV' ), true ) ) {
				update_post_meta( $post_id, '_wam_category', $category );
			}
		}
		if ( isset( $_POST['wam_gallery'] ) ) {
			$urls = preg_split( '/\r\n|\r|\n/', wp_unslash( $_POST['wam_gallery'] ) );
			$urls = array_slice( array_filter( array_map( 'esc_url_raw', $urls ), static function ( $url ) {
				return 0 === strpos( $url, 'https://' );
			} ), 0, 10 );
			update_post_meta( $post_id, '_wam_gallery', $urls );
		}
	}
	if ( 'wam_promo' === get_post_type( $post_id ) && isset( $_POST['wam_period'] ) ) {
		update_post_meta( $post_id, '_wam_period', sanitize_text_field( wp_unslash( $_POST['wam_period'] ) ) );
	}
}
add_action( 'save_post', 'wam_save_content_meta' );
