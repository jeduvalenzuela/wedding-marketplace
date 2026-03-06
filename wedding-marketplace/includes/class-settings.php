<?php

if (!defined('ABSPATH')) {
    exit;
}

class Wedding_Marketplace_Settings {
    const OPTION_GROUP = 'wm_settings_group';
    const OPTION_PRIMARY = 'wm_email_primary_color';
    const OPTION_BG = 'wm_email_bg_color';

    public static function init() {
        add_action('admin_menu', array(__CLASS__, 'add_menu'));
        add_action('admin_init', array(__CLASS__, 'register_settings'));
        add_action('admin_enqueue_scripts', array(__CLASS__, 'enqueue_assets'));
    }

    public static function enqueue_assets($hook) {
        if ('settings_page_wedding-marketplace' !== $hook) {
            return;
        }

        wp_enqueue_style('wp-color-picker');
        wp_enqueue_script('wm-settings', WM_PLUGIN_URL . 'assets/js/wm-settings.js', array('wp-color-picker'), WM_VERSION, true);
    }

    public static function add_menu() {
        add_options_page(
            __('Wedding Marketplace', 'wedding-marketplace'),
            __('Wedding Marketplace', 'wedding-marketplace'),
            'manage_options',
            'wedding-marketplace',
            array(__CLASS__, 'render_page')
        );
    }

    public static function register_settings() {
        register_setting(self::OPTION_GROUP, self::OPTION_PRIMARY, array(
            'type' => 'string',
            'sanitize_callback' => 'sanitize_hex_color',
            'default' => '#111111',
        ));

        register_setting(self::OPTION_GROUP, self::OPTION_BG, array(
            'type' => 'string',
            'sanitize_callback' => 'sanitize_hex_color',
            'default' => '#f5f5f5',
        ));

        add_settings_section(
            'wm_email_section',
            __('Colores de Email', 'wedding-marketplace'),
            '__return_false',
            'wedding-marketplace'
        );

        add_settings_field(
            self::OPTION_PRIMARY,
            __('Color primario', 'wedding-marketplace'),
            array(__CLASS__, 'render_color_field'),
            'wedding-marketplace',
            'wm_email_section',
            array(
                'option' => self::OPTION_PRIMARY,
                'default' => '#111111',
            )
        );

        add_settings_field(
            self::OPTION_BG,
            __('Color de fondo', 'wedding-marketplace'),
            array(__CLASS__, 'render_color_field'),
            'wedding-marketplace',
            'wm_email_section',
            array(
                'option' => self::OPTION_BG,
                'default' => '#f5f5f5',
            )
        );
    }

    public static function render_color_field($args) {
        $option = $args['option'];
        $default = isset($args['default']) ? $args['default'] : '';
        $value = get_option($option, $default);
        echo '<input type="text" class="wm-color-field" name="' . esc_attr($option) . '" value="' . esc_attr($value) . '" />';
        echo '<p class="description">' . esc_html__('Usa un valor HEX, ej: #111111', 'wedding-marketplace') . '</p>';
    }

    public static function render_page() {
        echo '<div class="wrap">';
        echo '<h1>' . esc_html__('Wedding Marketplace', 'wedding-marketplace') . '</h1>';
        echo '<form method="post" action="options.php">';
        settings_fields(self::OPTION_GROUP);
        do_settings_sections('wedding-marketplace');
        submit_button();
        echo '</form>';
        echo '<hr />';
        echo '<h2>' . esc_html__('Vista previa de email', 'wedding-marketplace') . '</h2>';
        $preview_html = Wedding_Marketplace_Forms::get_user_email_preview();
        echo '<iframe style="width:100%;height:520px;border:1px solid #ccd0d4;border-radius:8px;" srcdoc="' . esc_attr($preview_html) . '"></iframe>';
        echo '</div>';
    }
}
