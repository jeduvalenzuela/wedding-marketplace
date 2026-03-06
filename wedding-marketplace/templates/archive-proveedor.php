<?php

if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>
<main class="wm-archive-proveedor">
    <h1><?php post_type_archive_title(); ?></h1>
    <?php if (have_posts()) : ?>
        <ul class="wm-proveedor-grid">
            <?php while (have_posts()) : the_post(); ?>
                <li>
                    <a href="<?php the_permalink(); ?>">
                        <?php the_title(); ?>
                    </a>
                </li>
            <?php endwhile; ?>
        </ul>
    <?php else : ?>
        <p><?php echo esc_html__('No hay proveedores disponibles.', 'wedding-marketplace'); ?></p>
    <?php endif; ?>
</main>
<?php
get_footer();
