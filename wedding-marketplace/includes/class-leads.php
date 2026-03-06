<?php

if (!defined('ABSPATH')) {
    exit;
}

class Wedding_Marketplace_Leads {
    private static function table_exists($table) {
        global $wpdb;
        $found = $wpdb->get_var($wpdb->prepare('SHOW TABLES LIKE %s', $table));
        return $found === $table;
    }

    public static function maybe_create_tables() {
        if (!self::table_exists(self::table_name())) {
            self::create_table();
            return;
        }

        if (!self::table_exists(self::messages_table_name())) {
            self::create_messages_table();
        }
    }

    private static function statuses() {
        return array('nuevo', 'en_proceso', 'cerrado');
    }

    public static function get_statuses() {
        return self::statuses();
    }
    public static function table_name() {
        global $wpdb;
        return $wpdb->prefix . 'wm_presupuestos';
    }

    public static function messages_table_name() {
        global $wpdb;
        return $wpdb->prefix . 'wm_presupuesto_mensajes';
    }

    public static function create_table() {
        global $wpdb;
        $table = self::table_name();
        $charset_collate = $wpdb->get_charset_collate();

        $sql = "CREATE TABLE {$table} (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            proveedor_id bigint(20) NOT NULL,
            user_id bigint(20) NULL,
            name varchar(190) NOT NULL,
            email varchar(190) NOT NULL,
            phone varchar(50) NULL,
            message longtext NOT NULL,
            status varchar(20) NOT NULL DEFAULT 'nuevo',
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY  (id),
            KEY proveedor_id (proveedor_id),
            KEY user_id (user_id)
        ) {$charset_collate};";

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        dbDelta($sql);

        self::create_messages_table();
    }

    public static function create_messages_table() {
        global $wpdb;
        $table = self::messages_table_name();
        $charset_collate = $wpdb->get_charset_collate();

        $sql = "CREATE TABLE {$table} (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            lead_id bigint(20) NOT NULL,
            sender_id bigint(20) NULL,
            sender_role varchar(20) NOT NULL DEFAULT 'proveedor',
            message longtext NOT NULL,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY  (id),
            KEY lead_id (lead_id)
        ) {$charset_collate};";

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        dbDelta($sql);
    }

    public static function get_lead_by_id($lead_id, $proveedor_id) {
        global $wpdb;

        return $wpdb->get_row(
            $wpdb->prepare(
                'SELECT * FROM ' . self::table_name() . ' WHERE id = %d AND proveedor_id = %d',
                (int) $lead_id,
                (int) $proveedor_id
            )
        );
    }

    public static function get_user_lead_by_id($lead_id, $user_id) {
        global $wpdb;

        return $wpdb->get_row(
            $wpdb->prepare(
                'SELECT * FROM ' . self::table_name() . ' WHERE id = %d AND user_id = %d',
                (int) $lead_id,
                (int) $user_id
            )
        );
    }

    public static function update_lead_status($lead_id, $proveedor_id, $status) {
        global $wpdb;

        if (!in_array($status, self::statuses(), true)) {
            return false;
        }

        $lead_id = (int) $lead_id;
        $proveedor_id = (int) $proveedor_id;
        if (!$lead_id || !$proveedor_id) {
            return false;
        }

        $result = $wpdb->update(
            self::table_name(),
            array('status' => $status),
            array('id' => $lead_id, 'proveedor_id' => $proveedor_id),
            array('%s'),
            array('%d', '%d')
        );

        return false !== $result;
    }

    public static function insert_lead($data) {
        global $wpdb;

        $defaults = array(
            'proveedor_id' => 0,
            'user_id' => null,
            'name' => '',
            'email' => '',
            'phone' => '',
            'message' => '',
            'status' => 'nuevo',
        );

        $data = wp_parse_args($data, $defaults);

        if (empty($data['proveedor_id']) || empty($data['name']) || empty($data['email']) || empty($data['message'])) {
            return false;
        }

        $result = $wpdb->insert(self::table_name(), array(
            'proveedor_id' => (int) $data['proveedor_id'],
            'user_id' => $data['user_id'] ? (int) $data['user_id'] : null,
            'name' => sanitize_text_field($data['name']),
            'email' => sanitize_email($data['email']),
            'phone' => sanitize_text_field($data['phone']),
            'message' => sanitize_textarea_field($data['message']),
            'status' => sanitize_text_field($data['status']),
        ), array('%d', '%d', '%s', '%s', '%s', '%s', '%s'));

        if ($result) {
            $proveedor_id = (int) $data['proveedor_id'];
            $daily_key = wp_date('Y-m-d');
            $daily_leads = get_post_meta($proveedor_id, 'wm_leads_daily', true);
            if (!is_array($daily_leads)) {
                $daily_leads = array();
            }
            $daily_leads[$daily_key] = isset($daily_leads[$daily_key]) ? ((int) $daily_leads[$daily_key] + 1) : 1;
            update_post_meta($proveedor_id, 'wm_leads_daily', $daily_leads);
        }

        return (bool) $result;
    }

    public static function get_leads_count($proveedor_id, $status = '', $date_from = '', $date_to = '', $search = '') {
        global $wpdb;
        $where = ' WHERE proveedor_id = %d';
        $params = array((int) $proveedor_id);

        if (!empty($status) && in_array($status, self::statuses(), true)) {
            $where .= ' AND status = %s';
            $params[] = $status;
        }

        if (!empty($date_from)) {
            $where .= ' AND created_at >= %s';
            $params[] = $date_from . ' 00:00:00';
        }

        if (!empty($date_to)) {
            $where .= ' AND created_at <= %s';
            $params[] = $date_to . ' 23:59:59';
        }

        if (!empty($search)) {
            $like = '%' . $wpdb->esc_like($search) . '%';
            $where .= ' AND (name LIKE %s OR email LIKE %s OR phone LIKE %s OR message LIKE %s)';
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
        }

        $query = 'SELECT COUNT(*) FROM ' . self::table_name() . $where;
        $count = $wpdb->get_var($wpdb->prepare($query, $params));
        return (int) $count;
    }

    public static function get_recent_leads($proveedor_id, $limit = 5) {
        global $wpdb;
        $limit = max(1, (int) $limit);

        return $wpdb->get_results($wpdb->prepare(
            'SELECT * FROM ' . self::table_name() . ' WHERE proveedor_id = %d ORDER BY created_at DESC LIMIT %d',
            (int) $proveedor_id,
            $limit
        ));
    }

    public static function get_leads($proveedor_id, $limit = 50, $offset = 0, $status = '', $date_from = '', $date_to = '', $search = '') {
        global $wpdb;
        $limit = max(1, (int) $limit);
        $offset = max(0, (int) $offset);
        $where = ' WHERE proveedor_id = %d';
        $params = array((int) $proveedor_id);

        if (!empty($status) && in_array($status, self::statuses(), true)) {
            $where .= ' AND status = %s';
            $params[] = $status;
        }

        if (!empty($date_from)) {
            $where .= ' AND created_at >= %s';
            $params[] = $date_from . ' 00:00:00';
        }

        if (!empty($date_to)) {
            $where .= ' AND created_at <= %s';
            $params[] = $date_to . ' 23:59:59';
        }

        if (!empty($search)) {
            $like = '%' . $wpdb->esc_like($search) . '%';
            $where .= ' AND (name LIKE %s OR email LIKE %s OR phone LIKE %s OR message LIKE %s)';
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
        }

        $query = 'SELECT * FROM ' . self::table_name() . $where . ' ORDER BY created_at DESC LIMIT %d OFFSET %d';
        $params[] = $limit;
        $params[] = $offset;

        return $wpdb->get_results($wpdb->prepare($query, $params));
    }

    public static function get_user_leads_count($user_id, $status = '', $date_from = '', $date_to = '', $search = '') {
        global $wpdb;
        $where = ' WHERE user_id = %d';
        $params = array((int) $user_id);

        if (!empty($status) && in_array($status, self::statuses(), true)) {
            $where .= ' AND status = %s';
            $params[] = $status;
        }

        if (!empty($date_from)) {
            $where .= ' AND created_at >= %s';
            $params[] = $date_from . ' 00:00:00';
        }

        if (!empty($date_to)) {
            $where .= ' AND created_at <= %s';
            $params[] = $date_to . ' 23:59:59';
        }

        if (!empty($search)) {
            $like = '%' . $wpdb->esc_like($search) . '%';
            $where .= ' AND (name LIKE %s OR email LIKE %s OR phone LIKE %s OR message LIKE %s)';
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
        }

        $query = 'SELECT COUNT(*) FROM ' . self::table_name() . $where;
        $count = $wpdb->get_var($wpdb->prepare($query, $params));
        return (int) $count;
    }

    public static function get_user_leads($user_id, $limit = 50, $offset = 0, $status = '', $date_from = '', $date_to = '', $search = '') {
        global $wpdb;
        $limit = max(1, (int) $limit);
        $offset = max(0, (int) $offset);

        $where = ' WHERE user_id = %d';
        $params = array((int) $user_id);

        if (!empty($status) && in_array($status, self::statuses(), true)) {
            $where .= ' AND status = %s';
            $params[] = $status;
        }

        if (!empty($date_from)) {
            $where .= ' AND created_at >= %s';
            $params[] = $date_from . ' 00:00:00';
        }

        if (!empty($date_to)) {
            $where .= ' AND created_at <= %s';
            $params[] = $date_to . ' 23:59:59';
        }

        if (!empty($search)) {
            $like = '%' . $wpdb->esc_like($search) . '%';
            $where .= ' AND (name LIKE %s OR email LIKE %s OR phone LIKE %s OR message LIKE %s)';
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
        }

        $query = 'SELECT * FROM ' . self::table_name() . $where . ' ORDER BY created_at DESC LIMIT %d OFFSET %d';
        $params[] = $limit;
        $params[] = $offset;

        return $wpdb->get_results($wpdb->prepare($query, $params));
    }

    public static function update_status($lead_id, $proveedor_id, $status) {
        global $wpdb;

        if (!in_array($status, self::statuses(), true)) {
            return false;
        }

        $result = $wpdb->update(
            self::table_name(),
            array('status' => $status),
            array(
                'id' => (int) $lead_id,
                'proveedor_id' => (int) $proveedor_id,
            ),
            array('%s'),
            array('%d', '%d')
        );

        return false !== $result;
    }

    public static function insert_message($lead_id, $sender_id, $sender_role, $message) {
        global $wpdb;

        if (!$lead_id || empty($message)) {
            return false;
        }

        $result = $wpdb->insert(self::messages_table_name(), array(
            'lead_id' => (int) $lead_id,
            'sender_id' => $sender_id ? (int) $sender_id : null,
            'sender_role' => sanitize_text_field($sender_role),
            'message' => wp_kses_post($message),
        ), array('%d', '%d', '%s', '%s'));

        return (bool) $result;
    }

    public static function get_messages($lead_id) {
        global $wpdb;

        if (!self::table_exists(self::messages_table_name())) {
            return array();
        }

        return $wpdb->get_results(
            $wpdb->prepare(
                'SELECT * FROM ' . self::messages_table_name() . ' WHERE lead_id = %d ORDER BY created_at ASC',
                (int) $lead_id
            )
        );
    }
}
