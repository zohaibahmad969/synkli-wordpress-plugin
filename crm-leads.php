<?php

/**
 * The plugin bootstrap file
 *
 * This file is read by WordPress to generate the plugin information in the plugin
 * admin area. This file also includes all of the dependencies used by the plugin,
 * registers the activation and deactivation functions, and defines a function
 * that starts the plugin.
 *
 * @link              https://arzohatechnologies.com/
 * @since             1.0.0
 * @package           Crm_Leads
 *
 * @wordpress-plugin
 * Plugin Name:       CRM Leads
 * Plugin URI:        https://arzohatechnologies.com/
 * Description:       This plugin provides a Lead Form which you can add on website. And all the form leads will go to your Synkli account.
 * Version:           1.0.0
 * Author:            Zohaib Ahmad
 * Author URI:        https://arzohatechnologies.com/
 * License:           GPL-2.0+
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain:       crm-leads
 * Domain Path:       /languages
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}


if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/**
 * Currently plugin version.
 * Start at version 1.0.0 and use SemVer - https://semver.org
 * Rename this for your plugin and update it as you release new versions.
 */
define( 'CRM_LEADS_VERSION', '1.0.0' );

/**
 * The code that runs during plugin activation.
 * This action is documented in includes/class-crm-leads-activator.php
 */
function crm_leads_activate_crm_leads() {
	require_once plugin_dir_path( __FILE__ ) . 'includes/class-crm-leads-activator.php';
	Crm_Leads_Activator::activate();
}

/**
 * The code that runs during plugin deactivation.
 * This action is documented in includes/class-crm-leads-deactivator.php
 */
function crm_leads_deactivate_crm_leads() {
	require_once plugin_dir_path( __FILE__ ) . 'includes/class-crm-leads-deactivator.php';
	Crm_Leads_Deactivator::deactivate();
}

register_activation_hook( __FILE__, 'crm_leads_activate_crm_leads' );
register_deactivation_hook( __FILE__, 'crm_leads_deactivate_crm_leads' );

/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 */
require plugin_dir_path( __FILE__ ) . 'includes/class-crm-leads.php';

/**
 * Begins execution of the plugin.
 *
 * Since everything within the plugin is registered via hooks,
 * then kicking off the plugin from this point in the file does
 * not affect the page life cycle.
 *
 * @since    1.0.0
 */
function crm_leads_run_crm_leads() {

	$plugin = new Crm_Leads();
	$plugin->run();

}
crm_leads_run_crm_leads();
