<?php

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

if (!defined('ABSPATH')) {
    exit;
}

class WM_Widget_Proveedor_Grid extends Widget_Base {
    public function get_name() {
        return 'wm_proveedor_grid';
    }

    public function get_title() {
        return __('Grid Proveedores', 'wedding-marketplace');
    }

    public function get_icon() {
        return 'eicon-posts-grid';
    }

    public function get_categories() {
        return array('wedding-marketplace');
    }

    protected function register_controls() {
        $this->start_controls_section(
            'section_content',
            array(
                'label' => __('Contenido', 'wedding-marketplace'),
            )
        );

        $this->add_control(
            'posts_per_page',
            array(
                'label' => __('Proveedores a mostrar', 'wedding-marketplace'),
                'type' => Controls_Manager::NUMBER,
                'default' => 6,
                'min' => 1,
                'max' => 50,
            )
        );

        $this->add_control(
            'categoria',
            array(
                'label' => __('Slug categoría', 'wedding-marketplace'),
                'type' => Controls_Manager::TEXT,
                'default' => '',
            )
        );

        $this->add_control(
            'ciudad',
            array(
                'label' => __('Slug ciudad', 'wedding-marketplace'),
                'type' => Controls_Manager::TEXT,
                'default' => '',
            )
        );

        $this->add_control(
            'servicio',
            array(
                'label' => __('Slug servicio', 'wedding-marketplace'),
                'type' => Controls_Manager::TEXT,
                'default' => '',
            )
        );

        $this->add_control(
            'columns',
            array(
                'label' => __('Columnas', 'wedding-marketplace'),
                'type' => Controls_Manager::NUMBER,
                'default' => 3,
                'min' => 2,
                'max' => 6,
            )
        );

        $this->add_control(
            'show_image',
            array(
                'label' => __('Mostrar imagen', 'wedding-marketplace'),
                'type' => Controls_Manager::SWITCHER,
                'default' => 'yes',
            )
        );

        $this->add_control(
            'show_category',
            array(
                'label' => __('Mostrar categoría', 'wedding-marketplace'),
                'type' => Controls_Manager::SWITCHER,
                'default' => 'yes',
            )
        );

        $this->add_control(
            'button_text',
            array(
                'label' => __('Texto del botón', 'wedding-marketplace'),
                'type' => Controls_Manager::TEXT,
                'default' => __('Ver perfil', 'wedding-marketplace'),
            )
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $tax_query = array();

        if (!empty($settings['categoria'])) {
            $tax_query[] = array(
                'taxonomy' => 'categoria_proveedor',
                'field' => 'slug',
                'terms' => sanitize_title($settings['categoria']),
            );
        }

        if (!empty($settings['ciudad'])) {
            $tax_query[] = array(
                'taxonomy' => 'ciudad_proveedor',
                'field' => 'slug',
                'terms' => sanitize_title($settings['ciudad']),
            );
        }

        if (!empty($settings['servicio'])) {
            $tax_query[] = array(
                'taxonomy' => 'servicios_proveedor',
                'field' => 'slug',
                'terms' => sanitize_title($settings['servicio']),
            );
        }

        $args = array(
            'post_type' => 'proveedor',
            'posts_per_page' => (int) $settings['posts_per_page'],
            'post_status' => 'publish',
        );

        if (!empty($tax_query)) {
            $args['tax_query'] = $tax_query;
        }

        $query = new WP_Query($args);
        $columns = max(2, min(6, (int) $settings['columns']));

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

                if ('yes' === $settings['show_image'] && $image) {
                    echo '<a href="' . esc_url($link) . '" class="wm-proveedor-card__image">';
                    echo '<img src="' . esc_url($image) . '" alt="' . esc_attr($title) . '">';
                    echo '</a>';
                }

                echo '<h3 class="wm-proveedor-card__title"><a href="' . esc_url($link) . '">' . esc_html($title) . '</a></h3>';

                if ('yes' === $settings['show_category'] && $category) {
                    echo '<div class="wm-proveedor-card__category">' . esc_html($category) . '</div>';
                }

                if (!empty($settings['button_text'])) {
                    echo '<a class="wm-proveedor-card__button" href="' . esc_url($link) . '">' . esc_html($settings['button_text']) . '</a>';
                }

                echo '</div>';
            }
        } else {
            echo '<p>' . esc_html__('No se encontraron proveedores.', 'wedding-marketplace') . '</p>';
        }

        echo '</div>';
        wp_reset_postdata();
    }
}
