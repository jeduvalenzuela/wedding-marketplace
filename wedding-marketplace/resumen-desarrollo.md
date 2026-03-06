# Resumen de desarrollo — Wedding Marketplace

## Core y roles
- Plugin Wedding Marketplace con roles `proveedor` y `usuario_pareja`.
- Acceso al wp-admin bloqueado para proveedores; redirección a /admin-dash/.
- Creación automática de post `proveedor` en borrador al registrar/asignar rol.
- Login y recuperación de contraseña dedicados: /login-empresas/ y /recuperar-empresas/.

## Proveedores (CPT)
- CPT `proveedor` con taxonomías: categoría, ciudad y servicios.
- Single y archive compatibles con Elementor (no se sobreescriben si hay templates asignados).
- Formulario de contacto de presupuesto (widget Elementor) con guardado de leads.

## Dashboard de proveedor
- Ruta /admin-dash/ con secciones: Perfil, Galería, Servicios, FAQs, Solicitudes, Estadísticas, Plan y Configuración.
- Navegación por sección vía query param (sin scroll).
- Responsive con menú toggle y estilos consistentes.
- Formularios ACF separados por secciones.
- Solicitudes en formato “rows” + modal con conversación y respuesta.
- Envío de respuestas desde panel (email + guardado en hilo).

## Ferias de bodas
- CPT `feria_boda` con archive /ferias y single.
- Campos ACF de evento (fecha/hora, lugar, ciudad, URL, proveedores participantes).
- Integración Elementor y templates fallback.
- Loop de proveedores en ferias vía Custom Query `feria_proveedores`.

## Datos demo
- Seeder con proveedores demo y ferias demo vinculadas.

## Estadísticas
- Conteo de visitas con tracking vía AJAX.
- Conteo de solicitudes diarias.
- Gráficos lineales (7 días, 30 días, 12 meses) con Chart.js.

## Estilos
- UI consistente para dashboard y login/recuperación.
- Responsive en tablas/filas y modales.
