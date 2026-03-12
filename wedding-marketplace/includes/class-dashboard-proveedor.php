<?php

if (!defined('ABSPATH')) {
    exit;
}

class Wedding_Marketplace_Dashboard_Proveedor {
    const PAGE_SLUG = 'admin-dash';
    const PAGE_OPTION = 'wm_dashboard_proveedor_page_id';
    const LOGIN_SLUG = 'login-empresas';
    const LOGIN_OPTION = 'wm_login_empresas_page_id';
    const REGISTER_SLUG = 'registro-empresas';
    const REGISTER_OPTION = 'wm_registro_empresas_page_id';
    const RECOVER_SLUG = 'recuperar-empresas';
    const RECOVER_OPTION = 'wm_recuperar_empresas_page_id';

    public static function init() {
        add_shortcode('dashboard_proveedor', array(__CLASS__, 'render_shortcode'));
        add_shortcode('login_empresas', array(__CLASS__, 'render_login_shortcode'));
        add_shortcode('registro_empresas', array(__CLASS__, 'render_register_shortcode'));
        add_shortcode('recuperar_empresas', array(__CLASS__, 'render_recover_shortcode'));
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

        if (class_exists('\Elementor\Plugin')) {
            $plugin = \Elementor\Plugin::$instance;
            if ($plugin && isset($plugin->editor) && method_exists($plugin->editor, 'is_edit_mode') && $plugin->editor->is_edit_mode()) {
                return true;
            }
        }

        return false;
    }

    private static function get_empresa_dashboard_url_for_current_user() {
        if (current_user_can('organizador_feria')) {
            return home_url('/admin-dash-feria/');
        }

        return home_url('/admin-dash/');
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

        if (has_shortcode($post->post_content, 'dashboard_proveedor')) {
            acf_form_head();
        }
    }

    public static function create_page() {
        $page_id = Wedding_Marketplace_Helpers::maybe_create_page(self::PAGE_SLUG, __('Dashboard Proveedor', 'wedding-marketplace'), '[dashboard_proveedor]');
        if ($page_id) {
            Wedding_Marketplace_Helpers::set_plugin_option(self::PAGE_OPTION, $page_id);
        }

        $login_page_id = Wedding_Marketplace_Helpers::maybe_create_page(self::LOGIN_SLUG, __('Login Empresas', 'wedding-marketplace'), '[login_empresas]');
        if ($login_page_id) {
            Wedding_Marketplace_Helpers::set_plugin_option(self::LOGIN_OPTION, $login_page_id);
        }

        $register_page_id = Wedding_Marketplace_Helpers::maybe_create_page(self::REGISTER_SLUG, __('Registro Empresas', 'wedding-marketplace'), '[registro_empresas]');
        if ($register_page_id) {
            Wedding_Marketplace_Helpers::set_plugin_option(self::REGISTER_OPTION, $register_page_id);
        }

        $recover_page_id = Wedding_Marketplace_Helpers::maybe_create_page(self::RECOVER_SLUG, __('Recuperar contraseña', 'wedding-marketplace'), '[recuperar_empresas]');
        if ($recover_page_id) {
            Wedding_Marketplace_Helpers::set_plugin_option(self::RECOVER_OPTION, $recover_page_id);
        }
    }

    public static function render_shortcode() {
        if (!is_user_logged_in() || !current_user_can('proveedor')) {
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
        $template = WM_PLUGIN_DIR . 'templates/dashboard-proveedor.php';
        if (file_exists($template)) {
            include $template;
        } else {
            echo '<p>' . esc_html__('Plantilla no encontrada.', 'wedding-marketplace') . '</p>';
        }
        return ob_get_clean();
    }

    public static function render_login_shortcode() {
        if (self::is_editor_context()) {
            ob_start();
            $template = WM_PLUGIN_DIR . 'templates/login-empresas.php';
            if (file_exists($template)) {
                include $template;
            } else {
                echo '<p>' . esc_html__('Plantilla no encontrada.', 'wedding-marketplace') . '</p>';
            }
            return ob_get_clean();
        }

        if (is_user_logged_in()) {
            if (current_user_can('proveedor') || current_user_can('organizador_feria')) {
                return '<p>' . esc_html__('Ya has iniciado sesión.', 'wedding-marketplace') . ' <a href="' . esc_url(self::get_empresa_dashboard_url_for_current_user()) . '">' . esc_html__('Ir al panel', 'wedding-marketplace') . '</a></p>';
            }

            return '<p>' . esc_html__('Tu usuario no tiene acceso como proveedor.', 'wedding-marketplace') . '</p>';
        }

        ob_start();
        $template = WM_PLUGIN_DIR . 'templates/login-empresas.php';
        if (file_exists($template)) {
            include $template;
        } else {
            echo '<p>' . esc_html__('Plantilla no encontrada.', 'wedding-marketplace') . '</p>';
        }
        return ob_get_clean();
    }

    public static function render_register_shortcode() {
        if (self::is_editor_context()) {
            ob_start();
            $template = WM_PLUGIN_DIR . 'templates/registro-empresas.php';
            if (file_exists($template)) {
                include $template;
            } else {
                echo '<p>' . esc_html__('Plantilla no encontrada.', 'wedding-marketplace') . '</p>';
            }
            return ob_get_clean();
        }

        if (is_user_logged_in()) {
            if (current_user_can('proveedor') || current_user_can('organizador_feria')) {
                return '<p>' . esc_html__('Ya has iniciado sesión.', 'wedding-marketplace') . ' <a href="' . esc_url(self::get_empresa_dashboard_url_for_current_user()) . '">' . esc_html__('Ir al panel', 'wedding-marketplace') . '</a></p>';
            }

            return '<p>' . esc_html__('Tu usuario no tiene acceso como proveedor.', 'wedding-marketplace') . '</p>';
        }

        ob_start();
        $template = WM_PLUGIN_DIR . 'templates/registro-empresas.php';
        if (file_exists($template)) {
            include $template;
        } else {
            echo '<p>' . esc_html__('Plantilla no encontrada.', 'wedding-marketplace') . '</p>';
        }
        return ob_get_clean();
    }

    public static function render_recover_shortcode() {
        if (self::is_editor_context()) {
            ob_start();
            $template = WM_PLUGIN_DIR . 'templates/recuperar-empresas.php';
            if (file_exists($template)) {
                include $template;
            } else {
                echo '<p>' . esc_html__('Plantilla no encontrada.', 'wedding-marketplace') . '</p>';
            }
            return ob_get_clean();
        }

        if (is_user_logged_in()) {
            if (current_user_can('proveedor') || current_user_can('organizador_feria')) {
                return '<p>' . esc_html__('Ya has iniciado sesión.', 'wedding-marketplace') . ' <a href="' . esc_url(self::get_empresa_dashboard_url_for_current_user()) . '">' . esc_html__('Ir al panel', 'wedding-marketplace') . '</a></p>';
            }

            return '<p>' . esc_html__('Tu usuario no tiene acceso como proveedor.', 'wedding-marketplace') . '</p>';
        }

        ob_start();
        $template = WM_PLUGIN_DIR . 'templates/recuperar-empresas.php';
        if (file_exists($template)) {
            include $template;
        } else {
            echo '<p>' . esc_html__('Plantilla no encontrada.', 'wedding-marketplace') . '</p>';
        }
        return ob_get_clean();
    }
}
