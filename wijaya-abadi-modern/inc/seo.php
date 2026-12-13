<?php
/**
 * Non-duplicating structured data fallback for sites without an SEO plugin.
 *
 * @package WijayaAbadiModern
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function wam_output_schema() {
	if ( defined( 'WPSEO_VERSION' ) || class_exists( 'RankMath' ) || defined( 'RANK_MATH_VERSION' ) ) {
		return;
	}
	$business = array(
		'@context' => 'https://schema.org',
		'@type'    => 'MotorcycleDealer',
		'name'     => get_bloginfo( 'name' ) ? get_bloginfo( 'name' ) : 'Wijaya Abadi Mulia',
		'url'      => home_url( '/' ),
	);
	$logo_id = get_theme_mod( 'custom_logo' );
	$logo = $logo_id ? wp_get_attachment_image_url( $logo_id, 'full' ) : '';
	if ( $logo ) {
		$business['logo'] = esc_url_raw( $logo );
	}
	$phone = wam_get_phone_number();
	$address = get_theme_mod( 'wam_address' );
	if ( $phone ) {
		$business['telephone'] = sanitize_text_field( $phone );
	}
	if ( $address ) {
		$business['address'] = array( '@type' => 'PostalAddress', 'streetAddress' => sanitize_text_field( $address ), 'addressCountry' => 'ID' );
	}
	$graph = array(
		$business,
		array( '@context' => 'https://schema.org', '@type' => 'WebSite', 'name' => get_bloginfo( 'name' ), 'url' => home_url( '/' ) ),
	);
	echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@graph' => $graph ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}
add_action( 'wp_head', 'wam_output_schema', 30 );

function wam_breadcrumbs() {
	if ( is_front_page() ) {
		return;
	}
	$items = array( array( 'label' => __( 'Beranda', 'wijaya-abadi-modern' ), 'url' => home_url( '/' ) ) );
	if ( is_page() ) {
		$current_id = get_queried_object_id();
		$ancestors = array_reverse( get_post_ancestors( $current_id ) );
		foreach ( $ancestors as $ancestor ) {
			$items[] = array( 'label' => get_the_title( $ancestor ), 'url' => get_permalink( $ancestor ) );
		}
		$items[] = array( 'label' => get_the_title( $current_id ), 'url' => '' );
	} elseif ( is_singular() ) {
		$post_type = get_post_type_object( get_post_type() );
		if ( $post_type && $post_type->has_archive ) {
			$items[] = array( 'label' => $post_type->labels->name, 'url' => get_post_type_archive_link( $post_type->name ) );
		}
		$items[] = array( 'label' => get_the_title( get_queried_object_id() ), 'url' => '' );
	} elseif ( is_search() ) {
		$items[] = array( 'label' => sprintf( __( 'Hasil pencarian: %s', 'wijaya-abadi-modern' ), get_search_query() ), 'url' => '' );
	} elseif ( is_archive() ) {
		$items[] = array( 'label' => wp_strip_all_tags( get_the_archive_title() ), 'url' => '' );
	}
	echo '<nav class="breadcrumbs container" aria-label="' . esc_attr__( 'Breadcrumb', 'wijaya-abadi-modern' ) . '"><ol>';
	$last = count( $items ) - 1;
	foreach ( $items as $index => $item ) {
		echo '<li>';
		if ( $item['url'] && $index !== $last ) {
			printf( '<a href="%1$s">%2$s</a>', esc_url( $item['url'] ), esc_html( $item['label'] ) );
		} else {
			printf( '<span aria-current="page">%s</span>', esc_html( $item['label'] ) );
		}
		echo '</li>';
	}
	echo '</ol></nav>';
}
