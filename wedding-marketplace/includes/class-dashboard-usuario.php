<?php

if (!defined('ABSPATH')) {
    exit;
}

class Wedding_Marketplace_Dashboard_Usuario {
    const PAGE_SLUG = 'mi-cuenta';
    const PAGE_OPTION = 'wm_dashboard_usuario_page_id';
    const LOGIN_SLUG = 'login-usuarios';
    const LOGIN_OPTION = 'wm_login_usuarios_page_id';
    const REGISTER_SLUG = 'registro-usuarios';
    const REGISTER_OPTION = 'wm_registro_usuarios_page_id';
    const RECOVER_SLUG = 'recuperar-usuarios';
    const RECOVER_OPTION = 'wm_recuperar_usuarios_page_id';

    public static function init() {
        add_shortcode('dashboard_usuario', array(__CLASS__, 'render_shortcode'));
        add_shortcode('login_usuarios', array(__CLASS__, 'render_login_shortcode'));
        add_shortcode('registro_usuarios', array(__CLASS__, 'render_register_shortcode'));
        add_shortcode('recuperar_usuarios', array(__CLASS__, 'render_recover_shortcode'));
        add_filter('login_redirect', array(__CLASS__, 'filter_login_redirect'), 10, 3);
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

    public static function create_page() {
        $page_id = Wedding_Marketplace_Helpers::maybe_create_page(self::PAGE_SLUG, __('Mi Cuenta', 'wedding-marketplace'), '[dashboard_usuario]');
        if ($page_id) {
            Wedding_Marketplace_Helpers::set_plugin_option(self::PAGE_OPTION, $page_id);
        }

        $login_page_id = Wedding_Marketplace_Helpers::maybe_create_page(self::LOGIN_SLUG, __('Acceso Usuarios', 'wedding-marketplace'), '[login_usuarios]');
        if ($login_page_id) {
            Wedding_Marketplace_Helpers::set_plugin_option(self::LOGIN_OPTION, $login_page_id);
        }

        $register_page_id = Wedding_Marketplace_Helpers::maybe_create_page(self::REGISTER_SLUG, __('Registro Usuarios', 'wedding-marketplace'), '[registro_usuarios]');
        if ($register_page_id) {
            Wedding_Marketplace_Helpers::set_plugin_option(self::REGISTER_OPTION, $register_page_id);
        }

        $recover_page_id = Wedding_Marketplace_Helpers::maybe_create_page(self::RECOVER_SLUG, __('Recuperar contraseña', 'wedding-marketplace'), '[recuperar_usuarios]');
        if ($recover_page_id) {
            Wedding_Marketplace_Helpers::set_plugin_option(self::RECOVER_OPTION, $recover_page_id);
        }
    }

    public static function render_shortcode() {
        if (!is_user_logged_in() || !(current_user_can('usuario_pareja') || current_user_can('subscriber') || current_user_can('manage_options'))) {
            return '<p>' . esc_html__('Acceso restringido.', 'wedding-marketplace') . '</p>';
        }

        ob_start();
        $template = WM_PLUGIN_DIR . 'templates/dashboard-usuario.php';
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
            $template = WM_PLUGIN_DIR . 'templates/login-usuarios.php';
            if (file_exists($template)) {
                include $template;
            } else {
                echo '<p>' . esc_html__('Plantilla no encontrada.', 'wedding-marketplace') . '</p>';
            }
            return ob_get_clean();
        }

        if (is_user_logged_in()) {
            if (current_user_can('manage_options')) {
                return '<p>' . esc_html__('Ya has iniciado sesión.', 'wedding-marketplace') . ' <a href="' . esc_url(admin_url()) . '">' . esc_html__('Ir al escritorio', 'wedding-marketplace') . '</a></p>';
            }

            return '<p>' . esc_html__('Ya has iniciado sesión.', 'wedding-marketplace') . ' <a href="' . esc_url(home_url('/mi-cuenta/')) . '">' . esc_html__('Ir a Mi Cuenta', 'wedding-marketplace') . '</a></p>';
        }

        ob_start();
        $template = WM_PLUGIN_DIR . 'templates/login-usuarios.php';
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
            $template = WM_PLUGIN_DIR . 'templates/registro-usuarios.php';
            if (file_exists($template)) {
                include $template;
            } else {
                echo '<p>' . esc_html__('Plantilla no encontrada.', 'wedding-marketplace') . '</p>';
            }
            return ob_get_clean();
        }

        if (is_user_logged_in()) {
            return '<p>' . esc_html__('Ya has iniciado sesión.', 'wedding-marketplace') . ' <a href="' . esc_url(home_url('/mi-cuenta/')) . '">' . esc_html__('Ir a Mi Cuenta', 'wedding-marketplace') . '</a></p>';
        }

        ob_start();
        $template = WM_PLUGIN_DIR . 'templates/registro-usuarios.php';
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
            $template = WM_PLUGIN_DIR . 'templates/recuperar-usuarios.php';
            if (file_exists($template)) {
                include $template;
            } else {
                echo '<p>' . esc_html__('Plantilla no encontrada.', 'wedding-marketplace') . '</p>';
            }
            return ob_get_clean();
        }

        if (is_user_logged_in()) {
            if (current_user_can('manage_options')) {
                return '<p>' . esc_html__('Ya has iniciado sesión.', 'wedding-marketplace') . ' <a href="' . esc_url(admin_url()) . '">' . esc_html__('Ir al escritorio', 'wedding-marketplace') . '</a></p>';
            }

            return '<p>' . esc_html__('Ya has iniciado sesión.', 'wedding-marketplace') . ' <a href="' . esc_url(home_url('/mi-cuenta/')) . '">' . esc_html__('Ir a Mi Cuenta', 'wedding-marketplace') . '</a></p>';
        }

        ob_start();
        $template = WM_PLUGIN_DIR . 'templates/recuperar-usuarios.php';
        if (file_exists($template)) {
            include $template;
        } else {
            echo '<p>' . esc_html__('Plantilla no encontrada.', 'wedding-marketplace') . '</p>';
        }
        return ob_get_clean();
    }

    public static function filter_login_redirect($redirect_to, $requested_redirect_to, $user) {
        if ($user instanceof WP_User) {
            if (user_can($user, 'manage_options')) {
                return admin_url();
            }

            if (user_can($user, 'usuario_pareja') || user_can($user, 'subscriber')) {
                return home_url('/mi-cuenta/');
            }
        }

        return $redirect_to;
    }
}
