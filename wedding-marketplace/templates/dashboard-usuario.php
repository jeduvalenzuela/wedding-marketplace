<?php

if (!defined('ABSPATH')) {
    exit;
}

$user_id = get_current_user_id();
$current_user = get_userdata($user_id);
$likes = Wedding_Marketplace_Likes::get_user_likes($user_id);
$status_filter = isset($_GET['wm_user_lead_status']) ? sanitize_text_field(wp_unslash($_GET['wm_user_lead_status'])) : '';
$date_from = isset($_GET['wm_user_lead_from']) ? sanitize_text_field(wp_unslash($_GET['wm_user_lead_from'])) : '';
$date_to = isset($_GET['wm_user_lead_to']) ? sanitize_text_field(wp_unslash($_GET['wm_user_lead_to'])) : '';
$search = isset($_GET['wm_user_lead_search']) ? sanitize_text_field(wp_unslash($_GET['wm_user_lead_search'])) : '';
$page = isset($_GET['wm_user_lead_page']) ? max(1, (int) $_GET['wm_user_lead_page']) : 1;
$section = isset($_GET['section']) ? sanitize_key(wp_unslash($_GET['section'])) : 'favorites';
$allowed_sections = array('favorites', 'leads', 'wedding', 'settings');
if (!in_array($section, $allowed_sections, true)) {
    $section = 'favorites';
}
$base_url = get_permalink();
$update_status = isset($_GET['update']) ? sanitize_text_field(wp_unslash($_GET['update'])) : '';
$reply_status = isset($_GET['wm_reply_status']) ? sanitize_text_field(wp_unslash($_GET['wm_reply_status'])) : '';
$name = $current_user ? $current_user->first_name : '';
$last_name = $current_user ? $current_user->last_name : '';
$email = $current_user ? $current_user->user_email : '';
$phone = get_user_meta($user_id, 'wm_phone', true);
$partner_name = get_user_meta($user_id, 'wm_partner_name', true);
$wedding_date = get_user_meta($user_id, 'wm_wedding_date', true);
$wedding_city = get_user_meta($user_id, 'wm_wedding_city', true);
$guest_count = get_user_meta($user_id, 'wm_guest_count', true);
$budget = get_user_meta($user_id, 'wm_budget', true);
$per_page = 10;
$offset = ($page - 1) * $per_page;
$leads_count = Wedding_Marketplace_Leads::get_user_leads_count($user_id, $status_filter, $date_from, $date_to, $search);
$user_leads = Wedding_Marketplace_Leads::get_user_leads($user_id, $per_page, $offset, $status_filter, $date_from, $date_to, $search);
$total_pages = (int) ceil($leads_count / $per_page);
?>
<div class="wm-dashboard wm-dashboard-usuario">
    <h2><?php echo esc_html__('Mi Cuenta', 'wedding-marketplace'); ?></h2>

    <nav class="wm-dashboard-menu">
        <button class="wm-dashboard-menu__toggle" type="button" aria-expanded="false" aria-controls="wm-dashboard-menu-list">
            <?php echo esc_html__('Menú', 'wedding-marketplace'); ?>
        </button>
        <ul>
            <li><a class="<?php echo 'favorites' === $section ? 'is-active' : ''; ?>" href="<?php echo esc_url(add_query_arg('section', 'favorites', $base_url)); ?>"><?php echo esc_html__('Mis Favoritos', 'wedding-marketplace'); ?></a></li>
            <li><a class="<?php echo 'leads' === $section ? 'is-active' : ''; ?>" href="<?php echo esc_url(add_query_arg('section', 'leads', $base_url)); ?>"><?php echo esc_html__('Solicitudes Enviadas', 'wedding-marketplace'); ?></a></li>
            <li><a class="<?php echo 'wedding' === $section ? 'is-active' : ''; ?>" href="<?php echo esc_url(add_query_arg('section', 'wedding', $base_url)); ?>"><?php echo esc_html__('Mi Boda', 'wedding-marketplace'); ?></a></li>
            <li><a class="<?php echo 'settings' === $section ? 'is-active' : ''; ?>" href="<?php echo esc_url(add_query_arg('section', 'settings', $base_url)); ?>"><?php echo esc_html__('Configuración', 'wedding-marketplace'); ?></a></li>
            <li><a class="wm-dashboard-logout" style="color:#fff;background:#ce9661;" href="<?php echo esc_url(wp_logout_url(home_url('/'))); ?>"><?php echo esc_html__('Cerrar sesión', 'wedding-marketplace'); ?></a></li>
        </ul>
    </nav>

    <div class="wm-dashboard-content">
        <?php if ('favorites' === $section) : ?>
        <section class="wm-dashboard-section">
            <h3><?php echo esc_html__('Mis Favoritos', 'wedding-marketplace'); ?></h3>
            <?php if (!empty($likes)) : ?>
                <ul class="wm-favoritos">
                    <?php foreach ($likes as $proveedor_id) : ?>
                        <li>
                            <a href="<?php echo esc_url(get_permalink($proveedor_id)); ?>">
                                <?php echo esc_html(get_the_title($proveedor_id)); ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else : ?>
                <p><?php echo esc_html__('Aún no tienes proveedores favoritos.', 'wedding-marketplace'); ?></p>
            <?php endif; ?>
        </section>
        <?php endif; ?>

        <?php if ('leads' === $section) : ?>
        <section class="wm-dashboard-section">
        <h3><?php echo esc_html__('Solicitudes Enviadas', 'wedding-marketplace'); ?></h3>
        <?php if ('success' === $reply_status) : ?>
            <p class="wm-register__success"><?php echo esc_html__('Mensaje enviado correctamente.', 'wedding-marketplace'); ?></p>
        <?php elseif ('error' === $reply_status) : ?>
            <p class="wm-register__error"><?php echo esc_html__('No se pudo enviar el mensaje.', 'wedding-marketplace'); ?></p>
        <?php endif; ?>
        <form class="wm-leads-filter" method="get">
            <input type="hidden" name="section" value="leads">
            <!--label for="wm_user_lead_search"><?php echo esc_html__('Buscar', 'wedding-marketplace'); ?></label-->
            <input type="search" name="wm_user_lead_search" id="wm_user_lead_search" value="<?php echo esc_attr($search); ?>" placeholder="<?php echo esc_attr__('Buscar...', 'wedding-marketplace'); ?>">
            <!--label for="wm_user_lead_status"><?php echo esc_html__('Estado', 'wedding-marketplace'); ?></label-->
            <!--select name="wm_user_lead_status" id="wm_user_lead_status">
                <option value=""><?php echo esc_html__('Todos los estados', 'wedding-marketplace'); ?></option>
                <?php foreach (Wedding_Marketplace_Leads::get_statuses() as $status) : ?>
                    <option value="<?php echo esc_attr($status); ?>" <?php selected($status_filter, $status); ?>>
                        <?php echo esc_html($status); ?>
                    </option>
                <?php endforeach; ?>
            </select-->
            <label for="wm_user_lead_from"><?php echo esc_html__('Desde', 'wedding-marketplace'); ?></label>
            <input type="date" name="wm_user_lead_from" id="wm_user_lead_from" value="<?php echo esc_attr($date_from); ?>">
            <label for="wm_user_lead_to"><?php echo esc_html__('Hasta', 'wedding-marketplace'); ?></label>
            <input type="date" name="wm_user_lead_to" id="wm_user_lead_to" value="<?php echo esc_attr($date_to); ?>">
            <button type="submit" aria-label="<?php echo esc_attr__('Buscar', 'wedding-marketplace'); ?>">
                <span class="dashicons dashicons-search" aria-hidden="true"></span>
                <!--span class="screen-reader-text"><?php echo esc_html__('Buscar', 'wedding-marketplace'); ?></span-->
            </button>
        </form>

        <?php if (!empty($user_leads)) : ?>
            <div class="wm-leads-rows">
                <?php foreach ($user_leads as $lead) : ?>
                    <?php
                    $messages = Wedding_Marketplace_Leads::get_messages($lead->id);
                    $has_provider = !empty($lead->proveedor_id);
                    $provider_title = $has_provider ? get_the_title($lead->proveedor_id) : __('Proveedor no disponible', 'wedding-marketplace');
                    $provider_link = $has_provider ? get_permalink($lead->proveedor_id) : '';
                    ?>
                    <div class="wm-lead-row<?php echo 'cerrado' === $lead->status ? ' is-closed' : ''; ?>">
                        <div class="wm-lead-row__main">
                            <strong>
                                <?php if ($provider_link) : ?>
                                    <a href="<?php echo esc_url($provider_link); ?>"><?php echo esc_html($provider_title); ?></a>
                                <?php else : ?>
                                    <?php echo esc_html($provider_title); ?>
                                <?php endif; ?>
                            </strong>
                            <p><?php echo esc_html($lead->message); ?></p>
                            <span class="wm-lead-status wm-lead-status--<?php echo esc_attr($lead->status); ?>">
                                <?php echo esc_html(ucwords(str_replace('_', ' ', $lead->status))); ?>
                            </span>
                            <small><?php echo esc_html($lead->created_at); ?></small>
                        </div>
                        <div class="wm-lead-row__actions">
                            <button type="button" class="wm-lead-card__reply" data-modal="wm-user-lead-modal-<?php echo (int) $lead->id; ?>" title="<?php echo esc_attr__('Ver conversación', 'wedding-marketplace'); ?>" aria-label="<?php echo esc_attr__('Ver conversación', 'wedding-marketplace'); ?>">
                                <span class="dashicons dashicons-format-chat" aria-hidden="true"></span>
                            </button>
                        </div>
                    </div>

                    <div class="wm-modal" id="wm-user-lead-modal-<?php echo (int) $lead->id; ?>" aria-hidden="true">
                        <div class="wm-modal__content">
                            <button type="button" class="wm-modal__close" aria-label="<?php echo esc_attr__('Cerrar', 'wedding-marketplace'); ?>">×</button>
                            <h4><?php echo esc_html__('Conversación con proveedor', 'wedding-marketplace'); ?></h4>
                            <div class="wm-modal__meta">
                                <p><strong><?php echo esc_html__('Proveedor:', 'wedding-marketplace'); ?></strong> <?php echo esc_html($provider_title); ?></p>
                                <p><strong><?php echo esc_html__('Estado:', 'wedding-marketplace'); ?></strong> <?php echo esc_html(ucwords(str_replace('_', ' ', $lead->status))); ?></p>
                                <p><strong><?php echo esc_html__('Fecha:', 'wedding-marketplace'); ?></strong> <?php echo esc_html($lead->created_at); ?></p>
                            </div>
                            <div class="wm-modal__messages">
                                <div class="wm-message wm-message--lead">
                                    <strong><?php echo esc_html__('Tú', 'wedding-marketplace'); ?></strong>
                                    <p><?php echo esc_html($lead->message); ?></p>
                                </div>
                                <?php if (!empty($messages)) : ?>
                                    <?php foreach ($messages as $message) : ?>
                                        <?php $is_provider_message = isset($message->sender_role) && 'proveedor' === $message->sender_role; ?>
                                        <div class="wm-message <?php echo $is_provider_message ? 'wm-message--provider' : 'wm-message--lead'; ?>">
                                            <strong><?php echo $is_provider_message ? esc_html__('Proveedor', 'wedding-marketplace') : esc_html__('Tú', 'wedding-marketplace'); ?></strong>
                                            <p><?php echo esc_html($message->message); ?></p>
                                            <small><?php echo esc_html($message->created_at); ?></small>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                            <form class="wm-modal__form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                                <?php wp_nonce_field('wm_reply_lead', 'wm_reply_nonce'); ?>
                                <input type="hidden" name="action" value="wm_reply_lead">
                                <input type="hidden" name="lead_id" value="<?php echo (int) $lead->id; ?>">
                                <label for="wm_user_reply_<?php echo (int) $lead->id; ?>"><?php echo esc_html__('Tu mensaje', 'wedding-marketplace'); ?></label>
                                <textarea id="wm_user_reply_<?php echo (int) $lead->id; ?>" name="reply_message" rows="4" required></textarea>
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
                                'wm_user_lead_page' => $i,
                                'wm_user_lead_status' => $status_filter,
                                'wm_user_lead_from' => $date_from,
                                'wm_user_lead_to' => $date_to,
                                'wm_user_lead_search' => $search,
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
            <p><?php echo esc_html__('No has enviado solicitudes aún.', 'wedding-marketplace'); ?></p>
        <?php endif; ?>
        </section>
        <?php endif; ?>

        <?php if ('wedding' === $section) : ?>
        <section class="wm-dashboard-section">
        <h3><?php echo esc_html__('Mi Boda', 'wedding-marketplace'); ?></h3>
        <?php if ('success' === $update_status) : ?>
            <p class="wm-register__success"><?php echo esc_html__('Datos actualizados correctamente.', 'wedding-marketplace'); ?></p>
        <?php elseif ('missing' === $update_status) : ?>
            <p class="wm-register__error"><?php echo esc_html__('Completa los campos obligatorios.', 'wedding-marketplace'); ?></p>
        <?php elseif ('exists' === $update_status) : ?>
            <p class="wm-register__error"><?php echo esc_html__('El email ya está en uso.', 'wedding-marketplace'); ?></p>
        <?php elseif ('error' === $update_status) : ?>
            <p class="wm-register__error"><?php echo esc_html__('No se pudieron guardar los cambios.', 'wedding-marketplace'); ?></p>
        <?php endif; ?>
        <form class="wm-register__form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
            <input type="hidden" name="action" value="wm_update_usuario">
            <?php wp_nonce_field('wm_update_usuario', 'wm_update_usuario_nonce'); ?>

            <div class="wm-register__grid">
                <label>
                    <?php echo esc_html__('Nombre', 'wedding-marketplace'); ?>
                    <input type="text" name="name" value="<?php echo esc_attr($name); ?>" required>
                </label>

                <label>
                    <?php echo esc_html__('Apellido', 'wedding-marketplace'); ?>
                    <input type="text" name="last_name" value="<?php echo esc_attr($last_name); ?>" required>
                </label>

                <label>
                    <?php echo esc_html__('Email', 'wedding-marketplace'); ?>
                    <input type="email" name="email" value="<?php echo esc_attr($email); ?>" required>
                </label>

                <label>
                    <?php echo esc_html__('Teléfono', 'wedding-marketplace'); ?>
                    <input type="text" name="phone" value="<?php echo esc_attr($phone); ?>">
                </label>

                <label>
                    <?php echo esc_html__('Nombre de tu pareja', 'wedding-marketplace'); ?>
                    <input type="text" name="partner_name" value="<?php echo esc_attr($partner_name); ?>">
                </label>

                <label>
                    <?php echo esc_html__('Fecha de la boda', 'wedding-marketplace'); ?>
                    <input type="date" name="wedding_date" value="<?php echo esc_attr($wedding_date); ?>">
                </label>

                <label>
                    <?php echo esc_html__('Ciudad de la boda', 'wedding-marketplace'); ?>
                    <input type="text" name="wedding_city" value="<?php echo esc_attr($wedding_city); ?>">
                </label>

                <label>
                    <?php echo esc_html__('Número de invitados (estimado)', 'wedding-marketplace'); ?>
                    <input type="number" name="guest_count" min="1" value="<?php echo esc_attr($guest_count); ?>">
                </label>

                <label>
                    <?php echo esc_html__('Presupuesto estimado', 'wedding-marketplace'); ?>
                    <input type="text" name="budget" value="<?php echo esc_attr($budget); ?>" placeholder="Ej: 2.500.000">
                </label>
            </div>

            <button type="submit" class="wm-btn wm-btn--primary">
                <?php echo esc_html__('Guardar cambios', 'wedding-marketplace'); ?>
            </button>
        </form>
        </section>
        <?php endif; ?>

        <?php if ('settings' === $section) : ?>
        <section class="wm-dashboard-section">
            <h3><?php echo esc_html__('Configuración', 'wedding-marketplace'); ?></h3>
            <p><?php echo esc_html__('Puedes gestionar tu cuenta desde la sección Mi Boda.', 'wedding-marketplace'); ?></p>
        </section>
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
