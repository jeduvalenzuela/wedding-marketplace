<?php

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

if (!defined('ABSPATH')) {
    exit;
}

class WM_Widget_Proveedor_Map extends Widget_Base {
    public function get_name() {
        return 'wm_proveedor_map';
    }

    public function get_title() {
        return __('Mapa Proveedor', 'wedding-marketplace');
    }

    public function get_icon() {
        return 'eicon-google-maps';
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
            'height',
            array(
                'label' => __('Altura (px)', 'wedding-marketplace'),
                'type' => Controls_Manager::NUMBER,
                'default' => 320,
                'min' => 120,
                'max' => 800,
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

        $map = get_field('mapa', $post_id);
        if (empty($map) || empty($map['lat']) || empty($map['lng'])) {
            echo '<p>' . esc_html__('Ubicación no disponible.', 'wedding-marketplace') . '</p>';
            return;
        }

        $height = max(120, (int) $settings['height']);
        $lat = (float) $map['lat'];
        $lng = (float) $map['lng'];
        $address = !empty($map['address']) ? $map['address'] : '';
        $maps_url = sprintf('https://www.google.com/maps?q=%s,%s', $lat, $lng);

        echo '<div class="wm-proveedor-map" style="height:' . esc_attr($height) . 'px">';
        echo '<a class="wm-proveedor-map__link" href="' . esc_url($maps_url) . '" target="_blank" rel="noopener">';
        echo esc_html__('Ver en Google Maps', 'wedding-marketplace');
        echo '</a>';
        if ($address) {
            echo '<div class="wm-proveedor-map__address">' . esc_html($address) . '</div>';
        }
        echo '</div>';
    }
}
