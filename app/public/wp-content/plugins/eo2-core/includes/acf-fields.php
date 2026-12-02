<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'acf/init', function () {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	$loc = function ( $post_type ) {
		return array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => $post_type ) ) );
	};

	// Products.
	acf_add_local_field_group( array(
		'key'      => 'group_eo2_product',
		'title'    => 'Product Details',
		'location' => $loc( 'eo2_product' ),
		'fields'   => array(
			array( 'key' => 'field_eo2_prod_short', 'label' => 'Short Description', 'name' => 'short_description', 'type' => 'textarea', 'rows' => 3, 'instructions' => 'One or two plain sentences for the product list. EO2 approves all wording.' ),
			array( 'key' => 'field_eo2_prod_size', 'label' => 'Size', 'name' => 'size', 'type' => 'text' ),
			array( 'key' => 'field_eo2_prod_adhesive', 'label' => 'Adhesive Option', 'name' => 'adhesive_option', 'type' => 'select', 'choices' => array( 'adhesive' => 'With adhesive', 'non_adhesive' => 'Without adhesive', 'both' => 'Both', 'na' => 'Not applicable' ), 'default_value' => 'na', 'allow_null' => 0 ),
			array( 'key' => 'field_eo2_prod_ifu', 'label' => 'IFU / Spec PDF', 'name' => 'ifu_spec_pdf', 'type' => 'file', 'return_format' => 'array', 'mime_types' => 'pdf' ),
			array( 'key' => 'field_eo2_prod_reimb', 'label' => 'Reimbursement Note', 'name' => 'reimbursement_note', 'type' => 'textarea', 'rows' => 3 ),
			array( 'key' => 'field_eo2_prod_formerly', 'label' => 'Formerly Known As', 'name' => 'formerly_known_as', 'type' => 'text', 'instructions' => 'e.g. OxyGenie or OxySpur. Shows as a "formerly" notice on the product page. Leave blank to hide.' ),
			array( 'key' => 'field_eo2_prod_gallery', 'label' => 'Gallery', 'name' => 'gallery', 'type' => 'gallery', 'return_format' => 'array', 'preview_size' => 'medium' ),
		),
	) );

	// Publications.
	acf_add_local_field_group( array(
		'key'      => 'group_eo2_publication',
		'title'    => 'Publication Details',
		'location' => $loc( 'eo2_publication' ),
		'fields'   => array(
			array( 'key' => 'field_eo2_pub_authors', 'label' => 'Authors', 'name' => 'authors', 'type' => 'text' ),
			array( 'key' => 'field_eo2_pub_journal', 'label' => 'Journal / Source', 'name' => 'journal', 'type' => 'text' ),
			array( 'key' => 'field_eo2_pub_year', 'label' => 'Year', 'name' => 'pub_year', 'type' => 'number', 'min' => 1980, 'max' => 2100, 'step' => 1, 'required' => 1, 'instructions' => 'Four digit year. Used for sorting and the year filter.' ),
			array( 'key' => 'field_eo2_pub_citation', 'label' => 'Full Citation', 'name' => 'citation', 'type' => 'textarea', 'rows' => 3 ),
			array( 'key' => 'field_eo2_pub_url', 'label' => 'External Link (PubMed or journal)', 'name' => 'external_url', 'type' => 'url' ),
			array( 'key' => 'field_eo2_pub_pdf', 'label' => 'Full Paper PDF', 'name' => 'pdf', 'type' => 'file', 'return_format' => 'array', 'mime_types' => 'pdf' ),
			array( 'key' => 'field_eo2_pub_summary', 'label' => 'Summary / White Paper PDF', 'name' => 'summary_pdf', 'type' => 'file', 'return_format' => 'array', 'mime_types' => 'pdf', 'instructions' => 'Attach the clinical research summary here instead of creating a separate listing.' ),
			array( 'key' => 'field_eo2_pub_thumb', 'label' => 'Show on Recent News', 'name' => 'show_in_news', 'type' => 'true_false', 'ui' => 1 ),
		),
	) );

	// Case studies.
	acf_add_local_field_group( array(
		'key'      => 'group_eo2_case_study',
		'title'    => 'Case Study Details',
		'location' => $loc( 'eo2_case_study' ),
		'fields'   => array(
			array( 'key' => 'field_eo2_cs_clinician', 'label' => 'Clinician / Facility', 'name' => 'clinician', 'type' => 'text' ),
			array( 'key' => 'field_eo2_cs_wound', 'label' => 'Wound Type', 'name' => 'wound_type', 'type' => 'text' ),
			array( 'key' => 'field_eo2_cs_summary', 'label' => 'Summary', 'name' => 'summary', 'type' => 'textarea', 'rows' => 4, 'instructions' => 'EO2 supplies and approves all clinical content.' ),
			array( 'key' => 'field_eo2_cs_pdf', 'label' => 'PDF', 'name' => 'pdf', 'type' => 'file', 'return_format' => 'array', 'mime_types' => 'pdf' ),
			array( 'key' => 'field_eo2_cs_gallery', 'label' => 'Images', 'name' => 'gallery', 'type' => 'gallery', 'return_format' => 'array' ),
		),
	) );

	// News.
	acf_add_local_field_group( array(
		'key'      => 'group_eo2_news',
		'title'    => 'News Details',
		'location' => $loc( 'eo2_news' ),
		'fields'   => array(
			array( 'key' => 'field_eo2_news_date', 'label' => 'News Date', 'name' => 'news_date', 'type' => 'date_picker', 'display_format' => 'F j, Y', 'return_format' => 'Ymd' ),
			array( 'key' => 'field_eo2_news_source', 'label' => 'Source', 'name' => 'source', 'type' => 'text' ),
			array( 'key' => 'field_eo2_news_url', 'label' => 'External Link', 'name' => 'external_url', 'type' => 'url' ),
		),
	) );

	// Resources.
	acf_add_local_field_group( array(
		'key'      => 'group_eo2_resource',
		'title'    => 'Resource Details',
		'location' => $loc( 'eo2_resource' ),
		'fields'   => array(
			array( 'key' => 'field_eo2_res_file', 'label' => 'File', 'name' => 'file', 'type' => 'file', 'return_format' => 'array' ),
			array( 'key' => 'field_eo2_res_url', 'label' => 'External Link', 'name' => 'external_url', 'type' => 'url' ),
		),
	) );
} );
