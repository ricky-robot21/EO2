<?php
/**
 * Plugin Name: EO2 Core
 * Description: Custom post types, taxonomies and ACF field groups for the EO2 site (Products, Publications, Case Studies, News, Resources).
 * Version: 1.0.0
 * Requires Plugins: advanced-custom-fields-pro
 * Text Domain: eo2-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'EO2_CORE_DIR', plugin_dir_path( __FILE__ ) );

require_once EO2_CORE_DIR . 'includes/post-types.php';
require_once EO2_CORE_DIR . 'includes/acf-fields.php';

register_activation_hook( __FILE__, function () {
	eo2_register_post_types();
	flush_rewrite_rules();
} );
register_deactivation_hook( __FILE__, 'flush_rewrite_rules' );
