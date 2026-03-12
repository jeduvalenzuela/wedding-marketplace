<?php

if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>
<main class="wm-feria-archive">
    <header class="wm-feria-archive__header">
        <h1 class="wm-feria-archive__title"><?php post_type_archive_title(); ?></h1>
        <?php if (is_category() || is_tax()) : ?>
            <p class="wm-feria-archive__description"><?php echo esc_html(term_description()); ?></p>
        <?php endif; ?>
    </header>

    <div class="wm-feria-archive__grid">
        <?php if (have_posts()) : ?>
            <?php while (have_posts()) : ?>
                <?php the_post(); ?>
                <?php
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
                $ciudad_terms = wp_get_post_terms($post_id, 'ciudad_feria');
                $ciudad_label = (!is_wp_error($ciudad_terms) && !empty($ciudad_terms)) ? $ciudad_terms[0]->name : '';
                ?>
                <article class="wm-feria-card">
                    <a class="wm-feria-card__image" href="<?php the_permalink(); ?>" data-wm-feria-click="1" data-post-id="<?php echo (int) $post_id; ?>" data-click-type="post">
                        <?php if (has_post_thumbnail()) : ?>
                            <?php the_post_thumbnail('medium'); ?>
                        <?php endif; ?>
                    </a>
                    <div class="wm-feria-card__content">
                        <h2 class="wm-feria-card__title"><a href="<?php the_permalink(); ?>" data-wm-feria-click="1" data-post-id="<?php echo (int) $post_id; ?>" data-click-type="post"><?php the_title(); ?></a></h2>
                        <?php if ($fecha_inicio) : ?>
                            <div class="wm-feria-card__date">
                                <?php echo esc_html($fecha_inicio); ?>
                                <?php if ($fecha_fin) : ?>
                                    - <?php echo esc_html($fecha_fin); ?>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                        <?php if ($ciudad_label) : ?>
                            <div class="wm-feria-card__city"><?php echo esc_html($ciudad_label); ?></div>
                        <?php endif; ?>
                        <a class="wm-feria-card__cta" href="<?php the_permalink(); ?>" data-wm-feria-click="1" data-post-id="<?php echo (int) $post_id; ?>" data-click-type="post">
                            <?php echo esc_html__('Ver feria', 'wedding-marketplace'); ?>
                        </a>
                    </div>
                </article>
            <?php endwhile; ?>
        <?php else : ?>
            <p><?php echo esc_html__('No se encontraron ferias.', 'wedding-marketplace'); ?></p>
        <?php endif; ?>
    </div>
</main>
<?php
get_footer();
