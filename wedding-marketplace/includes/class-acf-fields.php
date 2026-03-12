<?php

if (!defined('ABSPATH')) {
    exit;
}

class Wedding_Marketplace_Fields {
    public static function init() {
        add_action('acf/init', array(__CLASS__, 'register_fields'));
        add_filter('acf/load_value/key=field_wm_imagen_portada', array(__CLASS__, 'load_imagen_portada'), 10, 3);
        add_filter('acf/update_value/key=field_wm_imagen_portada', array(__CLASS__, 'sync_featured_image'), 10, 3);
        add_filter('acf/load_value/key=field_wm_estado_perfil', array(__CLASS__, 'load_estado_perfil_from_status'), 10, 3);
        add_filter('acf/update_value/key=field_wm_estado_perfil', array(__CLASS__, 'sync_status_from_estado_perfil'), 10, 3);
        add_filter('acf/load_value/key=field_wm_categoria_proveedor', array(__CLASS__, 'load_categoria_proveedor_terms'), 10, 3);
        add_filter('acf/update_value/key=field_wm_categoria_proveedor', array(__CLASS__, 'sync_categoria_proveedor_terms'), 10, 3);
    }

    public static function load_estado_perfil_from_status($value, $post_id, $field) {
        if (!is_numeric($post_id)) {
            return $value;
        }

        $post = get_post((int) $post_id);
        if (!$post) {
            return $value;
        }

        if ('publish' === $post->post_status) {
            return 'publicado';
        }

        if ('draft' === $post->post_status) {
            return 'borrador';
        }

        if ('private' === $post->post_status) {
            return 'pausado';
        }

        return $value;
    }

    public static function sync_status_from_estado_perfil($value, $post_id, $field) {
        if (!is_numeric($post_id)) {
            return $value;
        }

        $new_status = null;
        if ('publicado' === $value) {
            $new_status = 'publish';
        } elseif ('borrador' === $value) {
            $new_status = 'draft';
        } elseif ('pausado' === $value) {
            $new_status = 'private';
        }

        if ($new_status) {
            wp_update_post(array(
                'ID' => (int) $post_id,
                'post_status' => $new_status,
            ));
        }

        return $value;
    }

    public static function load_categoria_proveedor_terms($value, $post_id, $field) {
        if (!is_numeric($post_id)) {
            return $value;
        }

        if (!taxonomy_exists('categoria_proveedor')) {
            return $value;
        }

        $terms = wp_get_post_terms((int) $post_id, 'categoria_proveedor', array('fields' => 'ids'));
        if (is_wp_error($terms)) {
            return '';
        }

        return !empty($terms) ? (int) $terms[0] : '';
    }

    public static function sync_categoria_proveedor_terms($value, $post_id, $field) {
        if (!is_numeric($post_id)) {
            return $value;
        }

        if (!taxonomy_exists('categoria_proveedor')) {
            return $value;
        }

        $term_id = (int) $value;
        if ($term_id > 0) {
            $term = get_term($term_id, 'categoria_proveedor');
            if (!is_wp_error($term)) {
                wp_set_post_terms((int) $post_id, array($term_id), 'categoria_proveedor', false);
            }
        } else {
            wp_set_post_terms((int) $post_id, array(), 'categoria_proveedor', false);
        }

        return $value;
    }

    public static function load_imagen_portada($value, $post_id, $field) {
        if (!empty($value)) {
            return $value;
        }

        if (!is_numeric($post_id)) {
            return $value;
        }

        $thumb_id = get_post_thumbnail_id((int) $post_id);
        if ($thumb_id) {
            return $thumb_id;
        }

        return $value;
    }

    public static function sync_featured_image($value, $post_id, $field) {
        if (!is_numeric($post_id)) {
            return $value;
        }

        $image_id = 0;
        if (is_array($value) && isset($value['ID'])) {
            $image_id = (int) $value['ID'];
        } else {
            $image_id = (int) $value;
        }

        if ($image_id) {
            set_post_thumbnail((int) $post_id, $image_id);
        } else {
            delete_post_thumbnail((int) $post_id);
        }

        return $value;
    }

    public static function register_fields() {
        if (!function_exists('acf_add_local_field_group')) {
            return;
        }

        acf_add_local_field_group(array(
            'key' => 'group_wm_info_basica',
            'title' => __('Información Básica', 'wedding-marketplace'),
            'fields' => array(
                array(
                    'key' => 'field_wm_categoria_proveedor',
                    'label' => __('Categoría', 'wedding-marketplace'),
                    'name' => 'categoria_proveedor',
                    'type' => 'taxonomy',
                    'taxonomy' => 'categoria_proveedor',
                    'field_type' => 'select',
                    'return_format' => 'id',
                    'allow_null' => 1,
                ),
                array(
                    'key' => 'field_wm_anio_inicio',
                    'label' => __('Año de Inicio', 'wedding-marketplace'),
                    'name' => 'anio_inicio',
                    'type' => 'number',
                ),
                array(
                    'key' => 'field_wm_slogan',
                    'label' => __('Slogan', 'wedding-marketplace'),
                    'name' => 'slogan',
                    'type' => 'text',
                ),
            ),
            'location' => array(
                array(
                    array(
                        'param' => 'post_type',
                        'operator' => '==',
                        'value' => 'proveedor',
                    ),
                ),
            ),
        ));

        acf_add_local_field_group(array(
            'key' => 'group_wm_ubicacion_contacto',
            'title' => __('Ubicación y Contacto', 'wedding-marketplace'),
            'fields' => array(
                array(
                    'key' => 'field_wm_direccion',
                    'label' => __('Dirección', 'wedding-marketplace'),
                    'name' => 'direccion',
                    'type' => 'text',
                ),
                array(
                    'key' => 'field_wm_codigo_postal',
                    'label' => __('Código Postal', 'wedding-marketplace'),
                    'name' => 'codigo_postal',
                    'type' => 'text',
                ),
                array(
                    'key' => 'field_wm_ciudad',
                    'label' => __('Ciudad', 'wedding-marketplace'),
                    'name' => 'ciudad',
                    'type' => 'taxonomy',
                    'taxonomy' => 'ciudad_proveedor',
                    'field_type' => 'select',
                    'return_format' => 'id',
                ),
                array(
                    'key' => 'field_wm_provincia',
                    'label' => __('Provincia', 'wedding-marketplace'),
                    'name' => 'provincia',
                    'type' => 'select',
                    'choices' => array(
                        'madrid' => 'Madrid',
                        'barcelona' => 'Barcelona',
                        'valencia' => 'Valencia',
                        'sevilla' => 'Sevilla',
                    ),
                    'allow_null' => 1,
                ),
                array(
                    'key' => 'field_wm_pais',
                    'label' => __('País', 'wedding-marketplace'),
                    'name' => 'pais',
                    'type' => 'select',
                    'choices' => array(
                        'es' => 'España',
                        'pt' => 'Portugal',
                        'fr' => 'Francia',
                    ),
                    'default_value' => 'es',
                ),
                array(
                    'key' => 'field_wm_telefono',
                    'label' => __('Teléfono', 'wedding-marketplace'),
                    'name' => 'telefono',
                    'type' => 'text',
                ),
                array(
                    'key' => 'field_wm_email_contacto',
                    'label' => __('Email de Contacto', 'wedding-marketplace'),
                    'name' => 'email_contacto',
                    'type' => 'email',
                ),
                array(
                    'key' => 'field_wm_sitio_web',
                    'label' => __('Sitio Web', 'wedding-marketplace'),
                    'name' => 'sitio_web',
                    'type' => 'url',
                ),
                array(
                    'key' => 'field_wm_horario_comercial',
                    'label' => __('Horario Comercial', 'wedding-marketplace'),
                    'name' => 'horario_comercial',
                    'type' => 'textarea',
                ),
            ),
            'location' => array(
                array(
                    array(
                        'param' => 'post_type',
                        'operator' => '==',
                        'value' => 'proveedor',
                    ),
                ),
            ),
        ));

        acf_add_local_field_group(array(
            'key' => 'group_wm_redes_sociales',
            'title' => __('Redes Sociales', 'wedding-marketplace'),
            'fields' => array(
                array(
                    'key' => 'field_wm_instagram',
                    'label' => __('Instagram', 'wedding-marketplace'),
                    'name' => 'instagram',
                    'type' => 'url',
                ),
                array(
                    'key' => 'field_wm_facebook',
                    'label' => __('Facebook', 'wedding-marketplace'),
                    'name' => 'facebook',
                    'type' => 'url',
                ),
                array(
                    'key' => 'field_wm_pinterest',
                    'label' => __('Pinterest', 'wedding-marketplace'),
                    'name' => 'pinterest',
                    'type' => 'url',
                ),
                array(
                    'key' => 'field_wm_tiktok',
                    'label' => __('TikTok', 'wedding-marketplace'),
                    'name' => 'tiktok',
                    'type' => 'url',
                ),
                array(
                    'key' => 'field_wm_youtube',
                    'label' => __('YouTube', 'wedding-marketplace'),
                    'name' => 'youtube',
                    'type' => 'url',
                ),
            ),
            'location' => array(
                array(
                    array(
                        'param' => 'post_type',
                        'operator' => '==',
                        'value' => 'proveedor',
                    ),
                ),
            ),
        ));

        acf_add_local_field_group(array(
            'key' => 'group_wm_galeria',
            'title' => __('Galería', 'wedding-marketplace'),
            'show_in_rest' => 1,
            'fields' => array(
                array(
                    'key' => 'field_wm_imagen_portada',
                    'label' => __('Imagen destacada', 'wedding-marketplace'),
                    'name' => 'imagen_portada',
                    'type' => 'image',
                    'return_format' => 'id',
                    'preview_size' => 'medium',
                    'library' => 'all',
                ),
                array(
                    'key' => 'field_wm_galeria_fotos',
                    'label' => __('Galería de Fotos', 'wedding-marketplace'),
                    'name' => 'galeria_fotos',
                    'type' => 'gallery',
                    'max' => 100,
                    'return_format' => 'id',
                ),
            ),
            'location' => array(
                array(
                    array(
                        'param' => 'post_type',
                        'operator' => '==',
                        'value' => 'proveedor',
                    ),
                ),
                array(
                    array(
                        'param' => 'post_type',
                        'operator' => '==',
                        'value' => 'feria_boda',
                    ),
                ),
            ),
        ));


        acf_add_local_field_group(array(
            'key' => 'group_wm_faq',
            'title' => __('Preguntas Frecuentes', 'wedding-marketplace'),
            'fields' => array(
                self::get_faq_field_definition(),
            ),
            'location' => array(
                array(
                    array(
                        'param' => 'post_type',
                        'operator' => '==',
                        'value' => 'proveedor',
                    ),
                ),
            ),
        ));

        acf_add_local_field_group(array(
            'key' => 'group_wm_configuracion',
            'title' => __('Configuración', 'wedding-marketplace'),
            'fields' => array(
                array(
                    'key' => 'field_wm_estado_perfil',
                    'label' => __('Estado del Perfil', 'wedding-marketplace'),
                    'name' => 'estado_perfil',
                    'type' => 'select',
                    'choices' => array(
                        'borrador' => 'Borrador',
                        'publicado' => 'Publicado',
                        'pausado' => 'Pausado',
                    ),
                ),
                array(
                    'key' => 'field_wm_acepta_presupuestos',
                    'label' => __('Acepta Presupuestos', 'wedding-marketplace'),
                    'name' => 'acepta_presupuestos',
                    'type' => 'true_false',
                    'default_value' => 1,
                    'ui' => 1,
                ),
                array(
                    'key' => 'field_wm_tiempo_respuesta',
                    'label' => __('Tiempo de Respuesta', 'wedding-marketplace'),
                    'name' => 'tiempo_respuesta',
                    'type' => 'text',
                ),
                array(
                    'key' => 'field_wm_plan_contratado',
                    'label' => __('Plan Contratado', 'wedding-marketplace'),
                    'name' => 'plan_contratado',
                    'type' => 'select',
                    'choices' => array(
                        'basico' => 'Básico',
                        'premium' => 'Premium',
                        'destacado' => 'Destacado',
                    ),
                ),
                array(
                    'key' => 'field_wm_destacar_perfil',
                    'label' => __('Destacar Perfil', 'wedding-marketplace'),
                    'name' => 'destacar_perfil',
                    'type' => 'true_false',
                    'ui' => 1,
                ),
            ),
            'location' => array(
                array(
                    array(
                        'param' => 'post_type',
                        'operator' => '==',
                        'value' => 'proveedor',
                    ),
                ),
            ),
        ));

        acf_add_local_field_group(array(
            'key' => 'group_wm_feria_detalles',
            'title' => __('Detalles de la Feria', 'wedding-marketplace'),
            'fields' => array(
                /*array(
                    'key' => 'field_wm_feria_fecha_inicio',
                    'label' => __('Fecha de inicio', 'wedding-marketplace'),
                    'name' => 'feria_fecha_inicio',
                    'type' => 'date_picker',
                    'display_format' => 'd/m/Y',
                    'return_format' => 'Y-m-d',
                ),*/
                array(
                    'key' => 'field_wm_feria_fecha_inicio_dt',
                    'label' => __('Fecha y hora de inicio', 'wedding-marketplace'),
                    'name' => 'feria_fecha_inicio_dt',
                    'type' => 'date_time_picker',
                    'display_format' => 'd/m/Y H:i',
                    'return_format' => 'Y-m-d H:i',
                ),
                /*array(
                    'key' => 'field_wm_feria_fecha_fin',
                    'label' => __('Fecha de fin', 'wedding-marketplace'),
                    'name' => 'feria_fecha_fin',
                    'type' => 'date_picker',
                    'display_format' => 'd/m/Y',
                    'return_format' => 'Y-m-d',
                ),
                array(
                    'key' => 'field_wm_feria_hora_inicio',
                    'label' => __('Hora de inicio', 'wedding-marketplace'),
                    'name' => 'feria_hora_inicio',
                    'type' => 'time_picker',
                    'display_format' => 'H:i',
                    'return_format' => 'H:i',
                ),
                array(
                    'key' => 'field_wm_feria_hora_fin',
                    'label' => __('Hora de fin', 'wedding-marketplace'),
                    'name' => 'feria_hora_fin',
                    'type' => 'time_picker',
                    'display_format' => 'H:i',
                    'return_format' => 'H:i',
                ),*/
                array(
                    'key' => 'field_wm_feria_lugar',
                    'label' => __('Lugar', 'wedding-marketplace'),
                    'name' => 'feria_lugar',
                    'type' => 'text',
                ),
                array(
                    'key' => 'field_wm_feria_direccion',
                    'label' => __('Dirección', 'wedding-marketplace'),
                    'name' => 'feria_direccion',
                    'type' => 'text',
                ),
                array(
                    'key' => 'field_wm_feria_ciudad',
                    'label' => __('Ciudad', 'wedding-marketplace'),
                    'name' => 'feria_ciudad',
                    'type' => 'taxonomy',
                    'taxonomy' => 'ciudad_feria',
                    'field_type' => 'select',
                    'return_format' => 'id',
                    'allow_null' => 1,
                ),
                array(
                    'key' => 'field_wm_feria_url_registro',
                    'label' => __('URL de registro', 'wedding-marketplace'),
                    'name' => 'feria_url_registro',
                    'type' => 'url',
                ),
                array(
                    'key' => 'field_wm_feria_proveedores',
                    'label' => __('Proveedores participantes', 'wedding-marketplace'),
                    'name' => 'feria_proveedores',
                    'type' => 'post_object',
                    'post_type' => array('proveedor'),
                    'multiple' => 1,
                    'return_format' => 'id',
                    'ui' => 1,
                ),
            ),
            'location' => array(
                array(
                    array(
                        'param' => 'post_type',
                        'operator' => '==',
                        'value' => 'feria_boda',
                    ),
                ),
            ),
        ));
    }

    private static function get_faq_field_definition() {
        $base_field = array(
            'key' => 'field_wm_faqs',
            'label' => __('Preguntas frecuentes', 'wedding-marketplace'),
            'name' => 'faqs',
        );

        $has_repeater = function_exists('acf_get_field_type') && acf_get_field_type('repeater');
        if ($has_repeater) {
            $base_field['type'] = 'repeater';
            $base_field['button_label'] = __('Añadir pregunta', 'wedding-marketplace');
            $base_field['sub_fields'] = array(
                array(
                    'key' => 'field_wm_faq_question',
                    'label' => __('Pregunta', 'wedding-marketplace'),
                    'name' => 'pregunta',
                    'type' => 'text',
                ),
                array(
                    'key' => 'field_wm_faq_answer',
                    'label' => __('Respuesta', 'wedding-marketplace'),
                    'name' => 'respuesta',
                    'type' => 'textarea',
                    'rows' => 3,
                ),
            );
            return $base_field;
        }

        $base_field['type'] = 'textarea';
        $base_field['rows'] = 6;
        $base_field['instructions'] = __('Añade preguntas y respuestas una por línea con el formato: Pregunta | Respuesta', 'wedding-marketplace');
        return $base_field;
    }
}
