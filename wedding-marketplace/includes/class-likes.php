<?php

if (!defined('ABSPATH')) {
    exit;
}

class Wedding_Marketplace_Likes {
    public static function init() {
        add_action('wp_ajax_wm_toggle_like', array(__CLASS__, 'toggle_like'));
        add_action('wp_ajax_nopriv_wm_toggle_like', array(__CLASS__, 'toggle_like'));
        add_shortcode('proveedor_like', array(__CLASS__, 'render_like_button'));
    }

    public static function table_name() {
        global $wpdb;
        return $wpdb->prefix . 'proveedor_likes';
    }

    public static function create_table() {
        global $wpdb;
        $table = self::table_name();
        $charset_collate = $wpdb->get_charset_collate();

        $sql = "CREATE TABLE {$table} (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            user_id bigint(20) NOT NULL,
            proveedor_id bigint(20) NOT NULL,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY  (id),
            UNIQUE KEY user_proveedor (user_id, proveedor_id)
        ) {$charset_collate};";

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        dbDelta($sql);
    }

    public static function add_like($user_id, $proveedor_id) {
        global $wpdb;
        return $wpdb->insert(self::table_name(), array(
            'user_id'      => (int) $user_id,
            'proveedor_id' => (int) $proveedor_id,
        ), array('%d', '%d'));
    }

    public static function remove_like($user_id, $proveedor_id) {
        global $wpdb;
        return $wpdb->delete(self::table_name(), array(
            'user_id'      => (int) $user_id,
            'proveedor_id' => (int) $proveedor_id,
        ), array('%d', '%d'));
    }

    public static function has_like($user_id, $proveedor_id) {
        global $wpdb;
        $count = $wpdb->get_var($wpdb->prepare(
            'SELECT COUNT(*) FROM ' . self::table_name() . ' WHERE user_id = %d AND proveedor_id = %d',
            (int) $user_id,
            (int) $proveedor_id
        ));
        return $count > 0;
    }

    public static function get_user_likes($user_id) {
        global $wpdb;
        return $wpdb->get_col($wpdb->prepare(
            'SELECT proveedor_id FROM ' . self::table_name() . ' WHERE user_id = %d ORDER BY created_at DESC',
            (int) $user_id
        ));
    }

    public static function count_likes($proveedor_id) {
        global $wpdb;
        $count = $wpdb->get_var($wpdb->prepare(
            'SELECT COUNT(*) FROM ' . self::table_name() . ' WHERE proveedor_id = %d',
            (int) $proveedor_id
        ));
        return (int) $count;
    }

    public static function toggle_like() {
        check_ajax_referer('wm_like_nonce', 'nonce');

        if (!is_user_logged_in()) {
            wp_send_json_error(array('message' => __('Debes iniciar sesión.', 'wedding-marketplace')));
        }

        $user_id = get_current_user_id();
        $proveedor_id = isset($_POST['proveedor_id']) ? (int) $_POST['proveedor_id'] : 0;

        if (!$proveedor_id) {
            wp_send_json_error(array('message' => __('Proveedor inválido.', 'wedding-marketplace')));
        }

        if (self::has_like($user_id, $proveedor_id)) {
            self::remove_like($user_id, $proveedor_id);
        } else {
            self::add_like($user_id, $proveedor_id);
        }

        wp_send_json_success(array('count' => self::count_likes($proveedor_id)));
    }

    public static function render_like_button($atts = array()) {
        $atts = shortcode_atts(array(
            'proveedor_id' => 0,
            'label' => __('Me gusta', 'wedding-marketplace'),
        ), $atts, 'proveedor_like');

        $proveedor_id = (int) $atts['proveedor_id'];
        if (!$proveedor_id) {
            $proveedor_id = get_the_ID();
        }

        if (!$proveedor_id) {
            return '';
        }

        $user_id = get_current_user_id();
        $liked = $user_id ? self::has_like($user_id, $proveedor_id) : false;
        $count = self::count_likes($proveedor_id);

        $classes = 'wm-like-button' . ($liked ? ' liked' : '');
        $label = !empty($atts['label']) ? $atts['label'] : __('Me gusta', 'wedding-marketplace');
        $aria_label = sprintf(
            __('%1$s. Total favoritos: %2$d', 'wedding-marketplace'),
            $label,
            (int) $count
        );

        return sprintf(
            '<button class="%s" data-proveedor-id="%d" type="button" aria-label="%s" aria-pressed="%s"><span class="wm-like-icon" aria-hidden="true">&#9829;</span><sub class="count">%d</sub></button>',
            esc_attr($classes),
            (int) $proveedor_id,
            esc_attr($aria_label),
            $liked ? 'true' : 'false',
            (int) $count
        );
    }
}
