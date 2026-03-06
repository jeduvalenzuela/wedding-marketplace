<?php

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Border;

if (!defined('ABSPATH')) {
    exit;
}

class WM_Widget_Usuario_Menu extends Widget_Base {
    public function get_name() {
        return 'wm_usuario_menu';
    }

    public function get_title() {
        return __('Menú Usuario', 'wedding-marketplace');
    }

    public function get_icon() {
        return 'eicon-user-circle-o';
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
            'login_text',
            array(
                'label' => __('Texto invitado', 'wedding-marketplace'),
                'type' => Controls_Manager::TEXT,
                'default' => __('Mi cuenta', 'wedding-marketplace'),
            )
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_style_trigger',
            array(
                'label' => __('Estilos botón', 'wedding-marketplace'),
                'tab' => Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'trigger_text_color',
            array(
                'label' => __('Color de texto', 'wedding-marketplace'),
                'type' => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .wm-user-menu__button, {{WRAPPER}} .wm-user-menu__link, {{WRAPPER}} .wm-user-menu__name' => 'color: {{VALUE}};'
                ),
            )
        );

        $this->add_control(
            'trigger_bg_color',
            array(
                'label' => __('Fondo', 'wedding-marketplace'),
                'type' => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .wm-user-menu__button, {{WRAPPER}} .wm-user-menu__link' => 'background-color: {{VALUE}};'
                ),
            )
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            array(
                'name' => 'trigger_typography',
                'selector' => '{{WRAPPER}} .wm-user-menu__button, {{WRAPPER}} .wm-user-menu__link',
            )
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            array(
                'name' => 'trigger_border',
                'selector' => '{{WRAPPER}} .wm-user-menu__button, {{WRAPPER}} .wm-user-menu__link',
            )
        );

        $this->add_control(
            'trigger_border_radius',
            array(
                'label' => __('Radio de borde', 'wedding-marketplace'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => array('px', '%'),
                'selectors' => array(
                    '{{WRAPPER}} .wm-user-menu__button, {{WRAPPER}} .wm-user-menu__link' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
                ),
            )
        );

        $this->add_control(
            'trigger_padding',
            array(
                'label' => __('Padding', 'wedding-marketplace'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => array('px', 'em', '%'),
                'selectors' => array(
                    '{{WRAPPER}} .wm-user-menu__button, {{WRAPPER}} .wm-user-menu__link' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
                ),
            )
        );

        $this->add_responsive_control(
            'trigger_gap',
            array(
                'label' => __('Separación avatar/texto', 'wedding-marketplace'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => array('px'),
                'range' => array(
                    'px' => array('min' => 0, 'max' => 40),
                ),
                'selectors' => array(
                    '{{WRAPPER}} .wm-user-menu' => '--wm-user-menu-gap: {{SIZE}}{{UNIT}};'
                ),
            )
        );

        $this->add_control(
            'trigger_hover_text_color',
            array(
                'label' => __('Color texto hover', 'wedding-marketplace'),
                'type' => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .wm-user-menu__button:hover, {{WRAPPER}} .wm-user-menu__link:hover, {{WRAPPER}} .wm-user-menu__button:hover .wm-user-menu__name, {{WRAPPER}} .wm-user-menu__link:hover .wm-user-menu__name' => 'color: {{VALUE}};'
                ),
            )
        );

        $this->add_control(
            'trigger_hover_bg_color',
            array(
                'label' => __('Fondo hover', 'wedding-marketplace'),
                'type' => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .wm-user-menu__button:hover, {{WRAPPER}} .wm-user-menu__link:hover' => 'background-color: {{VALUE}};'
                ),
            )
        );

        $this->add_responsive_control(
            'avatar_size',
            array(
                'label' => __('Tamaño avatar', 'wedding-marketplace'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => array('px'),
                'range' => array(
                    'px' => array('min' => 16, 'max' => 80),
                ),
                'selectors' => array(
                    '{{WRAPPER}} .wm-user-menu__avatar' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};'
                ),
            )
        );

        $this->add_control(
            'avatar_radius',
            array(
                'label' => __('Radio avatar', 'wedding-marketplace'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => array('px', '%'),
                'selectors' => array(
                    '{{WRAPPER}} .wm-user-menu__avatar' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
                ),
            )
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_style_dropdown',
            array(
                'label' => __('Estilos dropdown', 'wedding-marketplace'),
                'tab' => Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'dropdown_bg_color',
            array(
                'label' => __('Fondo dropdown', 'wedding-marketplace'),
                'type' => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .wm-user-menu__dropdown' => 'background-color: {{VALUE}};'
                ),
            )
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            array(
                'name' => 'dropdown_border',
                'selector' => '{{WRAPPER}} .wm-user-menu__dropdown',
            )
        );

        $this->add_control(
            'dropdown_radius',
            array(
                'label' => __('Radio dropdown', 'wedding-marketplace'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => array('px', '%'),
                'selectors' => array(
                    '{{WRAPPER}} .wm-user-menu__dropdown' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
                ),
            )
        );

        $this->add_control(
            'dropdown_text_color',
            array(
                'label' => __('Color texto', 'wedding-marketplace'),
                'type' => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .wm-user-menu__dropdown a' => 'color: {{VALUE}};'
                ),
            )
        );

        $this->add_control(
            'dropdown_hover_bg',
            array(
                'label' => __('Fondo hover', 'wedding-marketplace'),
                'type' => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .wm-user-menu__dropdown a:hover' => 'background-color: {{VALUE}};'
                ),
            )
        );

        $this->add_control(
            'dropdown_hover_text',
            array(
                'label' => __('Color texto hover', 'wedding-marketplace'),
                'type' => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .wm-user-menu__dropdown a:hover' => 'color: {{VALUE}};'
                ),
            )
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            array(
                'name' => 'dropdown_typography',
                'selector' => '{{WRAPPER}} .wm-user-menu__dropdown a',
            )
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $login_text = !empty($settings['login_text']) ? $settings['login_text'] : __('Mi cuenta', 'wedding-marketplace');

        if (!is_user_logged_in() || !current_user_can('usuario_pareja')) {
            $login_url = home_url('/login-usuarios/');
            echo '<div class="wm-user-menu wm-user-menu--guest">';
            echo '<a class="wm-user-menu__link" href="' . esc_url($login_url) . '">';
            echo '<span class="wm-user-menu__icon" aria-hidden="true">';
            echo '<svg viewBox="0 0 24 24" role="img" aria-hidden="true"><path d="M12 12a4 4 0 1 0-4-4 4 4 0 0 0 4 4zm0 2c-4 0-8 2-8 4v2h16v-2c0-2-4-4-8-4z"/></svg>';
            echo '</span>';
            echo '<span class="wm-user-menu__name">' . esc_html($login_text) . '</span>';
            echo '</a>';
            echo '</div>';
            return;
        }

        $user_id = get_current_user_id();
        $user = wp_get_current_user();
        $name = $user ? $user->display_name : '';
        $avatar = get_avatar($user_id, 32, '', esc_attr($name), array('class' => 'wm-user-menu__avatar'));
        $account_url = home_url('/mi-cuenta/');
        $logout_url = wp_logout_url(home_url('/'));

        echo '<div class="wm-user-menu">';
        echo '<button type="button" class="wm-user-menu__button" aria-haspopup="true">';
        echo $avatar;
        echo '<span class="wm-user-menu__name">' . esc_html($name) . '</span>';
        echo '</button>';
        echo '<div class="wm-user-menu__dropdown">';
        echo '<a href="' . esc_url($account_url) . '">' . esc_html__('Mi cuenta', 'wedding-marketplace') . '</a>';
        echo '<a href="' . esc_url($logout_url) . '">' . esc_html__('Cerrar sesión', 'wedding-marketplace') . '</a>';
        echo '</div>';
        echo '</div>';
    }
}
