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
$proveedor_id = Wedding_Marketplace_Helpers::get_proveedor_post_id_for_user($current_user_id);
$auto_created = false;
if (!$proveedor_id && is_user_logged_in() && current_user_can('proveedor')) {
    $user = get_user_by('id', $current_user_id);
    $display_name = $user && $user->display_name ? $user->display_name : ($user ? $user->user_login : __('Proveedor', 'wedding-marketplace'));
    $new_post_id = wp_insert_post(array(
        'post_type' => 'proveedor',
        'post_status' => 'draft',
        'post_title' => $display_name,
        'post_content' => '',
        'post_author' => (int) $current_user_id,
    ));

    if ($new_post_id && !is_wp_error($new_post_id)) {
        $proveedor_id = (int) $new_post_id;
        $auto_created = true;
        if (function_exists('update_field')) {
            update_field('nombre_comercial', $display_name, $proveedor_id);
        }
    }
}
$section = isset($_GET['section']) ? sanitize_key(wp_unslash($_GET['section'])) : 'profile';
$allowed_sections = array('profile', 'gallery', 'services', 'faqs', 'leads', 'stats', 'plan', 'settings');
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
<div class="wm-dashboard wm-dashboard-proveedor">
    <h2><?php echo esc_html__('Dashboard Proveedor', 'wedding-marketplace'); ?></h2>

    <nav class="wm-dashboard-menu">
        <button class="wm-dashboard-menu__toggle" type="button" aria-expanded="false" aria-controls="wm-dashboard-menu-list">
            <?php echo esc_html__('Menú', 'wedding-marketplace'); ?>
        </button>
        <ul>
            <li><a class="<?php echo 'profile' === $section ? 'is-active' : ''; ?>" href="<?php echo esc_url(add_query_arg('section', 'profile', $base_url)); ?>"><?php echo esc_html__('Perfil Empresa', 'wedding-marketplace'); ?></a></li>
            <li><a class="<?php echo 'gallery' === $section ? 'is-active' : ''; ?>" href="<?php echo esc_url(add_query_arg('section', 'gallery', $base_url)); ?>"><?php echo esc_html__('Galería', 'wedding-marketplace'); ?></a></li>
            <li><a class="<?php echo 'faqs' === $section ? 'is-active' : ''; ?>" href="<?php echo esc_url(add_query_arg('section', 'faqs', $base_url)); ?>"><?php echo esc_html__('FAQs', 'wedding-marketplace'); ?></a></li>
            <li><a class="<?php echo 'leads' === $section ? 'is-active' : ''; ?>" href="<?php echo esc_url(add_query_arg('section', 'leads', $base_url)); ?>"><?php echo esc_html__('Solicitudes de Presupuesto', 'wedding-marketplace'); ?></a></li>
            <li><a class="<?php echo 'stats' === $section ? 'is-active' : ''; ?>" href="<?php echo esc_url(add_query_arg('section', 'stats', $base_url)); ?>"><?php echo esc_html__('Estadísticas', 'wedding-marketplace'); ?></a></li>
            <li><a class="<?php echo 'plan' === $section ? 'is-active' : ''; ?>" href="<?php echo esc_url(add_query_arg('section', 'plan', $base_url)); ?>"><?php echo esc_html__('Mi Plan', 'wedding-marketplace'); ?></a></li>
            <li><a class="<?php echo 'settings' === $section ? 'is-active' : ''; ?>" href="<?php echo esc_url(add_query_arg('section', 'settings', $base_url)); ?>"><?php echo esc_html__('Configuración', 'wedding-marketplace'); ?></a></li>
            <li><a class="wm-dashboard-logout <?php echo 'settings' === $section ? 'is-active' : ''; ?>" style="color:#fff;background:#ce9661;" href="<?php echo esc_url(wp_logout_url(home_url('/'))); ?>"><?php echo esc_html__('Cerrar sesión', 'wedding-marketplace'); ?></a></li>
        </ul>
    </nav>

    <div class="wm-dashboard-content">
        <?php if (!$proveedor_id) : ?>
            <p><?php echo esc_html__('No se encontró un perfil de proveedor asociado a tu usuario.', 'wedding-marketplace'); ?></p>
        <?php elseif ($auto_created) : ?>
            <p><?php echo esc_html__('Se creó automáticamente tu perfil de proveedor. Completa tus datos y guarda.', 'wedding-marketplace'); ?></p>
        <?php else : ?>
            <?php
            $status_filter = isset($_GET['wm_lead_status']) ? sanitize_text_field(wp_unslash($_GET['wm_lead_status'])) : '';
            $date_from = isset($_GET['wm_lead_from']) ? sanitize_text_field(wp_unslash($_GET['wm_lead_from'])) : '';
            $date_to = isset($_GET['wm_lead_to']) ? sanitize_text_field(wp_unslash($_GET['wm_lead_to'])) : '';
            $search = isset($_GET['wm_lead_search']) ? sanitize_text_field(wp_unslash($_GET['wm_lead_search'])) : '';
            $page = isset($_GET['wm_lead_page']) ? max(1, (int) $_GET['wm_lead_page']) : 1;
            $per_page = 20;
            $offset = ($page - 1) * $per_page;
            $leads_count = Wedding_Marketplace_Leads::get_leads_count($proveedor_id, $status_filter, $date_from, $date_to, $search);
            $count_nuevo = Wedding_Marketplace_Leads::get_leads_count($proveedor_id, 'nuevo', $date_from, $date_to, $search);
            $count_proceso = Wedding_Marketplace_Leads::get_leads_count($proveedor_id, 'en_proceso', $date_from, $date_to, $search);
            $count_cerrado = Wedding_Marketplace_Leads::get_leads_count($proveedor_id, 'cerrado', $date_from, $date_to, $search);
            $recent_leads = Wedding_Marketplace_Leads::get_recent_leads($proveedor_id, 5);
            $all_leads = Wedding_Marketplace_Leads::get_leads($proveedor_id, $per_page, $offset, $status_filter, $date_from, $date_to, $search);
            $total_pages = (int) ceil($leads_count / $per_page);
            $filter_base_url = add_query_arg('section', $section, get_permalink());
            $debug_flag = isset($_REQUEST['wm_debug']) ? sanitize_text_field(wp_unslash($_REQUEST['wm_debug'])) : '';
            $debug_mode = in_array($debug_flag, array('1', 'true', 'yes', 'on'), true);
            ?>

            
            <?php
            /* Esta sección de depuración es solo para desarrollo y no debe mostrarse en producción. */
            if ($debug_mode && (current_user_can('administrator') || current_user_can('proveedor'))) : ?>
                <?php $last_post_debug = get_user_meta(get_current_user_id(), 'wm_last_post_debug', true); ?>
                <?php $last_acf_validation_debug = get_user_meta(get_current_user_id(), 'wm_last_acf_validation_debug', true); ?>
                <?php $last_acf_ajax_debug = get_user_meta(get_current_user_id(), 'wm_last_acf_ajax_debug', true); ?>
                <section class="wm-dashboard-section">
                    <h3><?php echo esc_html__('Depuración (SCF)', 'wedding-marketplace'); ?></h3>
                    <p><?php echo esc_html__('Esta sección solo es visible con ?wm_debug=1.', 'wedding-marketplace'); ?></p>
                    <div class="wm-dashboard-debug-notes">
                        <p><?php echo esc_html__('Notas:', 'wedding-marketplace'); ?></p>
                        <ul>
                            <li><?php echo esc_html__('Este bloque muestra el estado del request ACTUAL (normalmente GET).', 'wedding-marketplace'); ?></li>
                            <li><?php echo esc_html__('El bloque last_post_debug muestra el ÚLTIMO POST capturado en /admin-ajax.php.', 'wedding-marketplace'); ?></li>
                            <li><?php echo esc_html__('Los nonces (acf/scf) solo aparecen en POST; por eso suelen estar vacíos en el bloque principal.', 'wedding-marketplace'); ?></li>
                            <li><?php echo esc_html__('Si SCF (Smart Custom Fields) no está cargado en frontend, scf_class_exists será false y no habrá scf_nonce.', 'wedding-marketplace'); ?></li>
                        </ul>
                    </div>
                    <?php
                    $proveedor_post = $proveedor_id ? get_post($proveedor_id) : null;
                    $proveedor_author = $proveedor_post ? (int) $proveedor_post->post_author : 0;
                    $current_user_id = get_current_user_id();
                    $can_edit_post = $proveedor_id ? current_user_can('edit_post', $proveedor_id) : false;
                    $can_edit_others = current_user_can('edit_others_posts');
                    $can_edit_own = current_user_can('edit_posts');
                    $current_user = wp_get_current_user();
                    $user_roles = $current_user ? (array) $current_user->roles : array();
                    $user_caps = $current_user ? array_keys(array_filter((array) $current_user->allcaps)) : array();
                    $dashboard_context = class_exists('Wedding_Marketplace_Security') && method_exists('Wedding_Marketplace_Security', 'is_dashboard_context_for_debug')
                        ? Wedding_Marketplace_Security::is_dashboard_context_for_debug()
                        : false;
                    $scf_bypass_applied = class_exists('Wedding_Marketplace_Security') && method_exists('Wedding_Marketplace_Security', 'scf_bypass_applied')
                        ? Wedding_Marketplace_Security::scf_bypass_applied()
                        : false;
                    $scf_bypass_checked = class_exists('Wedding_Marketplace_Security') && method_exists('Wedding_Marketplace_Security', 'scf_bypass_checked')
                        ? Wedding_Marketplace_Security::scf_bypass_checked()
                        : false;
                    $scf_bypass_reason = class_exists('Wedding_Marketplace_Security') && method_exists('Wedding_Marketplace_Security', 'scf_bypass_reason')
                        ? Wedding_Marketplace_Security::scf_bypass_reason()
                        : '';
                    ?>
                    <pre><?php echo esc_html(print_r(array(
                        'debug_blocks' => array(
                            'current_request' => 'Datos del request actual (GET/POST actual).',
                            'last_post_debug' => 'Datos del último POST capturado en /admin-ajax.php.',
                        ),
                        'request_uri' => isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '',
                        'request_method' => isset($_SERVER['REQUEST_METHOD']) ? $_SERVER['REQUEST_METHOD'] : '',
                        'content_type' => isset($_SERVER['CONTENT_TYPE']) ? $_SERVER['CONTENT_TYPE'] : '',
                        'content_length' => isset($_SERVER['CONTENT_LENGTH']) ? $_SERVER['CONTENT_LENGTH'] : '',
                        'current_user_id' => $current_user_id,
                        'proveedor_id' => $proveedor_id,
                        'proveedor_post_type' => $proveedor_post ? $proveedor_post->post_type : '',
                        'proveedor_status' => $proveedor_post ? $proveedor_post->post_status : '',
                        'proveedor_author' => $proveedor_author,
                        'is_author_match' => $proveedor_author && $current_user_id ? ($proveedor_author === $current_user_id) : false,
                        'can_edit_post' => $can_edit_post,
                        'can_edit_others_posts' => $can_edit_others,
                        'can_edit_posts' => $can_edit_own,
                        'user_roles' => $user_roles,
                        'user_caps' => $user_caps,
                        'post_keys' => array_keys($_POST),
                        'request_keys' => array_keys($_REQUEST),
                        'scf_nonce' => isset($_POST['scf_nonce']) ? $_POST['scf_nonce'] : '',
                        'smart_custom_fields' => isset($_POST['smart-custom-fields']) ? $_POST['smart-custom-fields'] : '',
                        'acf_nonce' => isset($_POST['_acf_nonce']) ? $_POST['_acf_nonce'] : '',
                        'acf_form' => isset($_POST['_acf_form']) ? $_POST['_acf_form'] : '',
                        'acf_post_id' => isset($_POST['_acf_post_id']) ? $_POST['_acf_post_id'] : '',
                        'scf_class_exists' => class_exists('SCF'),
                        'scf_render_exists' => class_exists('SCF') ? method_exists('SCF', 'render') : false,
                        'smart_custom_fields_class_exists' => class_exists('Smart_Custom_Fields'),
                        'smart_custom_fields_render_exists' => class_exists('Smart_Custom_Fields') ? method_exists('Smart_Custom_Fields', 'render') : false,
                        'has_scf_render' => $has_scf_render,
                        'acf_form_exists' => $has_acf_form,
                        'scf_bypass_applied' => $scf_bypass_applied,
                        'scf_bypass_checked' => $scf_bypass_checked,
                        'scf_bypass_reason' => $scf_bypass_reason,
                        'is_dashboard_context' => $dashboard_context,
                        'http_referer' => isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : '',
                        'wp_http_referer' => isset($_REQUEST['_wp_http_referer']) ? wp_unslash($_REQUEST['_wp_http_referer']) : '',
                        'doing_ajax' => defined('DOING_AJAX') && DOING_AJAX,
                        'last_post_debug' => $last_post_debug,
                        'last_acf_validation_debug' => $last_acf_validation_debug,
                        'last_acf_ajax_debug' => $last_acf_ajax_debug,
                        'nonces_detected' => array(
                            'current_request' => array(
                                'acf_nonce' => isset($_POST['_acf_nonce']) ? $_POST['_acf_nonce'] : '',
                                'scf_nonce' => isset($_POST['scf_nonce']) ? $_POST['scf_nonce'] : '',
                                'smart_custom_fields' => isset($_POST['smart-custom-fields']) ? $_POST['smart-custom-fields'] : '',
                            ),
                            'last_post' => array(
                                'acf_nonce' => isset($last_post_debug['acf_nonce']) ? $last_post_debug['acf_nonce'] : '',
                                'scf_nonce' => isset($last_post_debug['scf_nonce']) ? $last_post_debug['scf_nonce'] : '',
                                'smart_custom_fields' => isset($last_post_debug['smart_custom_fields']) ? $last_post_debug['smart_custom_fields'] : '',
                            ),
                        ),
                    ), true)); ?></pre>
                    <pre id="wm-debug-dom-nonces">{"dom_nonces":"pending"}</pre>
                    <script>
                        window.addEventListener('load', function () {
                            var out = document.getElementById('wm-debug-dom-nonces');
                            if (!out) {
                                return;
                            }
                            var getValue = function (name) {
                                var el = document.querySelector('input[name="' + name + '"]');
                                return el ? el.value : '';
                            };
                            var data = {
                                dom_nonces: {
                                    acf_nonce: getValue('_acf_nonce'),
                                    acf_form: getValue('_acf_form'),
                                    acf_post_id: getValue('_acf_post_id'),
                                    scf_nonce: getValue('scf_nonce'),
                                    smart_custom_fields: getValue('smart-custom-fields')
                                }
                            };
                            out.textContent = JSON.stringify(data, null, 2);
                        });
                    </script>
                </section>
            <?php endif; ?>

            <?php if ('profile' === $section) : ?>
            <section class="wm-dashboard-section">
                <h3><?php echo esc_html__('Perfil Empresa', 'wedding-marketplace'); ?></h3>
                <?php if ($has_scf_render) : ?>
                    <?php
                    $render_scf_group($proveedor_id, 'group_wm_info_basica');
                    $render_scf_group($proveedor_id, 'group_wm_ubicacion_contacto');
                    $render_scf_group($proveedor_id, 'group_wm_redes_sociales');
                    $render_scf_group($proveedor_id, 'group_wm_configuracion');
                    ?>
                <?php elseif ($has_acf_form) : ?>
                    <?php
                    acf_form(array(
                        'post_id' => $proveedor_id,
                        'post_title' => true,
                        'post_content' => true,
                        'field_groups' => array(
                            'group_wm_info_basica',
                            'group_wm_ubicacion_contacto',
                            'group_wm_redes_sociales',
                            'group_wm_configuracion',
                        ),
                        'submit_value' => __('Guardar cambios', 'wedding-marketplace'),
                        'updated_message' => __('Perfil actualizado correctamente.', 'wedding-marketplace'),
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
                    <?php $render_scf_group($proveedor_id, 'group_wm_galeria'); ?>
                <?php elseif ($has_acf_form) : ?>
                    <?php
                    acf_form(array(
                        'post_id' => $proveedor_id,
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

            <?php if ('faqs' === $section) : ?>
            <section class="wm-dashboard-section">
                <h3><?php echo esc_html__('Preguntas Frecuentes', 'wedding-marketplace'); ?></h3>
                <?php if ($has_scf_render) : ?>
                    <?php $render_scf_group($proveedor_id, 'group_wm_faq'); ?>
                <?php elseif ($has_acf_form) : ?>
                    <?php
                    acf_form(array(
                        'post_id' => $proveedor_id,
                        'field_groups' => array('group_wm_faq'),
                        'submit_value' => __('Guardar FAQs', 'wedding-marketplace'),
                        'updated_message' => __('FAQs actualizadas correctamente.', 'wedding-marketplace'),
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
                    <?php
                    $base_args = array(
                        'wm_lead_from' => $date_from,
                        'wm_lead_to' => $date_to,
                        'wm_lead_search' => $search,
                    );
                    $views_count = (int) get_post_meta($proveedor_id, 'wm_views', true);
                    ?>
                    <div class="wm-stat">
                        <strong><?php echo (int) $views_count; ?></strong>
                        <span><?php echo esc_html__('Visitas al perfil', 'wedding-marketplace'); ?></span>
                    </div>
                    <a class="wm-stat" href="<?php echo esc_url(add_query_arg($base_args, $filter_base_url)); ?>">
                        <strong><?php echo (int) $leads_count; ?></strong>
                        <span><?php echo esc_html__('Solicitudes recibidas', 'wedding-marketplace'); ?></span>
                    </a>
                    <a class="wm-stat" href="<?php echo esc_url(add_query_arg(array_merge($base_args, array('wm_lead_status' => 'nuevo')), $filter_base_url)); ?>">
                        <strong><?php echo (int) $count_nuevo; ?></strong>
                        <span><?php echo esc_html__('Nuevas', 'wedding-marketplace'); ?></span>
                    </a>
                    <a class="wm-stat" href="<?php echo esc_url(add_query_arg(array_merge($base_args, array('wm_lead_status' => 'en_proceso')), $filter_base_url)); ?>">
                        <strong><?php echo (int) $count_proceso; ?></strong>
                        <span><?php echo esc_html__('En proceso', 'wedding-marketplace'); ?></span>
                    </a>
                    <a class="wm-stat" href="<?php echo esc_url(add_query_arg(array_merge($base_args, array('wm_lead_status' => 'cerrado')), $filter_base_url)); ?>">
                        <strong><?php echo (int) $count_cerrado; ?></strong>
                        <span><?php echo esc_html__('Cerradas', 'wedding-marketplace'); ?></span>
                    </a>
                </div>
                <?php
                $labels = array();
                $views_series = array();
                $leads_series = array();
                $daily_views = get_post_meta($proveedor_id, 'wm_views_daily', true);
                $daily_leads = get_post_meta($proveedor_id, 'wm_leads_daily', true);
                if (!is_array($daily_views)) {
                    $daily_views = array();
                }
                if (!is_array($daily_leads)) {
                    $daily_leads = array();
                }

                if ('12m' === $range) {
                    $month_keys = array();
                    for ($i = 11; $i >= 0; $i--) {
                        $month_key = wp_date('Y-m', strtotime('-' . $i . ' months'));
                        $month_keys[] = $month_key;
                        $labels[] = wp_date('M Y', strtotime($month_key . '-01'));
                        $views_series[] = 0;
                        $leads_series[] = 0;
                    }

                    foreach ($daily_views as $date_key => $count) {
                        $month = substr((string) $date_key, 0, 7);
                        $index = array_search($month, $month_keys, true);
                        if (false !== $index) {
                            $views_series[$index] += (int) $count;
                        }
                    }

                    foreach ($daily_leads as $date_key => $count) {
                        $month = substr((string) $date_key, 0, 7);
                        $index = array_search($month, $month_keys, true);
                        if (false !== $index) {
                            $leads_series[$index] += (int) $count;
                        }
                    }
                } else {
                    $range_days = ('7d' === $range) ? 7 : 30;
                    for ($i = $range_days - 1; $i >= 0; $i--) {
                        $date_key = wp_date('Y-m-d', strtotime('-' . $i . ' days'));
                        $labels[] = wp_date('d/m', strtotime($date_key));
                        $views_series[] = isset($daily_views[$date_key]) ? (int) $daily_views[$date_key] : 0;
                        $leads_series[] = isset($daily_leads[$date_key]) ? (int) $daily_leads[$date_key] : 0;
                    }
                }
                ?>
                <div class="wm-dashboard-charts">
                    <div class="wm-dashboard-chart">
                        <h4><?php echo esc_html__('Visitas', 'wedding-marketplace'); ?></h4>
                        <canvas id="wmViewsChart"></canvas>
                    </div>
                    <div class="wm-dashboard-chart">
                        <h4><?php echo esc_html__('Solicitudes', 'wedding-marketplace'); ?></h4>
                        <canvas id="wmLeadsChart"></canvas>
                    </div>
                </div>
                <script>
                    window.addEventListener('load', function () {
                        if (typeof Chart === 'undefined') {
                            return;
                        }
                        var labels = <?php echo wp_json_encode($labels); ?>;
                        var viewsData = <?php echo wp_json_encode($views_series); ?>;
                        var leadsData = <?php echo wp_json_encode($leads_series); ?>;

                        var viewsCtx = document.getElementById('wmViewsChart');
                        if (viewsCtx) {
                            new Chart(viewsCtx, {
                                type: 'line',
                                data: {
                                    labels: labels,
                                    datasets: [{
                                        label: 'Visitas',
                                        data: viewsData,
                                        borderColor: '#CE9661',
                                        backgroundColor: 'rgba(206, 150, 97, 0.15)',
                                        tension: 0.35,
                                        fill: true
                                    }]
                                },
                                options: {
                                    responsive: true,
                                    plugins: {
                                        legend: { display: false }
                                    },
                                    scales: {
                                        y: { beginAtZero: true }
                                    }
                                }
                            });
                        }

                        var leadsCtx = document.getElementById('wmLeadsChart');
                        if (leadsCtx) {
                            new Chart(leadsCtx, {
                                type: 'line',
                                data: {
                                    labels: labels,
                                    datasets: [{
                                        label: 'Solicitudes',
                                        data: leadsData,
                                        borderColor: '#1d1d1d',
                                        backgroundColor: 'rgba(29, 29, 29, 0.12)',
                                        tension: 0.35,
                                        fill: true
                                    }]
                                },
                                options: {
                                    responsive: true,
                                    plugins: {
                                        legend: { display: false }
                                    },
                                    scales: {
                                        y: { beginAtZero: true }
                                    }
                                }
                            });
                        }
                    });
                </script>
            </section>
            <?php endif; ?>

            <?php if ('leads' === $section) : ?>
            <section class="wm-dashboard-section">
                <h3><?php echo esc_html__('Solicitudes de Presupuesto', 'wedding-marketplace'); ?></h3>
                <div class="wm-dashboard-actions">
                    <?php
                    $export_url = add_query_arg(
                        array(
                            'action' => 'wm_export_leads',
                            'wm_lead_status' => $status_filter,
                            'wm_lead_from' => $date_from,
                            'wm_lead_to' => $date_to,
                            'wm_lead_search' => $search,
                        ),
                        admin_url('admin-post.php')
                    );
                    $export_url = wp_nonce_url($export_url, 'wm_export_leads', 'wm_export_nonce');
                    ?>
                    <a class="wm-export-button" href="<?php echo esc_url($export_url); ?>">
                        <?php echo esc_html__('Exportar CSV', 'wedding-marketplace'); ?>
                    </a>
                </div>
                <?php if (!empty($recent_leads)) : ?>
                    <!--div class="wm-dashboard-leads">
                        <h4><?php echo esc_html__('Últimas solicitudes', 'wedding-marketplace'); ?></h4>
                        <ul>
                            <?php foreach ($recent_leads as $lead) : ?>
                                <li>
                                    <strong><?php echo esc_html($lead->name); ?></strong>
                                    <span><?php echo esc_html($lead->email); ?></span>
                                    <small><?php echo esc_html($lead->created_at); ?></small>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div-->
                <?php endif; ?>
                <div class="wm-dashboard-leads-all">
                    <h4><?php echo esc_html__('Todas las solicitudes', 'wedding-marketplace'); ?></h4>
                    <form class="wm-leads-filter" method="get">
                        <input type="hidden" name="section" value="leads">
                        <!--label for="wm_lead_search"><?php echo esc_html__('Buscar', 'wedding-marketplace'); ?></label-->
                        <input type="search" name="wm_lead_search" id="wm_lead_search" value="<?php echo esc_attr($search); ?>" placeholder="<?php echo esc_attr__('Buscar solicitud', 'wedding-marketplace'); ?>">
                        <!--label for="wm_lead_status"><?php echo esc_html__('Filtrar por estado', 'wedding-marketplace'); ?></label-->
                        <select name="wm_lead_status" id="wm_lead_status">
                            <option value=""><?php echo esc_html__('Todos los estados', 'wedding-marketplace'); ?></option>
                            <?php foreach (Wedding_Marketplace_Leads::get_statuses() as $status) : ?>
                                <option value="<?php echo esc_attr($status); ?>" <?php selected($status_filter, $status); ?>>
                                    <?php echo esc_html($status); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <label for="wm_lead_from"><?php echo esc_html__('Desde', 'wedding-marketplace'); ?></label>
                        <input type="date" name="wm_lead_from" id="wm_lead_from" value="<?php echo esc_attr($date_from); ?>">
                        <label for="wm_lead_to"><?php echo esc_html__('Hasta', 'wedding-marketplace'); ?></label>
                        <input type="date" name="wm_lead_to" id="wm_lead_to" value="<?php echo esc_attr($date_to); ?>">
                        <button type="submit" aria-label="<?php echo esc_attr__('Buscar', 'wedding-marketplace'); ?>">
                            <span class="dashicons dashicons-search" aria-hidden="true"></span>
                            <!--span class="screen-reader-text"><?php echo esc_html__('Buscar', 'wedding-marketplace'); ?></span-->
                        </button>
                    </form>
                    <?php if (!empty($all_leads)) : ?>
                        <div class="wm-leads-rows">
                            <?php foreach ($all_leads as $lead) : ?>
                                <?php $messages = Wedding_Marketplace_Leads::get_messages($lead->id); ?>
                                <div class="wm-lead-row<?php echo 'cerrado' === $lead->status ? ' is-closed' : ''; ?>">
                                    <div class="wm-lead-row__main">
                                        <strong><?php echo esc_html($lead->name); ?></strong>
                                        <p><?php echo esc_html($lead->message); ?></p>
                                        <span class="wm-lead-status wm-lead-status--<?php echo esc_attr($lead->status); ?>">
                                            <?php echo esc_html(ucwords(str_replace('_', ' ', $lead->status))); ?>
                                        </span>
                                        <small><?php echo esc_html($lead->created_at); ?></small>
                                    </div>
                                    <div class="wm-lead-row__actions">
                                        <button type="button" class="wm-lead-card__reply" data-modal="wm-lead-modal-<?php echo (int) $lead->id; ?>" title="<?php echo esc_attr__('Responder', 'wedding-marketplace'); ?>" aria-label="<?php echo esc_attr__('Responder', 'wedding-marketplace'); ?>">
                                            <span class="dashicons dashicons-format-chat" aria-hidden="true"></span>
                                        </button>
                                        <form class="wm-lead-card__close js-wm-lead-close" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                                            <?php wp_nonce_field('wm_update_lead_status', 'wm_lead_nonce'); ?>
                                            <input type="hidden" name="action" value="wm_update_lead_status">
                                            <input type="hidden" name="lead_id" value="<?php echo (int) $lead->id; ?>">
                                            <input type="hidden" name="status" value="cerrado">
                                            <button type="submit" class="<?php echo 'cerrado' === $lead->status ? 'is-closed' : ''; ?>" title="<?php echo esc_attr__('Cerrar solicitud', 'wedding-marketplace'); ?>" aria-label="<?php echo esc_attr__('Cerrar solicitud', 'wedding-marketplace'); ?>">
                                                <span class="dashicons dashicons-yes" aria-hidden="true"></span>
                                            </button>
                                        </form>
                                    </div>
                                </div>

                                <div class="wm-modal" id="wm-lead-modal-<?php echo (int) $lead->id; ?>" aria-hidden="true">
                                    <div class="wm-modal__content">
                                        <button type="button" class="wm-modal__close" aria-label="<?php echo esc_attr__('Cerrar', 'wedding-marketplace'); ?>">×</button>
                                        <h4><?php echo esc_html__('Detalle de solicitud', 'wedding-marketplace'); ?></h4>
                                        <div class="wm-modal__meta">
                                            <p><strong><?php echo esc_html__('Nombre:', 'wedding-marketplace'); ?></strong> <?php echo esc_html($lead->name); ?></p>
                                            <p><strong><?php echo esc_html__('Email:', 'wedding-marketplace'); ?></strong> <?php echo esc_html($lead->email); ?></p>
                                            <?php if (!empty($lead->phone)) : ?>
                                                <p><strong><?php echo esc_html__('Teléfono:', 'wedding-marketplace'); ?></strong> <?php echo esc_html($lead->phone); ?></p>
                                            <?php endif; ?>
                                            <p><strong><?php echo esc_html__('Fecha:', 'wedding-marketplace'); ?></strong> <?php echo esc_html($lead->created_at); ?></p>
                                        </div>
                                        <div class="wm-modal__messages">
                                            <div class="wm-message wm-message--lead">
                                                <strong><?php echo esc_html($lead->name); ?></strong>
                                                <p><?php echo esc_html($lead->message); ?></p>
                                            </div>
                                            <?php if (!empty($messages)) : ?>
                                                <?php foreach ($messages as $message) : ?>
                                                    <?php $is_user_message = isset($message->sender_role) && 'usuario' === $message->sender_role; ?>
                                                    <div class="wm-message <?php echo $is_user_message ? 'wm-message--lead' : 'wm-message--provider'; ?>">
                                                        <strong><?php echo $is_user_message ? esc_html__('Usuario', 'wedding-marketplace') : esc_html__('Proveedor', 'wedding-marketplace'); ?></strong>
                                                        <p><?php echo esc_html($message->message); ?></p>
                                                        <small><?php echo esc_html($message->created_at); ?></small>
                                                    </div>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </div>
                                        <form class="wm-modal__form js-wm-lead-reply" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                                            <?php wp_nonce_field('wm_update_lead_status', 'wm_lead_nonce'); ?>
                                            <input type="hidden" name="action" value="wm_update_lead_status">
                                            <input type="hidden" name="lead_id" value="<?php echo (int) $lead->id; ?>">
                                            <!--label for="wm_status_<?php echo (int) $lead->id; ?>"><?php echo esc_html__('Estado', 'wedding-marketplace'); ?></label>
                                            <select id="wm_status_<?php echo (int) $lead->id; ?>" name="status">
                                                <?php foreach (Wedding_Marketplace_Leads::get_statuses() as $status) : ?>
                                                    <option value="<?php echo esc_attr($status); ?>" <?php selected($lead->status, $status); ?>>
                                                        <?php echo esc_html($status); ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                            <button type="submit"><?php echo esc_html__('Actualizar estado', 'wedding-marketplace'); ?></button-->
                                        </form>
                                        <form class="wm-modal__form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                                            <?php wp_nonce_field('wm_reply_lead', 'wm_reply_nonce'); ?>
                                            <input type="hidden" name="action" value="wm_reply_lead">
                                            <input type="hidden" name="lead_id" value="<?php echo (int) $lead->id; ?>">
                                            <label for="wm_reply_<?php echo (int) $lead->id; ?>"><?php echo esc_html__('Tu respuesta', 'wedding-marketplace'); ?></label>
                                            <textarea id="wm_reply_<?php echo (int) $lead->id; ?>" name="reply_message" rows="4" required></textarea>
                                            <button type="submit"><?php echo esc_html__('Enviar', 'wedding-marketplace'); ?></button>
                                        </form>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <?php if ($total_pages > 1) : ?>
                            <div class="wm-leads-pagination">
                                <?php for ($i = 1; $i <= $total_pages; $i++) : ?>
                                    <?php
                                    $url = add_query_arg(
                                        array(
                                            'section' => 'leads',
                                            'wm_lead_page' => $i,
                                            'wm_lead_status' => $status_filter,
                                            'wm_lead_from' => $date_from,
                                            'wm_lead_to' => $date_to,
                                            'wm_lead_search' => $search,
                                        ),
                                        get_permalink()
                                    );
                                    ?>
                                    <a class="wm-leads-page<?php echo $i === $page ? ' is-active' : ''; ?>" href="<?php echo esc_url($url); ?>">
                                        <?php echo (int) $i; ?>
                                    </a>
                                <?php endfor; ?>
                            </div>
                        <?php endif; ?>
                    <?php else : ?>
                        <p><?php echo esc_html__('No hay solicitudes aún.', 'wedding-marketplace'); ?></p>
                    <?php endif; ?>
                </div>
            </section>
            <?php endif; ?>

            <?php if ('plan' === $section) : ?>
            <section class="wm-dashboard-section">
                <h3><?php echo esc_html__('Mi Plan', 'wedding-marketplace'); ?></h3>
                <p><?php echo esc_html__('Tu plan se mostrará aquí próximamente.', 'wedding-marketplace'); ?></p>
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
    (function () {
        var buttons = document.querySelectorAll('.wm-lead-card__reply');
        if (!buttons.length) {
            return;
        }

        function closeModal(modal) {
            modal.classList.remove('is-open');
            modal.setAttribute('aria-hidden', 'true');
        }

        buttons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                var modalId = btn.getAttribute('data-modal');
                var modal = document.getElementById(modalId);
                if (!modal) {
                    return;
                }
                modal.classList.add('is-open');
                modal.setAttribute('aria-hidden', 'false');
            });
        });

        document.addEventListener('click', function (event) {
            var modal = event.target.closest('.wm-modal.is-open');
            if (!modal) {
                return;
            }
            if (event.target.classList.contains('wm-modal') || event.target.classList.contains('wm-modal__close')) {
                closeModal(modal);
            }
        });
    })();
</script>
