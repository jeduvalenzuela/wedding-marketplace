<?php

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

if (!defined('ABSPATH')) {
    exit;
}

class WM_Widget_Proveedor_Gallery extends Widget_Base {
    public function get_name() {
        return 'wm_proveedor_gallery';
    }

    public function get_title() {
        return __('Galería Proveedor', 'wedding-marketplace');
    }

    public function get_icon() {
        return 'eicon-gallery-grid';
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
            'columns',
            array(
                'label' => __('Columnas', 'wedding-marketplace'),
                'type' => Controls_Manager::NUMBER,
                'default' => 3,
                'min' => 2,
                'max' => 6,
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

        if (!function_exists('get_field')) {
            echo '<p>' . esc_html__('ACF no está disponible.', 'wedding-marketplace') . '</p>';
            return;
        }

        $gallery = get_field('galeria_fotos', $post_id);
        if (empty($gallery) || !is_array($gallery)) {
            echo '<p>' . esc_html__('No hay imágenes en la galería.', 'wedding-marketplace') . '</p>';
            return;
        }

        $columns = max(2, min(6, (int) $settings['columns']));
        $column_style = 'grid-template-columns: repeat(' . $columns . ', 1fr);';

        echo '<div class="wm-proveedor-gallery" style="' . esc_attr($column_style) . '">';
        foreach ($gallery as $image_id) {
            $url = wp_get_attachment_image_url($image_id, 'large');
            if (!$url) {
                continue;
            }
            echo '<a class="wm-proveedor-gallery__item" href="' . esc_url($url) . '">';
            echo wp_get_attachment_image($image_id, 'medium');
            echo '</a>';
        }
        echo '</div>';
    }
}
