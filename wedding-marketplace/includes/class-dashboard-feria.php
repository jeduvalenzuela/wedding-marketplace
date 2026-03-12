<?php

if (!defined('ABSPATH')) {
    exit;
}

class Wedding_Marketplace_Dashboard_Feria {
    const PAGE_SLUG = 'admin-dash-feria';
    const PAGE_OPTION = 'wm_dashboard_feria_page_id';

    public static function init() {
        add_shortcode('dashboard_organizador_feria', array(__CLASS__, 'render_shortcode'));
        add_action('wp', array(__CLASS__, 'maybe_load_acf_form_head'));
    }

    private static function is_editor_context() {
        if (is_admin()) {
            return true;
        }

        if (wp_doing_ajax()) {
            return true;
        }

        if (defined('REST_REQUEST') && REST_REQUEST) {
            return true;
        }

        if (function_exists('is_preview') && is_preview()) {
            return true;
        }

        if (class_exists('\\Elementor\\Plugin')) {
            $plugin = \Elementor\Plugin::$instance;
            if ($plugin && isset($plugin->editor) && method_exists($plugin->editor, 'is_edit_mode') && $plugin->editor->is_edit_mode()) {
                return true;
            }
        }

        return false;
    }

    public static function maybe_load_acf_form_head() {
        if (!function_exists('acf_form_head')) {
            return;
        }

        if (!is_page()) {
            return;
        }

        $post = get_post();
        if (!$post) {
            return;
        }

        $dashboard_page_id = (int) Wedding_Marketplace_Helpers::get_plugin_option(self::PAGE_OPTION);
        if ($dashboard_page_id && (int) $post->ID === $dashboard_page_id) {
            acf_form_head();
            return;
        }

        if (is_page(self::PAGE_SLUG)) {
            acf_form_head();
            return;
        }

        if (has_shortcode($post->post_content, 'dashboard_organizador_feria')) {
            acf_form_head();
        }
    }

    public static function create_page() {
        $page_id = Wedding_Marketplace_Helpers::maybe_create_page(self::PAGE_SLUG, __('Dashboard Organizador de Feria', 'wedding-marketplace'), '[dashboard_organizador_feria]');
        if ($page_id) {
            Wedding_Marketplace_Helpers::set_plugin_option(self::PAGE_OPTION, $page_id);
        }
    }

    public static function render_shortcode() {
        if (self::is_editor_context()) {
            ob_start();
            $template = WM_PLUGIN_DIR . 'templates/dashboard-organizador-feria.php';
            if (file_exists($template)) {
                include $template;
            } else {
                echo '<p>' . esc_html__('Plantilla no encontrada.', 'wedding-marketplace') . '</p>';
            }
            return ob_get_clean();
        }

        if (!is_user_logged_in() || !current_user_can('organizador_feria')) {
            return '<p>' . esc_html__('Acceso restringido.', 'wedding-marketplace') . '</p>';
        }

        if (!defined('DONOTCACHEPAGE')) {
            define('DONOTCACHEPAGE', true);
        }
        if (!defined('DONOTCACHEOBJECT')) {
            define('DONOTCACHEOBJECT', true);
        }
        if (!defined('DONOTCACHEDB')) {
            define('DONOTCACHEDB', true);
        }
        if (function_exists('nocache_headers')) {
            nocache_headers();
        }

        ob_start();
        $template = WM_PLUGIN_DIR . 'templates/dashboard-organizador-feria.php';
        if (file_exists($template)) {
            include $template;
        } else {
            echo '<p>' . esc_html__('Plantilla no encontrada.', 'wedding-marketplace') . '</p>';
        }
        return ob_get_clean();
    }
}
