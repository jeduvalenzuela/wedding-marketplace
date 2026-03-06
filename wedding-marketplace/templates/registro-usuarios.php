<?php

if (!defined('ABSPATH')) {
    exit;
}

$status = isset($_GET['register']) ? sanitize_text_field(wp_unslash($_GET['register'])) : '';
?>
<div class="wm-register wm-register-usuarios">
    <header class="wm-register__header">
        <h2><?php echo esc_html__('Registro Usuarios', 'wedding-marketplace'); ?></h2>
        <p><?php echo esc_html__('Crea tu cuenta y comparte los detalles de tu boda.', 'wedding-marketplace'); ?></p>
    </header>

    <?php if ('missing' === $status) : ?>
        <p class="wm-register__error"><?php echo esc_html__('Completa los campos obligatorios.', 'wedding-marketplace'); ?></p>
    <?php elseif ('exists' === $status) : ?>
        <p class="wm-register__error"><?php echo esc_html__('Este email ya está registrado.', 'wedding-marketplace'); ?></p>
    <?php elseif ('error' === $status) : ?>
        <p class="wm-register__error"><?php echo esc_html__('No se pudo completar el registro.', 'wedding-marketplace'); ?></p>
    <?php endif; ?>

    <form class="wm-register__form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
        <input type="hidden" name="action" value="wm_register_usuario">
        <?php wp_nonce_field('wm_register_usuario', 'wm_register_nonce'); ?>

        <div class="wm-register__grid">
            <label>
                <?php echo esc_html__('Nombre', 'wedding-marketplace'); ?>
                <input type="text" name="name" required>
            </label>

            <label>
                <?php echo esc_html__('Apellido', 'wedding-marketplace'); ?>
                <input type="text" name="last_name" required>
            </label>

            <label>
                <?php echo esc_html__('Email', 'wedding-marketplace'); ?>
                <input type="email" name="email" required>
            </label>

            <label>
                <?php echo esc_html__('Contraseña', 'wedding-marketplace'); ?>
                <input type="password" name="password" required>
            </label>

            <label>
                <?php echo esc_html__('Teléfono', 'wedding-marketplace'); ?>
                <input type="text" name="phone">
            </label>

            <label>
                <?php echo esc_html__('Nombre de tu pareja', 'wedding-marketplace'); ?>
                <input type="text" name="partner_name">
            </label>

            <label>
                <?php echo esc_html__('Fecha de la boda', 'wedding-marketplace'); ?>
                <input type="date" name="wedding_date">
            </label>

            <label>
                <?php echo esc_html__('Ciudad de la boda', 'wedding-marketplace'); ?>
                <input type="text" name="wedding_city">
            </label>

            <label>
                <?php echo esc_html__('Número de invitados (estimado)', 'wedding-marketplace'); ?>
                <input type="number" name="guest_count" min="1">
            </label>

            <label>
                <?php echo esc_html__('Presupuesto estimado', 'wedding-marketplace'); ?>
                <input type="text" name="budget" placeholder="Ej: 2.500.000">
            </label>
        </div>

        <button type="submit" class="wm-btn wm-btn--primary">
            <?php echo esc_html__('Crear cuenta', 'wedding-marketplace'); ?>
        </button>
    </form>

    <div class="wm-register__links">
        <a href="<?php echo esc_url(home_url('/login-usuarios/')); ?>">
            <?php echo esc_html__('¿Ya tienes cuenta? Inicia sesión', 'wedding-marketplace'); ?>
        </a>
    </div>
</div>
