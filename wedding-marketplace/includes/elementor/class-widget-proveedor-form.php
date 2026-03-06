<?php

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Border;

if (!defined('ABSPATH')) {
    exit;
}

class WM_Widget_Proveedor_Form extends Widget_Base {
    public function get_name() {
        return 'wm_proveedor_form';
    }

    public function get_title() {
        return __('Formulario Presupuesto', 'wedding-marketplace');
    }

    public function get_icon() {
        return 'eicon-form-horizontal';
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
            'title',
            array(
                'label' => __('Título', 'wedding-marketplace'),
                'type' => Controls_Manager::TEXT,
                'default' => __('Solicitar presupuesto', 'wedding-marketplace'),
            )
        );

        $this->add_control(
            'show_title',
            array(
                'label' => __('Mostrar título', 'wedding-marketplace'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => __('Sí', 'wedding-marketplace'),
                'label_off' => __('No', 'wedding-marketplace'),
                'return_value' => 'yes',
                'default' => 'yes',
            )
        );

        $this->add_control(
            'show_labels',
            array(
                'label' => __('Mostrar etiquetas', 'wedding-marketplace'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => __('Sí', 'wedding-marketplace'),
                'label_off' => __('No', 'wedding-marketplace'),
                'return_value' => 'yes',
                'default' => 'yes',
            )
        );

        $this->add_control(
            'label_name',
            array(
                'label' => __('Etiqueta Nombre', 'wedding-marketplace'),
                'type' => Controls_Manager::TEXT,
                'default' => __('Nombre', 'wedding-marketplace'),
            )
        );

        $this->add_control(
            'label_email',
            array(
                'label' => __('Etiqueta Email', 'wedding-marketplace'),
                'type' => Controls_Manager::TEXT,
                'default' => __('Email', 'wedding-marketplace'),
            )
        );

        $this->add_control(
            'label_phone',
            array(
                'label' => __('Etiqueta Teléfono', 'wedding-marketplace'),
                'type' => Controls_Manager::TEXT,
                'default' => __('Teléfono', 'wedding-marketplace'),
            )
        );

        $this->add_control(
            'label_message',
            array(
                'label' => __('Etiqueta Mensaje', 'wedding-marketplace'),
                'type' => Controls_Manager::TEXT,
                'default' => __('Mensaje', 'wedding-marketplace'),
            )
        );

        $this->add_control(
            'button_text',
            array(
                'label' => __('Texto del botón', 'wedding-marketplace'),
                'type' => Controls_Manager::TEXT,
                'default' => __('Enviar solicitud', 'wedding-marketplace'),
            )
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_style',
            array(
                'label' => __('Estilos', 'wedding-marketplace'),
                'tab' => Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'title_color',
            array(
                'label' => __('Color del título', 'wedding-marketplace'),
                'type' => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .wm-proveedor-form__title' => 'color: {{VALUE}};',
                ),
            )
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            array(
                'name' => 'title_typography',
                'selector' => '{{WRAPPER}} .wm-proveedor-form__title',
            )
        );

        $this->add_control(
            'label_color',
            array(
                'label' => __('Color de etiquetas', 'wedding-marketplace'),
                'type' => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .wm-proveedor-form label' => 'color: {{VALUE}};',
                ),
            )
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            array(
                'name' => 'label_typography',
                'selector' => '{{WRAPPER}} .wm-proveedor-form label',
            )
        );

        $this->add_control(
            'input_text_color',
            array(
                'label' => __('Color de texto (inputs)', 'wedding-marketplace'),
                'type' => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .wm-proveedor-form input, {{WRAPPER}} .wm-proveedor-form textarea' => 'color: {{VALUE}};',
                ),
            )
        );

        $this->add_control(
            'input_bg_color',
            array(
                'label' => __('Fondo (inputs)', 'wedding-marketplace'),
                'type' => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .wm-proveedor-form input, {{WRAPPER}} .wm-proveedor-form textarea' => 'background-color: {{VALUE}};',
                ),
            )
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            array(
                'name' => 'input_typography',
                'selector' => '{{WRAPPER}} .wm-proveedor-form input, {{WRAPPER}} .wm-proveedor-form textarea',
            )
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            array(
                'name' => 'input_border',
                'selector' => '{{WRAPPER}} .wm-proveedor-form input, {{WRAPPER}} .wm-proveedor-form textarea',
            )
        );

        $this->add_control(
            'input_border_radius',
            array(
                'label' => __('Radio de borde (inputs)', 'wedding-marketplace'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => array('px', '%'),
                'selectors' => array(
                    '{{WRAPPER}} .wm-proveedor-form input, {{WRAPPER}} .wm-proveedor-form textarea' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ),
            )
        );

        $this->add_control(
            'input_padding',
            array(
                'label' => __('Padding (inputs)', 'wedding-marketplace'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => array('px', '%', 'em'),
                'selectors' => array(
                    '{{WRAPPER}} .wm-proveedor-form input, {{WRAPPER}} .wm-proveedor-form textarea' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ),
            )
        );

        $this->add_control(
            'field_spacing',
            array(
                'label' => __('Separación entre campos', 'wedding-marketplace'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => array('px'),
                'range' => array(
                    'px' => array(
                        'min' => 0,
                        'max' => 40,
                    ),
                ),
                'selectors' => array(
                    '{{WRAPPER}} .wm-proveedor-form__field' => 'margin-bottom: {{SIZE}}{{UNIT}};',
                ),
            )
        );

        $this->add_control(
            'button_text_color',
            array(
                'label' => __('Color del botón', 'wedding-marketplace'),
                'type' => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .wm-proveedor-form__button' => 'color: {{VALUE}};',
                ),
            )
        );

        $this->add_control(
            'button_bg_color',
            array(
                'label' => __('Fondo del botón', 'wedding-marketplace'),
                'type' => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .wm-proveedor-form__button' => 'background-color: {{VALUE}};',
                ),
            )
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            array(
                'name' => 'button_typography',
                'selector' => '{{WRAPPER}} .wm-proveedor-form__button',
            )
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            array(
                'name' => 'button_border',
                'selector' => '{{WRAPPER}} .wm-proveedor-form__button',
            )
        );

        $this->add_control(
            'button_border_radius',
            array(
                'label' => __('Radio de borde (botón)', 'wedding-marketplace'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => array('px', '%'),
                'selectors' => array(
                    '{{WRAPPER}} .wm-proveedor-form__button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ),
            )
        );

        $this->add_control(
            'button_padding',
            array(
                'label' => __('Padding (botón)', 'wedding-marketplace'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => array('px', '%', 'em'),
                'selectors' => array(
                    '{{WRAPPER}} .wm-proveedor-form__button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ),
            )
        );

        $this->start_controls_tabs('button_tabs');

        $this->start_controls_tab(
            'button_tab_hover',
            array(
                'label' => __('Hover', 'wedding-marketplace'),
            )
        );

        $this->add_control(
            'button_hover_text_color',
            array(
                'label' => __('Color hover', 'wedding-marketplace'),
                'type' => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .wm-proveedor-form__button:hover' => 'color: {{VALUE}};',
                ),
            )
        );

        $this->add_control(
            'button_hover_bg_color',
            array(
                'label' => __('Fondo hover', 'wedding-marketplace'),
                'type' => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .wm-proveedor-form__button:hover' => 'background-color: {{VALUE}};',
                ),
            )
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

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

        $status = isset($_GET['wm_contact_status']) ? sanitize_text_field(wp_unslash($_GET['wm_contact_status'])) : '';

        if ('success' === $status) {
            echo '<p class="wm-form-message success">' . esc_html__('Solicitud enviada correctamente.', 'wedding-marketplace') . '</p>';
        } elseif ('error' === $status) {
            echo '<p class="wm-form-message error">' . esc_html__('No se pudo enviar la solicitud. Revisa los campos.', 'wedding-marketplace') . '</p>';
        } elseif ('rate_limited' === $status) {
            echo '<p class="wm-form-message error">' . esc_html__('Has alcanzado el límite de envíos. Intenta más tarde.', 'wedding-marketplace') . '</p>';
        } elseif ('closed' === $status) {
            echo '<p class="wm-form-message error">' . esc_html__('Este proveedor no acepta presupuestos en este momento.', 'wedding-marketplace') . '</p>';
        } elseif ('login_required' === $status) {
            echo '<p class="wm-form-message error">' . esc_html__('Debes iniciar sesión para contactar al proveedor.', 'wedding-marketplace') . '</p>';
        }

        if (!is_user_logged_in()) {
            $login_url = home_url('/login-usuarios/');
            $register_url = home_url('/registro-usuarios/');
            echo '<div class="wm-proveedor-form__banner">';
            echo '<p>' . esc_html__('Para contactar a este proveedor debes iniciar sesión o suscribirte.', 'wedding-marketplace') . '</p>';
            echo '<div class="wm-proveedor-form__banner-actions">';
            echo '<a class="wm-proveedor-form__banner-button" href="' . esc_url($login_url) . '">' . esc_html__('Iniciar sesión', 'wedding-marketplace') . '</a>';
            echo '<a class="wm-proveedor-form__banner-button is-outline" href="' . esc_url($register_url) . '">' . esc_html__('Registrarme', 'wedding-marketplace') . '</a>';
            echo '</div>';
            echo '</div>';
            return;
        }

        $show_title = isset($settings['show_title']) && 'yes' === $settings['show_title'];
        $show_labels = !isset($settings['show_labels']) || 'yes' === $settings['show_labels'];
        $label_name = !empty($settings['label_name']) ? $settings['label_name'] : __('Nombre', 'wedding-marketplace');
        $label_email = !empty($settings['label_email']) ? $settings['label_email'] : __('Email', 'wedding-marketplace');
        $label_message = !empty($settings['label_message']) ? $settings['label_message'] : __('Mensaje', 'wedding-marketplace');
        $current_user = wp_get_current_user();
        $prefilled_name = $current_user instanceof WP_User ? $current_user->display_name : '';
        $prefilled_email = $current_user instanceof WP_User ? $current_user->user_email : '';

        if ('' === trim($prefilled_name) && $current_user instanceof WP_User) {
            $prefilled_name = $current_user->user_login;
        }

        echo '<div class="wm-proveedor-form">';
        if ($show_title && !empty($settings['title'])) {
            echo '<h3 class="wm-proveedor-form__title">' . esc_html($settings['title']) . '</h3>';
        }
        echo '<form class="wm-proveedor-form__form" action="' . esc_url(admin_url('admin-post.php')) . '" method="post">';
        wp_nonce_field('wm_contact_proveedor', 'wm_contact_nonce');
        echo '<input type="hidden" name="action" value="wm_contact_proveedor">';
        echo '<input type="hidden" name="proveedor_id" value="' . (int) $post_id . '">';
        echo '<input type="text" name="wm_hp" class="wm-hp" tabindex="-1" autocomplete="off">';
        echo '<div class="wm-proveedor-form__field">';
        if ($show_labels) {
            echo '<label>' . esc_html($label_name) . '</label>';
        }
        echo '<input type="text" value="' . esc_attr($prefilled_name) . '" disabled readonly>';
        echo '<input type="hidden" name="name" value="' . esc_attr($prefilled_name) . '">';
        echo '</div>';
        echo '<div class="wm-proveedor-form__field">';
        if ($show_labels) {
            echo '<label>' . esc_html($label_email) . '</label>';
        }
        echo '<input type="email" value="' . esc_attr($prefilled_email) . '" disabled readonly>';
        echo '<input type="hidden" name="email" value="' . esc_attr($prefilled_email) . '">';
        echo '<input type="hidden" name="phone" value="">';
        echo '</div>';
        echo '<div class="wm-proveedor-form__field">';
        if ($show_labels) {
            echo '<label>' . esc_html($label_message) . '</label>';
        }
        echo '<textarea name="message" rows="5" required placeholder="' . esc_attr($show_labels ? '' : $label_message) . '"></textarea>';
        echo '</div>';
        echo '<button class="wm-proveedor-form__button" type="submit">' . esc_html($settings['button_text']) . '</button>';
        echo '</form>';
        echo '</div>';
    }
}
