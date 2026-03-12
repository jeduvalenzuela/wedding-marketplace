        <?php

if (!defined('ABSPATH')) {
    exit;
}

class Wedding_Marketplace_Forms {
        /**
         * AJAX: Eliminar proveedor (usuario y post) solo si el organizador es el dueño
         */
        public static function ajax_delete_proveedor_by_organizador() {
            if (!current_user_can('organizador_feria')) {
                wp_send_json_error(__('No tienes permisos.', 'wedding-marketplace'));
            }
            $proveedor_id = isset($_POST['proveedor_id']) ? (int) $_POST['proveedor_id'] : 0;
            if (!$proveedor_id) {
                wp_send_json_error(__('ID inválido.', 'wedding-marketplace'));
            }
            $organizador_id = get_current_user_id();
            $asignado = (int) get_user_meta($proveedor_id, 'wm_organizador_id', true);
            if ($asignado !== $organizador_id) {
                wp_send_json_error(__('No autorizado.', 'wedding-marketplace'));
            }
            // Buscar el post proveedor asociado (post_author = proveedor_id, post_type = proveedor)
            $proveedor_post = get_posts(array(
                'post_type' => 'proveedor',
                'author' => $proveedor_id,
                'posts_per_page' => 1,
                'fields' => 'ids',
            ));
            if ($proveedor_post && !empty($proveedor_post[0])) {
                wp_delete_post($proveedor_post[0], true);
            }
            // Eliminar usuario proveedor
            require_once ABSPATH . 'wp-admin/includes/user.php';
            wp_delete_user($proveedor_id);
            wp_send_json_success();
        }
    public static function init() {
        add_action('admin_post_wm_contact_proveedor', array(__CLASS__, 'handle_contact_form'));
        add_action('admin_post_nopriv_wm_contact_proveedor', array(__CLASS__, 'handle_contact_form'));
        add_action('admin_post_wm_update_lead_status', array(__CLASS__, 'handle_update_lead_status'));
        add_action('admin_post_wm_export_leads', array(__CLASS__, 'handle_export_leads'));
        add_action('admin_post_wm_reply_lead', array(__CLASS__, 'handle_reply_lead'));
        add_action('admin_post_wm_register_usuario', array(__CLASS__, 'handle_register_usuario'));
        add_action('admin_post_nopriv_wm_register_usuario', array(__CLASS__, 'handle_register_usuario'));
        add_action('admin_post_wm_register_proveedor', array(__CLASS__, 'handle_register_proveedor'));
        add_action('admin_post_nopriv_wm_register_proveedor', array(__CLASS__, 'handle_register_proveedor'));
        add_action('admin_post_wm_update_usuario', array(__CLASS__, 'handle_update_usuario'));
        add_action('wp_ajax_wm_update_lead_status_ajax', array(__CLASS__, 'handle_update_lead_status_ajax'));
        add_action('wp_ajax_wm_reply_lead_ajax', array(__CLASS__, 'handle_reply_lead_ajax'));
        
        add_action('wp_ajax_wm_regenerar_pass_proveedor', array('Wedding_Marketplace_Forms', 'ajax_regenerar_pass_proveedor'));
        add_action('wp_ajax_wm_enviar_acceso_proveedor', array('Wedding_Marketplace_Forms', 'ajax_enviar_acceso_proveedor'));
        add_action('wp_ajax_wm_add_proveedor_by_organizador', array('Wedding_Marketplace_Forms', 'ajax_add_proveedor_by_organizador'));
        add_action('wp_ajax_wm_delete_proveedor_by_organizador', array('Wedding_Marketplace_Forms', 'ajax_delete_proveedor_by_organizador'));
    }

    public static function handle_contact_form() {
        if (!isset($_POST['wm_contact_nonce']) || !wp_verify_nonce($_POST['wm_contact_nonce'], 'wm_contact_proveedor')) {
            wp_safe_redirect(home_url('/'));
            exit;
        }

        $proveedor_id = isset($_POST['proveedor_id']) ? (int) $_POST['proveedor_id'] : 0;

        if (!is_user_logged_in()) {
            self::redirect_contact_form($proveedor_id, 'login_required');
        }

        if (!empty($_POST['wm_hp'])) {
            self::redirect_contact_form($proveedor_id, 'error');
        }

        if (self::is_rate_limited()) {
            self::redirect_contact_form($proveedor_id, 'rate_limited');
        }

        $current_user = wp_get_current_user();
        $name = $current_user instanceof WP_User ? sanitize_text_field($current_user->display_name) : '';
        $email = $current_user instanceof WP_User ? sanitize_email($current_user->user_email) : '';
        $phone = isset($_POST['phone']) ? sanitize_text_field(wp_unslash($_POST['phone'])) : '';
        $message = isset($_POST['message']) ? sanitize_textarea_field(wp_unslash($_POST['message'])) : '';

        if ('' === trim($name) && $current_user instanceof WP_User) {
            $name = sanitize_text_field($current_user->user_login);
        }

        if (!$proveedor_id || empty($name) || empty($email) || empty($message) || !is_email($email)) {
            self::redirect_contact_form($proveedor_id, 'error');
        }

        if ('proveedor' !== get_post_type($proveedor_id) || 'publish' !== get_post_status($proveedor_id)) {
            self::redirect_contact_form($proveedor_id, 'error');
        }

        if (function_exists('get_field')) {
            $accepts = get_field('acepta_presupuestos', $proveedor_id);
            if (false === $accepts) {
                self::redirect_contact_form($proveedor_id, 'closed');
            }
        }

        Wedding_Marketplace_Leads::insert_lead(array(
            'proveedor_id' => $proveedor_id,
            'user_id' => get_current_user_id(),
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'message' => $message,
        ));

        $to = get_option('admin_email');
        if (function_exists('get_field')) {
            $contact_email = get_field('email_contacto', $proveedor_id);
            if ($contact_email) {
                $to = sanitize_email($contact_email);
            }
        }

        $subject = sprintf(
            __('Nueva solicitud recibida para %s', 'wedding-marketplace'),
            get_the_title($proveedor_id)
        );

        $proveedor_panel_url = home_url('/admin-dash/?section=leads');
        $body = sprintf(
            "%s\n\n%s\n%s\n%s",
            __('Has recibido una nueva solicitud en Wedding Marketplace.', 'wedding-marketplace'),
            __('La comunicación se gestiona dentro de la plataforma.', 'wedding-marketplace'),
            __('Ingresa a tu panel para responder:', 'wedding-marketplace'),
            $proveedor_panel_url
        );

        wp_mail($to, $subject, $body);

        $user_subject = __('Tu solicitud fue enviada', 'wedding-marketplace');
        $user_panel_url = home_url('/mi-cuenta/');
        $user_body = sprintf(
            "%s\n\n%s\n%s\n%s",
            __('Tu solicitud fue enviada correctamente.', 'wedding-marketplace'),
            __('La comunicación se gestiona dentro de la plataforma.', 'wedding-marketplace'),
            __('Ingresa a tu cuenta para continuar la conversación:', 'wedding-marketplace'),
            $user_panel_url
        );

        wp_mail($email, $user_subject, $user_body);

        self::redirect_contact_form($proveedor_id, 'success');
    }

    private static function redirect_contact_form($proveedor_id, $status) {
        $redirect = '';

        if ($proveedor_id && 'proveedor' === get_post_type($proveedor_id)) {
            $permalink = get_permalink($proveedor_id);
            if ($permalink) {
                $redirect = $permalink;
            }
        }

        if (!$redirect) {
            $redirect = wp_get_referer();
        }

        if (!$redirect) {
            $redirect = home_url('/');
        }

        $redirect = add_query_arg('wm_contact_status', $status, $redirect);
        wp_safe_redirect($redirect);
        exit;
    }

    private static function redirect_back($key, $value) {
        $redirect = wp_get_referer();
        if (!$redirect) {
            $redirect = home_url('/');
        }

        $redirect = add_query_arg($key, $value, $redirect);
        wp_safe_redirect($redirect);
        exit;
    }

    private static function is_rate_limited() {
        $key = self::rate_limit_key();
        $count = (int) get_transient($key);
        if ($count >= 5) {
            return true;
        }

        set_transient($key, $count + 1, HOUR_IN_SECONDS);
        return false;
    }

    private static function rate_limit_key() {
        if (is_user_logged_in()) {
            return 'wm_lead_rate_user_' . get_current_user_id();
        }

        $ip = isset($_SERVER['REMOTE_ADDR']) ? sanitize_text_field(wp_unslash($_SERVER['REMOTE_ADDR'])) : 'unknown';
        return 'wm_lead_rate_ip_' . md5($ip);
    }

    public static function handle_update_lead_status() {
        if (!isset($_POST['wm_lead_nonce']) || !wp_verify_nonce($_POST['wm_lead_nonce'], 'wm_update_lead_status')) {
            self::redirect_back('wm_lead_status', 'error');
        }

        if (!is_user_logged_in() || !current_user_can('proveedor')) {
            self::redirect_back('wm_lead_status', 'error');
        }

        $lead_id = isset($_POST['lead_id']) ? (int) $_POST['lead_id'] : 0;
        $status = isset($_POST['status']) ? sanitize_text_field(wp_unslash($_POST['status'])) : '';
        $proveedor_id = Wedding_Marketplace_Helpers::get_proveedor_post_id_for_user(get_current_user_id());

        if (!$lead_id || !$proveedor_id) {
            self::redirect_back('wm_lead_status', 'error');
        }

        $updated = Wedding_Marketplace_Leads::update_lead_status($lead_id, $proveedor_id, $status);
        self::redirect_back('wm_lead_status', $updated ? 'updated' : 'error');
    }

    public static function handle_reply_lead() {
        if (!isset($_POST['wm_reply_nonce']) || !wp_verify_nonce($_POST['wm_reply_nonce'], 'wm_reply_lead')) {
            self::redirect_back('wm_reply_status', 'error');
        }

        if (!is_user_logged_in()) {
            self::redirect_back('wm_reply_status', 'error');
        }

        $lead_id = isset($_POST['lead_id']) ? (int) $_POST['lead_id'] : 0;
        $message = isset($_POST['reply_message']) ? sanitize_textarea_field(wp_unslash($_POST['reply_message'])) : '';
        $current_user_id = get_current_user_id();

        $can_reply_as_provider = current_user_can('proveedor');
        $can_reply_as_user = current_user_can('usuario_pareja') || current_user_can('subscriber');

        if (!$lead_id || empty($message) || (!$can_reply_as_provider && !$can_reply_as_user)) {
            self::redirect_back('wm_reply_status', 'error');
        }

        $inserted = false;

        if ($can_reply_as_provider) {
            $proveedor_id = Wedding_Marketplace_Helpers::get_proveedor_post_id_for_user($current_user_id);
            if (!$proveedor_id) {
                self::redirect_back('wm_reply_status', 'error');
            }

            $lead = Wedding_Marketplace_Leads::get_lead_by_id($lead_id, $proveedor_id);
            if (!$lead) {
                self::redirect_back('wm_reply_status', 'error');
            }

            $inserted = Wedding_Marketplace_Leads::insert_message(
                $lead_id,
                $current_user_id,
                'proveedor',
                $message
            );

            if ($inserted) {
                Wedding_Marketplace_Leads::update_lead_status($lead_id, $proveedor_id, 'en_proceso');
            }
        } else {
            $lead = Wedding_Marketplace_Leads::get_user_lead_by_id($lead_id, $current_user_id);
            if (!$lead) {
                self::redirect_back('wm_reply_status', 'error');
            }

            $inserted = Wedding_Marketplace_Leads::insert_message(
                $lead_id,
                $current_user_id,
                'usuario',
                $message
            );

            if ($inserted) {
                Wedding_Marketplace_Leads::update_lead_status($lead_id, (int) $lead->proveedor_id, 'en_proceso');
            }
        }

        self::redirect_back('wm_reply_status', $inserted ? 'success' : 'error');
    }

    public static function handle_update_lead_status_ajax() {
        check_ajax_referer('wm_leads_action', 'nonce');

        if (!is_user_logged_in() || !current_user_can('proveedor')) {
            wp_send_json_error(array('message' => __('Acceso restringido.', 'wedding-marketplace')));
        }

        $lead_id = isset($_POST['lead_id']) ? (int) $_POST['lead_id'] : 0;
        $status = isset($_POST['status']) ? sanitize_text_field(wp_unslash($_POST['status'])) : '';
        $proveedor_id = Wedding_Marketplace_Helpers::get_proveedor_post_id_for_user(get_current_user_id());

        if (!$lead_id || !$proveedor_id) {
            wp_send_json_error(array('message' => __('Datos inválidos.', 'wedding-marketplace')));
        }

        $updated = Wedding_Marketplace_Leads::update_lead_status($lead_id, $proveedor_id, $status);
        if (!$updated) {
            wp_send_json_error(array('message' => __('No se pudo actualizar.', 'wedding-marketplace')));
        }

        wp_send_json_success(array('status' => $status));
    }

    public static function handle_reply_lead_ajax() {
        check_ajax_referer('wm_leads_action', 'nonce');

        if (!is_user_logged_in()) {
            wp_send_json_error(array('message' => __('Acceso restringido.', 'wedding-marketplace')));
        }

        $lead_id = isset($_POST['lead_id']) ? (int) $_POST['lead_id'] : 0;
        $message = isset($_POST['reply_message']) ? sanitize_textarea_field(wp_unslash($_POST['reply_message'])) : '';
        $current_user_id = get_current_user_id();

        $can_reply_as_provider = current_user_can('proveedor');
        $can_reply_as_user = current_user_can('usuario_pareja') || current_user_can('subscriber');

        if (!$lead_id || empty($message) || (!$can_reply_as_provider && !$can_reply_as_user)) {
            wp_send_json_error(array('message' => __('Datos inválidos.', 'wedding-marketplace')));
        }

        $inserted = false;

        if ($can_reply_as_provider) {
            $proveedor_id = Wedding_Marketplace_Helpers::get_proveedor_post_id_for_user($current_user_id);
            if (!$proveedor_id) {
                wp_send_json_error(array('message' => __('Datos inválidos.', 'wedding-marketplace')));
            }

            $lead = Wedding_Marketplace_Leads::get_lead_by_id($lead_id, $proveedor_id);
            if (!$lead) {
                wp_send_json_error(array('message' => __('Datos inválidos.', 'wedding-marketplace')));
            }

            $inserted = Wedding_Marketplace_Leads::insert_message(
                $lead_id,
                $current_user_id,
                'proveedor',
                $message
            );

            if ($inserted) {
                Wedding_Marketplace_Leads::update_lead_status($lead_id, $proveedor_id, 'en_proceso');
            }
        } else {
            $lead = Wedding_Marketplace_Leads::get_user_lead_by_id($lead_id, $current_user_id);
            if (!$lead) {
                wp_send_json_error(array('message' => __('Datos inválidos.', 'wedding-marketplace')));
            }

            $inserted = Wedding_Marketplace_Leads::insert_message(
                $lead_id,
                $current_user_id,
                'usuario',
                $message
            );

            if ($inserted) {
                Wedding_Marketplace_Leads::update_lead_status($lead_id, (int) $lead->proveedor_id, 'en_proceso');
            }
        }

        if (!$inserted) {
            wp_send_json_error(array('message' => __('No se pudo enviar.', 'wedding-marketplace')));
        }

        wp_send_json_success(array('status' => 'en_proceso'));
    }

    public static function handle_register_usuario() {
        if (!isset($_POST['wm_register_nonce']) || !wp_verify_nonce($_POST['wm_register_nonce'], 'wm_register_usuario')) {
            wp_safe_redirect(home_url('/registro-usuarios/?register=error'));
            exit;
        }

        if (is_user_logged_in()) {
            wp_safe_redirect(home_url('/mi-cuenta/'));
            exit;
        }

        $name = isset($_POST['name']) ? sanitize_text_field(wp_unslash($_POST['name'])) : '';
        $last_name = isset($_POST['last_name']) ? sanitize_text_field(wp_unslash($_POST['last_name'])) : '';
        $email = isset($_POST['email']) ? sanitize_email(wp_unslash($_POST['email'])) : '';
        $password = isset($_POST['password']) ? (string) wp_unslash($_POST['password']) : '';
        $phone = isset($_POST['phone']) ? sanitize_text_field(wp_unslash($_POST['phone'])) : '';
        $partner_name = isset($_POST['partner_name']) ? sanitize_text_field(wp_unslash($_POST['partner_name'])) : '';
        $wedding_date = isset($_POST['wedding_date']) ? sanitize_text_field(wp_unslash($_POST['wedding_date'])) : '';
        $wedding_city = isset($_POST['wedding_city']) ? sanitize_text_field(wp_unslash($_POST['wedding_city'])) : '';
        $guest_count = isset($_POST['guest_count']) ? absint($_POST['guest_count']) : 0;
        $budget = isset($_POST['budget']) ? sanitize_text_field(wp_unslash($_POST['budget'])) : '';

        if (empty($name) || empty($email) || empty($password) || !is_email($email)) {
            wp_safe_redirect(home_url('/registro-usuarios/?register=missing'));
            exit;
        }

        if (email_exists($email)) {
            wp_safe_redirect(home_url('/registro-usuarios/?register=exists'));
            exit;
        }

        $username_base = sanitize_user(strstr($email, '@', true));
        if (empty($username_base)) {
            $username_base = 'usuario';
        }
        $username = $username_base;
        $suffix = 1;
        while (username_exists($username)) {
            $username = $username_base . $suffix;
            $suffix++;
        }

        $user_id = wp_create_user($username, $password, $email);
        if (is_wp_error($user_id)) {
            wp_safe_redirect(home_url('/registro-usuarios/?register=error'));
            exit;
        }

        wp_update_user(array(
            'ID' => $user_id,
            'first_name' => $name,
            'last_name' => $last_name,
            'display_name' => trim($name . ' ' . $last_name),
            'role' => 'usuario_pareja',
        ));

        if (!empty($phone)) {
            update_user_meta($user_id, 'wm_phone', $phone);
        }
        if (!empty($partner_name)) {
            update_user_meta($user_id, 'wm_partner_name', $partner_name);
        }
        if (!empty($wedding_date)) {
            update_user_meta($user_id, 'wm_wedding_date', $wedding_date);
        }
        if (!empty($wedding_city)) {
            update_user_meta($user_id, 'wm_wedding_city', $wedding_city);
        }
        if (!empty($guest_count)) {
            update_user_meta($user_id, 'wm_guest_count', $guest_count);
        }
        if (!empty($budget)) {
            update_user_meta($user_id, 'wm_budget', $budget);
        }

        $signon = wp_signon(array(
            'user_login' => $username,
            'user_password' => $password,
            'remember' => true,
        ), false);

        if (is_wp_error($signon)) {
            wp_safe_redirect(home_url('/login-usuarios/?register=success'));
            exit;
        }

        wp_safe_redirect(home_url('/mi-cuenta/'));
        exit;
    }

    public static function handle_update_usuario() {
        if (!isset($_POST['wm_update_usuario_nonce']) || !wp_verify_nonce($_POST['wm_update_usuario_nonce'], 'wm_update_usuario')) {
            wp_safe_redirect(home_url('/mi-cuenta/?update=error'));
            exit;
        }

        if (!is_user_logged_in()) {
            wp_safe_redirect(home_url('/login-usuarios/'));
            exit;
        }

        $user_id = get_current_user_id();
        $name = isset($_POST['name']) ? sanitize_text_field(wp_unslash($_POST['name'])) : '';
        $last_name = isset($_POST['last_name']) ? sanitize_text_field(wp_unslash($_POST['last_name'])) : '';
        $email = isset($_POST['email']) ? sanitize_email(wp_unslash($_POST['email'])) : '';
        $phone = isset($_POST['phone']) ? sanitize_text_field(wp_unslash($_POST['phone'])) : '';
        $partner_name = isset($_POST['partner_name']) ? sanitize_text_field(wp_unslash($_POST['partner_name'])) : '';
        $wedding_date = isset($_POST['wedding_date']) ? sanitize_text_field(wp_unslash($_POST['wedding_date'])) : '';
        $wedding_city = isset($_POST['wedding_city']) ? sanitize_text_field(wp_unslash($_POST['wedding_city'])) : '';
        $guest_count = isset($_POST['guest_count']) ? absint($_POST['guest_count']) : 0;
        $budget = isset($_POST['budget']) ? sanitize_text_field(wp_unslash($_POST['budget'])) : '';

        if (empty($name) || empty($email) || !is_email($email)) {
            wp_safe_redirect(home_url('/mi-cuenta/?update=missing'));
            exit;
        }

        $current_user = get_userdata($user_id);
        if ($current_user && $email !== $current_user->user_email && email_exists($email)) {
            wp_safe_redirect(home_url('/mi-cuenta/?update=exists'));
            exit;
        }

        $updated = wp_update_user(array(
            'ID' => $user_id,
            'first_name' => $name,
            'last_name' => $last_name,
            'display_name' => trim($name . ' ' . $last_name),
            'user_email' => $email,
        ));

        if (is_wp_error($updated)) {
            wp_safe_redirect(home_url('/mi-cuenta/?update=error'));
            exit;
        }

        update_user_meta($user_id, 'wm_phone', $phone);
        update_user_meta($user_id, 'wm_partner_name', $partner_name);
        update_user_meta($user_id, 'wm_wedding_date', $wedding_date);
        update_user_meta($user_id, 'wm_wedding_city', $wedding_city);
        if ($guest_count) {
            update_user_meta($user_id, 'wm_guest_count', $guest_count);
        } else {
            delete_user_meta($user_id, 'wm_guest_count');
        }
        update_user_meta($user_id, 'wm_budget', $budget);

        wp_safe_redirect(home_url('/mi-cuenta/?update=success'));
        exit;
    }

    public static function handle_register_proveedor() {
        if (!isset($_POST['wm_register_nonce']) || !wp_verify_nonce($_POST['wm_register_nonce'], 'wm_register_proveedor')) {
            wp_safe_redirect(home_url('/registro-empresas/?register=error'));
            exit;
        }

        $account_type = isset($_POST['account_type']) ? sanitize_key(wp_unslash($_POST['account_type'])) : 'proveedor';
        if (!in_array($account_type, array('proveedor', 'organizador_feria'), true)) {
            $account_type = 'proveedor';
        }

        $dashboard_url = ('organizador_feria' === $account_type) ? home_url('/admin-dash-feria/') : home_url('/admin-dash/');

        if (is_user_logged_in()) {
            if (current_user_can('proveedor') || current_user_can('organizador_feria')) {
                if (current_user_can('organizador_feria')) {
                    wp_safe_redirect(home_url('/admin-dash-feria/'));
                    exit;
                }

                wp_safe_redirect(home_url('/admin-dash/'));
                exit;
            }

            wp_safe_redirect(home_url('/login-empresas/?register=error'));
            exit;
        }

        $business_name = isset($_POST['business_name']) ? sanitize_text_field(wp_unslash($_POST['business_name'])) : '';
        $contact_name = isset($_POST['contact_name']) ? sanitize_text_field(wp_unslash($_POST['contact_name'])) : '';
        $email = isset($_POST['email']) ? sanitize_email(wp_unslash($_POST['email'])) : '';
        $password = isset($_POST['password']) ? (string) wp_unslash($_POST['password']) : '';
        $phone = isset($_POST['phone']) ? sanitize_text_field(wp_unslash($_POST['phone'])) : '';
        $city = isset($_POST['city']) ? sanitize_text_field(wp_unslash($_POST['city'])) : '';

        if (empty($business_name) || empty($email) || empty($password) || !is_email($email)) {
            wp_safe_redirect(home_url('/registro-empresas/?register=missing'));
            exit;
        }

        if (email_exists($email)) {
            wp_safe_redirect(home_url('/registro-empresas/?register=exists'));
            exit;
        }

        $username_base = sanitize_user(strstr($email, '@', true));
        if (empty($username_base)) {
            $username_base = sanitize_user($business_name);
        }
        if (empty($username_base)) {
            $username_base = 'proveedor';
        }

        $username = $username_base;
        $suffix = 1;
        while (username_exists($username)) {
            $username = $username_base . $suffix;
            $suffix++;
        }

        $user_id = wp_create_user($username, $password, $email);
        if (is_wp_error($user_id)) {
            wp_safe_redirect(home_url('/registro-empresas/?register=error'));
            exit;
        }

        $display_name = $business_name;
        if (!empty($contact_name)) {
            $display_name = $contact_name;
        }

        wp_update_user(array(
            'ID' => $user_id,
            'display_name' => $display_name,
            'role' => $account_type,
        ));

        update_user_meta($user_id, 'wm_business_name', $business_name);
        if (!empty($contact_name)) {
            update_user_meta($user_id, 'wm_contact_name', $contact_name);
            update_user_meta($user_id, 'first_name', $contact_name);
        }
        if (!empty($phone)) {
            update_user_meta($user_id, 'wm_phone', $phone);
        }
        if (!empty($city)) {
            update_user_meta($user_id, 'wm_city', $city);
        }

        $signon = wp_signon(array(
            'user_login' => $username,
            'user_password' => $password,
            'remember' => true,
        ), false);

        if (is_wp_error($signon)) {
            wp_safe_redirect(home_url('/login-empresas/?register=success'));
            exit;
        }

        wp_safe_redirect($dashboard_url);
        exit;
    }

    private static function render_user_email_template($data) {
        $name = isset($data['name']) ? esc_html($data['name']) : '';
        $proveedor = isset($data['proveedor']) ? esc_html($data['proveedor']) : '';
        $message = isset($data['message']) ? nl2br(esc_html($data['message'])) : '';

        $year = date_i18n('Y');
        $site_name = esc_html(get_bloginfo('name'));
        $site_url = esc_url(home_url('/'));
        $admin_email = sanitize_email(get_option('admin_email'));

        $primary_color = get_option('wm_email_primary_color', '#111111');
        $bg_color = get_option('wm_email_bg_color', '#f5f5f5');
        $primary_color = sanitize_hex_color($primary_color) ? $primary_color : '#111111';
        $bg_color = sanitize_hex_color($bg_color) ? $bg_color : '#f5f5f5';

        $logo_url = '';
        $custom_logo_id = get_theme_mod('custom_logo');
        if ($custom_logo_id) {
            $logo_url = wp_get_attachment_image_url($custom_logo_id, 'full');
        }

        $contact_page = get_page_by_path('contacto');
        $contact_url = $contact_page ? get_permalink($contact_page) : '';
        if (empty($contact_url)) {
            $contact_url = $site_url . 'contacto/';
        }

        $logo_html = '';
        if ($logo_url) {
            $logo_html = '<img src="' . esc_url($logo_url) . '" alt="' . $site_name . '" style="max-width:160px;height:auto;display:block;">';
        }

        return '<!doctype html>
        <html>
        <head>
            <meta charset="utf-8">
            <meta name="viewport" content="width=device-width, initial-scale=1">
            <title>' . $site_name . '</title>
        </head>
        <body style="margin:0;padding:0;background:' . $bg_color . ';font-family:Arial, sans-serif;color:#111;">
            <div style="max-width:600px;margin:0 auto;background:#ffffff;border-radius:12px;overflow:hidden;">
                <div style="padding:24px;background:' . $primary_color . ';color:#fff;">
                    ' . $logo_html . '
                    <h1 style="margin:8px 0 0;font-size:20px;">' . $site_name . '</h1>
                </div>
                <div style="padding:24px;">
                    <p style="margin-top:0;">Hola ' . $name . ',</p>
                    <p>Hemos recibido tu solicitud para <strong>' . $proveedor . '</strong>.</p>
                    <p style="margin:16px 0 8px;">Tu mensaje:</p>
                    <div style="padding:12px;background:#f7f7f7;border-radius:8px;">' . $message . '</div>
                    <p style="margin:24px 0 0;">En breve el proveedor se pondrá en contacto contigo.</p>
                </div>
                <div style="padding:16px 24px;background:#fafafa;color:#666;font-size:12px;">
                    <div style="margin-bottom:8px;">
                        <a href="' . $site_url . '" style="color:' . $primary_color . ';text-decoration:none;margin-right:12px;">Inicio</a>
                        <a href="' . esc_url($contact_url) . '" style="color:' . $primary_color . ';text-decoration:none;margin-right:12px;">Contacto</a>
                        <a href="mailto:' . esc_attr($admin_email) . '" style="color:' . $primary_color . ';text-decoration:none;">Soporte</a>
                    </div>
                    © ' . $year . ' ' . $site_name . '
                </div>
            </div>
        </body>
        </html>';
    }

    /**
    * AJAX: Regenerar contraseña de proveedor (solo organizador dueño)
    */
    public static function ajax_regenerar_pass_proveedor() {
            if (!current_user_can('organizador_feria')) {
                wp_send_json_error(__('No tienes permisos.', 'wedding-marketplace'));
            }
            $proveedor_id = isset($_POST['proveedor_id']) ? (int) $_POST['proveedor_id'] : 0;
            if (!$proveedor_id) {
                wp_send_json_error(__('ID inválido.', 'wedding-marketplace'));
            }
            $organizador_id = get_current_user_id();
            $asignado = (int) get_user_meta($proveedor_id, 'wm_organizador_id', true);
            if ($asignado !== $organizador_id) {
                wp_send_json_error(__('No autorizado.', 'wedding-marketplace'));
            }
            $new_pass = wp_generate_password(12, true, true);
            wp_set_password($new_pass, $proveedor_id);
            update_user_meta($proveedor_id, 'wm_proveedor_password', $new_pass);
            wp_send_json_success();
        }

    /**
     * AJAX: Enviar acceso al proveedor (solo organizador dueño)
     */
    public static function ajax_enviar_acceso_proveedor() {
            if (!current_user_can('organizador_feria')) {
                wp_send_json_error(__('No tienes permisos.', 'wedding-marketplace'));
            }
            $proveedor_id = isset($_POST['proveedor_id']) ? (int) $_POST['proveedor_id'] : 0;
            if (!$proveedor_id) {
                wp_send_json_error(__('ID inválido.', 'wedding-marketplace'));
            }
            $organizador_id = get_current_user_id();
            $asignado = (int) get_user_meta($proveedor_id, 'wm_organizador_id', true);
            if ($asignado !== $organizador_id) {
                wp_send_json_error(__('No autorizado.', 'wedding-marketplace'));
            }
            $user = get_user_by('id', $proveedor_id);
            if (!$user) {
                wp_send_json_error(__('Usuario no encontrado.', 'wedding-marketplace'));
            }
            $to = $user->user_email;
            $pass = get_user_meta($proveedor_id, 'wm_proveedor_password', true);
            if (!$pass) {
                wp_send_json_error(__('No hay contraseña generada.', 'wedding-marketplace'));
            }
            $subject = __('Tus datos de acceso', 'wedding-marketplace');
            $message = __('Hola,', 'wedding-marketplace') . "\n\n";
            $message .= __('Te han dado de alta como proveedor en', 'wedding-marketplace') . ' ' . get_bloginfo('name') . ".\n\n";
            $message .= __('Usuario:', 'wedding-marketplace') . ' ' . $user->user_login . "\n";
            $message .= __('Contraseña:', 'wedding-marketplace') . ' ' . $pass . "\n\n";
            $message .= __('Accede aquí:', 'wedding-marketplace') . ' ' . home_url('/login-empresas/') . "\n\n";
            $message .= __('Te recomendamos cambiar la contraseña tras el primer acceso.', 'wedding-marketplace');
            $headers = array('Content-Type: text/plain; charset=UTF-8');
            $sent = wp_mail($to, $subject, $message, $headers);
            if ($sent) {
                wp_send_json_success();
            } else {
                wp_send_json_error(__('No se pudo enviar el email.', 'wedding-marketplace'));
            }
        }

    // Hooks AJAX
    /**
     * Handler AJAX para crear proveedor desde el dashboard del organizador de feria
     */
    public static function ajax_add_proveedor_by_organizador() {
        if (!current_user_can('organizador_feria')) {
            wp_send_json_error(__('No tienes permisos.', 'wedding-marketplace'));
        }
        if (!isset($_POST['wm_add_proveedor_nonce']) || !wp_verify_nonce($_POST['wm_add_proveedor_nonce'], 'wm_add_proveedor')) {
            wp_send_json_error(__('Nonce inválido.', 'wedding-marketplace'));
        }
        $business_name = isset($_POST['business_name']) ? sanitize_text_field(wp_unslash($_POST['business_name'])) : '';
        $contact_name = isset($_POST['contact_name']) ? sanitize_text_field(wp_unslash($_POST['contact_name'])) : '';
        $email = isset($_POST['email']) ? sanitize_email(wp_unslash($_POST['email'])) : '';
        $phone = isset($_POST['phone']) ? sanitize_text_field(wp_unslash($_POST['phone'])) : '';
        $city = isset($_POST['city']) ? sanitize_text_field(wp_unslash($_POST['city'])) : '';
        if (empty($business_name) || empty($email) || !is_email($email)) {
            wp_send_json_error(__('Faltan datos obligatorios.', 'wedding-marketplace'));
        }
        if (email_exists($email)) {
            wp_send_json_error(__('El email ya existe.', 'wedding-marketplace'));
        }
        // Username único basado en email
        $username_base = sanitize_user(strstr($email, '@', true));
        if (empty($username_base)) {
            $username_base = 'proveedor';
        }
        $username = $username_base;
        $suffix = 1;
        while (username_exists($username)) {
            $username = $username_base . $suffix;
            $suffix++;
        }
        $password = wp_generate_password(12, true, true);
        $user_id = wp_create_user($username, $password, $email);
        if (is_wp_error($user_id)) {
            wp_send_json_error(__('Error al crear usuario.', 'wedding-marketplace'));
        }
        $display_name = $business_name;
        if (!empty($contact_name)) {
            $display_name = $contact_name;
        }
        wp_update_user(array(
            'ID' => $user_id,
            'display_name' => $display_name,
            'role' => 'proveedor',
        ));
        update_user_meta($user_id, 'wm_business_name', $business_name);
        if (!empty($contact_name)) {
            update_user_meta($user_id, 'wm_contact_name', $contact_name);
            update_user_meta($user_id, 'first_name', $contact_name);
        }
        if (!empty($phone)) {
            update_user_meta($user_id, 'wm_phone', $phone);
        }
        if (!empty($city)) {
            update_user_meta($user_id, 'wm_city', $city);
        }
        // Relacionar proveedor con organizador
        $organizador_id = get_current_user_id();
        update_user_meta($user_id, 'wm_organizador_id', $organizador_id);
        // Guardar la contraseña generada (temporal, solo visible para el organizador)
        update_user_meta($user_id, 'wm_proveedor_password', $password);
        // Crear post de proveedor
        if (method_exists('Wedding_Marketplace_Security', 'maybe_create_proveedor_post')) {
            Wedding_Marketplace_Security::maybe_create_proveedor_post($user_id);
        }
        wp_send_json_success();
    }
}
