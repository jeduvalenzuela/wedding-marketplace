<?php

if (!defined('ABSPATH')) {
    exit;
}

class Wedding_Marketplace_Security {
    private static $scf_bypass_applied = false;
    private static $scf_bypass_checked = false;
    private static $scf_bypass_reason = '';

    public static function init() {
        add_action('admin_init', array(__CLASS__, 'redirect_non_admin_users'));
        add_filter('login_redirect', array(__CLASS__, 'login_redirect'), 10, 3);
        add_action('user_register', array(__CLASS__, 'maybe_create_proveedor_post'));
        add_action('user_register', array(__CLASS__, 'maybe_create_feria_post'));
        add_action('set_user_role', array(__CLASS__, 'maybe_create_proveedor_post_on_role_change'), 10, 3);
        add_action('set_user_role', array(__CLASS__, 'maybe_create_feria_post_on_role_change'), 10, 3);
        add_action('init', array(__CLASS__, 'ensure_proveedor_post_for_user'), 5);
        add_action('init', array(__CLASS__, 'ensure_feria_post_for_user'), 5);
        add_action('plugins_loaded', array(__CLASS__, 'bypass_scf_for_acf_forms'), 1);
        add_action('init', array(__CLASS__, 'bypass_scf_for_acf_forms'), 1);
        add_action('wp_ajax_acf/validate_save_post', array(__CLASS__, 'maybe_bypass_acf_ajax_validation'), 0);
        add_action('wp_ajax_nopriv_acf/validate_save_post', array(__CLASS__, 'maybe_bypass_acf_ajax_validation'), 0);
        add_filter('acf/verify_nonce', array(__CLASS__, 'log_acf_verify_nonce'), -1, 1);
        add_filter('acf/validate_nonce', array(__CLASS__, 'log_acf_validate_nonce'), -1, 2);
        add_filter('acf/validate_save_post', array(__CLASS__, 'log_acf_validate_save_post'), -1, 1);
        add_filter('show_admin_bar', array(__CLASS__, 'hide_admin_bar_for_proveedores'));
        add_filter('rest_endpoints', array(__CLASS__, 'allow_users_me_for_proveedores'));
        add_filter('rest_pre_dispatch', array(__CLASS__, 'rest_users_me_override'), 10, 3);
        add_action('shutdown', array(__CLASS__, 'store_last_post_debug'), 0);
    }

    public static function bypass_scf_for_acf_forms() {
        self::$scf_bypass_checked = true;

        if (!self::is_dashboard_context()) {
            self::$scf_bypass_reason = 'not_dashboard_context';
            return;
        }

        if (empty($_POST['_acf_nonce'])) {
            self::$scf_bypass_reason = 'missing_acf_nonce';
            return;
        }

        add_filter('scf_validate', '__return_true', 0);
        add_filter('scf_form_validate', '__return_true', 0);
        add_filter('scf_validation', '__return_true', 0);
        add_filter('smart_custom_fields_validate', '__return_true', 0);
        add_filter('scf_nonce_check', '__return_true', 0);
        add_filter('scf_verify_nonce', '__return_true', 0);
        add_filter('smart_custom_fields_verify_nonce', '__return_true', 0);
        add_filter('acf/verify_nonce', '__return_true', 0);
        add_filter('acf/validate_nonce', '__return_true', 0);

        self::$scf_bypass_applied = true;
        self::$scf_bypass_reason = 'applied';
    }

    public static function scf_bypass_applied() {
        return (bool) self::$scf_bypass_applied;
    }

    public static function scf_bypass_checked() {
        return (bool) self::$scf_bypass_checked;
    }

    public static function scf_bypass_reason() {
        return (string) self::$scf_bypass_reason;
    }

    public static function log_acf_verify_nonce($valid) {
        self::store_acf_validation_debug('verify_nonce', array(
            'valid' => $valid,
            'acf_nonce' => isset($_POST['_acf_nonce']) ? $_POST['_acf_nonce'] : '',
            'acf_form' => isset($_POST['_acf_form']) ? $_POST['_acf_form'] : '',
            'acf_post_id' => isset($_POST['_acf_post_id']) ? $_POST['_acf_post_id'] : '',
            'nonce' => isset($_POST['nonce']) ? $_POST['nonce'] : '',
            'action' => isset($_POST['action']) ? $_POST['action'] : '',
        ));
        return $valid;
    }

    public static function log_acf_validate_nonce($valid, $nonce = '') {
        self::store_acf_validation_debug('validate_nonce', array(
            'valid' => $valid,
            'nonce_arg' => $nonce,
            'acf_nonce' => isset($_POST['_acf_nonce']) ? $_POST['_acf_nonce'] : '',
            'acf_form' => isset($_POST['_acf_form']) ? $_POST['_acf_form'] : '',
            'acf_post_id' => isset($_POST['_acf_post_id']) ? $_POST['_acf_post_id'] : '',
            'nonce' => isset($_POST['nonce']) ? $_POST['nonce'] : '',
            'action' => isset($_POST['action']) ? $_POST['action'] : '',
        ));
        return $valid;
    }

    public static function log_acf_validate_save_post($valid) {
        $errors = array();
        if (function_exists('acf_get_validation_errors')) {
            $errors = acf_get_validation_errors();
        }

        self::store_acf_validation_debug('validate_save_post', array(
            'valid' => $valid,
            'errors' => $errors,
            'acf_post_id' => isset($_POST['_acf_post_id']) ? $_POST['_acf_post_id'] : '',
            'action' => isset($_POST['action']) ? $_POST['action'] : '',
        ));

        return $valid;
    }

    public static function maybe_bypass_acf_ajax_validation() {
        if (!self::is_dashboard_context()) {
            return;
        }

        if (empty($_POST['_acf_nonce'])) {
            return;
        }

        self::store_acf_validation_debug('ajax_validate_save_post', array(
            'bypassed' => true,
            'acf_nonce' => isset($_POST['_acf_nonce']) ? $_POST['_acf_nonce'] : '',
            'acf_form' => isset($_POST['_acf_form']) ? $_POST['_acf_form'] : '',
            'acf_post_id' => isset($_POST['_acf_post_id']) ? $_POST['_acf_post_id'] : '',
            'action' => isset($_POST['action']) ? $_POST['action'] : '',
        ));

        wp_send_json(array(
            'valid' => true,
            'errors' => array(),
        ));
    }

    private static function store_acf_validation_debug($stage, $data) {
        if (!self::is_dashboard_context()) {
            return;
        }

        if (!is_user_logged_in()) {
            return;
        }

        update_user_meta(get_current_user_id(), 'wm_last_acf_validation_debug', array(
            'time' => current_time('mysql'),
            'stage' => $stage,
            'data' => $data,
        ));
    }

    public static function is_dashboard_context_for_debug() {
        return self::is_dashboard_context();
    }

    private static function is_dashboard_context() {
        $request_uri = isset($_SERVER['REQUEST_URI']) ? (string) $_SERVER['REQUEST_URI'] : '';
        if (false !== strpos($request_uri, '/admin-dash')) {
            return true;
        }

        if (false !== strpos($request_uri, '/admin-dash-feria')) {
            return true;
        }

        $referer = wp_get_referer();
        if ($referer && false !== strpos((string) $referer, '/admin-dash')) {
            return true;
        }

        if ($referer && false !== strpos((string) $referer, '/admin-dash-feria')) {
            return true;
        }

        if (defined('DOING_AJAX') && DOING_AJAX) {
            $http_referer = isset($_SERVER['HTTP_REFERER']) ? (string) $_SERVER['HTTP_REFERER'] : '';
            if ($http_referer && false !== strpos($http_referer, '/admin-dash')) {
                return true;
            }

            if (!empty($_POST['_acf_post_id'])) {
                $post_id = (int) $_POST['_acf_post_id'];
                if ($post_id && 'proveedor' === get_post_type($post_id) && current_user_can('edit_post', $post_id)) {
                    return true;
                }

                if ($post_id && 'feria_boda' === get_post_type($post_id) && current_user_can('edit_post', $post_id)) {
                    return true;
                }
            }
        }

        return false;
    }

    public static function dependencies_met() {
        $acf_available = function_exists('acf_add_local_field_group');
        $scf_available = class_exists('Smart_Custom_Fields') || function_exists('SCF');
        return $acf_available || $scf_available;
    }


    public static function redirect_non_admin_users() {
        if (!is_admin()) {
            return;
        }

        global $pagenow;
        if ('admin-post.php' === $pagenow) {
            return;
        }

        if (!is_user_logged_in()) {
            return;
        }

        if (current_user_can('administrator')) {
            return;
        }

        if (defined('DOING_AJAX') && DOING_AJAX) {
            return;
        }

        if (current_user_can('proveedor')) {
            wp_safe_redirect(home_url('/admin-dash/'));
            exit;
        }

        if (current_user_can('organizador_feria')) {
            wp_safe_redirect(home_url('/admin-dash-feria/'));
            exit;
        }

        if (current_user_can('usuario_pareja') || current_user_can('subscriber')) {
            wp_safe_redirect(home_url('/mi-cuenta/'));
            exit;
        }
    }

    public static function login_redirect($redirect_to, $requested_redirect_to, $user) {
        if (!is_a($user, 'WP_User')) {
            return $redirect_to;
        }

        if (in_array('proveedor', (array) $user->roles, true)) {
            return home_url('/admin-dash/');
        }

        if (in_array('organizador_feria', (array) $user->roles, true)) {
            return home_url('/admin-dash-feria/');
        }

        if (in_array('usuario_pareja', (array) $user->roles, true) || in_array('subscriber', (array) $user->roles, true)) {
            return home_url('/mi-cuenta/');
        }

        return $redirect_to;
    }

    public static function maybe_create_proveedor_post($user_id) {
        $user = get_user_by('id', (int) $user_id);
        if (!$user || empty($user->roles)) {
            return;
        }

        if (!in_array('proveedor', (array) $user->roles, true)) {
            return;
        }

        if (Wedding_Marketplace_Helpers::get_proveedor_post_id_for_user($user_id)) {
            return;
        }


        // Usar el business_name como título del post si existe
        $business_name = get_user_meta($user_id, 'wm_business_name', true);
        $post_title = $business_name ? $business_name : ($user->display_name ? $user->display_name : $user->user_login);
        $post_id = wp_insert_post(array(
            'post_type' => 'proveedor',
            'post_status' => 'draft',
            'post_title' => $post_title,
            'post_content' => '',
            'post_author' => (int) $user_id,
        ));

        if ($post_id && !is_wp_error($post_id) && function_exists('update_field')) {
            update_field('nombre_comercial', $post_title, $post_id);
        }

        if ($post_id && !is_wp_error($post_id)) {
            update_post_meta($post_id, 'wm_proveedor_user_id', (int) $user_id);
        }
    }

    public static function maybe_create_proveedor_post_on_role_change($user_id, $role, $old_roles) {
        if ('proveedor' !== $role) {
            return;
        }

        self::maybe_create_proveedor_post($user_id);
    }

    public static function maybe_create_feria_post($user_id) {
        $user = get_user_by('id', (int) $user_id);
        if (!$user || empty($user->roles)) {
            return;
        }

        if (!in_array('organizador_feria', (array) $user->roles, true)) {
            return;
        }

        if (Wedding_Marketplace_Helpers::get_feria_post_id_for_user($user_id)) {
            return;
        }

        $display_name = $user->display_name ? $user->display_name : $user->user_login;
        $post_id = wp_insert_post(array(
            'post_type' => 'feria_boda',
            'post_status' => 'draft',
            'post_title' => $display_name,
            'post_content' => '',
            'post_author' => (int) $user_id,
        ));

        if ($post_id && !is_wp_error($post_id)) {
            update_post_meta($post_id, 'wm_feria_user_id', (int) $user_id);
        }
    }

    public static function maybe_create_feria_post_on_role_change($user_id, $role, $old_roles) {
        if ('organizador_feria' !== $role) {
            return;
        }

        self::maybe_create_feria_post($user_id);
    }

    public static function ensure_proveedor_post_for_user() {
        if (defined('REST_REQUEST') && REST_REQUEST) {
            return;
        }

        if (defined('DOING_AJAX') && DOING_AJAX) {
            return;
        }

        if (defined('DOING_CRON') && DOING_CRON) {
            return;
        }

        if (!is_user_logged_in() || !current_user_can('proveedor')) {
            return;
        }

        $user_id = get_current_user_id();
        $proveedor_id = Wedding_Marketplace_Helpers::get_proveedor_post_id_for_user($user_id);
        if ($proveedor_id) {
            $post = get_post($proveedor_id);
            if ($post && (int) $post->post_author !== (int) $user_id) {
                wp_update_post(array(
                    'ID' => $proveedor_id,
                    'post_author' => (int) $user_id,
                ));
            }
            update_post_meta($proveedor_id, 'wm_proveedor_user_id', (int) $user_id);
            return;
        }

        self::maybe_create_proveedor_post($user_id);
    }

    public static function ensure_feria_post_for_user() {
        if (defined('REST_REQUEST') && REST_REQUEST) {
            return;
        }

        if (defined('DOING_AJAX') && DOING_AJAX) {
            return;
        }

        if (defined('DOING_CRON') && DOING_CRON) {
            return;
        }

        if (!is_user_logged_in() || !current_user_can('organizador_feria')) {
            return;
        }

        $user_id = get_current_user_id();
        $feria_id = Wedding_Marketplace_Helpers::get_feria_post_id_for_user($user_id);
        if ($feria_id) {
            $post = get_post($feria_id);
            if ($post && (int) $post->post_author !== (int) $user_id) {
                wp_update_post(array(
                    'ID' => $feria_id,
                    'post_author' => (int) $user_id,
                ));
            }
            update_post_meta($feria_id, 'wm_feria_user_id', (int) $user_id);
            return;
        }

        self::maybe_create_feria_post($user_id);
    }

    public static function hide_admin_bar_for_proveedores($show) {
        if (!is_user_logged_in()) {
            return $show;
        }

        if (current_user_can('proveedor') || current_user_can('organizador_feria') || current_user_can('usuario_pareja') || current_user_can('subscriber')) {
            return false;
        }

        return $show;
    }

    public static function allow_users_me_for_proveedores($endpoints) {
        if (!isset($endpoints['/wp/v2/users/me'])) {
            return $endpoints;
        }

        foreach ($endpoints['/wp/v2/users/me'] as $index => $route) {
            if (isset($route['methods']) && in_array('GET', (array) $route['methods'], true)) {
                $endpoints['/wp/v2/users/me'][$index]['permission_callback'] = function () {
                    if (!is_user_logged_in()) {
                        return new WP_Error('rest_forbidden', __('Debes iniciar sesión.', 'wedding-marketplace'), array('status' => 401));
                    }

                    return current_user_can('read');
                };
            }
        }

        return $endpoints;
    }

    public static function rest_users_me_override($result, $server, $request) {
        if (!($request instanceof WP_REST_Request)) {
            return $result;
        }

        if ($result) {
            return $result;
        }

        if ('/wp/v2/users/me' !== $request->get_route() || 'GET' !== $request->get_method()) {
            return $result;
        }

        if (!is_user_logged_in() || !current_user_can('read')) {
            return new WP_Error('rest_forbidden', __('Debes iniciar sesión.', 'wedding-marketplace'), array('status' => 401));
        }

        $user = wp_get_current_user();
        return rest_ensure_response(array(
            'id' => $user->ID,
            'name' => $user->display_name,
            'slug' => $user->user_nicename,
            'email' => $user->user_email,
            'roles' => $user->roles,
        ));
    }


    private static function remove_callbacks_by_class($hook, $class_fragment) {
        global $wp_filter;
        if (empty($wp_filter[$hook])) {
            return;
        }

        $hook_obj = $wp_filter[$hook];
        $callbacks = is_object($hook_obj) && isset($hook_obj->callbacks) ? $hook_obj->callbacks : $hook_obj;
        if (!is_array($callbacks)) {
            return;
        }

        foreach ($callbacks as $priority => $priority_callbacks) {
            foreach ($priority_callbacks as $cb) {
                if (!isset($cb['function'])) {
                    continue;
                }

                $function = $cb['function'];
                if (is_array($function)) {
                    $class_name = '';
                    if (is_object($function[0])) {
                        $class_name = get_class($function[0]);
                    } elseif (is_string($function[0])) {
                        $class_name = $function[0];
                    }

                    if ($class_name && false !== stripos($class_name, $class_fragment)) {
                        remove_filter($hook, $function, $priority);
                    }
                }
            }
        }
    }


    public static function store_last_post_debug() {
        $request_uri = isset($_SERVER['REQUEST_URI']) ? (string) $_SERVER['REQUEST_URI'] : '';
        if (!self::is_dashboard_context()) {
            return;
        }

        if (!is_user_logged_in()) {
            return;
        }

        $request_method = isset($_SERVER['REQUEST_METHOD']) ? (string) $_SERVER['REQUEST_METHOD'] : '';
        if ('POST' !== strtoupper($request_method)) {
            return;
        }

        update_user_meta(get_current_user_id(), 'wm_last_post_debug', array(
            'time' => current_time('mysql'),
            'request_uri' => $request_uri,
            'request_method' => $request_method,
            'content_type' => isset($_SERVER['CONTENT_TYPE']) ? (string) $_SERVER['CONTENT_TYPE'] : '',
            'content_length' => isset($_SERVER['CONTENT_LENGTH']) ? (string) $_SERVER['CONTENT_LENGTH'] : '',
            'doing_ajax' => defined('DOING_AJAX') && DOING_AJAX,
            'http_referer' => isset($_SERVER['HTTP_REFERER']) ? (string) $_SERVER['HTTP_REFERER'] : '',
            'wp_http_referer' => isset($_REQUEST['_wp_http_referer']) ? (string) wp_unslash($_REQUEST['_wp_http_referer']) : '',
            'is_dashboard_context' => self::is_dashboard_context(),
            'post_keys' => array_keys($_POST),
            'request_keys' => array_keys($_REQUEST),
            'scf_nonce' => isset($_POST['scf_nonce']) ? $_POST['scf_nonce'] : '',
            'smart_custom_fields' => isset($_POST['smart-custom-fields']) ? $_POST['smart-custom-fields'] : '',
            'acf_nonce' => isset($_POST['_acf_nonce']) ? $_POST['_acf_nonce'] : '',
            'acf_form' => isset($_POST['_acf_form']) ? $_POST['_acf_form'] : '',
            'acf_post_id' => isset($_POST['_acf_post_id']) ? $_POST['_acf_post_id'] : '',
            'scf_bypass_applied' => self::$scf_bypass_applied,
            'scf_bypass_checked' => self::$scf_bypass_checked,
            'scf_bypass_reason' => self::$scf_bypass_reason,
            'referer' => wp_get_referer(),
        ));
    }

    private static function remove_all_callbacks_by_fragment($fragment) {
        global $wp_filter;
        if (!is_array($wp_filter)) {
            return;
        }

        foreach ($wp_filter as $hook => $hook_obj) {
            $callbacks = is_object($hook_obj) && isset($hook_obj->callbacks) ? $hook_obj->callbacks : $hook_obj;
            if (!is_array($callbacks)) {
                continue;
            }

            foreach ($callbacks as $priority => $priority_callbacks) {
                foreach ($priority_callbacks as $cb) {
                    if (!isset($cb['function'])) {
                        continue;
                    }

                    $function = $cb['function'];
                    if (is_array($function)) {
                        $class_name = '';
                        if (is_object($function[0])) {
                            $class_name = get_class($function[0]);
                        } elseif (is_string($function[0])) {
                            $class_name = $function[0];
                        }

                        if ($class_name && false !== stripos($class_name, $fragment)) {
                            remove_filter($hook, $function, $priority);
                        }
                    } elseif (is_string($function)) {
                        if (false !== stripos($function, $fragment)) {
                            remove_filter($hook, $function, $priority);
                        }
                    }
                }
            }
        }
    }
}
