<?php

if (!defined('ABSPATH')) {
    exit;
}

class Wedding_Marketplace_Post_Types {
    public static function init() {
        add_action('init', array(__CLASS__, 'register'));
        add_filter('post_type_link', array(__CLASS__, 'proveedor_permalink'), 10, 2);
        add_filter('single_template', array(__CLASS__, 'single_template'));
        add_filter('archive_template', array(__CLASS__, 'archive_template'));
        add_action('template_redirect', array(__CLASS__, 'track_proveedor_view'));
        add_action('wp_ajax_wm_track_view', array(__CLASS__, 'track_proveedor_view_ajax'));
        add_action('wp_ajax_nopriv_wm_track_view', array(__CLASS__, 'track_proveedor_view_ajax'));
        add_action('wp_ajax_wm_track_feria_view', array(__CLASS__, 'track_feria_view_ajax'));
        add_action('wp_ajax_nopriv_wm_track_feria_view', array(__CLASS__, 'track_feria_view_ajax'));
        add_action('wp_ajax_wm_track_feria_click', array(__CLASS__, 'track_feria_click_ajax'));
        add_action('wp_ajax_nopriv_wm_track_feria_click', array(__CLASS__, 'track_feria_click_ajax'));
    }

    public static function register() {
        $labels = array(
            'name'               => __('Proveedores', 'wedding-marketplace'),
            'singular_name'      => __('Proveedor', 'wedding-marketplace'),
            'menu_name'          => __('Proveedores', 'wedding-marketplace'),
            'name_admin_bar'     => __('Proveedor', 'wedding-marketplace'),
            'add_new'            => __('Añadir nuevo', 'wedding-marketplace'),
            'add_new_item'       => __('Añadir nuevo proveedor', 'wedding-marketplace'),
            'new_item'           => __('Nuevo proveedor', 'wedding-marketplace'),
            'edit_item'          => __('Editar proveedor', 'wedding-marketplace'),
            'view_item'          => __('Ver proveedor', 'wedding-marketplace'),
            'all_items'          => __('Todos los proveedores', 'wedding-marketplace'),
            'search_items'       => __('Buscar proveedores', 'wedding-marketplace'),
            'not_found'          => __('No se encontraron proveedores', 'wedding-marketplace'),
            'not_found_in_trash' => __('No se encontraron proveedores en la papelera', 'wedding-marketplace'),
        );

        $capabilities = array(
            'edit_post'              => 'edit_proveedor',
            'read_post'              => 'read_proveedor',
            'delete_post'            => 'delete_proveedor',
            'edit_posts'             => 'edit_proveedores',
            'edit_others_posts'      => 'edit_others_proveedores',
            'publish_posts'          => 'publish_proveedores',
            'read_private_posts'     => 'read_private_proveedores',
            'delete_posts'           => 'delete_proveedores',
            'delete_private_posts'   => 'delete_private_proveedores',
            'delete_published_posts' => 'delete_published_proveedores',
            'delete_others_posts'    => 'delete_others_proveedores',
            'edit_private_posts'     => 'edit_private_proveedores',
            'edit_published_posts'   => 'edit_published_proveedores',
            'create_posts'           => 'create_proveedores',
        );

        register_post_type('proveedor', array(
            'labels'             => $labels,
            'public'             => true,
            'has_archive'        => 'proveedores',
            'rewrite'            => array('slug' => 'proveedores', 'with_front' => false),
            'supports'           => array('title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'),
            'show_in_rest'       => true,
            'menu_icon'          => 'dashicons-store',
            'capability_type'    => array('proveedor', 'proveedores'),
            'map_meta_cap'       => true,
            'capabilities'       => $capabilities,
        ));

        $feria_labels = array(
            'name'               => __('Ferias de Bodas', 'wedding-marketplace'),
            'singular_name'      => __('Feria de Boda', 'wedding-marketplace'),
            'menu_name'          => __('Ferias de Bodas', 'wedding-marketplace'),
            'name_admin_bar'     => __('Feria de Boda', 'wedding-marketplace'),
            'add_new'            => __('Añadir nueva', 'wedding-marketplace'),
            'add_new_item'       => __('Añadir nueva feria', 'wedding-marketplace'),
            'new_item'           => __('Nueva feria', 'wedding-marketplace'),
            'edit_item'          => __('Editar feria', 'wedding-marketplace'),
            'view_item'          => __('Ver feria', 'wedding-marketplace'),
            'all_items'          => __('Todas las ferias', 'wedding-marketplace'),
            'search_items'       => __('Buscar ferias', 'wedding-marketplace'),
            'not_found'          => __('No se encontraron ferias', 'wedding-marketplace'),
            'not_found_in_trash' => __('No se encontraron ferias en la papelera', 'wedding-marketplace'),
        );

        $feria_capabilities = array(
            'edit_post'              => 'edit_feria_boda',
            'read_post'              => 'read_feria_boda',
            'delete_post'            => 'delete_feria_boda',
            'edit_posts'             => 'edit_ferias_boda',
            'edit_others_posts'      => 'edit_others_ferias_boda',
            'publish_posts'          => 'publish_ferias_boda',
            'read_private_posts'     => 'read_private_ferias_boda',
            'delete_posts'           => 'delete_ferias_boda',
            'delete_private_posts'   => 'delete_private_ferias_boda',
            'delete_published_posts' => 'delete_published_ferias_boda',
            'delete_others_posts'    => 'delete_others_ferias_boda',
            'edit_private_posts'     => 'edit_private_ferias_boda',
            'edit_published_posts'   => 'edit_published_ferias_boda',
            'create_posts'           => 'create_ferias_boda',
        );

        register_post_type('feria_boda', array(
            'labels'        => $feria_labels,
            'public'        => true,
            'has_archive'   => 'ferias',
            'rewrite'       => array('slug' => 'ferias', 'with_front' => false),
            'supports'      => array('title', 'editor', 'thumbnail', 'excerpt'),
            'show_in_rest'  => true,
            'menu_icon'     => 'dashicons-calendar-alt',
            'capability_type' => array('feria_boda', 'ferias_boda'),
            'map_meta_cap' => true,
            'capabilities' => $feria_capabilities,
        ));

        register_taxonomy('categoria_proveedor', array('proveedor'), array(
            'labels' => array(
                'name'          => __('Categorías', 'wedding-marketplace'),
                'singular_name' => __('Categoría', 'wedding-marketplace'),
            ),
            'public'       => true,
            'hierarchical' => true,
            'show_in_rest' => true,
            'rewrite'      => array('slug' => 'categoria-proveedor', 'with_front' => false),
        ));

        register_taxonomy('ciudad_proveedor', array('proveedor'), array(
            'labels' => array(
                'name'          => __('Ciudades', 'wedding-marketplace'),
                'singular_name' => __('Ciudad', 'wedding-marketplace'),
            ),
            'public'       => true,
            'hierarchical' => true,
            'show_in_rest' => true,
            'rewrite'      => array('slug' => 'ciudad-proveedor', 'with_front' => false),
        ));

        register_taxonomy('servicios_proveedor', array('proveedor'), array(
            'labels' => array(
                'name'          => __('Servicios', 'wedding-marketplace'),
                'singular_name' => __('Servicio', 'wedding-marketplace'),
            ),
            'public'       => true,
            'hierarchical' => false,
            'show_in_rest' => true,
            'rewrite'      => array('slug' => 'servicios-proveedor', 'with_front' => false),
        ));

        register_taxonomy('ciudad_feria', array('feria_boda'), array(
            'labels' => array(
                'name'          => __('Ciudades', 'wedding-marketplace'),
                'singular_name' => __('Ciudad', 'wedding-marketplace'),
            ),
            'public'       => true,
            'hierarchical' => true,
            'show_in_rest' => true,
            'rewrite'      => array('slug' => 'ciudad-feria', 'with_front' => false),
        ));
    }

    public static function proveedor_permalink($post_link, $post) {
        if ('proveedor' !== $post->post_type) {
            return $post_link;
        }

        $terms = wp_get_post_terms($post->ID, 'categoria_proveedor');
        $term_slug = 'sin-categoria';
        if (!is_wp_error($terms) && !empty($terms)) {
            $term_slug = $terms[0]->slug;
        }

        return str_replace('%categoria_proveedor%', $term_slug, $post_link);
    }

    public static function single_template($template) {
        if (is_singular('proveedor')) {
            $use_plugin_template = apply_filters('wm_use_plugin_single_template', true);

            if ($use_plugin_template && class_exists('\ElementorPro\Modules\ThemeBuilder\Module')) {
                $module = \ElementorPro\Modules\ThemeBuilder\Module::instance();
                if ($module && method_exists($module, 'get_conditions_manager')) {
                    $conditions_manager = $module->get_conditions_manager();
                    if ($conditions_manager && method_exists($conditions_manager, 'get_documents_for_location')) {
                        $documents = $conditions_manager->get_documents_for_location('single');
                        if (!empty($documents)) {
                            $use_plugin_template = false;
                        }
                    }
                }
            }

            if ($use_plugin_template) {
                $plugin_template = WM_PLUGIN_DIR . 'templates/single-proveedor.php';
                if (file_exists($plugin_template)) {
                    return $plugin_template;
                }
            }
        }

        if (is_singular('feria_boda')) {
            $use_plugin_template = apply_filters('wm_use_plugin_single_feria_template', true);

            if ($use_plugin_template && class_exists('\ElementorPro\Modules\ThemeBuilder\Module')) {
                $module = \ElementorPro\Modules\ThemeBuilder\Module::instance();
                if ($module && method_exists($module, 'get_conditions_manager')) {
                    $conditions_manager = $module->get_conditions_manager();
                    if ($conditions_manager && method_exists($conditions_manager, 'get_documents_for_location')) {
                        $documents = $conditions_manager->get_documents_for_location('single');
                        if (!empty($documents)) {
                            $use_plugin_template = false;
                        }
                    }
                }
            }

            if ($use_plugin_template) {
                $plugin_template = WM_PLUGIN_DIR . 'templates/single-feria_boda.php';
                if (file_exists($plugin_template)) {
                    return $plugin_template;
                }
            }
        }
        return $template;
    }

    public static function archive_template($template) {
        if (is_post_type_archive('proveedor')) {
            $use_plugin_template = apply_filters('wm_use_plugin_archive_template', true);

            if ($use_plugin_template && class_exists('\ElementorPro\Modules\ThemeBuilder\Module')) {
                $module = \ElementorPro\Modules\ThemeBuilder\Module::instance();
                if ($module && method_exists($module, 'get_conditions_manager')) {
                    $conditions_manager = $module->get_conditions_manager();
                    if ($conditions_manager && method_exists($conditions_manager, 'get_documents_for_location')) {
                        $documents = $conditions_manager->get_documents_for_location('archive');
                        if (!empty($documents)) {
                            $use_plugin_template = false;
                        }
                    }
                }
            }

            if ($use_plugin_template) {
                $plugin_template = WM_PLUGIN_DIR . 'templates/archive-proveedor.php';
                if (file_exists($plugin_template)) {
                    return $plugin_template;
                }
            }
        }

        if (is_post_type_archive('feria_boda')) {
            $use_plugin_template = apply_filters('wm_use_plugin_archive_feria_template', true);

            if ($use_plugin_template && class_exists('\ElementorPro\Modules\ThemeBuilder\Module')) {
                $module = \ElementorPro\Modules\ThemeBuilder\Module::instance();
                if ($module && method_exists($module, 'get_conditions_manager')) {
                    $conditions_manager = $module->get_conditions_manager();
                    if ($conditions_manager && method_exists($conditions_manager, 'get_documents_for_location')) {
                        $documents = $conditions_manager->get_documents_for_location('archive');
                        if (!empty($documents)) {
                            $use_plugin_template = false;
                        }
                    }
                }
            }

            if ($use_plugin_template) {
                $plugin_template = WM_PLUGIN_DIR . 'templates/archive-feria_boda.php';
                if (file_exists($plugin_template)) {
                    return $plugin_template;
                }
            }
        }
        return $template;
    }

    public static function track_proveedor_view() {
        return;
    }

    public static function track_proveedor_view_ajax() {
        $nonce = isset($_POST['nonce']) ? sanitize_text_field(wp_unslash($_POST['nonce'])) : '';
        if (!wp_verify_nonce($nonce, 'wm_track_view')) {
            wp_send_json_error(array('message' => 'invalid_nonce'), 403);
        }

        $post_id = isset($_POST['post_id']) ? (int) $_POST['post_id'] : 0;
        if (!$post_id || 'proveedor' !== get_post_type($post_id)) {
            wp_send_json_error(array('message' => 'invalid_post'), 400);
        }

        $cookie_name = 'wm_proveedor_view_' . $post_id;
        if (!empty($_COOKIE[$cookie_name])) {
            wp_send_json_success(array('skipped' => true));
        }

        $views = (int) get_post_meta($post_id, 'wm_views', true);
        $views++;
        update_post_meta($post_id, 'wm_views', $views);

        $daily_key = wp_date('Y-m-d');
        $daily_views = get_post_meta($post_id, 'wm_views_daily', true);
        if (!is_array($daily_views)) {
            $daily_views = array();
        }
        $daily_views[$daily_key] = isset($daily_views[$daily_key]) ? ((int) $daily_views[$daily_key] + 1) : 1;
        update_post_meta($post_id, 'wm_views_daily', $daily_views);

        if (!headers_sent()) {
            setcookie($cookie_name, '1', time() + DAY_IN_SECONDS, COOKIEPATH ? COOKIEPATH : '/', COOKIE_DOMAIN);
        }

        wp_send_json_success(array('counted' => true));
    }

    public static function track_feria_view_ajax() {
        $nonce = isset($_POST['nonce']) ? sanitize_text_field(wp_unslash($_POST['nonce'])) : '';
        if (!wp_verify_nonce($nonce, 'wm_track_feria')) {
            wp_send_json_error(array('message' => 'invalid_nonce'), 403);
        }

        $post_id = isset($_POST['post_id']) ? (int) $_POST['post_id'] : 0;
        if (!$post_id || 'feria_boda' !== get_post_type($post_id)) {
            wp_send_json_error(array('message' => 'invalid_post'), 400);
        }

        $cookie_name = 'wm_feria_view_' . $post_id;
        if (!empty($_COOKIE[$cookie_name])) {
            wp_send_json_success(array('skipped' => true));
        }

        self::increment_feria_metric($post_id, 'wm_feria_views', 'wm_feria_views_daily');

        if (!headers_sent()) {
            setcookie($cookie_name, '1', time() + DAY_IN_SECONDS, COOKIEPATH ? COOKIEPATH : '/', COOKIE_DOMAIN);
        }

        wp_send_json_success(array('counted' => true));
    }

    public static function track_feria_click_ajax() {
        $nonce = isset($_POST['nonce']) ? sanitize_text_field(wp_unslash($_POST['nonce'])) : '';
        if (!wp_verify_nonce($nonce, 'wm_track_feria')) {
            wp_send_json_error(array('message' => 'invalid_nonce'), 403);
        }

        $post_id = isset($_POST['post_id']) ? (int) $_POST['post_id'] : 0;
        if (!$post_id) {
            $target_url = isset($_POST['target_url']) ? esc_url_raw(wp_unslash($_POST['target_url'])) : '';
            if (!empty($target_url)) {
                $post_id = (int) url_to_postid($target_url);
            }
        }

        if (!$post_id || 'feria_boda' !== get_post_type($post_id)) {
            wp_send_json_error(array('message' => 'invalid_post'), 400);
        }

        $click_type = isset($_POST['click_type']) ? sanitize_key(wp_unslash($_POST['click_type'])) : 'post';

        if ('registro' === $click_type) {
            self::increment_feria_metric($post_id, 'wm_feria_clicks_registro', 'wm_feria_clicks_registro_daily');
        } else {
            self::increment_feria_metric($post_id, 'wm_feria_clicks_post', 'wm_feria_clicks_post_daily');
        }

        wp_send_json_success(array('counted' => true));
    }

    private static function increment_feria_metric($post_id, $total_key, $daily_key) {
        $total = (int) get_post_meta($post_id, $total_key, true);
        $total++;
        update_post_meta($post_id, $total_key, $total);

        $date_key = wp_date('Y-m-d');
        $daily = get_post_meta($post_id, $daily_key, true);
        if (!is_array($daily)) {
            $daily = array();
        }

        $daily[$date_key] = isset($daily[$date_key]) ? ((int) $daily[$date_key] + 1) : 1;
        update_post_meta($post_id, $daily_key, $daily);
    }
}
