<?php

if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>
<main class="wm-single-proveedor">
    <h1><?php the_title(); ?></h1>
    <div class="wm-content">
        <?php the_content(); ?>
    </div>
</main>
<?php
get_footer();
