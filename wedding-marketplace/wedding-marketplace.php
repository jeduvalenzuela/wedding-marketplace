<?php
/**
 * Plugin Name: Wedding Marketplace
 * Description: Marketplace de proveedores para bodas con dashboards frontend.
 * Version: 0.1.42
 * Author: Eduardo Valenzuela 
 * Text Domain: wedding-marketplace
 * Domain Path: /languages
 */

if (!defined('ABSPATH')) {
    exit;
}

final class Wedding_Marketplace {
    const VERSION = '0.1.42';
    private static $instance = null;

    public static function instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        $this->define_constants();

        register_activation_hook(__FILE__, array($this, 'activate'));
        register_deactivation_hook(__FILE__, array($this, 'deactivate'));

        add_action('plugins_loaded', array($this, 'init'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_assets'));
    }

    private function define_constants() {
        if (!defined('WM_PLUGIN_FILE')) {
            define('WM_PLUGIN_FILE', __FILE__);
        }
        if (!defined('WM_PLUGIN_DIR')) {
            define('WM_PLUGIN_DIR', plugin_dir_path(__FILE__));
        }
        if (!defined('WM_PLUGIN_URL')) {
            define('WM_PLUGIN_URL', plugin_dir_url(__FILE__));
        }
        if (!defined('WM_VERSION')) {
            define('WM_VERSION', self::VERSION);
        }
    }

    public function init() {
        $this->load_dependencies();

        if (!Wedding_Marketplace_Security::dependencies_met()) {
            add_action('admin_notices', array($this, 'admin_notice_missing_dependencies'));
            return;
        }

        load_plugin_textdomain('wedding-marketplace', false, dirname(plugin_basename(__FILE__)) . '/languages');

        Wedding_Marketplace_Post_Types::init();
        Wedding_Marketplace_Roles::init();
        Wedding_Marketplace_Security::init();
        Wedding_Marketplace_Dashboard_Proveedor::init();
        Wedding_Marketplace_Dashboard_Feria::init();
        Wedding_Marketplace_Dashboard_Usuario::init();
        Wedding_Marketplace_Likes::init();
        Wedding_Marketplace_Fields::init();
        Wedding_Marketplace_Elementor::init();
        Wedding_Marketplace_Forms::init();
        Wedding_Marketplace_Shortcodes::init();
        Wedding_Marketplace_Settings::init();
        Wedding_Marketplace_Leads::maybe_create_tables();
    }

    private function load_dependencies() {
        require_once WM_PLUGIN_DIR . 'includes/class-helpers.php';
        require_once WM_PLUGIN_DIR . 'includes/class-post-types.php';
        require_once WM_PLUGIN_DIR . 'includes/class-roles.php';
        require_once WM_PLUGIN_DIR . 'includes/class-security.php';
        require_once WM_PLUGIN_DIR . 'includes/class-dashboard-proveedor.php';
        require_once WM_PLUGIN_DIR . 'includes/class-dashboard-feria.php';
        require_once WM_PLUGIN_DIR . 'includes/class-dashboard-usuario.php';
        require_once WM_PLUGIN_DIR . 'includes/class-likes.php';
        require_once WM_PLUGIN_DIR . 'includes/class-acf-fields.php';
        require_once WM_PLUGIN_DIR . 'includes/class-elementor.php';
        require_once WM_PLUGIN_DIR . 'includes/class-forms.php';
        require_once WM_PLUGIN_DIR . 'includes/class-shortcodes.php';
        require_once WM_PLUGIN_DIR . 'includes/class-leads.php';
        require_once WM_PLUGIN_DIR . 'includes/class-settings.php';
        require_once WM_PLUGIN_DIR . 'includes/class-seeder.php';
    }

    public function admin_notice_missing_dependencies() {
        $message = __('Wedding Marketplace requiere ACF PRO o SCF activo para funcionar.', 'wedding-marketplace');
        printf('<div class="notice notice-error"><p>%s</p></div>', esc_html($message));
    }

    public function activate() {
        $this->load_dependencies();

        if (!Wedding_Marketplace_Security::dependencies_met()) {
            deactivate_plugins(plugin_basename(__FILE__));
            wp_die(esc_html__('Wedding Marketplace requiere ACF PRO o SCF activo para activarse.', 'wedding-marketplace'));
        }

        Wedding_Marketplace_Roles::add_roles();
        Wedding_Marketplace_Post_Types::register();
        Wedding_Marketplace_Likes::create_table();
        Wedding_Marketplace_Leads::create_table();
        Wedding_Marketplace_Dashboard_Proveedor::create_page();
        Wedding_Marketplace_Dashboard_Feria::create_page();
        Wedding_Marketplace_Dashboard_Usuario::create_page();
        Wedding_Marketplace_Fields::register_fields();
        Wedding_Marketplace_Seeder::seed();

        flush_rewrite_rules();
    }

    public function deactivate() {
        flush_rewrite_rules();
    }

    public function enqueue_assets() {
        wp_enqueue_style(
            'wm-public',
            WM_PLUGIN_URL . 'assets/css/wm-styles.css',
            array(),
            WM_VERSION
        );

        if (is_page('admin-dash') || is_page()) {
            wp_enqueue_script(
                'wm-chartjs',
                'https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js',
                array(),
                '4.4.1',
                true
            );
        }

        if (is_page('admin-dash')) {
            wp_enqueue_style('dashicons');
            wp_enqueue_script(
                'wm-dashboard',
                WM_PLUGIN_URL . 'assets/js/wm-dashboard.js',
                array(),
                WM_VERSION,
                true
            );

            wp_localize_script('wm-dashboard', 'wm_dashboard', array(
                'ajax_url' => admin_url('admin-ajax.php'),
                'nonce' => wp_create_nonce('wm_leads_action'),
            ));
        }

        wp_enqueue_script(
            'wm-likes',
            WM_PLUGIN_URL . 'assets/js/wm-likes.js',
            array('jquery'),
            WM_VERSION,
            true
        );

        if (is_singular('proveedor')) {
            wp_enqueue_script(
                'wm-views',
                WM_PLUGIN_URL . 'assets/js/wm-views.js',
                array(),
                WM_VERSION,
                true
            );

            wp_localize_script('wm-views', 'wm_views', array(
                'ajax_url' => admin_url('admin-ajax.php'),
                'nonce' => wp_create_nonce('wm_track_view'),
                'post_id' => get_queried_object_id(),
                'cookie' => 'wm_proveedor_view_' . get_queried_object_id(),
                'cookie_ttl' => DAY_IN_SECONDS,
            ));
        }

        if (is_singular('feria_boda') || is_post_type_archive('feria_boda')) {
            wp_enqueue_script(
                'wm-feria-tracking',
                WM_PLUGIN_URL . 'assets/js/wm-feria-tracking.js',
                array(),
                WM_VERSION,
                true
            );

            $feria_post_id = is_singular('feria_boda') ? (int) get_queried_object_id() : 0;
            $feria_permalink = $feria_post_id ? get_permalink($feria_post_id) : '';
            $feria_register_url = '';
            if ($feria_post_id) {
                if (function_exists('get_field')) {
                    $feria_register_url = (string) get_field('feria_url_registro', $feria_post_id);
                }
                if ('' === $feria_register_url) {
                    $feria_register_url = (string) get_post_meta($feria_post_id, 'feria_url_registro', true);
                }
            }

            wp_localize_script('wm-feria-tracking', 'wm_feria_tracking', array(
                'ajax_url' => admin_url('admin-ajax.php'),
                'nonce' => wp_create_nonce('wm_track_feria'),
                'view_post_id' => $feria_post_id,
                'view_cookie' => $feria_post_id ? ('wm_feria_view_' . $feria_post_id) : '',
                'feria_permalink' => $feria_permalink,
                'feria_register_url' => $feria_register_url,
                'is_singular_feria' => is_singular('feria_boda') ? 1 : 0,
            ));
        }

        wp_localize_script('wm-likes', 'wm_ajax', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce'    => wp_create_nonce('wm_like_nonce'),
            'i18n'     => array(
                'login_required' => __('Debes iniciar sesión.', 'wedding-marketplace'),
            ),
        ));
    }
}

Wedding_Marketplace::instance();
