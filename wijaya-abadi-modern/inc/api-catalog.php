<?php
/**
 * Safe server-side proxy for the public motor catalog API.
 *
 * @package WijayaAbadiModern
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function wam_sanitize_remote_motor( $item ) {
	if ( ! is_array( $item ) || ! isset( $item['name'] ) || ! is_string( $item['name'] ) ) {
		return null;
	}
	$name = sanitize_text_field( (string) $item['name'] );
	$price_value = isset( $item['numericPrice'] ) && is_numeric( $item['numericPrice'] ) ? $item['numericPrice'] : ( isset( $item['price'] ) && is_scalar( $item['price'] ) ? preg_replace( '/\D+/', '', (string) $item['price'] ) : 0 );
	$price = absint( $price_value );
	if ( '' === $name || ! $price ) {
		return null;
	}
	$image = isset( $item['image'] ) && is_scalar( $item['image'] ) ? esc_url_raw( (string) $item['image'], array( 'https' ) ) : '';
	$images = array();
	if ( ! empty( $item['images'] ) && is_array( $item['images'] ) ) {
		foreach ( array_slice( $item['images'], 0, 10 ) as $url ) {
			if ( ! is_scalar( $url ) ) {
				continue;
			}
			$url = esc_url_raw( (string) $url, array( 'https' ) );
			if ( $url ) {
				$images[] = $url;
			}
		}
	}
	if ( $image && ! in_array( $image, $images, true ) ) {
		array_unshift( $images, $image );
	}
	$category = isset( $item['category'] ) && is_scalar( $item['category'] ) ? sanitize_text_field( (string) $item['category'] ) : '';
	return array(
		'id'           => isset( $item['id'] ) && is_scalar( $item['id'] ) ? sanitize_text_field( (string) $item['id'] ) : sanitize_title( $name ),
		'name'         => $name,
		'category'     => $category,
		'price'        => (string) $price,
		'numericPrice' => $price,
		'image'        => $image,
		'images'       => array_values( array_unique( $images ) ),
		'description'  => isset( $item['description'] ) && is_scalar( $item['description'] ) ? wp_strip_all_tags( (string) $item['description'] ) : '',
		'url'          => '',
	);
}

function wam_get_api_stale_cache( $cache_key ) {
	$cached = get_transient( $cache_key );
	if ( is_array( $cached ) ) {
		return $cached;
	}
	$stale = get_transient( $cache_key . '_stale' );
	return is_array( $stale ) ? $stale : false;
}

function wam_set_api_cache( $cache_key, $data, $cache_minutes ) {
	$cache_seconds = $cache_minutes * MINUTE_IN_SECONDS;
	set_transient( $cache_key, $data, $cache_seconds );
	set_transient( $cache_key . '_stale', $data, $cache_seconds + ( 5 * MINUTE_IN_SECONDS ) );
}

function wam_fetch_remote_motors() {
	$endpoint = trim( (string) get_theme_mod( 'wam_catalog_endpoint', 'https://kreditmotorhonda.tech/api/motors' ) );
	if ( ! $endpoint || ! wp_http_validate_url( $endpoint ) || 0 !== strpos( $endpoint, 'https://' ) ) {
		return new WP_Error( 'wam_invalid_endpoint', __( 'URL API katalog harus URL HTTPS yang valid.', 'wijaya-abadi-modern' ) );
	}
	$cache_minutes = min( 1440, max( 1, absint( get_theme_mod( 'wam_catalog_cache', 15 ) ) ) );
	$cache_key = 'wam_motors_' . md5( $endpoint );
	$cached = get_transient( $cache_key );
	if ( is_array( $cached ) ) {
		return $cached;
	}
	$response = wp_remote_get(
		$endpoint,
		array(
			'timeout'             => 3,
			'redirection'         => 1,
			'limit_response_size' => 1048576,
			'headers'             => array( 'Accept' => 'application/json' ),
			'user-agent'          => 'WijayaAbadiModern/' . WAM_THEME_VERSION . '; ' . home_url( '/' ),
		)
	);
	if ( is_wp_error( $response ) ) {
		$stale = wam_get_api_stale_cache( $cache_key );
		return false !== $stale ? $stale : $response;
	}
	if ( 200 !== wp_remote_retrieve_response_code( $response ) ) {
		$stale = wam_get_api_stale_cache( $cache_key );
		return false !== $stale ? $stale : new WP_Error( 'wam_api_status', __( 'API katalog mengembalikan respons yang tidak berhasil.', 'wijaya-abadi-modern' ) );
	}
	$data = json_decode( wp_remote_retrieve_body( $response ), true );
	if ( ! is_array( $data ) || ( isset( $data['motors'] ) && ! is_array( $data['motors'] ) ) ) {
		$stale = wam_get_api_stale_cache( $cache_key );
		return false !== $stale ? $stale : new WP_Error( 'wam_api_invalid_json', __( 'Format data katalog tidak valid.', 'wijaya-abadi-modern' ) );
	}
	if ( isset( $data['motors'] ) ) {
		$data = $data['motors'];
	}
	if ( array_values( $data ) !== $data ) {
		$stale = wam_get_api_stale_cache( $cache_key );
		return false !== $stale ? $stale : new WP_Error( 'wam_api_invalid_list', __( 'API katalog tidak mengembalikan daftar motor.', 'wijaya-abadi-modern' ) );
	}
	$motors = array();
	foreach ( array_slice( $data, 0, 100 ) as $item ) {
		$motor = wam_sanitize_remote_motor( $item );
		if ( $motor ) {
			$motors[] = $motor;
		}
	}
	wam_set_api_cache( $cache_key, $motors, $cache_minutes );
	return $motors;
}

function wam_rest_motors() {
	$remote = wam_fetch_remote_motors();
	if ( ! is_wp_error( $remote ) && ! empty( $remote ) ) {
		return rest_ensure_response( array( 'source' => 'api', 'motors' => $remote ) );
	}
	$local = wam_get_local_motors();
	if ( ! empty( $local ) ) {
		return rest_ensure_response( array( 'source' => 'wordpress', 'motors' => $local ) );
	}
	if ( is_wp_error( $remote ) ) {
		return new WP_Error( 'wam_catalog_unavailable', $remote->get_error_message(), array( 'status' => 503 ) );
	}
	return rest_ensure_response( array( 'source' => 'api', 'motors' => array() ) );
}

function wam_register_catalog_route() {
	register_rest_route(
		'wam/v1',
		'/motors',
		array(
			'methods'             => WP_REST_Server::READABLE,
			'callback'            => 'wam_rest_motors',
			'permission_callback' => '__return_true',
		)
	);
	register_rest_route(
		'wam/v1',
		'/financing',
		array(
			'methods'             => WP_REST_Server::READABLE,
			'callback'            => 'wam_rest_financing',
			'permission_callback' => '__return_true',
		)
	);
	register_rest_route(
		'wam/v1',
		'/promos',
		array(
			'methods'             => WP_REST_Server::READABLE,
			'callback'            => 'wam_rest_promos',
			'permission_callback' => '__return_true',
		)
	);
}
add_action( 'rest_api_init', 'wam_register_catalog_route' );

function wam_sanitize_remote_promo( $item, $image_base ) {
	if ( ! is_array( $item ) || empty( $item['title'] ) || ! is_scalar( $item['title'] ) ) {
		return null;
	}

	$image = '';
	if ( ! empty( $item['images'] ) && is_array( $item['images'] ) && is_scalar( $item['images'][0] ) ) {
		$image_value = trim( (string) $item['images'][0] );
		if ( 0 === strpos( $image_value, '/' ) && 0 !== strpos( $image_value, '//' ) ) {
			$image = esc_url_raw( trailingslashit( $image_base ) . ltrim( $image_value, '/' ), array( 'https' ) );
		} else {
			$candidate = esc_url_raw( $image_value, array( 'https' ) );
			$image_parts = wp_parse_url( $candidate );
			$base_parts = wp_parse_url( $image_base );
			if ( isset( $image_parts['scheme'], $image_parts['host'], $base_parts['host'] ) && 'https' === $image_parts['scheme'] && strtolower( $image_parts['host'] ) === strtolower( $base_parts['host'] ) ) {
				$image = $candidate;
			}
		}
	}

	return array(
		'id'           => isset( $item['id'] ) && is_scalar( $item['id'] ) ? sanitize_text_field( (string) $item['id'] ) : sanitize_title( (string) $item['title'] ),
		'title'        => sanitize_text_field( (string) $item['title'] ),
		'description'  => isset( $item['description'] ) && is_scalar( $item['description'] ) ? sanitize_textarea_field( (string) $item['description'] ) : '',
		'terms'        => isset( $item['terms'] ) && is_scalar( $item['terms'] ) ? sanitize_text_field( (string) $item['terms'] ) : '',
		'badge'        => isset( $item['badge'] ) && is_scalar( $item['badge'] ) ? sanitize_text_field( (string) $item['badge'] ) : '',
		'discountValue'=> isset( $item['discountValue'] ) && is_scalar( $item['discountValue'] ) ? sanitize_text_field( (string) $item['discountValue'] ) : '',
		'image'        => $image,
		'createdAt'    => isset( $item['created_at'] ) && is_scalar( $item['created_at'] ) ? sanitize_text_field( (string) $item['created_at'] ) : '',
	);
}

function wam_fetch_remote_promos() {
	$endpoint = trim( (string) get_theme_mod( 'wam_promo_endpoint', 'https://kreditmotorhonda.tech/api/promos' ) );
	if ( ! $endpoint || ! wp_http_validate_url( $endpoint ) || 0 !== strpos( $endpoint, 'https://' ) ) {
		return new WP_Error( 'wam_invalid_promo_endpoint', __( 'URL API promo harus berupa URL HTTPS yang valid.', 'wijaya-abadi-modern' ) );
	}

	$cache_minutes = min( 1440, max( 1, absint( get_theme_mod( 'wam_catalog_cache', 15 ) ) ) );
	$cache_key = 'wam_promos_' . md5( $endpoint );
	$cached = get_transient( $cache_key );
	if ( is_array( $cached ) ) {
		return $cached;
	}

	$response = wp_remote_get(
		$endpoint,
		array(
			'timeout'             => 3,
			'redirection'         => 1,
			'limit_response_size' => 1048576,
			'headers'             => array( 'Accept' => 'application/json' ),
			'user-agent'          => 'WijayaAbadiModern/' . WAM_THEME_VERSION . '; ' . home_url( '/' ),
		)
	);
	if ( is_wp_error( $response ) ) {
		$stale = wam_get_api_stale_cache( $cache_key );
		return false !== $stale ? $stale : $response;
	}
	if ( 200 !== wp_remote_retrieve_response_code( $response ) ) {
		$stale = wam_get_api_stale_cache( $cache_key );
		return false !== $stale ? $stale : new WP_Error( 'wam_promo_api_status', __( 'API promo mengembalikan respons yang tidak berhasil.', 'wijaya-abadi-modern' ) );
	}

	$data = json_decode( wp_remote_retrieve_body( $response ), true );
	if ( ! is_array( $data ) ) {
		$stale = wam_get_api_stale_cache( $cache_key );
		return false !== $stale ? $stale : new WP_Error( 'wam_promo_api_invalid_json', __( 'Format data promo tidak valid.', 'wijaya-abadi-modern' ) );
	}
	if ( isset( $data['promos'] ) ) {
		$data = $data['promos'];
	}
	if ( ! is_array( $data ) || array_values( $data ) !== $data ) {
		$stale = wam_get_api_stale_cache( $cache_key );
		return false !== $stale ? $stale : new WP_Error( 'wam_promo_api_invalid_list', __( 'API promo tidak mengembalikan daftar promo.', 'wijaya-abadi-modern' ) );
	}

	$parsed_endpoint = wp_parse_url( $endpoint );
	$image_base = $parsed_endpoint['scheme'] . '://' . $parsed_endpoint['host'] . ( isset( $parsed_endpoint['port'] ) ? ':' . absint( $parsed_endpoint['port'] ) : '' ) . '/';
	$promos = array();
	foreach ( array_slice( $data, 0, 20 ) as $item ) {
		$promo = wam_sanitize_remote_promo( $item, $image_base );
		if ( $promo ) {
			$promos[] = $promo;
		}
	}

	wam_set_api_cache( $cache_key, $promos, $cache_minutes );
	return $promos;
}

function wam_rest_promos() {
	$promos = wam_fetch_remote_promos();
	if ( is_wp_error( $promos ) ) {
		return new WP_Error( 'wam_promos_unavailable', $promos->get_error_message(), array( 'status' => 503 ) );
	}
	return rest_ensure_response( array( 'source' => 'api', 'promos' => $promos ) );
}

function wam_sanitize_financing_data( $data ) {
	if ( ! is_array( $data ) || empty( $data['tenors'] ) || ! is_array( $data['tenors'] ) || empty( $data['models'] ) || ! is_array( $data['models'] ) ) {
		return new WP_Error( 'wam_financing_invalid_data', __( 'Format skema pembiayaan tidak valid.', 'wijaya-abadi-modern' ) );
	}

	$tenors = array();
	foreach ( array_slice( $data['tenors'], 0, 24 ) as $tenor ) {
		if ( is_numeric( $tenor ) && absint( $tenor ) >= 1 && absint( $tenor ) <= 60 ) {
			$tenors[] = absint( $tenor );
		}
	}
	$tenors = array_values( array_unique( $tenors ) );
	if ( empty( $tenors ) ) {
		return new WP_Error( 'wam_financing_invalid_tenors', __( 'Pilihan tenor pada skema pembiayaan tidak valid.', 'wijaya-abadi-modern' ) );
	}

	$models = array();
	foreach ( array_slice( $data['models'], 0, 200, true ) as $model_name => $model ) {
		$model_name = sanitize_text_field( (string) $model_name );
		if ( '' === $model_name || ! is_array( $model ) || empty( $model['options'] ) || ! is_array( $model['options'] ) || ! isset( $model['price'] ) || ! is_numeric( $model['price'] ) ) {
			continue;
		}
		$price = absint( $model['price'] );
		if ( ! $price ) {
			continue;
		}

		$options = array();
		foreach ( $model['options'] as $percentage => $values ) {
			$percentage = absint( $percentage );
			if ( $percentage < 1 || $percentage > 90 || ! is_array( $values ) || ! isset( $values[0] ) || ! is_numeric( $values[0] ) ) {
				continue;
			}
			$down_payment = absint( $values[0] );
			if ( ! $down_payment || $down_payment >= $price ) {
				continue;
			}

			$installments = array();
			foreach ( $tenors as $index => $months ) {
				if ( isset( $values[ $index + 1 ] ) && is_numeric( $values[ $index + 1 ] ) && absint( $values[ $index + 1 ] ) > 0 ) {
					$installments[ (string) $months ] = absint( $values[ $index + 1 ] );
				}
			}
			if ( ! empty( $installments ) ) {
				$options[ (string) $percentage ] = array(
					'downPayment' => $down_payment,
					'installments' => $installments,
				);
			}
		}
		if ( ! empty( $options ) ) {
			$models[ $model_name ] = array(
				'price'   => $price,
				'options' => $options,
			);
		}
	}

	if ( empty( $models ) ) {
		return new WP_Error( 'wam_financing_no_models', __( 'API tidak mengembalikan skema cicilan motor yang valid.', 'wijaya-abadi-modern' ) );
	}

	return array(
		'source'    => isset( $data['source'] ) && is_scalar( $data['source'] ) ? sanitize_text_field( (string) $data['source'] ) : '',
		'updatedAt' => isset( $data['updatedAt'] ) && is_scalar( $data['updatedAt'] ) ? sanitize_text_field( (string) $data['updatedAt'] ) : '',
		'tenors'    => $tenors,
		'models'    => (object) $models,
	);
}

function wam_fetch_financing_data() {
	$endpoint = trim( (string) get_theme_mod( 'wam_financing_endpoint', 'https://kreditmotorhonda.tech/api/fif-price-list' ) );
	if ( ! $endpoint || ! wp_http_validate_url( $endpoint ) || 0 !== strpos( $endpoint, 'https://' ) ) {
		return new WP_Error( 'wam_invalid_financing_endpoint', __( 'URL API skema pembiayaan harus berupa URL HTTPS yang valid.', 'wijaya-abadi-modern' ) );
	}

	$cache_minutes = min( 1440, max( 1, absint( get_theme_mod( 'wam_catalog_cache', 15 ) ) ) );
	$cache_key = 'wam_financing_' . md5( $endpoint );
	$cached = get_transient( $cache_key );
	if ( is_array( $cached ) ) {
		return $cached;
	}

	$response = wp_remote_get(
		$endpoint,
		array(
			'timeout'             => 3,
			'redirection'         => 1,
			'limit_response_size' => 2097152,
			'headers'             => array( 'Accept' => 'application/json' ),
			'user-agent'          => 'WijayaAbadiModern/' . WAM_THEME_VERSION . '; ' . home_url( '/' ),
		)
	);
	if ( is_wp_error( $response ) ) {
		$stale = wam_get_api_stale_cache( $cache_key );
		return false !== $stale ? $stale : $response;
	}
	if ( 200 !== wp_remote_retrieve_response_code( $response ) ) {
		$stale = wam_get_api_stale_cache( $cache_key );
		return false !== $stale ? $stale : new WP_Error( 'wam_financing_api_status', __( 'API skema pembiayaan mengembalikan respons yang tidak berhasil.', 'wijaya-abadi-modern' ) );
	}

	$data = json_decode( wp_remote_retrieve_body( $response ), true );
	$sanitized = wam_sanitize_financing_data( $data );
	if ( is_wp_error( $sanitized ) ) {
		$stale = wam_get_api_stale_cache( $cache_key );
		return false !== $stale ? $stale : $sanitized;
	}
	wam_set_api_cache( $cache_key, $sanitized, $cache_minutes );
	return $sanitized;
}

function wam_rest_financing() {
	$data = wam_fetch_financing_data();
	if ( is_wp_error( $data ) ) {
		return new WP_Error( 'wam_financing_unavailable', $data->get_error_message(), array( 'status' => 503 ) );
	}
	return rest_ensure_response( $data );
}
