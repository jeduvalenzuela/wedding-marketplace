<?php

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;

if (!defined('ABSPATH')) {
    exit;
}

class WM_Widget_Proveedor_Like extends Widget_Base {
    public function get_name() {
        return 'wm_proveedor_like';
    }

    public function get_title() {
        return __('Botón Me gusta', 'wedding-marketplace');
    }

    public function get_icon() {
        return 'eicon-heart';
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
            'label',
            array(
                'label' => __('Texto del botón', 'wedding-marketplace'),
                'type' => Controls_Manager::TEXT,
                'default' => __('Me gusta', 'wedding-marketplace'),
            )
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_style_button',
            array(
                'label' => __('Botón', 'wedding-marketplace'),
                'tab' => Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'button_text_color',
            array(
                'label' => __('Color', 'wedding-marketplace'),
                'type' => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .wm-like-button' => 'color: {{VALUE}};',
                ),
            )
        );

        $this->add_control(
            'button_font_size',
            array(
                'label' => __('Tamaño', 'wedding-marketplace'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => array('px', 'em', 'rem'),
                'range' => array(
                    'px' => array(
                        'min' => 8,
                        'max' => 64,
                    ),
                ),
                'selectors' => array(
                    '{{WRAPPER}} .wm-like-button' => 'font-size: {{SIZE}}{{UNIT}};',
                ),
            )
        );

        $this->add_control(
            'button_background_color',
            array(
                'label' => __('Color de fondo', 'wedding-marketplace'),
                'type' => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .wm-like-button' => 'background-color: {{VALUE}};',
                ),
            )
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            array(
                'name' => 'button_border',
                'selector' => '{{WRAPPER}} .wm-like-button',
            )
        );

        $this->add_control(
            'button_border_radius',
            array(
                'label' => __('Border Radius', 'wedding-marketplace'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => array('px', '%', 'em'),
                'selectors' => array(
                    '{{WRAPPER}} .wm-like-button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ),
            )
        );

        $this->add_control(
            'button_margin',
            array(
                'label' => __('Margin', 'wedding-marketplace'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => array('px', '%', 'em'),
                'selectors' => array(
                    '{{WRAPPER}} .wm-like-button' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ),
            )
        );

        $this->add_control(
            'button_padding',
            array(
                'label' => __('Padding', 'wedding-marketplace'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => array('px', '%', 'em'),
                'selectors' => array(
                    '{{WRAPPER}} .wm-like-button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ),
            )
        );

        $this->add_control(
            'button_hover_heading',
            array(
                'label' => __('Hover', 'wedding-marketplace'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            )
        );

        $this->add_control(
            'button_hover_text_color',
            array(
                'label' => __('Color (Hover)', 'wedding-marketplace'),
                'type' => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .wm-like-button:hover' => 'color: {{VALUE}};',
                ),
            )
        );

        $this->add_control(
            'button_hover_background_color',
            array(
                'label' => __('Fondo (Hover)', 'wedding-marketplace'),
                'type' => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .wm-like-button:hover' => 'background-color: {{VALUE}};',
                ),
            )
        );

        $this->add_control(
            'button_hover_border_color',
            array(
                'label' => __('Borde (Hover)', 'wedding-marketplace'),
                'type' => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .wm-like-button:hover' => 'border-color: {{VALUE}};',
                ),
            )
        );

        $this->add_control(
            'button_active_heading',
            array(
                'label' => __('Active (Con Like)', 'wedding-marketplace'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            )
        );

        $this->add_control(
            'button_active_text_color',
            array(
                'label' => __('Color (Active)', 'wedding-marketplace'),
                'type' => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .wm-like-button.liked, {{WRAPPER}} .wm-like-button.liked:hover' => 'color: {{VALUE}};',
                ),
            )
        );

        $this->add_control(
            'button_active_background_color',
            array(
                'label' => __('Fondo (Active)', 'wedding-marketplace'),
                'type' => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .wm-like-button.liked, {{WRAPPER}} .wm-like-button.liked:hover' => 'background-color: {{VALUE}};',
                ),
            )
        );

        $this->add_control(
            'button_active_border_color',
            array(
                'label' => __('Borde (Active)', 'wedding-marketplace'),
                'type' => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .wm-like-button.liked, {{WRAPPER}} .wm-like-button.liked:hover' => 'border-color: {{VALUE}};',
                ),
            )
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_style_icon',
            array(
                'label' => __('Ícono', 'wedding-marketplace'),
                'tab' => Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'icon_color',
            array(
                'label' => __('Color del ícono', 'wedding-marketplace'),
                'type' => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .wm-like-button .wm-like-icon' => 'color: {{VALUE}};',
                ),
            )
        );

        $this->add_control(
            'icon_size',
            array(
                'label' => __('Tamaño del ícono', 'wedding-marketplace'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => array('px', 'em', 'rem'),
                'range' => array(
                    'px' => array(
                        'min' => 8,
                        'max' => 96,
                    ),
                ),
                'selectors' => array(
                    '{{WRAPPER}} .wm-like-button .wm-like-icon' => 'font-size: {{SIZE}}{{UNIT}};',
                ),
            )
        );

        $this->add_control(
            'icon_hover_heading',
            array(
                'label' => __('Hover', 'wedding-marketplace'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            )
        );

        $this->add_control(
            'icon_hover_color',
            array(
                'label' => __('Color del ícono (Hover)', 'wedding-marketplace'),
                'type' => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .wm-like-button:hover .wm-like-icon' => 'color: {{VALUE}};',
                ),
            )
        );

        $this->add_control(
            'icon_active_heading',
            array(
                'label' => __('Active (Con Like)', 'wedding-marketplace'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            )
        );

        $this->add_control(
            'icon_active_color',
            array(
                'label' => __('Color del ícono (Active)', 'wedding-marketplace'),
                'type' => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .wm-like-button.liked .wm-like-icon, {{WRAPPER}} .wm-like-button.liked:hover .wm-like-icon' => 'color: {{VALUE}};',
                ),
            )
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_style_subindex',
            array(
                'label' => __('Subíndice', 'wedding-marketplace'),
                'tab' => Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'subindex_text_color',
            array(
                'label' => __('Color de texto', 'wedding-marketplace'),
                'type' => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .wm-like-button .count' => 'color: {{VALUE}};',
                ),
            )
        );

        $this->add_control(
            'subindex_font_size',
            array(
                'label' => __('Tamaño', 'wedding-marketplace'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => array('px', 'em', 'rem'),
                'range' => array(
                    'px' => array(
                        'min' => 8,
                        'max' => 48,
                    ),
                ),
                'selectors' => array(
                    '{{WRAPPER}} .wm-like-button .count' => 'font-size: {{SIZE}}{{UNIT}};',
                ),
            )
        );

        $this->add_control(
            'subindex_background_color',
            array(
                'label' => __('Color de fondo', 'wedding-marketplace'),
                'type' => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .wm-like-button .count' => 'background-color: {{VALUE}};',
                ),
            )
        );

        $this->add_control(
            'subindex_border_radius',
            array(
                'label' => __('Border Radius', 'wedding-marketplace'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => array('px', '%', 'em'),
                'selectors' => array(
                    '{{WRAPPER}} .wm-like-button .count' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ),
            )
        );

        $this->add_control(
            'subindex_hover_heading',
            array(
                'label' => __('Hover', 'wedding-marketplace'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            )
        );

        $this->add_control(
            'subindex_hover_text_color',
            array(
                'label' => __('Texto (Hover)', 'wedding-marketplace'),
                'type' => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .wm-like-button:hover .count' => 'color: {{VALUE}};',
                ),
            )
        );

        $this->add_control(
            'subindex_hover_background_color',
            array(
                'label' => __('Fondo (Hover)', 'wedding-marketplace'),
                'type' => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .wm-like-button:hover .count' => 'background-color: {{VALUE}};',
                ),
            )
        );

        $this->add_control(
            'subindex_active_heading',
            array(
                'label' => __('Active (Con Like)', 'wedding-marketplace'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            )
        );

        $this->add_control(
            'subindex_active_text_color',
            array(
                'label' => __('Texto (Active)', 'wedding-marketplace'),
                'type' => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .wm-like-button.liked .count, {{WRAPPER}} .wm-like-button.liked:hover .count' => 'color: {{VALUE}};',
                ),
            )
        );

        $this->add_control(
            'subindex_active_background_color',
            array(
                'label' => __('Fondo (Active)', 'wedding-marketplace'),
                'type' => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .wm-like-button.liked .count, {{WRAPPER}} .wm-like-button.liked:hover .count' => 'background-color: {{VALUE}};',
                ),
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

        echo do_shortcode('[proveedor_like proveedor_id="' . (int) $post_id . '" label="' . esc_attr($settings['label']) . '"]');
    }
}
