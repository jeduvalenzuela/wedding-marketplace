<?php

if (!defined('ABSPATH')) {
    exit;
}

class Wedding_Marketplace_Roles {
    public static function init() {
        add_action('admin_init', array(__CLASS__, 'maybe_add_caps_to_admin'));
    }

    public static function add_roles() {
        add_role('proveedor', __('Proveedor', 'wedding-marketplace'), array(
            'read'                        => true,
            'upload_files'                => true,
            'edit_proveedor'              => true,
            'read_proveedor'              => true,
            'delete_proveedor'            => true,
            'edit_proveedores'            => true,
            'edit_published_proveedores'  => true,
            'delete_proveedores'          => true,
            'delete_published_proveedores' => true,
            'delete_private_proveedores'   => true,
            'read_private_proveedores'     => true,
            'publish_proveedores'         => true,
            'create_proveedores'          => true,
        ));

        // El organizador de feria tiene todos los caps de proveedor + los de feria
        $organizador_caps = array_merge(
            array(
                'read'                         => true,
                'upload_files'                 => true,
                'edit_feria_boda'              => true,
                'read_feria_boda'              => true,
                'delete_feria_boda'            => true,
                'edit_ferias_boda'             => true,
                'edit_published_ferias_boda'   => true,
                'delete_ferias_boda'           => true,
                'delete_published_ferias_boda' => true,
                'delete_private_ferias_boda'   => true,
                'read_private_ferias_boda'     => true,
                'publish_ferias_boda'          => true,
                'create_ferias_boda'           => true,
            ),
            array(
                'edit_proveedor'              => true,
                'read_proveedor'              => true,
                'delete_proveedor'            => true,
                'edit_proveedores'            => true,
                'edit_published_proveedores'  => true,
                'delete_proveedores'          => true,
                'delete_published_proveedores' => true,
                'delete_private_proveedores'   => true,
                'read_private_proveedores'     => true,
                'publish_proveedores'         => true,
                'create_proveedores'          => true,
            )
        );
        add_role('organizador_feria', __('Organizador de Feria', 'wedding-marketplace'), $organizador_caps);

        add_role('usuario_pareja', __('Usuario Pareja', 'wedding-marketplace'), array(
            'read' => true,
        ));

        self::add_caps_to_admin();
    }

    public static function add_caps_to_admin() {
        $role = get_role('administrator');
        if (!$role) {
            return;
        }

        foreach (self::get_proveedor_caps() as $cap) {
            $role->add_cap($cap);
        }

        foreach (self::get_feria_caps() as $cap) {
            $role->add_cap($cap);
        }
    }

    public static function maybe_add_caps_to_admin() {
        self::add_caps_to_admin();
    }

    public static function remove_roles() {
        remove_role('proveedor');
        remove_role('organizador_feria');
        remove_role('usuario_pareja');
        self::remove_caps_from_admin();
    }

    public static function remove_caps_from_admin() {
        $role = get_role('administrator');
        if (!$role) {
            return;
        }

        foreach (self::get_proveedor_caps() as $cap) {
            $role->remove_cap($cap);
        }

        foreach (self::get_feria_caps() as $cap) {
            $role->remove_cap($cap);
        }
    }

    private static function get_proveedor_caps() {
        return array(
            'edit_proveedor',
            'read_proveedor',
            'delete_proveedor',
            'edit_proveedores',
            'edit_others_proveedores',
            'publish_proveedores',
            'read_private_proveedores',
            'delete_proveedores',
            'delete_private_proveedores',
            'delete_published_proveedores',
            'delete_others_proveedores',
            'edit_private_proveedores',
            'edit_published_proveedores',
            'create_proveedores',
        );
    }

    private static function get_feria_caps() {
        return array(
            'edit_feria_boda',
            'read_feria_boda',
            'delete_feria_boda',
            'edit_ferias_boda',
            'edit_others_ferias_boda',
            'publish_ferias_boda',
            'read_private_ferias_boda',
            'delete_ferias_boda',
            'delete_private_ferias_boda',
            'delete_published_ferias_boda',
            'delete_others_ferias_boda',
            'edit_private_ferias_boda',
            'edit_published_ferias_boda',
            'create_ferias_boda',
        );
    }
}
