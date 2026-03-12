<?php

if (!defined('ABSPATH')) {
    exit;
}

class Wedding_Marketplace_Helpers {
    public static function get_plugin_option($key, $default = '') {
        $value = get_option($key, $default);
        return $value;
    }

    public static function set_plugin_option($key, $value) {
        update_option($key, $value);
    }

    public static function maybe_create_page($slug, $title, $content = '') {
        $existing = get_page_by_path($slug);
        if ($existing) {
            return (int) $existing->ID;
        }

        $page_id = wp_insert_post(array(
            'post_title'   => $title,
            'post_name'    => $slug,
            'post_content' => $content,
            'post_status'  => 'publish',
            'post_type'    => 'page',
        ));

        return (int) $page_id;
    }

    public static function delete_page_by_id($page_id) {
        if ($page_id) {
            wp_delete_post((int) $page_id, true);
        }
    }

    public static function get_proveedor_post_id_for_user($user_id) {
        $posts = get_posts(array(
            'post_type'      => 'proveedor',
            'posts_per_page' => 1,
            'author'         => (int) $user_id,
            'post_status'    => array('publish', 'draft', 'pending', 'private'),
            'fields'         => 'ids',
        ));

        if (!empty($posts)) {
            return (int) $posts[0];
        }

        $meta_posts = get_posts(array(
            'post_type'      => 'proveedor',
            'posts_per_page' => 1,
            'post_status'    => array('publish', 'draft', 'pending', 'private'),
            'meta_key'       => 'wm_proveedor_user_id',
            'meta_value'     => (int) $user_id,
            'fields'         => 'ids',
        ));

        if (!empty($meta_posts)) {
            return (int) $meta_posts[0];
        }

        return 0;
    }

    public static function get_feria_post_id_for_user($user_id) {
        $posts = get_posts(array(
            'post_type'      => 'feria_boda',
            'posts_per_page' => 1,
            'author'         => (int) $user_id,
            'post_status'    => array('publish', 'draft', 'pending', 'private'),
            'fields'         => 'ids',
        ));

        if (!empty($posts)) {
            return (int) $posts[0];
        }

        $meta_posts = get_posts(array(
            'post_type'      => 'feria_boda',
            'posts_per_page' => 1,
            'post_status'    => array('publish', 'draft', 'pending', 'private'),
            'meta_key'       => 'wm_feria_user_id',
            'meta_value'     => (int) $user_id,
            'fields'         => 'ids',
        ));

        if (!empty($meta_posts)) {
            return (int) $meta_posts[0];
        }

        return 0;
    }
}
