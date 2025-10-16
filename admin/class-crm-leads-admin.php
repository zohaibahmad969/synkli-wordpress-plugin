<?php

/**
 * The admin-specific functionality of the plugin.
 *
 * @link       https://www.synkli.com.au
 * @since      1.0.0
 *
 * @package    Crm_Leads
 * @subpackage Crm_Leads/admin
 */

/**
 * The admin-specific functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    Crm_Leads
 * @subpackage Crm_Leads/admin
 * @author     Synkli <support@synkli.com.au>
 */

 if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Crm_Leads_Admin {

	/**
	 * The ID of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $plugin_name    The ID of this plugin.
	 */
	private $plugin_name;

	/**
	 * The version of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $version    The current version of this plugin.
	 */
	private $version;
	private $api_key;
	private $secret_key;

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.0
	 * @param      string    $plugin_name       The name of this plugin.
	 * @param      string    $version    The version of this plugin.
	 */
	public function __construct( $plugin_name, $version ) {

		$this->plugin_name = $plugin_name;
		$this->version = $version;

		
		// adding menu item to wordpress dashboard
		add_action( 'admin_menu', array($this, 'crm_leads_admin_menu') );

		// Plugin settings sections initialize
		add_action( 'admin_init', array( $this, 'synkli_initialize_settings' ) );

	}

	/**
	 * Register the stylesheets for the admin area.
	 *
	 * @since    1.0.0
	 */
	public function crm_leads_enqueue_styles() {

		wp_enqueue_style( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'css/crm-leads-admin.css', array(), $this->version, 'all' );

	}

	/**
	 * Register the JavaScript for the admin area.
	 *
	 * @since    1.0.0
	 */
	public function crm_leads_enqueue_scripts() {

		wp_enqueue_script( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'js/crm-leads-admin.js', array( 'jquery' ), $this->version, false );

	}

	/**
	 * Register the fields for plugin settings
	 *
	 * @since    1.0.0
	 */
	public function synkli_initialize_settings() {
        
        register_setting( 'crm_leads_api_settings', 'synkli_api_key' );

		register_setting('crm_leads_content_settings', 'synkli_form_title');
		register_setting('crm_leads_content_settings', 'synkli_form_description');
		
		register_setting('crm_leads_style_settings', 'synkli_form_style_type');
		register_setting('crm_leads_style_settings', 'synkli_custom_css');

		register_setting('crm_leads_email_settings', 'synkli_email_to');
		register_setting('crm_leads_email_settings', 'synkli_email_from');
		register_setting('crm_leads_email_settings', 'synkli_email_subject');
		register_setting('crm_leads_email_settings', 'synkli_email_headers');
		register_setting('crm_leads_email_settings', 'synkli_email_body');
		register_setting('crm_leads_email_settings', 'synkli_email_format');
		register_setting('crm_leads_email_settings', 'synkli_form_success_message');
		register_setting('crm_leads_email_settings', 'synkli_form_error_message');
    }

	/**
	 * Add the Menu in Wordpress Dashboard
	 *
	 * @since    1.0.0
	 */
	public function crm_leads_admin_menu()
	{	
		add_menu_page( 'Crm Leads', 'Crm Leads', 'activate_plugins', 'crm_leads', 'crm_leads_dashboard_page', 'dashicons-analytics', 50 );
		
		if (!function_exists('crm_leads_dashboard_page')) {
			function crm_leads_dashboard_page()
			{
			   include(dirname (__FILE__) . '/partials/crm-leads-admin-display.php');
			}
		}


		add_submenu_page( 'crm_leads', 'Connection', 'Connection', 'manage_options', 'crm-leads-connection', 'crm_leads_dashboard_connection_page');

		if (!function_exists('crm_leads_dashboard_connection_page')) {
			function crm_leads_dashboard_connection_page()
			{
			   include(dirname (__FILE__) . '/partials/crm-leads-admin-menu-connection.php');
				
			}
		}


		add_submenu_page( 'crm_leads', 'Content', 'Content', 'manage_options', 'crm-leads-content', 'crm_leads_dashboard_content_page' );
		
		if (!function_exists('crm_leads_dashboard_content_page')) {
			function crm_leads_dashboard_content_page()
			{
			   include(dirname (__FILE__) . '/partials/crm-leads-admin-menu-content.php');
				
			}
		}

	
		add_submenu_page( 'crm_leads', 'Style', 'Style', 'manage_options', 'crm-leads-style', 'crm_leads_dashboard_style_page' );
		
		if (!function_exists('crm_leads_dashboard_style_page')) {
			function crm_leads_dashboard_style_page()
			{
			   include(dirname (__FILE__) . '/partials/crm-leads-admin-menu-style.php');
				
			}
		}

	
		add_submenu_page( 'crm_leads', 'Emails', 'Emails', 'manage_options', 'crm-leads-emails', 'crm_leads_dashboard_emails_page' );
		
		if (!function_exists('crm_leads_dashboard_emails_page')) {
			function crm_leads_dashboard_emails_page()
			{
			   include(dirname (__FILE__) . '/partials/crm-leads-admin-menu-emails.php');
				
			}
		}


		add_submenu_page( 'crm_leads', 'Shortcode', 'Shortcode', 'manage_options', 'crm-leads-shortcode', 'crm_leads_dashboard_shortcode_page' );

		if (!function_exists('crm_leads_dashboard_shortcode_page')) {
			function crm_leads_dashboard_shortcode_page()
			{
			   include(dirname (__FILE__) . '/partials/crm-leads-admin-menu-shortcode.php');
				
			}
		}


		add_submenu_page( 'crm_leads', 'Help', 'Help', 'manage_options', 'crm-leads-help', 'crm_leads_dashboard_help_page' );

		if (!function_exists('crm_leads_dashboard_help_page')) {
			function crm_leads_dashboard_help_page()
			{
			   include(dirname (__FILE__) . '/partials/crm-leads-admin-menu-help.php');
				
			}
		}
				
	 }
	
	

}
