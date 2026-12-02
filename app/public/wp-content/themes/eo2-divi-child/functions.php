<?php
/**
 * EO2 Divi Child Theme.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'eo2-child-style', get_stylesheet_uri(), array(), wp_get_theme()->get( 'Version' ) );
}, 20 );

/**
 * Product archive: show all products on one page, ordered by menu order.
 */
add_action( 'pre_get_posts', function ( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}
	if ( $query->is_post_type_archive( 'eo2_product' ) || $query->is_tax( 'eo2_product_category' ) ) {
		$query->set( 'posts_per_page', -1 );
		$query->set( 'orderby', array( 'menu_order' => 'ASC', 'title' => 'ASC' ) );
	}
} );

/**
 * Safe wrapper so templates do not fatal if ACF is off.
 */
function eo2_field( $name, $post_id = false ) {
	return function_exists( 'get_field' ) ? get_field( $name, $post_id ) : '';
}

/**
 * Publications and Case Studies: list all, sort, and apply the filter form
 * (?pub_year=, ?pub_topic=, ?pub_study_type=, ?s_q=).
 */
add_action( 'pre_get_posts', function ( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}

	if ( $query->is_post_type_archive( 'eo2_publication' ) ) {
		$query->set( 'posts_per_page', -1 );
		$query->set( 'meta_key', 'pub_year' );
		$query->set( 'orderby', array( 'meta_value_num' => 'DESC', 'title' => 'ASC' ) );

		$year = isset( $_GET['pub_year'] ) ? absint( $_GET['pub_year'] ) : 0;
		if ( $year ) {
			$query->set( 'meta_query', array( array( 'key' => 'pub_year', 'value' => $year, 'type' => 'NUMERIC' ) ) );
		}
		$tax = array();
		foreach ( array( 'pub_topic' => 'eo2_pub_topic', 'pub_study_type' => 'eo2_study_type' ) as $param => $taxonomy ) {
			if ( ! empty( $_GET[ $param ] ) ) {
				$tax[] = array( 'taxonomy' => $taxonomy, 'field' => 'slug', 'terms' => sanitize_title( wp_unslash( $_GET[ $param ] ) ) );
			}
		}
		if ( $tax ) {
			$query->set( 'tax_query', array_merge( array( 'relation' => 'AND' ), $tax ) );
		}
		if ( ! empty( $_GET['s_q'] ) ) {
			$query->set( 's', sanitize_text_field( wp_unslash( $_GET['s_q'] ) ) );
		}
	}

	if ( $query->is_post_type_archive( 'eo2_case_study' ) ) {
		$query->set( 'posts_per_page', -1 );
		$query->set( 'orderby', array( 'menu_order' => 'ASC', 'date' => 'DESC' ) );
		if ( ! empty( $_GET['s_q'] ) ) {
			$query->set( 's', sanitize_text_field( wp_unslash( $_GET['s_q'] ) ) );
		}
	}

	if ( $query->is_post_type_archive( 'eo2_news' ) ) {
		$query->set( 'posts_per_page', 20 );
		$query->set( 'meta_query', array(
			'relation'   => 'OR',
			'has_date'   => array( 'key' => 'news_date', 'compare' => 'EXISTS' ),
			'no_date'    => array( 'key' => 'news_date', 'compare' => 'NOT EXISTS' ),
		) );
		$query->set( 'orderby', array( 'has_date' => 'DESC', 'date' => 'DESC' ) );
	}
} );

/**
 * Distinct publication years, newest first.
 */
function eo2_publication_years() {
	global $wpdb;
	return $wpdb->get_col( $wpdb->prepare(
		"SELECT DISTINCT pm.meta_value FROM {$wpdb->postmeta} pm
		 INNER JOIN {$wpdb->posts} p ON p.ID = pm.post_id
		 WHERE pm.meta_key = 'pub_year' AND pm.meta_value <> '' AND p.post_type = %s AND p.post_status = 'publish'
		 ORDER BY CAST(pm.meta_value AS UNSIGNED) DESC",
		'eo2_publication'
	) );
}

/**
 * Link to a file field array (or empty string).
 */
function eo2_file_link( $file, $label ) {
	if ( empty( $file['url'] ) ) {
		return '';
	}
	return '<a href="' . esc_url( $file['url'] ) . '" target="_blank" rel="noopener">' . esc_html( $label ) . '</a>';
}
