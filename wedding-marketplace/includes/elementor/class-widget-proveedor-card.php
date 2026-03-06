<?php

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

if (!defined('ABSPATH')) {
    exit;
}

class WM_Widget_Proveedor_Card extends Widget_Base {
    public function get_name() {
        return 'wm_proveedor_card';
    }

    public function get_title() {
        return __('Ficha Proveedor', 'wedding-marketplace');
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
            'proveedor_id',
            array(
                'label' => __('ID del proveedor', 'wedding-marketplace'),
                'type' => Controls_Manager::NUMBER,
                'default' => 0,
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
            'show_button',
            array(
                'label' => __('Mostrar botón', 'wedding-marketplace'),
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
                'condition' => array('show_button' => 'yes'),
            )
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $post_id = (int) $settings['proveedor_id'];

        if (!$post_id) {
            $post_id = get_the_ID();
        }

        if (!$post_id || 'proveedor' !== get_post_type($post_id)) {
            echo '<p>' . esc_html__('Proveedor no válido.', 'wedding-marketplace') . '</p>';
            return;
        }

        $title = get_the_title($post_id);
        $link = get_permalink($post_id);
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

        if ('yes' === $settings['show_button']) {
            echo '<a class="wm-proveedor-card__button" href="' . esc_url($link) . '">' . esc_html($settings['button_text']) . '</a>';
        }

        echo '</div>';
    }
}
