<?php

if (!defined('ABSPATH')) {
    exit;
}

class Wedding_Marketplace_Elementor {
    public static function init() {
        add_action('elementor/widgets/register', array(__CLASS__, 'register_widgets'));
        add_action('elementor/elements/categories_registered', array(__CLASS__, 'register_category'));
        add_action('elementor/query/feria_proveedores', array(__CLASS__, 'query_feria_proveedores'));
    }

    public static function is_elementor_active() {
        return did_action('elementor/loaded');
    }

    public static function register_category($elements_manager) {
        $elements_manager->add_category(
            'wedding-marketplace',
            array(
                'title' => __('Wedding Marketplace', 'wedding-marketplace'),
                'icon' => 'fa fa-heart',
            )
        );
    }

    public static function register_widgets($widgets_manager) {
        if (!self::is_elementor_active()) {
            return;
        }

        require_once WM_PLUGIN_DIR . 'includes/elementor/class-widget-proveedor-card.php';
        require_once WM_PLUGIN_DIR . 'includes/elementor/class-widget-proveedor-gallery.php';
        require_once WM_PLUGIN_DIR . 'includes/elementor/class-widget-proveedor-like.php';
        require_once WM_PLUGIN_DIR . 'includes/elementor/class-widget-proveedor-grid.php';
        require_once WM_PLUGIN_DIR . 'includes/elementor/class-widget-proveedor-map.php';
        require_once WM_PLUGIN_DIR . 'includes/elementor/class-widget-proveedor-form.php';
        require_once WM_PLUGIN_DIR . 'includes/elementor/class-widget-usuario-menu.php';

        $widgets_manager->register(new WM_Widget_Proveedor_Card());
        $widgets_manager->register(new WM_Widget_Proveedor_Gallery());
        $widgets_manager->register(new WM_Widget_Proveedor_Like());
        $widgets_manager->register(new WM_Widget_Proveedor_Grid());
        $widgets_manager->register(new WM_Widget_Proveedor_Map());
        $widgets_manager->register(new WM_Widget_Proveedor_Form());
        $widgets_manager->register(new WM_Widget_Usuario_Menu());
    }

    public static function query_feria_proveedores($query) {
        if (!self::is_elementor_active()) {
            return;
        }

        $post_id = get_queried_object_id();
        if (!$post_id) {
            return;
        }

        $providers = array();
        if (function_exists('get_field')) {
            $providers = get_field('feria_proveedores', $post_id);
        }
        if (empty($providers)) {
            $providers = get_post_meta($post_id, 'feria_proveedores', true);
        }

        if (empty($providers)) {
            $query->set('post__in', array(0));
            return;
        }

        $providers = array_values(array_filter(array_map('absint', (array) $providers)));
        if (empty($providers)) {
            $query->set('post__in', array(0));
            return;
        }

        $query->set('post_type', 'proveedor');
        $query->set('post__in', $providers);
        $query->set('orderby', 'post__in');
        $query->set('posts_per_page', count($providers));
    }
}
