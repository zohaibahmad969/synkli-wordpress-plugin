<?php

/**
 * Provide a admin area view for the plugin Navbar
 *
 * This file is used to markup the admin-facing aspects of the plugin.
 *
 * @link       https://https://www.synkli.com
 * @since      1.0.0
 *
 * @package    Synkli_Leads
 * @subpackage Synkli_Leads/admin/partials
 */


 if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
 
?>


<ul class="synkli-navbar">
    <li class="synkli-navbar--item <?php echo strpos($_SERVER['REQUEST_URI'], 'page=synkli_leads') !== false ? "synkli-navbar--item-active" : ""; ?>" onclick="window.location.href='<?php echo esc_url( admin_url( 'admin.php?page=synkli_leads' ) ); ?>'">
        <span class="dashicons dashicons-screenoptions"></span>
        <span class="synkli-navbar--item-title">Dashboard</span>
    </li>
    <li class="synkli-navbar--item <?php echo strpos($_SERVER['REQUEST_URI'], 'page=synkli-leads-connection') !== false ? "synkli-navbar--item-active" : ""; ?>" onclick="window.location.href='<?php echo esc_url( admin_url( 'admin.php?page=synkli-leads-connection' ) ); ?>'">
        <span class="dashicons dashicons-admin-network"></span>
        <span class="synkli-navbar--item-title">Connection</span>
    </li>
    <li class="synkli-navbar--item <?php echo strpos($_SERVER['REQUEST_URI'], 'page=synkli-leads-content') !== false ? "synkli-navbar--item-active" : ""; ?>" onclick="window.location.href='<?php echo esc_url( admin_url( 'admin.php?page=synkli-leads-content' ) ); ?>'">
        <span class="dashicons dashicons-edit"></span>
        <span class="synkli-navbar--item-title">Content</span>
    </li>
    <li class="synkli-navbar--item <?php echo strpos($_SERVER['REQUEST_URI'], 'page=synkli-leads-style') !== false ? "synkli-navbar--item-active" : ""; ?>" onclick="window.location.href='<?php echo esc_url( admin_url( 'admin.php?page=synkli-leads-style' ) ); ?>'">
        <span class="dashicons dashicons-admin-appearance"></span>
        <span class="synkli-navbar--item-title">Style</span>
    </li>
    <li class="synkli-navbar--item <?php echo strpos($_SERVER['REQUEST_URI'], 'page=synkli-leads-emails') !== false ? "synkli-navbar--item-active" : ""; ?>" onclick="window.location.href='<?php echo esc_url( admin_url( 'admin.php?page=synkli-leads-emails' ) ); ?>'">
        <span class="dashicons dashicons-email"></span>
        <span class="synkli-navbar--item-title">Emails</span>
    </li>
    <li class="synkli-navbar--item <?php echo strpos($_SERVER['REQUEST_URI'], 'page=synkli-leads-shortcode') !== false ? "synkli-navbar--item-active" : ""; ?>" onclick="window.location.href='<?php echo esc_url( admin_url( 'admin.php?page=synkli-leads-shortcode' ) ); ?>'">
        <span class="dashicons dashicons-shortcode"></span>
        <span class="synkli-navbar--item-title">Shortcode</span>
    </li>
    <li class="synkli-navbar--item <?php echo strpos($_SERVER['REQUEST_URI'], 'page=synkli-leads-help') !== false ? "synkli-navbar--item-active" : ""; ?>" onclick="window.location.href='<?php echo esc_url( admin_url( 'admin.php?page=synkli-leads-help' ) ); ?>'">
        <span class="dashicons dashicons-editor-help"></span>
        <span class="synkli-navbar--item-title">Help</span>
    </li>
</ul>