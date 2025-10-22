<?php
/**
 * Plugin Name: NZ Digital Custom Codes
 * Description: This plugin is to add custom codes on websites managed by NZ Digital.
 * Version: 1.0.0
 * Requires at least: 5.6
 * Requires PHP: 7.4
 * Author: Anjana Hemachandra
 * Text Domain: nzd-custom-codes
 * Domain Path: /languages
 * 
 * License: Private Licence for NZ Digital.
 * 
 * Copyright 2025 NZ Digital. All rights reserved.
 * 
 * @since    1.0.0
 */


/**
 * If this file is called directly, then exit.
 */
if (! defined('ABSPATH')) exit;


/**
 * Loads the main plugin class file.
 */
require('class-nzd-custom-codes.php');


/**
 * Plugin Activation Hook
 *
 * This function runs once when the plugin is activated.
 * It ensures that all custom post types and taxonomies
 * are registered before flushing the rewrite rules.
 *
 * WordPress rewrite rules need to be flushed so that
 * new CPT and taxonomy permalinks (e.g. /team/john-doe/)
 * start working immediately without manually re-saving
 * permalinks in the Settings panel.
 *
 * @return void
 */
function nzd_activate_plugin(){

	/**
	 * Instantiates the main plugin class.
	 */
	NZ_Digital_Custom_Codes::register_team_cpt();
	NZ_Digital_Custom_Codes::register_team_category();

	/**
	 * Flush rewrite rules to apply the new permalink structures.
	 */
	flush_rewrite_rules();
}
register_activation_hook(__FILE__, 'nzd_activate_plugin');

/**
 * Plugin Deactivation Hook
 *
 * This function runs once when the plugin is deactivated.
 * It flushes WordPress rewrite rules to clean up any
 * CPT or taxonomy permalink structures registered by
 * the plugin, ensuring no leftover rewrite rules remain.
 *
 * @return void
 */
function nzd_deactivate_plugin(){

	/**
	 * Flush rewrite rules to apply the new permalink structures.
	 */
	flush_rewrite_rules();
}
register_deactivation_hook(__FILE__, 'nzd_deactivate_plugin');

/**
 * Instantiates the main plugin class.
 */
new NZ_Digital_Custom_Codes();