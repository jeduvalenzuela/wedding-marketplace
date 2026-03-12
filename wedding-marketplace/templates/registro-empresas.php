<?php

if (!defined('ABSPATH')) {
    exit;
}

$status = isset($_GET['register']) ? sanitize_text_field(wp_unslash($_GET['register'])) : '';
$account_type = isset($_GET['tipo']) ? sanitize_key(wp_unslash($_GET['tipo'])) : 'proveedor';
if (!in_array($account_type, array('proveedor', 'organizador_feria'), true)) {
    $account_type = 'proveedor';
}
$is_organizer = ('organizador_feria' === $account_type);
?>
<div class="wm-register wm-register-empresas">
    <header class="wm-register__header">
        <h2><?php echo $is_organizer ? esc_html__('Registro Organizadores de Feria', 'wedding-marketplace') : esc_html__('Registro Empresas', 'wedding-marketplace'); ?></h2>
        <p><?php echo $is_organizer ? esc_html__('Crea tu cuenta y gestiona tu feria desde el dashboard.', 'wedding-marketplace') : esc_html__('Crea tu cuenta de proveedor y gestiona tu perfil en el marketplace.', 'wedding-marketplace'); ?></p>
    </header>

    <?php if ('missing' === $status) : ?>
        <p class="wm-register__error"><?php echo esc_html__('Completa los campos obligatorios.', 'wedding-marketplace'); ?></p>
    <?php elseif ('exists' === $status) : ?>
        <p class="wm-register__error"><?php echo esc_html__('Este email ya está registrado.', 'wedding-marketplace'); ?></p>
    <?php elseif ('error' === $status) : ?>
        <p class="wm-register__error"><?php echo esc_html__('No se pudo completar el registro.', 'wedding-marketplace'); ?></p>
    <?php endif; ?>

    <form class="wm-register__form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
        <input type="hidden" name="action" value="wm_register_proveedor">
        <input type="hidden" name="account_type" value="<?php echo esc_attr($account_type); ?>">
        <?php wp_nonce_field('wm_register_proveedor', 'wm_register_nonce'); ?>

        <div class="wm-register__grid">
            <label>
                <?php echo esc_html__('Nombre comercial', 'wedding-marketplace'); ?>
                <input type="text" name="business_name" required>
            </label>

            <label>
                <?php echo esc_html__('Nombre de contacto', 'wedding-marketplace'); ?>
                <input type="text" name="contact_name">
            </label>

            <label>
                <?php echo esc_html__('Email', 'wedding-marketplace'); ?>
                <input type="email" name="email" required>
            </label>

            <label>
                <?php echo esc_html__('Contraseña', 'wedding-marketplace'); ?>
                <input type="password" name="password" required>
            </label>
        </div>

        <button type="submit" class="wm-btn wm-btn--primary">
            <?php echo $is_organizer ? esc_html__('Crear cuenta de organizador', 'wedding-marketplace') : esc_html__('Crear cuenta de empresa', 'wedding-marketplace'); ?>
        </button>
    </form>

    <div class="wm-register__links">
        <a href="<?php echo esc_url(home_url('/login-empresas/')); ?>">
            <?php echo esc_html__('¿Ya tienes cuenta? Inicia sesión', 'wedding-marketplace'); ?>
        </a>
    </div>
</div>
