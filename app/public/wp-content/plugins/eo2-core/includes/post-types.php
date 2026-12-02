<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function eo2_register_post_types() {
	$types = array(
		'eo2_product'    => array( 'Products', 'Product', 'products', 'dashicons-products', true ),
		'eo2_publication' => array( 'Publications', 'Publication', 'clinical-research/publications', 'dashicons-media-document', true ),
		'eo2_case_study' => array( 'Case Studies', 'Case Study', 'clinical-research/case-studies', 'dashicons-clipboard', true ),
		'eo2_news'       => array( 'News', 'News Item', 'about/recent-news', 'dashicons-megaphone', true ),
		'eo2_resource'   => array( 'Resources', 'Resource', 'resources', 'dashicons-download', false ),
	);

	foreach ( $types as $key => $t ) {
		list( $plural, $singular, $slug, $icon, $has_single ) = $t;
		register_post_type( $key, array(
			'labels'       => array(
				'name'          => $plural,
				'singular_name' => $singular,
				'add_new_item'  => "Add New $singular",
				'edit_item'     => "Edit $singular",
				'all_items'     => "All $plural",
				'search_items'  => "Search $plural",
			),
			'public'       => true,
			'show_in_rest' => true,
			'menu_icon'    => $icon,
			'has_archive'  => true,
			'rewrite'      => array( 'slug' => $slug, 'with_front' => false ),
			'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'revisions', 'page-attributes' ),
		) );
	}

	$tax_args = function ( $plural, $singular, $slug, $hierarchical = true ) {
		return array(
			'labels'            => array( 'name' => $plural, 'singular_name' => $singular ),
			'public'            => true,
			'hierarchical'      => $hierarchical,
			'show_in_rest'      => true,
			'show_admin_column' => true,
			'rewrite'           => array( 'slug' => $slug, 'with_front' => false ),
		);
	};

	register_taxonomy( 'eo2_product_category', 'eo2_product', $tax_args( 'Product Categories', 'Product Category', 'product-category' ) );
	register_taxonomy( 'eo2_pub_topic', 'eo2_publication', $tax_args( 'Topics', 'Topic', 'publication-topic' ) );
	register_taxonomy( 'eo2_study_type', 'eo2_publication', $tax_args( 'Study Types', 'Study Type', 'study-type' ) );
	register_taxonomy( 'eo2_resource_type', 'eo2_resource', $tax_args( 'Resource Types', 'Resource Type', 'resource-type' ) );
}
add_action( 'init', 'eo2_register_post_types' );

/**
 * Starter terms. Names are placeholders to be confirmed with EO2.
 */
function eo2_seed_terms() {
	if ( get_option( 'eo2_terms_seeded_v2' ) ) {
		return;
	}
	$seed = array(
		'eo2_product_category' => array( 'Delivery Unit', 'Extension Set', 'Dressing' ),
		'eo2_study_type'       => array( 'Randomized Controlled Trial', 'Retrospective Study', 'Case Series', 'Review' ),
		'eo2_pub_topic'        => array( 'Diabetic Foot Ulcers', 'Cost Effectiveness', 'Guidelines and Reviews', 'Plastics and Aesthetics' ),
	);
	foreach ( $seed as $tax => $terms ) {
		foreach ( $terms as $term ) {
			if ( ! term_exists( $term, $tax ) ) {
				wp_insert_term( $term, $tax );
			}
		}
	}
	update_option( 'eo2_terms_seeded_v2', 1 );
}
add_action( 'init', 'eo2_seed_terms', 20 );
