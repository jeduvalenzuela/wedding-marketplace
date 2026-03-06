# Wedding Marketplace

Plugin para marketplace de proveedores de bodas con dashboards frontend, sistema de likes, presupuestos y widgets Elementor.

## Requisitos
- WordPress 6.x+
- PHP 8.0+
- Elementor
- ACF PRO (o SCF)

## Instalación
1. Copia la carpeta wedding-marketplace en wp-content/plugins.
2. Activa el plugin desde el panel de WordPress.
3. El plugin creará automáticamente:
	- Páginas de dashboard: /dashboard-proveedor/ y /mi-cuenta/
	- Taxonomías base y proveedores demo por categoría
	- Tabla de likes y tabla de presupuestos

## Qué incluye
- CPT proveedor con taxonomías: categoria_proveedor, ciudad_proveedor, servicios_proveedor.
- Roles: proveedor y usuario_pareja, con redirección fuera de wp-admin.
- Dashboards frontend con shortcodes.
- Sistema de likes con AJAX.
- Presupuestos con tabla custom, exportación CSV y estados.
- Widgets Elementor: ficha, galería, like, grid, mapa, formulario.
- Campos ACF locales (base) para proveedores.
- Plantilla de email HTML para usuarios (configurable).

## Shortcodes
- [dashboard_proveedor]
- [dashboard_usuario]
- [proveedor_like]
- [proveedor_grid posts_per_page="9" columns="3" show_filters="yes"]
- [proveedor_likes user_id="current"]

## Widgets Elementor
- Ficha Proveedor
- Galería Proveedor
- Botón Me gusta
- Grid Proveedores (con filtros)
- Mapa Proveedor (ACF mapa)
- Formulario Presupuesto

## Ajustes (email)
En Ajustes → Wedding Marketplace:
- Color primario
- Color de fondo
- Vista previa del email

## Datos demo
En la primera activación se crean:
- Categorías y ciudades demo
- Un proveedor demo por cada categoría
- Usuarios proveedores asociados

## Seguridad
- Nonces en formularios
- Sanitización y validación de datos
- Rate limiting por usuario/IP
- Honeypot anti‑spam

## Desinstalación
Al desinstalar se eliminan:
- Roles personalizados
- Páginas creadas
- Tablas de likes y presupuestos
- Opciones del plugin

## Notas
- Para personalizar servicios por categoría, edita los campos ACF y la lógica condicional.
- Recomendado usar Elementor para maquetar los templates del single y archive de proveedores.

## Ejemplos de páginas con Elementor
### Página de archivo de proveedores
1. Crea una plantilla de archivo en Elementor.
2. Añade el widget “Grid Proveedores”.
3. Activa filtros si quieres permitir búsqueda por taxonomías.

### Página de proveedor (single)
1. Crea una plantilla de single en Elementor.
2. Usa: Ficha Proveedor, Galería, Botón Me gusta, Mapa y Formulario.
3. Orden recomendado: Ficha → Galería → Mapa → Formulario.

### Dashboard proveedor
1. Inserta [dashboard_proveedor] en la página /dashboard-proveedor/.
2. Personaliza el diseño con secciones de Elementor.

### Dashboard usuario
1. Inserta [dashboard_usuario] en la página /mi-cuenta/.
2. Añade el shortcode [proveedor_likes] si quieres una lista simple de favoritos.

## FAQ / Solución de problemas
**No aparece el formulario ACF en el dashboard de proveedor**
- Verifica que ACF PRO esté activo.
- Asegúrate de que el usuario tenga rol `proveedor`.

**El acceso al wp-admin se bloquea incluso para admins**
- Revisa que tu usuario tenga rol `administrator`.
- Limpia cachés y vuelve a iniciar sesión.

**No se guardan las solicitudes de presupuesto**
- Comprueba que la tabla `wm_presupuestos` fue creada.
- Revisa que el proveedor tenga `acepta_presupuestos` activo.

**El botón de like no funciona**
- Revisa que el script `wm-likes.js` cargue en el frontend.
- Asegúrate de que el usuario esté logueado.

**Los enlaces de proveedores dan 404**
- Ve a Ajustes → Enlaces permanentes y guarda cambios para refrescar reglas.

## Checklist de puesta en producción
- Desactivar o limpiar datos demo si no son necesarios.
- Revisar roles y capacidades asignadas.
- Verificar páginas /dashboard-proveedor/ y /mi-cuenta/.
- Configurar colores de email y vista previa.
- Probar formulario de presupuesto y emails.
- Revisar rendimiento (caché, optimización de imágenes).
