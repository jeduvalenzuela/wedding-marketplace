<?php

if (!defined('ABSPATH')) {
    exit;
}

$redirect_url = home_url('/admin-dash/');
$errors = isset($_GET['login']) ? sanitize_text_field(wp_unslash($_GET['login'])) : '';
?>
<div class="wm-login wm-login-empresas">
    <header class="wm-login__header">
        <h2><?php echo esc_html__('Acceso Empresas', 'wedding-marketplace'); ?></h2>
        <p><?php echo esc_html__('Ingresa con tu cuenta de proveedor para gestionar tu perfil.', 'wedding-marketplace'); ?></p>
    </header>

    <?php if ('failed' === $errors) : ?>
        <p class="wm-login__error"><?php echo esc_html__('Usuario o contraseña incorrectos.', 'wedding-marketplace'); ?></p>
    <?php endif; ?>

    <div class="wm-login__form">
        <?php
        wp_login_form(array(
            'redirect' => $redirect_url,
            'label_username' => __('Email o usuario', 'wedding-marketplace'),
            'label_password' => __('Contraseña', 'wedding-marketplace'),
            'label_log_in' => __('Ingresar', 'wedding-marketplace'),
            'remember' => true,
        ));
        ?>
    </div>

    <div class="wm-login__links">
        <a href="<?php echo esc_url(home_url('/recuperar-empresas/')); ?>">
            <?php echo esc_html__('¿Olvidaste tu contraseña?', 'wedding-marketplace'); ?>
        </a>
    </div>
</div>
