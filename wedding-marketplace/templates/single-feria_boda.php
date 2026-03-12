<?php

if (!defined('ABSPATH')) {
    exit;
}

get_header();

while (have_posts()) :
    the_post();
    $post_id = get_the_ID();

    $get_field = function ($key, $default = '') use ($post_id) {
        if (function_exists('get_field')) {
            $value = get_field($key, $post_id);
            return (null !== $value && '' !== $value) ? $value : $default;
        }
        $value = get_post_meta($post_id, $key, true);
        return ('' !== $value) ? $value : $default;
    };

    $fecha_inicio = $get_field('feria_fecha_inicio');
    $fecha_fin = $get_field('feria_fecha_fin');
    $hora_inicio = $get_field('feria_hora_inicio');
    $hora_fin = $get_field('feria_hora_fin');
    $lugar = $get_field('feria_lugar');
    $direccion = $get_field('feria_direccion');
    $url_registro = $get_field('feria_url_registro');
    $proveedores = $get_field('feria_proveedores', array());

    $ciudad_terms = wp_get_post_terms($post_id, 'ciudad_feria');
    $ciudad_label = (!is_wp_error($ciudad_terms) && !empty($ciudad_terms)) ? $ciudad_terms[0]->name : '';
    ?>
    <main class="wm-feria-single">
        <article class="wm-feria">
            <header class="wm-feria__header">
                <h1 class="wm-feria__title"><?php the_title(); ?></h1>
                <?php if ($fecha_inicio || $fecha_fin || $hora_inicio || $hora_fin) : ?>
                    <div class="wm-feria__datetime">
                        <?php if ($fecha_inicio) : ?>
                            <span class="wm-feria__date">
                                <?php echo esc_html($fecha_inicio); ?>
                                <?php if ($fecha_fin) : ?>
                                    - <?php echo esc_html($fecha_fin); ?>
                                <?php endif; ?>
                            </span>
                        <?php endif; ?>
                        <?php if ($hora_inicio || $hora_fin) : ?>
                            <span class="wm-feria__time">
                                <?php echo esc_html($hora_inicio); ?>
                                <?php if ($hora_fin) : ?>
                                    - <?php echo esc_html($hora_fin); ?>
                                <?php endif; ?>
                            </span>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
                <?php if ($lugar || $direccion || $ciudad_label) : ?>
                    <div class="wm-feria__location">
                        <?php if ($lugar) : ?>
                            <span class="wm-feria__venue"><?php echo esc_html($lugar); ?></span>
                        <?php endif; ?>
                        <?php if ($direccion) : ?>
                            <span class="wm-feria__address"><?php echo esc_html($direccion); ?></span>
                        <?php endif; ?>
                        <?php if ($ciudad_label) : ?>
                            <span class="wm-feria__city"><?php echo esc_html($ciudad_label); ?></span>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
                <?php if ($url_registro) : ?>
                    <div class="wm-feria__cta">
                        <a class="wm-feria__button" href="<?php echo esc_url($url_registro); ?>" target="_blank" rel="noopener" data-wm-feria-click="1" data-post-id="<?php echo (int) $post_id; ?>" data-click-type="registro">
                            <?php echo esc_html__('Registrarme', 'wedding-marketplace'); ?>
                        </a>
                    </div>
                <?php endif; ?>
            </header>

            <div class="wm-feria__content">
                <?php the_content(); ?>
            </div>

            <?php if (!empty($proveedores) && is_array($proveedores)) : ?>
                <section class="wm-feria__proveedores">
                    <h2><?php echo esc_html__('Proveedores participantes', 'wedding-marketplace'); ?></h2>
                    <div class="wm-feria__proveedores-grid">
                        <?php foreach ($proveedores as $proveedor_id) : ?>
                            <article class="wm-feria__proveedor-card">
                                <a href="<?php echo esc_url(get_permalink($proveedor_id)); ?>">
                                    <?php echo get_the_post_thumbnail($proveedor_id, 'medium'); ?>
                                    <h3><?php echo esc_html(get_the_title($proveedor_id)); ?></h3>
                                </a>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endif; ?>
        </article>
    </main>
<?php
endwhile;

get_footer();
