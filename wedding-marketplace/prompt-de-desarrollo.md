PROMPT PARA DESARROLLO: Plugin de Proveedores + Dashboards Frontend
CONTEXTO DEL PROYECTO
Estoy desarrollando una plataforma marketplace de bodas (tipo bodas.net) en WordPress. Necesito un plugin custom que gestione proveedores, sus servicios, y dashboards frontend para proveedores y usuarios finales (parejas).

El sitio base está construido con Elementor y debe integrarse perfectamente con él.

REQUERIMIENTOS TÉCNICOS GENERALES
Stack tecnológico obligatorio:
WordPress 6.x+
PHP 8.0+
Plugin custom (nombre sugerido: wedding-marketplace o proveedores-bodas)
ACF (Advanced Custom Fields) PRO o SCF (Smart Custom Fields) para custom fields
Elementor (base del sitio)
Compatibilidad con temas basados en Elementor (Hello Elementor, Astra, etc.)
Arquitectura:
Todo debe funcionar sin acceso al wp-admin para proveedores y usuarios
Dashboards frontend con URLs amigables (ej: /mi-cuenta/, /dashboard-proveedor/)
Sistema de roles y permisos custom
Seguridad: nonces, sanitización, validación de datos
Responsive y accesible
PARTE 1: PLUGIN BASE Y POST TYPE
1.1 Estructura del plugin
wedding-marketplace/
├── wedding-marketplace.php (archivo principal)
├── includes/
│   ├── class-post-types.php
│   ├── class-roles.php
│   ├── class-dashboard-proveedor.php
│   ├── class-dashboard-usuario.php
│   ├── class-likes.php
│   ├── class-security.php
│   └── class-helpers.php
├── templates/
│   ├── single-proveedor.php
│   ├── archive-proveedor.php
│   ├── dashboard-proveedor.php
│   └── dashboard-usuario.php
├── assets/
│   ├── css/
│   └── js/
└── README.md
1.2 Post Type: proveedor
Características:

Slug: proveedor
Público: Sí
Tiene archivo: Sí
Soporta: título, editor, thumbnail, excerpt, custom fields
Taxonomías custom:
categoria_proveedor (jerárquica): Floristerías, Fotógrafos, Catering, etc.
ciudad_proveedor (jerárquica): Madrid, Barcelona, etc.
servicios_proveedor (no jerárquica/tags): Ramos de novia, Decoración ceremonia, etc.
Rewrite: /proveedores/%categoria%/%postname%/
Capacidades custom (para control de permisos)
Código base esperado:

php
Copy
function wm_register_proveedor_post_type() {
    $labels = array(
        'name' => 'Proveedores',
        'singular_name' => 'Proveedor',
        // ... resto de labels
    );
    
    $args = array(
        'labels' => $labels,
        'public' => true,
        'has_archive' => true,
        'rewrite' => array('slug' => 'proveedores'),
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'),
        'show_in_rest' => true,
        'menu_icon' => 'dashicons-store',
        'capability_type' => 'proveedor',
        'map_meta_cap' => true,
    );
    
    register_post_type('proveedor', $args);
}
add_action('init', 'wm_register_proveedor_post_type');
PARTE 2: CUSTOM FIELDS (ACF/SCF)
2.1 Dependencia del plugin
El plugin debe:

Detectar si ACF PRO o SCF está instalado y activo
Si no está instalado, mostrar admin notice y no activarse
Incluir un archivo acf-fields.php o scf-fields.php con la configuración de campos
2.2 Grupos de campos requeridos
Grupo 1: Información Básica

nombre_comercial (text)
descripcion_corta (textarea, max 150 caracteres)
descripcion_completa (wysiwyg)
anio_inicio (number)
slogan (text)
Grupo 2: Ubicación y Contacto

direccion (text)
codigo_postal (text)
ciudad (select, dinámico desde taxonomía)
provincia (select)
pais (select, default: España)
telefono (text)
email_contacto (email)
sitio_web (url)
horario_comercial (textarea)
mapa (Google Map - ACF PRO)
Grupo 3: Redes Sociales

instagram (url)
facebook (url)
pinterest (url)
tiktok (url)
youtube (url)
Grupo 4: Galería

imagen_portada (image)
galeria_fotos (gallery, min 10, max 100)
Grupo 5: Servicios Ofrecidos (checkbox dinámico por categoría)

servicios_floristerias (checkbox): Ramos de novia, Decoración ceremonia, Preservación, etc.
servicios_fotografos (checkbox): Reportaje completo, Pre-boda, Álbum, etc.
(Crear grupos condicionales por categoría)
Grupo 6: Preguntas Frecuentes

pack_boda (textarea)
antelacion_contacto (select): 1 semana, 2 semanas, 1 mes, etc.
personalizacion (true/false)
desplazamiento (select): Sí, Sí consultar, No
cargo_desplazamiento (select)
envios_nacionales (true/false)
coste_envio (select)
asesoria (true/false)
recargo_asesoria (true/false)
formas_pago (checkbox): Transferencia, Tarjeta, Efectivo, PayPal, Bizum
Grupo 7: Configuración

estado_perfil (select): Borrador, Publicado, Pausado
acepta_presupuestos (true/false, default: true)
tiempo_respuesta (text, ej: "24 horas")
plan_contratado (select): Básico, Premium, Destacado
destacar_perfil (true/false)
2.3 Exportar configuración
Incluir en el plugin el JSON de ACF o código de SCF para auto-importar campos al activar el plugin.

PARTE 3: ROLES Y PERMISOS
3.1 Roles custom
Crear 2 roles nuevos:

Rol: proveedor

Puede: crear/editar/eliminar sus propios posts de tipo proveedor
Puede: subir archivos (imágenes)
Puede: ver estadísticas de su perfil
NO puede: acceder a wp-admin (redirigir a dashboard frontend)
NO puede: ver/editar posts de otros proveedores
Rol: usuario_pareja

Puede: dar "me gusta" a proveedores
Puede: solicitar presupuestos
Puede: gestionar favoritos
NO puede: acceder a wp-admin
3.2 Código de roles
php
Copy
function wm_add_custom_roles() {
    add_role('proveedor', 'Proveedor', array(
        'read' => true,
        'edit_posts' => false,
        'delete_posts' => false,
        'edit_proveedores' => true,
        'edit_published_proveedores' => true,
        'delete_proveedores' => true,
        'upload_files' => true,
    ));
    
    add_role('usuario_pareja', 'Usuario Pareja', array(
        'read' => true,
    ));
}
register_activation_hook(__FILE__, 'wm_add_custom_roles');
3.3 Redirección desde wp-admin
php
Copy
function wm_redirect_non_admin_users() {
    if (is_admin() && !current_user_can('administrator') && !(defined('DOING_AJAX') && DOING_AJAX)) {
        if (current_user_can('proveedor')) {
            wp_redirect(home_url('/dashboard-proveedor/'));
            exit;
        }
        if (current_user_can('usuario_pareja')) {
            wp_redirect(home_url('/mi-cuenta/'));
            exit;
        }
    }
}
add_action('admin_init', 'wm_redirect_non_admin_users');
PARTE 4: DASHBOARD FRONTEND PARA PROVEEDORES
4.1 Página del dashboard
Crear página programáticamente al activar plugin:

Slug: /dashboard-proveedor/
Template: templates/dashboard-proveedor.php
Acceso: solo usuarios con rol proveedor
4.2 Funcionalidades del dashboard
Menú lateral:

Mi Perfil (editar información)
Galería (subir/eliminar fotos)
Servicios (editar servicios ofrecidos)
Solicitudes de Presupuesto (inbox de leads)
Estadísticas (visitas, clics, leads)
Mi Plan (upgrade a premium)
Configuración (cambiar contraseña, notificaciones)
Formulario de edición:

Cargar datos actuales del post proveedor del usuario logueado
Campos editables con ACF Frontend Form o formulario custom
Validación y sanitización
Guardar con wp_update_post() y update_field() (ACF)
Subida de imágenes con Media Library o dropzone custom
Ejemplo de formulario ACF Frontend:

php
Copy
if (function_exists('acf_form')) {
    acf_form(array(
        'post_id' => $proveedor_id,
        'post_title' => true,
        'post_content' => true,
        'field_groups' => array('group_informacion_basica', 'group_contacto'),
        'submit_value' => 'Guardar Cambios',
        'updated_message' => 'Perfil actualizado correctamente',
    ));
}
4.3 Seguridad
Verificar is_user_logged_in()
Verificar current_user_can('proveedor')
Verificar que el usuario solo edite su propio post
Nonces en todos los formularios
Sanitización: sanitize_text_field(), sanitize_email(), esc_url(), etc.
PARTE 5: DASHBOARD FRONTEND PARA USUARIOS (PAREJAS)
5.1 Página del dashboard
Slug: /mi-cuenta/
Template: templates/dashboard-usuario.php
Acceso: usuarios con rol usuario_pareja o subscriber
5.2 Funcionalidades
Menú:

Mis Favoritos (proveedores con "me gusta")
Solicitudes Enviadas (historial de presupuestos)
Mi Boda (fecha, ciudad, presupuesto - opcional)
Configuración (datos personales, contraseña)
5.3 Sistema de "Me Gusta"
Tabla custom en base de datos:

sql
Copy
CREATE TABLE {$wpdb->prefix}proveedor_likes (
    id bigint(20) NOT NULL AUTO_INCREMENT,
    user_id bigint(20) NOT NULL,
    proveedor_id bigint(20) NOT NULL,
    created_at datetime DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY user_proveedor (user_id, proveedor_id)
);
Funciones:

php
Copy
// Dar like
function wm_add_like($user_id, $proveedor_id) {
    global $wpdb;
    $table = $wpdb->prefix . 'proveedor_likes';
    $wpdb->insert($table, array(
        'user_id' => $user_id,
        'proveedor_id' => $proveedor_id,
    ));
}

// Quitar like
function wm_remove_like($user_id, $proveedor_id) {
    global $wpdb;
    $table = $wpdb->prefix . 'proveedor_likes';
    $wpdb->delete($table, array(
        'user_id' => $user_id,
        'proveedor_id' => $proveedor_id,
    ));
}

// Verificar si tiene like
function wm_has_like($user_id, $proveedor_id) {
    global $wpdb;
    $table = $wpdb->prefix . 'proveedor_likes';
    $count = $wpdb->get_var($wpdb->prepare(
        "SELECT COUNT(*) FROM $table WHERE user_id = %d AND proveedor_id = %d",
        $user_id, $proveedor_id
    ));
    return $count > 0;
}

// Obtener favoritos del usuario
function wm_get_user_likes($user_id) {
    global $wpdb;
    $table = $wpdb->prefix . 'proveedor_likes';
    return $wpdb->get_col($wpdb->prepare(
        "SELECT proveedor_id FROM $table WHERE user_id = %d ORDER BY created_at DESC",
        $user_id
    ));
}
Botón de like (AJAX):

javascript
Copy
jQuery('.btn-like').on('click', function(e) {
    e.preventDefault();
    var proveedorId = $(this).data('proveedor-id');
    var $btn = $(this);
    
    $.ajax({
        url: wm_ajax.ajax_url,
        type: 'POST',
        data: {
            action: 'wm_toggle_like',
            proveedor_id: proveedorId,
            nonce: wm_ajax.nonce
        },
        success: function(response) {
            if (response.success) {
                $btn.toggleClass('liked');
                $btn.find('.count').text(response.data.count);
            }
        }
    });
});
PARTE 6: INTEGRACIÓN CON ELEMENTOR
6.1 Templates de Elementor
Crear Elementor Template para single-proveedor.php
Crear Elementor Template para archive-proveedor.php
Usar Dynamic Tags de Elementor para mostrar ACF fields
6.2 Widgets custom de Elementor (opcional pero recomendado)
Crear widgets para:

Ficha de Proveedor (card con imagen, nombre, categoría, botón)
Galería de Proveedor (lightbox)
Botón de Like
Formulario de Contacto/Presupuesto
Mapa de Ubicación
Ejemplo de widget básico:

php
Copy
class WM_Proveedor_Card_Widget extends \Elementor\Widget_Base {
    public function get_name() {
        return 'proveedor_card';
    }
    
    public function get_title() {
        return 'Ficha Proveedor';
    }
    
    protected function render() {
        // Código para renderizar la card
    }
}
6.3 Shortcodes
Crear shortcodes para usar en Elementor:

php
Copy
// [dashboard_proveedor]
// [dashboard_usuario]
// [proveedor_likes user_id="current"]
// [proveedor_grid categoria="floristerias" ciudad="madrid"]
PARTE 7: SEGURIDAD Y VALIDACIONES
Checklist de seguridad:
✅ Nonces en todos los formularios
✅ wp_verify_nonce() en todos los handlers
✅ current_user_can() antes de cualquier acción
✅ Sanitización de inputs: sanitize_text_field(), sanitize_email(), esc_url()
✅ Escapado de outputs: esc_html(), esc_attr(), wp_kses_post()
✅ Prepared statements en queries custom
✅ Validación de tipos de archivo en uploads
✅ Rate limiting en AJAX (prevenir spam)
✅ CSRF protection
✅ Verificar ownership (usuario solo edita sus propios posts)
PARTE 8: ACTIVACIÓN Y DESACTIVACIÓN DEL PLUGIN
Al activar:
Crear roles custom
Crear páginas (dashboard-proveedor, mi-cuenta)
Crear tabla proveedor_likes
Flush rewrite rules
Importar campos ACF/SCF
Al desactivar:
Flush rewrite rules
Al desinstalar (uninstall.php):
Eliminar roles custom
Eliminar páginas creadas
Eliminar tabla proveedor_likes
Eliminar opciones del plugin
PARTE 9: ENTREGABLES ESPERADOS
Plugin funcional con estructura modular
Documentación (README.md) con:
Requisitos
Instalación
Configuración
Hooks y filters disponibles
Campos ACF/SCF exportados (JSON o código)
Templates básicos (HTML + CSS responsive)
Código comentado y siguiendo WordPress Coding Standards
Compatibilidad con PHP 8.0+ y WordPress 6.x+
PARTE 10: CONSIDERACIONES ADICIONALES
Performance:
Cachear queries pesadas (transients)
Lazy loading de imágenes en galerías
Paginación en listados
SEO:
Schema.org markup para proveedores (LocalBusiness)
Open Graph tags
Breadcrumbs
Futuras expansiones:
Sistema de valoraciones/opiniones
Solicitud de presupuestos (formulario + notificaciones)
Estadísticas avanzadas (Google Analytics integration)
Planes de suscripción (WooCommerce Subscriptions)
Módulo de ferias
PREGUNTAS PARA EL DESARROLLADOR
Antes de empezar, confirmar:

¿Usarás ACF PRO o SCF? (recomiendo ACF PRO por Google Maps y frontend forms)
¿El tema base es Hello Elementor u otro?
¿Necesitas diseño visual (CSS) o solo funcionalidad?
¿Hay algún plugin de membresías ya instalado? (ej: MemberPress, Paid Memberships Pro)
¿Necesitas pasarela de pago para planes premium desde el inicio?
RESUMEN EJECUTIVO
Objetivo: Plugin WordPress que gestione proveedores de bodas con dashboards frontend (sin wp-admin), sistema de likes, y total integración con Elementor y ACF/SCF.

Componentes principales:

Post type proveedor + taxonomías
50+ custom fields (ACF/SCF)
2 roles custom (proveedor, usuario_pareja)
Dashboard frontend para proveedores (edición de perfil)
Dashboard frontend para usuarios (favoritos)
Sistema de likes (tabla custom + AJAX)
Seguridad y validaciones
Integración con Elementor (templates + widgets)
Tiempo estimado: 80-120 horas de desarrollo (según complejidad del diseño)