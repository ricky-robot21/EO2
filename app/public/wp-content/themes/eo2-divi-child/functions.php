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

	if ( $query->is_post_type_archive( 'eo2_publication' ) || $query->is_tax( array( 'eo2_pub_topic', 'eo2_study_type' ) ) ) {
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
		if ( ! empty( $_GET['wound_type'] ) ) {
			$query->set( 'meta_query', array( array( 'key' => 'wound_type', 'value' => sanitize_text_field( wp_unslash( $_GET['wound_type'] ) ) ) ) );
		}
		if ( ! empty( $_GET['s_q'] ) ) {
			$query->set( 's', sanitize_text_field( wp_unslash( $_GET['s_q'] ) ) );
		}
	}

	if ( $query->is_post_type_archive( 'eo2_news' ) ) {
		$query->set( 'posts_per_page', 12 );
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

/**
 * Distinct values of a meta key for a post type (for filter dropdowns).
 */
function eo2_meta_values( $key, $post_type ) {
	global $wpdb;
	return $wpdb->get_col( $wpdb->prepare(
		"SELECT DISTINCT pm.meta_value FROM {$wpdb->postmeta} pm
		 INNER JOIN {$wpdb->posts} p ON p.ID = pm.post_id
		 WHERE pm.meta_key = %s AND pm.meta_value <> '' AND p.post_type = %s AND p.post_status = 'publish'
		 ORDER BY pm.meta_value ASC",
		$key, $post_type
	) );
}

/**
 * Result count line for library archives.
 */
function eo2_results_count() {
	global $wp_query;
	$n = (int) $wp_query->found_posts;
	return '<p class="eo2-count" role="status">' . esc_html( sprintf( _n( '%d result', '%d results', $n, 'eo2-divi-child' ), $n ) ) . '</p>';
}

/**
 * Pagination links for archives that page (News).
 */
function eo2_pager() {
	$links = paginate_links( array( 'type' => 'list', 'prev_text' => '&larr; Newer', 'next_text' => 'Older &rarr;' ) );
	if ( $links ) {
		echo '<nav class="eo2-pager" aria-label="Pagination">' . wp_kses_post( $links ) . '</nav>';
	}
}

/**
 * Previous / next links inside a library post type, in archive order.
 */
function eo2_adjacent_nav( $label ) {
	$prev = get_previous_post();
	$next = get_next_post();
	if ( ! $prev && ! $next ) {
		return;
	}
	echo '<nav class="eo2-adjacent" aria-label="' . esc_attr( $label ) . '">';
	if ( $prev ) { echo '<a rel="prev" href="' . esc_url( get_permalink( $prev ) ) . '">&larr; ' . esc_html( get_the_title( $prev ) ) . '</a>'; }
	if ( $next ) { echo '<a rel="next" href="' . esc_url( get_permalink( $next ) ) . '">' . esc_html( get_the_title( $next ) ) . ' &rarr;</a>'; }
	echo '</nav>';
}

/**
 * ScholarlyArticle JSON-LD on single publications. Uses only stored fields.
 */
add_action( 'wp_head', function () {
	if ( ! is_singular( 'eo2_publication' ) ) {
		return;
	}
	$data = array(
		'@context'      => 'https://schema.org',
		'@type'         => 'ScholarlyArticle',
		'headline'      => get_the_title(),
		'url'           => get_permalink(),
	);
	$year = eo2_field( 'pub_year' );
	if ( $year ) { $data['datePublished'] = (string) $year; }
	if ( eo2_field( 'authors' ) ) { $data['author'] = array( '@type' => 'Person', 'name' => eo2_field( 'authors' ) ); }
	if ( eo2_field( 'journal' ) ) { $data['isPartOf'] = array( '@type' => 'Periodical', 'name' => eo2_field( 'journal' ) ); }
	if ( eo2_field( 'external_url' ) ) { $data['sameAs'] = eo2_field( 'external_url' ); }
	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
} );
