<?php

if (!defined('ABSPATH')) {
    exit;
}

if (!defined('DONOTCACHEPAGE')) {
    define('DONOTCACHEPAGE', true);
}
if (!defined('DONOTCACHEOBJECT')) {
    define('DONOTCACHEOBJECT', true);
}
if (!defined('DONOTCACHEDB')) {
    define('DONOTCACHEDB', true);
}
if (function_exists('nocache_headers')) {
    nocache_headers();
}

if (function_exists('acf_form_head') && !did_action('acf_form_head')) {
    acf_form_head();
}

$current_user_id = get_current_user_id();
$feria_id = Wedding_Marketplace_Helpers::get_feria_post_id_for_user($current_user_id);
$auto_created = false;
if (!$feria_id && is_user_logged_in() && current_user_can('organizador_feria')) {
    $user = get_user_by('id', $current_user_id);
    $display_name = $user && $user->display_name ? $user->display_name : ($user ? $user->user_login : __('Organizador', 'wedding-marketplace'));
    $new_post_id = wp_insert_post(array(
        'post_type' => 'feria_boda',
        'post_status' => 'draft',
        'post_title' => $display_name,
        'post_content' => '',
        'post_author' => (int) $current_user_id,
    ));

    if ($new_post_id && !is_wp_error($new_post_id)) {
        $feria_id = (int) $new_post_id;
        $auto_created = true;
        update_post_meta($feria_id, 'wm_feria_user_id', (int) $current_user_id);
    }
}

$section = isset($_GET['section']) ? sanitize_key(wp_unslash($_GET['section'])) : 'profile';

$allowed_sections = array('profile', 'gallery', 'stats', 'proveedores', 'settings');
if (!in_array($section, $allowed_sections, true)) {
    $section = 'profile';
}

$base_url = get_permalink();
$has_acf_form = function_exists('acf_form');
$has_scf_render = (class_exists('SCF') && method_exists('SCF', 'render')) || (class_exists('Smart_Custom_Fields') && method_exists('Smart_Custom_Fields', 'render'));
$render_scf_group = function ($post_id, $group_key) {
    if (class_exists('SCF') && method_exists('SCF', 'render')) {
        SCF::render($post_id, $group_key);
        return;
    }
    if (class_exists('Smart_Custom_Fields') && method_exists('Smart_Custom_Fields', 'render')) {
        Smart_Custom_Fields::render($post_id, $group_key);
    }
};
?>
<div class="wm-dashboard wm-dashboard-proveedor wm-dashboard-feria">
    <h2><?php echo esc_html__('Dashboard Organizador de Feria', 'wedding-marketplace'); ?></h2>

    <nav class="wm-dashboard-menu">
        <button class="wm-dashboard-menu__toggle" type="button" aria-expanded="false" aria-controls="wm-dashboard-menu-list">
            <?php echo esc_html__('Menú', 'wedding-marketplace'); ?>
        </button>
        <ul>
            <li><a class="<?php echo 'profile' === $section ? 'is-active' : ''; ?>" href="<?php echo esc_url(add_query_arg('section', 'profile', $base_url)); ?>"><?php echo esc_html__('Perfil Feria', 'wedding-marketplace'); ?></a></li>
            <li><a class="<?php echo 'gallery' === $section ? 'is-active' : ''; ?>" href="<?php echo esc_url(add_query_arg('section', 'gallery', $base_url)); ?>"><?php echo esc_html__('Galería', 'wedding-marketplace'); ?></a></li>
            <li><a class="<?php echo 'stats' === $section ? 'is-active' : ''; ?>" href="<?php echo esc_url(add_query_arg('section', 'stats', $base_url)); ?>"><?php echo esc_html__('Estadísticas', 'wedding-marketplace'); ?></a></li>
            <li><a class="<?php echo 'proveedores' === $section ? 'is-active' : ''; ?>" href="<?php echo esc_url(add_query_arg('section', 'proveedores', $base_url)); ?>"><?php echo esc_html__('Proveedores', 'wedding-marketplace'); ?></a></li>
            <li><a class="<?php echo 'settings' === $section ? 'is-active' : ''; ?>" href="<?php echo esc_url(add_query_arg('section', 'settings', $base_url)); ?>"><?php echo esc_html__('Configuración', 'wedding-marketplace'); ?></a></li>
            <li><a class="wm-dashboard-logout <?php echo 'settings' === $section ? 'is-active' : ''; ?>" style="color:#fff;background:#ce9661;" href="<?php echo esc_url(wp_logout_url(home_url('/'))); ?>"><?php echo esc_html__('Cerrar sesión', 'wedding-marketplace'); ?></a></li>
                    <?php if ('proveedores' === $section) : ?>
                        <section class="wm-dashboard-section">
                            <h3><?php echo esc_html__('Proveedores', 'wedding-marketplace'); ?></h3>
                            <div class="wm-dashboard-proveedores-panel">
                                <!-- Aquí irá el formulario para añadir proveedor y el listado de proveedores creados por el organizador -->
                                <button class="button button-primary" id="wm-add-proveedor-btn"><?php echo esc_html__('Añadir nuevo proveedor', 'wedding-marketplace'); ?></button>
                                <div id="wm-add-proveedor-form" style="display:none; margin-top:20px;">
                                    <form id="wm-form-add-proveedor" method="post">
                                        <input type="hidden" name="wm_add_proveedor_nonce" value="<?php echo esc_attr(wp_create_nonce('wm_add_proveedor')); ?>">
                                        <div class="wm-form-group">
                                            <label for="wm_proveedor_business_name">Nombre comercial *</label>
                                            <input type="text" name="business_name" id="wm_proveedor_business_name" required>
                                        </div>
                                        <div class="wm-form-group">
                                            <label for="wm_proveedor_contact_name">Nombre de contacto</label>
                                            <input type="text" name="contact_name" id="wm_proveedor_contact_name">
                                        </div>
                                        <div class="wm-form-group">
                                            <label for="wm_proveedor_email">Email *</label>
                                            <input type="email" name="email" id="wm_proveedor_email" required>
                                        </div>
                                        <div class="wm-form-group">
                                            <label for="wm_proveedor_phone">Teléfono</label>
                                            <input type="text" name="phone" id="wm_proveedor_phone">
                                        </div>
                                        <div class="wm-form-group">
                                            <label for="wm_proveedor_city">Ciudad</label>
                                            <input type="text" name="city" id="wm_proveedor_city">
                                        </div>
                                        <button type="submit" class="button button-primary">Crear proveedor</button>
                                        <div id="wm-add-proveedor-msg" style="margin-top:10px;"></div>
                                    </form>
                                    <script>
                                    document.getElementById('wm-form-add-proveedor').addEventListener('submit', function(e) {
                                        e.preventDefault();
                                        var form = this;
                                        var msg = document.getElementById('wm-add-proveedor-msg');
                                        var data = new FormData(form);
                                        fetch('<?php echo admin_url('admin-ajax.php'); ?>', {
                                            method: 'POST',
                                            credentials: 'same-origin',
                                            body: new URLSearchParams([...data, ['action', 'wm_add_proveedor_by_organizador']])
                                        })
                                        .then(r => r.json())
                                        .then(res => {
                                            msg.innerHTML = res.success ? '<span style="color:green">Proveedor creado correctamente.</span>' : '<span style="color:red">' + (res.data || 'Error al crear proveedor') + '</span>';
                                            if(res.success) { form.reset(); document.dispatchEvent(new Event('wmProveedorCreado')); }
                                        })
                                        .catch(() => { msg.innerHTML = '<span style="color:red">Error inesperado.</span>'; });
                                    });
                                    </script>
                                </div>
                                <div id="wm-proveedores-listing" style="margin-top:30px;">
                                    <?php
                                    $organizador_id = get_current_user_id();
                                    $proveedores = get_users(array(
                                        'role' => 'proveedor',
                                        'meta_key' => 'wm_organizador_id',
                                        'meta_value' => $organizador_id,
                                        'orderby' => 'ID',
                                        'order' => 'DESC',
                                    ));
                                    if ($proveedores) :
                                        echo '<div class="wm-proveedores-list">';
                                        foreach ($proveedores as $proveedor) :
                                            $proveedor_email = esc_html($proveedor->user_email);
                                            $proveedor_nombre = esc_html(get_user_meta($proveedor->ID, 'wm_business_name', true));
                                            $proveedor_contacto = esc_html(get_user_meta($proveedor->ID, 'wm_contact_name', true));
                                            $proveedor_pass = esc_html(get_user_meta($proveedor->ID, 'wm_proveedor_password', true));
                                            $proveedor_id = (int) $proveedor->ID;
                                            echo '<div class="wm-proveedor-card" style="border:1px solid #eee;padding:15px;margin-bottom:15px;"><div class="wm-proveedor-info">';
                                                echo '<strong>' . ($proveedor_nombre ?: $proveedor->display_name) . '</strong>';
                                                //echo '<span>Email: ' . $proveedor_email . '</span>';
                                                //if ($proveedor_contacto) echo '<span>Contacto: ' . $proveedor_contacto . '</span>';
                                                //echo '<span>Contraseña generada: <code>' . $proveedor_pass . '</code></span>';
                                            echo '</div><div class="wm-proveedor-actions">';
                                                echo '<button class="button-secondary wm-btn-regenerar-pass" data-proveedor-id="' . $proveedor_id . '">Regenerar contraseña</button> ';
                                                echo '<button class="button-primary wm-btn-enviar-acceso" data-proveedor-id="' . $proveedor_id . '">Enviar acceso</button> ';
                                                echo '<button class="button-link-edit" data-proveedor-id="' . $proveedor_id . '">Editar</button> ';
                                                echo '<button class="button-link-delete wm-btn-eliminar-proveedor" data-proveedor-id="' . $proveedor_id . '">Eliminar</button>';
                                            echo '</div>';
                                            // Sección de edición expandible
                                            echo '<div class="wm-proveedor-edit-form" id="wm-edit-form-' . $proveedor_id . '" style="display:none; margin-top:20px;">';
                                            if ($has_scf_render) {
                                                $render_scf_group($proveedor_id, 'group_wm_info_basica');
                                                $render_scf_group($proveedor_id, 'group_wm_ubicacion_contacto');
                                                $render_scf_group($proveedor_id, 'group_wm_redes_sociales');
                                                $render_scf_group($proveedor_id, 'group_wm_configuracion');
                                                $render_scf_group($proveedor_id, 'group_wm_galeria');
                                            } elseif ($has_acf_form) {
                                                acf_form(array(
                                                    'post_id' => $proveedor_id,
                                                    'post_title' => true,
                                                    'post_content' => true,
                                                    'field_groups' => array(
                                                        'group_wm_info_basica',
                                                        'group_wm_ubicacion_contacto',
                                                        'group_wm_redes_sociales',
                                                        'group_wm_configuracion',
                                                        'group_wm_galeria',
                                                    ),
                                                    'submit_value' => __('Guardar cambios', 'wedding-marketplace'),
                                                    'updated_message' => __('Proveedor actualizado correctamente.', 'wedding-marketplace'),
                                                ));
                                            } else {
                                                echo '<p>Secure Custom Fields/ACF no está disponible para mostrar el formulario.</p>';
                                            }
                                            echo '</div>';
                                        endforeach;
                                        echo '</div>';
                                    else :
                                        echo '<p>No hay proveedores creados aún.</p>';
                                    endif;
                                    ?>
                                </div>
                            </div>
                            <script>
                                document.addEventListener('DOMContentLoaded', function() {
                                    var btn = document.getElementById('wm-add-proveedor-btn');
                                    var form = document.getElementById('wm-add-proveedor-form');
                                    if(btn && form) {
                                        btn.addEventListener('click', function() {
                                            form.style.display = (form.style.display === 'none') ? 'block' : 'none';
                                        });
                                    }

                                    // Eliminar proveedor
                                    document.querySelectorAll('.wm-btn-eliminar-proveedor').forEach(function(delBtn) {
                                        delBtn.addEventListener('click', function() {
                                            if(!confirm('¿Seguro que deseas eliminar este proveedor? Esta acción no se puede deshacer.')) return;
                                            var proveedorId = this.getAttribute('data-proveedor-id');
                                            var btn = this;
                                            btn.disabled = true;
                                            fetch('
                            </script>
                        </section>
                    <?php endif; ?>
        </ul>
    </nav>

    <div class="wm-dashboard-content">
        <?php if (!$feria_id) : ?>
            <p><?php echo esc_html__('No se encontró una feria asociada a tu usuario.', 'wedding-marketplace'); ?></p>
        <?php elseif ($auto_created) : ?>
            <p><?php echo esc_html__('Se creó automáticamente tu feria. Completa los datos y guarda.', 'wedding-marketplace'); ?></p>
        <?php else : ?>
            <?php if ('profile' === $section) : ?>
                <section class="wm-dashboard-section">
                    <h3><?php echo esc_html__('Perfil Feria', 'wedding-marketplace'); ?></h3>
                    <?php if ($has_scf_render) : ?>
                        <?php $render_scf_group($feria_id, 'group_wm_feria_detalles'); ?>
                    <?php elseif ($has_acf_form) : ?>
                        <?php
                        acf_form(array(
                            'post_id' => $feria_id,
                            'post_title' => true,
                            'post_content' => true,
                            'field_groups' => array('group_wm_feria_detalles'),
                            'submit_value' => __('Guardar cambios', 'wedding-marketplace'),
                            'updated_message' => __('Feria actualizada correctamente.', 'wedding-marketplace'),
                        ));
                        ?>
                    <?php else : ?>
                        <p><?php echo esc_html__('Secure Custom Fields/ACF no está disponible para mostrar el formulario.', 'wedding-marketplace'); ?></p>
                    <?php endif; ?>
                </section>
            <?php endif; ?>

            <?php if ('gallery' === $section) : ?>
                <section class="wm-dashboard-section">
                    <h3><?php echo esc_html__('Galería', 'wedding-marketplace'); ?></h3>
                    <?php if ($has_scf_render) : ?>
                        <?php $render_scf_group($feria_id, 'group_wm_galeria'); ?>
                    <?php elseif ($has_acf_form) : ?>
                        <?php
                        acf_form(array(
                            'post_id' => $feria_id,
                            'field_groups' => array('group_wm_galeria'),
                            'submit_value' => __('Guardar galería', 'wedding-marketplace'),
                            'updated_message' => __('Galería actualizada correctamente.', 'wedding-marketplace'),
                        ));
                        ?>
                    <?php else : ?>
                        <p><?php echo esc_html__('Secure Custom Fields/ACF no está disponible para mostrar el formulario.', 'wedding-marketplace'); ?></p>
                    <?php endif; ?>
                </section>
            <?php endif; ?>

            <?php if ('stats' === $section) : ?>
                <section class="wm-dashboard-section">
                    <h3><?php echo esc_html__('Estadísticas', 'wedding-marketplace'); ?></h3>
                    <?php
                    $range = isset($_GET['wm_stats_range']) ? sanitize_key(wp_unslash($_GET['wm_stats_range'])) : '30d';
                    $allowed_ranges = array('7d', '30d', '12m');
                    if (!in_array($range, $allowed_ranges, true)) {
                        $range = '30d';
                    }

                    $views_count = (int) get_post_meta($feria_id, 'wm_feria_views', true);
                    $post_clicks = (int) get_post_meta($feria_id, 'wm_feria_clicks_post', true);
                    $registro_clicks = (int) get_post_meta($feria_id, 'wm_feria_clicks_registro', true);
                    $total_clicks = $post_clicks + $registro_clicks;
                    $ctr = $views_count > 0 ? round(($total_clicks / $views_count) * 100, 1) : 0;

                    $proveedores = function_exists('get_field') ? get_field('feria_proveedores', $feria_id) : get_post_meta($feria_id, 'feria_proveedores', true);
                    $proveedor_count = is_array($proveedores) ? count(array_filter($proveedores)) : 0;

                    $completion_fields = array(
                        get_the_title($feria_id),
                        function_exists('get_field') ? get_field('feria_fecha_inicio_dt', $feria_id) : get_post_meta($feria_id, 'feria_fecha_inicio_dt', true),
                        function_exists('get_field') ? get_field('feria_lugar', $feria_id) : get_post_meta($feria_id, 'feria_lugar', true),
                        function_exists('get_field') ? get_field('feria_direccion', $feria_id) : get_post_meta($feria_id, 'feria_direccion', true),
                        function_exists('get_field') ? get_field('feria_ciudad', $feria_id) : get_post_meta($feria_id, 'feria_ciudad', true),
                        function_exists('get_field') ? get_field('feria_url_registro', $feria_id) : get_post_meta($feria_id, 'feria_url_registro', true),
                        (int) get_post_thumbnail_id($feria_id),
                    );
                    $completion_total = count($completion_fields);
                    $completion_filled = 0;
                    foreach ($completion_fields as $field_value) {
                        if (!empty($field_value)) {
                            $completion_filled++;
                        }
                    }
                    $completion_percent = $completion_total > 0 ? (int) round(($completion_filled / $completion_total) * 100) : 0;

                    $daily_views = get_post_meta($feria_id, 'wm_feria_views_daily', true);
                    $daily_post_clicks = get_post_meta($feria_id, 'wm_feria_clicks_post_daily', true);
                    $daily_registro_clicks = get_post_meta($feria_id, 'wm_feria_clicks_registro_daily', true);
                    if (!is_array($daily_views)) {
                        $daily_views = array();
                    }
                    if (!is_array($daily_post_clicks)) {
                        $daily_post_clicks = array();
                    }
                    if (!is_array($daily_registro_clicks)) {
                        $daily_registro_clicks = array();
                    }

                    $labels = array();
                    $views_series = array();
                    $clicks_series = array();

                    if ('12m' === $range) {
                        $month_keys = array();
                        for ($i = 11; $i >= 0; $i--) {
                            $month_key = wp_date('Y-m', strtotime('-' . $i . ' months'));
                            $month_keys[] = $month_key;
                            $labels[] = wp_date('M Y', strtotime($month_key . '-01'));
                            $views_series[] = 0;
                            $clicks_series[] = 0;
                        }

                        foreach ($daily_views as $date_key => $count) {
                            $month = substr((string) $date_key, 0, 7);
                            $index = array_search($month, $month_keys, true);
                            if (false !== $index) {
                                $views_series[$index] += (int) $count;
                            }
                        }

                        foreach ($daily_post_clicks as $date_key => $count) {
                            $month = substr((string) $date_key, 0, 7);
                            $index = array_search($month, $month_keys, true);
                            if (false !== $index) {
                                $clicks_series[$index] += (int) $count;
                            }
                        }

                        foreach ($daily_registro_clicks as $date_key => $count) {
                            $month = substr((string) $date_key, 0, 7);
                            $index = array_search($month, $month_keys, true);
                            if (false !== $index) {
                                $clicks_series[$index] += (int) $count;
                            }
                        }
                    } else {
                        $range_days = ('7d' === $range) ? 7 : 30;
                        for ($i = $range_days - 1; $i >= 0; $i--) {
                            $date_key = wp_date('Y-m-d', strtotime('-' . $i . ' days'));
                            $labels[] = wp_date('d/m', strtotime($date_key));
                            $views_series[] = isset($daily_views[$date_key]) ? (int) $daily_views[$date_key] : 0;
                            $post_click_day = isset($daily_post_clicks[$date_key]) ? (int) $daily_post_clicks[$date_key] : 0;
                            $registro_click_day = isset($daily_registro_clicks[$date_key]) ? (int) $daily_registro_clicks[$date_key] : 0;
                            $clicks_series[] = $post_click_day + $registro_click_day;
                        }
                    }
                    ?>
                    <form class="wm-stats-range" method="get">
                        <input type="hidden" name="section" value="stats">
                        <label for="wm_stats_range"><?php echo esc_html__('Rango', 'wedding-marketplace'); ?></label>
                        <select name="wm_stats_range" id="wm_stats_range" onchange="this.form.submit()">
                            <option value="7d" <?php selected($range, '7d'); ?>><?php echo esc_html__('Últimos 7 días', 'wedding-marketplace'); ?></option>
                            <option value="30d" <?php selected($range, '30d'); ?>><?php echo esc_html__('Últimos 30 días', 'wedding-marketplace'); ?></option>
                            <option value="12m" <?php selected($range, '12m'); ?>><?php echo esc_html__('Últimos 12 meses', 'wedding-marketplace'); ?></option>
                        </select>
                    </form>

                    <div class="wm-dashboard-stats">
                        <div class="wm-stat"><strong><?php echo (int) $views_count; ?></strong><span><?php echo esc_html__('Visualizaciones de la feria', 'wedding-marketplace'); ?></span></div>
                        <div class="wm-stat"><strong><?php echo (int) $post_clicks; ?></strong><span><?php echo esc_html__('Clics al post de feria', 'wedding-marketplace'); ?></span></div>
                        <div class="wm-stat"><strong><?php echo (int) $registro_clicks; ?></strong><span><?php echo esc_html__('Clics en "Registrarme"', 'wedding-marketplace'); ?></span></div>
                        <div class="wm-stat"><strong><?php echo esc_html($ctr); ?>%</strong><span><?php echo esc_html__('CTR total (clics/visitas)', 'wedding-marketplace'); ?></span></div>
                        <div class="wm-stat"><strong><?php echo (int) $proveedor_count; ?></strong><span><?php echo esc_html__('Proveedores participantes', 'wedding-marketplace'); ?></span></div>
                        <div class="wm-stat"><strong><?php echo (int) $completion_percent; ?>%</strong><span><?php echo esc_html__('Completitud del perfil', 'wedding-marketplace'); ?></span></div>
                    </div>

                    <div class="wm-dashboard-charts">
                        <div class="wm-dashboard-chart">
                            <h4><?php echo esc_html__('Visualizaciones', 'wedding-marketplace'); ?></h4>
                            <canvas id="wmFeriaViewsChart"></canvas>
                        </div>
                        <div class="wm-dashboard-chart">
                            <h4><?php echo esc_html__('Clics', 'wedding-marketplace'); ?></h4>
                            <canvas id="wmFeriaClicksChart"></canvas>
                        </div>
                    </div>

                    <script>
                        window.addEventListener('load', function () {
                            if (typeof Chart === 'undefined') {
                                return;
                            }

                            var labels = <?php echo wp_json_encode($labels); ?>;
                            var viewsData = <?php echo wp_json_encode($views_series); ?>;
                            var clicksData = <?php echo wp_json_encode($clicks_series); ?>;

                            var viewsCtx = document.getElementById('wmFeriaViewsChart');
                            if (viewsCtx) {
                                new Chart(viewsCtx, {
                                    type: 'line',
                                    data: {
                                        labels: labels,
                                        datasets: [{
                                            label: 'Visualizaciones',
                                            data: viewsData,
                                            borderColor: '#CE9661',
                                            backgroundColor: 'rgba(206, 150, 97, 0.15)',
                                            tension: 0.35,
                                            fill: true
                                        }]
                                    },
                                    options: {
                                        responsive: true,
                                        plugins: { legend: { display: false } },
                                        scales: { y: { beginAtZero: true } }
                                    }
                                });
                            }

                            var clicksCtx = document.getElementById('wmFeriaClicksChart');
                            if (clicksCtx) {
                                new Chart(clicksCtx, {
                                    type: 'line',
                                    data: {
                                        labels: labels,
                                        datasets: [{
                                            label: 'Clics',
                                            data: clicksData,
                                            borderColor: '#1d1d1d',
                                            backgroundColor: 'rgba(29, 29, 29, 0.12)',
                                            tension: 0.35,
                                            fill: true
                                        }]
                                    },
                                    options: {
                                        responsive: true,
                                        plugins: { legend: { display: false } },
                                        scales: { y: { beginAtZero: true } }
                                    }
                                });
                            }
                        });
                    </script>
                </section>
            <?php endif; ?>

            <?php if ('settings' === $section) : ?>
                <section class="wm-dashboard-section">
                    <h3><?php echo esc_html__('Configuración', 'wedding-marketplace'); ?></h3>
                    <p><?php echo esc_html__('Preferencias y ajustes de tu cuenta.', 'wedding-marketplace'); ?></p>
                </section>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>
<script>
    (function () {
        var menu = document.querySelector('.wm-dashboard-menu');
        if (!menu) {
            return;
        }
        var toggle = menu.querySelector('.wm-dashboard-menu__toggle');
        var list = menu.querySelector('ul');
        if (!toggle || !list) {
            return;
        }
        list.id = list.id || 'wm-dashboard-menu-list';
        toggle.setAttribute('aria-controls', list.id);
        toggle.addEventListener('click', function () {
            var isOpen = menu.classList.toggle('is-open');
            toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
    })();
</script>
