<?php

if (!defined('ABSPATH')) {
    exit;
}

class Wedding_Marketplace_Shortcodes {
    public static function init() {
        add_shortcode('proveedor_grid', array(__CLASS__, 'proveedor_grid'));
        add_shortcode('proveedor_likes', array(__CLASS__, 'proveedor_likes'));
    }

    public static function proveedor_grid($atts = array()) {
        $atts = shortcode_atts(array(
            'categoria' => '',
            'ciudad' => '',
            'servicio' => '',
            'posts_per_page' => 9,
            'columns' => 3,
            'show_filters' => 'yes',
        ), $atts, 'proveedor_grid');

        $current_categoria = isset($_GET['wm_categoria']) ? sanitize_title(wp_unslash($_GET['wm_categoria'])) : '';
        $current_ciudad = isset($_GET['wm_ciudad']) ? sanitize_title(wp_unslash($_GET['wm_ciudad'])) : '';
        $current_servicio = isset($_GET['wm_servicio']) ? sanitize_title(wp_unslash($_GET['wm_servicio'])) : '';
        $current_search = isset($_GET['wm_search']) ? sanitize_text_field(wp_unslash($_GET['wm_search'])) : '';

        $tax_query = array();

        $categoria = $current_categoria ?: sanitize_title($atts['categoria']);
        $ciudad = $current_ciudad ?: sanitize_title($atts['ciudad']);
        $servicio = $current_servicio ?: sanitize_title($atts['servicio']);

        if (!empty($categoria)) {
            $tax_query[] = array(
                'taxonomy' => 'categoria_proveedor',
                'field' => 'slug',
                'terms' => $categoria,
            );
        }

        if (!empty($ciudad)) {
            $tax_query[] = array(
                'taxonomy' => 'ciudad_proveedor',
                'field' => 'slug',
                'terms' => $ciudad,
            );
        }

        if (!empty($servicio)) {
            $tax_query[] = array(
                'taxonomy' => 'servicios_proveedor',
                'field' => 'slug',
                'terms' => $servicio,
            );
        }

        $args = array(
            'post_type' => 'proveedor',
            'posts_per_page' => (int) $atts['posts_per_page'],
            'post_status' => 'publish',
            's' => $current_search,
        );

        if (!empty($tax_query)) {
            $args['tax_query'] = $tax_query;
        }

        $query = new WP_Query($args);
        $columns = max(2, min(6, (int) $atts['columns']));

        ob_start();

        if ('yes' === $atts['show_filters']) {
            self::render_filters($current_categoria, $current_ciudad, $current_servicio, $current_search);
        }

        echo '<div class="wm-proveedor-grid" style="grid-template-columns: repeat(' . esc_attr($columns) . ', 1fr);">';

        if ($query->have_posts()) {
            while ($query->have_posts()) {
                $query->the_post();
                $post_id = get_the_ID();
                $title = get_the_title();
                $link = get_permalink();
                $image = get_the_post_thumbnail_url($post_id, 'medium');
                $terms = get_the_terms($post_id, 'categoria_proveedor');
                $category = (!is_wp_error($terms) && !empty($terms)) ? $terms[0]->name : '';

                echo '<div class="wm-proveedor-card">';

                if ($image) {
                    echo '<a href="' . esc_url($link) . '" class="wm-proveedor-card__image">';
                    echo '<img src="' . esc_url($image) . '" alt="' . esc_attr($title) . '">';
                    echo '</a>';
                }

                echo '<h3 class="wm-proveedor-card__title"><a href="' . esc_url($link) . '">' . esc_html($title) . '</a></h3>';

                if ($category) {
                    echo '<div class="wm-proveedor-card__category">' . esc_html($category) . '</div>';
                }

                echo '<a class="wm-proveedor-card__button" href="' . esc_url($link) . '">' . esc_html__('Ver perfil', 'wedding-marketplace') . '</a>';
                echo '</div>';
            }
        } else {
            echo '<p>' . esc_html__('No se encontraron proveedores.', 'wedding-marketplace') . '</p>';
        }

        echo '</div>';
        wp_reset_postdata();

        return ob_get_clean();
    }

    private static function render_filters($categoria, $ciudad, $servicio, $search) {
        $categorias = get_terms(array('taxonomy' => 'categoria_proveedor', 'hide_empty' => true));
        $ciudades = get_terms(array('taxonomy' => 'ciudad_proveedor', 'hide_empty' => true));
        $servicios = get_terms(array('taxonomy' => 'servicios_proveedor', 'hide_empty' => true));

        echo '<form class="wm-proveedor-filters" method="get">';
        echo '<input type="text" name="wm_search" placeholder="' . esc_attr__('Buscar proveedor', 'wedding-marketplace') . '" value="' . esc_attr($search) . '">';

        echo '<select name="wm_categoria">';
        echo '<option value="">' . esc_html__('Todas las categorías', 'wedding-marketplace') . '</option>';
        if (!is_wp_error($categorias)) {
            foreach ($categorias as $term) {
                $selected = selected($categoria, $term->slug, false);
                echo '<option value="' . esc_attr($term->slug) . '" ' . $selected . '>' . esc_html($term->name) . '</option>';
            }
        }
        echo '</select>';

        echo '<select name="wm_ciudad">';
        echo '<option value="">' . esc_html__('Todas las ciudades', 'wedding-marketplace') . '</option>';
        if (!is_wp_error($ciudades)) {
            foreach ($ciudades as $term) {
                $selected = selected($ciudad, $term->slug, false);
                echo '<option value="' . esc_attr($term->slug) . '" ' . $selected . '>' . esc_html($term->name) . '</option>';
            }
        }
        echo '</select>';

        echo '<select name="wm_servicio">';
        echo '<option value="">' . esc_html__('Todos los servicios', 'wedding-marketplace') . '</option>';
        if (!is_wp_error($servicios)) {
            foreach ($servicios as $term) {
                $selected = selected($servicio, $term->slug, false);
                echo '<option value="' . esc_attr($term->slug) . '" ' . $selected . '>' . esc_html($term->name) . '</option>';
            }
        }
        echo '</select>';

        echo '<button type="submit">' . esc_html__('Filtrar', 'wedding-marketplace') . '</button>';
        echo '</form>';
    }

    public static function proveedor_likes($atts = array()) {
        $atts = shortcode_atts(array(
            'user_id' => 'current',
        ), $atts, 'proveedor_likes');

        $user_id = ('current' === $atts['user_id']) ? get_current_user_id() : (int) $atts['user_id'];
        if (!$user_id) {
            return '<p>' . esc_html__('Debes iniciar sesión para ver favoritos.', 'wedding-marketplace') . '</p>';
        }

        $likes = Wedding_Marketplace_Likes::get_user_likes($user_id);
        if (empty($likes)) {
            return '<p>' . esc_html__('Aún no tienes proveedores favoritos.', 'wedding-marketplace') . '</p>';
        }

        $items = '<ul class="wm-favoritos">';
        foreach ($likes as $proveedor_id) {
            $items .= '<li><a href="' . esc_url(get_permalink($proveedor_id)) . '">' . esc_html(get_the_title($proveedor_id)) . '</a></li>';
        }
        $items .= '</ul>';

        return $items;
    }
}
