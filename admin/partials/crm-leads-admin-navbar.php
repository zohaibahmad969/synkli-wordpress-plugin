<?php
/**
 * Admin Navbar View for CRM Leads Plugin
 *
 * Renders the admin navigation bar for different CRM Leads sections.
 *
 * @package    Crm_Leads
 * @subpackage Crm_Leads/admin/partials
 * @since      1.0.0
 * @author     Arzoha Technologies <info@arzohatechnologies.com>
 * @link       https://arzohatechnologies.com
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

// Get the current admin page slug safely.
// This code only reads the 'page' query var to highlight the current menu item.
// No form data is processed here, so nonce verification is not required.
$current_page = sanitize_text_field(
    wp_unslash( filter_input( INPUT_GET, 'page', FILTER_SANITIZE_FULL_SPECIAL_CHARS ) )
);

$menu_items = array(
	array(
		'slug'  => 'crm_leads',
		'icon'  => 'dashicons-screenoptions',
		'title' => __( 'Dashboard', 'crm-leads' ),
	),
	array(
		'slug'  => 'crm-leads-connection',
		'icon'  => 'dashicons-admin-network',
		'title' => __( 'Connection', 'crm-leads' ),
	),
	array(
		'slug'  => 'crm-leads-content',
		'icon'  => 'dashicons-edit',
		'title' => __( 'Content', 'crm-leads' ),
	),
	array(
		'slug'  => 'crm-leads-style',
		'icon'  => 'dashicons-admin-appearance',
		'title' => __( 'Style', 'crm-leads' ),
	),
	array(
		'slug'  => 'crm-leads-emails',
		'icon'  => 'dashicons-email',
		'title' => __( 'Emails', 'crm-leads' ),
	),
	array(
		'slug'  => 'crm-leads-shortcode',
		'icon'  => 'dashicons-shortcode',
		'title' => __( 'Shortcode', 'crm-leads' ),
	),
	array(
		'slug'  => 'crm-leads-help',
		'icon'  => 'dashicons-editor-help',
		'title' => __( 'Help', 'crm-leads' ),
	),
);
?>

<ul class="synkli-navbar">
	<?php foreach ( $menu_items as $item ) : 
		$url       = esc_url( admin_url( 'admin.php?page=' . $item['slug'] ) );
		$is_active = $current_page === $item['slug'] ? 'synkli-navbar--item-active' : '';
	?>
		<li class="synkli-navbar--item <?php echo esc_attr( $is_active ); ?>" onclick="window.location.href='<?php echo esc_js( esc_url( $url ) ); ?>'">
			<span class="dashicons <?php echo esc_attr( $item['icon'] ); ?>"></span>
			<span class="synkli-navbar--item-title"><?php echo esc_html( $item['title'] ); ?></span>
		</li>
	<?php endforeach; ?>
</ul>
