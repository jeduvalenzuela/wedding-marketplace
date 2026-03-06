<?php

if (!defined('ABSPATH')) {
    exit;
}

class Wedding_Marketplace_Seeder {
    const OPTION_SEEDED = 'wm_seeded_demo_data';

    public static function seed() {
        if (get_option(self::OPTION_SEEDED)) {
            return;
        }

        self::create_demo_pages();
        $terms = self::create_taxonomies();
        self::create_demo_providers($terms);
        self::create_demo_fairs($terms);

        update_option(self::OPTION_SEEDED, 1);
    }

    private static function create_demo_pages() {
        Wedding_Marketplace_Helpers::maybe_create_page('contacto', __('Contacto', 'wedding-marketplace'), __('Página de contacto de Wedding Marketplace.', 'wedding-marketplace'));
    }

    private static function create_taxonomies() {
        $cats = array(
            'Fotógrafos',
            'Vídeo',
            'Música',
            'Catering',
            'Coches de boda',
            'Autobuses',
            'Floristerías',
            'Invitaciones de boda',
            'Detalles de bodas',
            'Viaje de novios',
            'Talleres de novia',
            'Tiendas de novia',
            'Complementos novia',
            'Joyería',
            'Belleza Novias',
            'Trajes fiesta',
            'Trajes madrina',
            'Vestidos de arras',
            'Promociones',
            'Trajes novio',
            'Alquiler Trajes',
            'Complementos novio',
            'Cuidado masculino',
        );
        $cities = array('Madrid', 'Barcelona', 'Valencia');
        $services = array('Ramos de novia', 'Decoración ceremonia', 'Reportaje completo', 'Pre-boda', 'Banquete', 'Pastelería');

        $cat_terms = self::ensure_terms('categoria_proveedor', $cats);
        $city_terms = self::ensure_terms('ciudad_proveedor', $cities);
        $service_terms = self::ensure_terms('servicios_proveedor', $services, false);
        $fair_city_terms = self::ensure_terms('ciudad_feria', $cities);

        return array(
            'categorias' => $cat_terms,
            'ciudades' => $city_terms,
            'servicios' => $service_terms,
            'ciudades_feria' => $fair_city_terms,
        );
    }

    private static function ensure_terms($taxonomy, $names, $hierarchical = true) {
        $created = array();
        foreach ($names as $name) {
            $term = term_exists($name, $taxonomy);
            if (!$term) {
                $term = wp_insert_term($name, $taxonomy);
            }
            if (!is_wp_error($term)) {
                $created[] = (int) $term['term_id'];
            }
        }
        return $created;
    }

    private static function create_demo_providers($terms) {
        $categories = isset($terms['categorias']) ? $terms['categorias'] : array();
        $cities = isset($terms['ciudades']) ? $terms['ciudades'] : array();

        foreach ($categories as $index => $category_id) {
            $category = get_term($category_id, 'categoria_proveedor');
            if (!$category || is_wp_error($category)) {
                continue;
            }

            $username = 'proveedor_demo_' . ($index + 1);
            $email = 'proveedor' . ($index + 1) . '@example.com';
            $name = sprintf('%s Demo', $category->name);
            $desc = sprintf('Proveedor demo de %s. Servicio de ejemplo para el marketplace.', $category->name);
            $city_id = !empty($cities) ? $cities[$index % count($cities)] : 0;

            $user_id = username_exists($username);
            if (!$user_id) {
                $user_id = wp_create_user($username, wp_generate_password(12, true), $email);
                if (!is_wp_error($user_id)) {
                    $user = get_user_by('id', $user_id);
                    if ($user) {
                        $user->set_role('proveedor');
                    }
                }
            }

            if (is_wp_error($user_id)) {
                continue;
            }

            $post_exists = get_posts(array(
                'post_type' => 'proveedor',
                'posts_per_page' => 1,
                'author' => (int) $user_id,
                'fields' => 'ids',
            ));

            if (!empty($post_exists)) {
                continue;
            }

            $post_id = wp_insert_post(array(
                'post_type' => 'proveedor',
                'post_status' => 'publish',
                'post_title' => $name,
                'post_content' => $desc,
                'post_excerpt' => $desc,
                'post_author' => (int) $user_id,
            ));

            if (!$post_id || is_wp_error($post_id)) {
                continue;
            }

            wp_set_object_terms($post_id, array($category_id), 'categoria_proveedor');
            if ($city_id) {
                wp_set_object_terms($post_id, array($city_id), 'ciudad_proveedor');
            }

            if (function_exists('update_field')) {
                update_field('nombre_comercial', $name, $post_id);
                update_field('descripcion_corta', $desc, $post_id);
                update_field('telefono', '+34 600 000 ' . str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT), $post_id);
                update_field('email_contacto', $email, $post_id);
                update_field('sitio_web', 'https://example.com', $post_id);
                update_field('estado_perfil', 'publicado', $post_id);
                update_field('acepta_presupuestos', 1, $post_id);
                update_field('plan_contratado', 'basico', $post_id);
            }
        }
    }

    private static function create_demo_fairs($terms) {
        $existing = get_posts(array(
            'post_type' => 'feria_boda',
            'posts_per_page' => 1,
            'fields' => 'ids',
        ));

        if (!empty($existing)) {
            return;
        }

        $fair_cities = isset($terms['ciudades_feria']) ? $terms['ciudades_feria'] : array();
        $provider_ids = get_posts(array(
            'post_type' => 'proveedor',
            'posts_per_page' => 24,
            'post_status' => 'publish',
            'fields' => 'ids',
        ));

        if (empty($provider_ids)) {
            return;
        }

        $today = current_time('timestamp');
        $fairs = array(
            array(
                'title' => 'Feria de Bodas Primavera',
                'content' => 'Encuentra los mejores proveedores de bodas en un solo lugar. Tendencias, promociones y asesoría en vivo.',
                'offset_days' => 21,
                'duration_days' => 2,
                'city_index' => 0,
            ),
            array(
                'title' => 'Expo Novias & Eventos',
                'content' => 'Una expo pensada para parejas que buscan inspiración, servicios y descuentos especiales.',
                'offset_days' => 45,
                'duration_days' => 3,
                'city_index' => 1,
            ),
            array(
                'title' => 'Festival de Proveedores',
                'content' => 'Música en vivo, degustaciones y stands con los mejores profesionales del sector.',
                'offset_days' => 70,
                'duration_days' => 2,
                'city_index' => 2,
            ),
        );

        foreach ($fairs as $index => $fair) {
            $start_timestamp = strtotime('+' . (int) $fair['offset_days'] . ' days', $today);
            $end_timestamp = strtotime('+' . (int) $fair['duration_days'] . ' days', $start_timestamp);

            $post_id = wp_insert_post(array(
                'post_type' => 'feria_boda',
                'post_status' => 'publish',
                'post_title' => $fair['title'],
                'post_content' => $fair['content'],
                'post_excerpt' => $fair['content'],
            ));

            if (!$post_id || is_wp_error($post_id)) {
                continue;
            }

            $city_id = (!empty($fair_cities)) ? $fair_cities[$fair['city_index'] % count($fair_cities)] : 0;
            if ($city_id) {
                wp_set_object_terms($post_id, array($city_id), 'ciudad_feria');
            }

            $providers_for_fair = array_slice($provider_ids, $index * 6, 6);
            if (empty($providers_for_fair)) {
                $providers_for_fair = array_slice($provider_ids, 0, 6);
            }

            $fields = array(
                'feria_fecha_inicio' => gmdate('Y-m-d', $start_timestamp),
                'feria_fecha_fin' => gmdate('Y-m-d', $end_timestamp),
                'feria_hora_inicio' => '10:00',
                'feria_hora_fin' => '20:00',
                'feria_lugar' => 'Centro de Convenciones',
                'feria_direccion' => 'Av. Principal 123',
                'feria_url_registro' => 'https://example.com/registro-feria',
                'feria_proveedores' => $providers_for_fair,
            );

            foreach ($fields as $key => $value) {
                if (function_exists('update_field')) {
                    update_field($key, $value, $post_id);
                } else {
                    update_post_meta($post_id, $key, $value);
                }
            }
        }
    }
}
