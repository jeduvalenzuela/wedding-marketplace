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
    }

    public static function maybe_add_caps_to_admin() {
        self::add_caps_to_admin();
    }

    public static function remove_roles() {
        remove_role('proveedor');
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
}
