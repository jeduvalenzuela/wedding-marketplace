<?php

if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

require_once plugin_dir_path(__FILE__) . 'includes/class-helpers.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-roles.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-likes.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-leads.php';

Wedding_Marketplace_Roles::remove_roles();

$proveedor_page_id = get_option('wm_dashboard_proveedor_page_id');
$usuario_page_id = get_option('wm_dashboard_usuario_page_id');

Wedding_Marketplace_Helpers::delete_page_by_id($proveedor_page_id);
Wedding_Marketplace_Helpers::delete_page_by_id($usuario_page_id);

delete_option('wm_dashboard_proveedor_page_id');
delete_option('wm_dashboard_usuario_page_id');

global $wpdb;
$table = Wedding_Marketplace_Likes::table_name();
$wpdb->query("DROP TABLE IF EXISTS {$table}");

$leads_table = Wedding_Marketplace_Leads::table_name();
$wpdb->query("DROP TABLE IF EXISTS {$leads_table}");
