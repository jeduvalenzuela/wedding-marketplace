<?php

if (!defined('ABSPATH')) {
    exit;
}

$redirect_url = home_url('/login-empresas/');
$status = isset($_GET['login']) ? sanitize_text_field(wp_unslash($_GET['login'])) : '';
?>
<div class="wm-login wm-recuperar-empresas">
    <header class="wm-login__header">
        <h2><?php echo esc_html__('Recuperar contraseña', 'wedding-marketplace'); ?></h2>
        <p><?php echo esc_html__('Ingresa tu email para restablecer tu contraseña.', 'wedding-marketplace'); ?></p>
    </header>

    <?php if ('invalidkey' === $status) : ?>
        <p class="wm-login__error"><?php echo esc_html__('El enlace de recuperación no es válido.', 'wedding-marketplace'); ?></p>
    <?php elseif ('expiredkey' === $status) : ?>
        <p class="wm-login__error"><?php echo esc_html__('El enlace de recuperación ha expirado.', 'wedding-marketplace'); ?></p>
    <?php endif; ?>

    <div class="wm-login__form">
        <form name="lostpasswordform" id="lostpasswordform" action="<?php echo esc_url(wp_lostpassword_url()); ?>" method="post">
            <label for="user_login"><?php echo esc_html__('Email o usuario', 'wedding-marketplace'); ?></label>
            <input type="text" name="user_login" id="user_login" autocomplete="username" required>
            <input type="hidden" name="redirect_to" value="<?php echo esc_url($redirect_url); ?>">
            <input type="submit" value="<?php echo esc_attr__('Enviar enlace', 'wedding-marketplace'); ?>">
        </form>
    </div>

    <div class="wm-login__links">
        <a href="<?php echo esc_url(home_url('/login-empresas/')); ?>">
            <?php echo esc_html__('Volver al login', 'wedding-marketplace'); ?>
        </a>
    </div>
</div>
