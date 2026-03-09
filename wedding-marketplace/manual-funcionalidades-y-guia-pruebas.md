# Manual de funcionalidades y guía de pruebas

## 1) Objetivo

Este documento sirve para:

- Entender **todo lo desarrollado** en el plugin `Wedding Marketplace`.
- Ejecutar pruebas funcionales por módulo, rol y flujo.
- Validar que el sistema está listo para demo, QA o producción.

Versión revisada: `0.1.38`  
Fecha: `9 de marzo de 2026`

---

## 2) Alcance funcional implementado

### 2.1 Core del plugin

- Inicialización de dependencias y módulos internos.
- Carga de assets CSS/JS públicos y de dashboard.
- Activación con:
  - creación de roles,
  - registro CPT/taxonomías,
  - creación de tablas de likes y presupuestos,
  - creación de páginas frontend,
  - registro de campos ACF,
  - carga de datos demo (seed).

### 2.2 Roles y seguridad

- Roles personalizados:
  - `proveedor`
  - `usuario_pareja`
- Redirecciones por rol:
  - `proveedor` → `/admin-dash/`
  - `usuario_pareja` o `subscriber` → `/mi-cuenta/`
- Bloqueo de acceso al `wp-admin` para no administradores.
- Ocultación de admin bar para proveedor/usuario.
- Control de nonces y validación en formularios críticos.
- Endpoints AJAX protegidos con `check_ajax_referer`.

### 2.3 Proveedores (CPT)

- CPT `proveedor` público con archive `/proveedores`.
- Taxonomías:
  - `categoria_proveedor`
  - `ciudad_proveedor`
  - `servicios_proveedor`
- Plantillas fallback para single/archive (compatibles con Elementor Theme Builder).
- Tracking de visitas por AJAX en single proveedor.

### 2.4 Ferias (CPT)

- CPT `feria_boda` público con archive `/ferias`.
- Taxonomía `ciudad_feria`.
- Campos de detalle de feria (fecha/hora/lugar/dirección/registro/proveedores participantes).
- Template archive y single incluidos.
- Query personalizada Elementor: `feria_proveedores`.

### 2.5 Dashboards frontend

#### Dashboard Proveedor (`/admin-dash/`)

Secciones implementadas:

- Perfil Empresa
- Galería
- FAQs
- Solicitudes de Presupuesto
- Estadísticas
- Mi Plan (placeholder)
- Configuración (placeholder)

Capacidades clave:

- Edición del post `proveedor` con ACF/SCF por secciones.
- Gestión de leads (filtrado, paginado, cierre, conversación).
- Respuesta a leads desde modal.
- Exportación CSV (enlace visible en sección leads).
- KPIs y gráficas de visitas/solicitudes (7 días, 30 días, 12 meses).

#### Dashboard Usuario (`/mi-cuenta/`)

Secciones implementadas:

- Mis Favoritos
- Solicitudes Enviadas
- Mi Boda
- Configuración

Capacidades clave:

- Listado de proveedores favoritos.
- Historial de solicitudes enviadas y conversación por modal.
- Edición del perfil de usuario pareja (datos personales y de boda).

### 2.6 Login/registro/recuperación

- Login empresas: `/login-empresas/`
- Recuperación empresas: `/recuperar-empresas/`
- Login usuarios: `/login-usuarios/`
- Registro usuarios: `/registro-usuarios/`
- Recuperación usuarios: `/recuperar-usuarios/`

### 2.7 Likes/Favoritos

- Botón de like por AJAX (`wm_toggle_like`).
- Tabla custom para persistencia por `user_id + proveedor_id`.
- Conteo en tiempo real.
- Shortcode de listado de favoritos: `[proveedor_likes]`.

### 2.8 Presupuestos / Leads

- Formulario de contacto en ficha proveedor (widget Elementor).
- Requiere usuario logueado.
- Honeypot anti-spam.
- Rate limiting (máx. 5 envíos/hora por usuario/IP).
- Estados de lead: `nuevo`, `en_proceso`, `cerrado`.
- Conversación (hilo de mensajes) proveedor ↔ usuario.
- Emails de notificación a proveedor y usuario.

### 2.9 Shortcodes

- `[dashboard_proveedor]`
- `[dashboard_usuario]`
- `[proveedor_like]`
- `[proveedor_grid]`
- `[proveedor_likes]`
- `[login_empresas]`
- `[recuperar_empresas]`
- `[login_usuarios]`
- `[registro_usuarios]`
- `[recuperar_usuarios]`

### 2.10 Widgets Elementor

- Ficha Proveedor
- Galería Proveedor
- Botón Me gusta
- Grid Proveedores
- Mapa Proveedor
- Formulario Presupuesto
- Menú Usuario

### 2.11 Ajustes del plugin

En Ajustes → Wedding Marketplace:

- Color primario de email.
- Color de fondo de email.
- Vista previa de plantilla de email.

### 2.12 Seeder / datos demo

En primera activación:

- crea taxonomías base,
- crea proveedores demo (uno por categoría),
- crea usuarios proveedores,
- crea ferias demo y vincula proveedores,
- crea página `contacto`.

---

## 3) Prerrequisitos para pruebas

## 3.1 Entorno recomendado

- WordPress 6.x+
- PHP 8.0+
- Plugin activo: `Wedding Marketplace`
- `ACF PRO` o `SCF` activo
- Elementor activo (para validar widgets)

## 3.2 Datos de prueba recomendados

- 1 usuario administrador.
- 1 usuario proveedor (o usar demos creados por seeder).
- 1 usuario pareja (`usuario_pareja`).
- Al menos 1 proveedor publicado con datos básicos.

## 3.3 URLs esperadas

- `/admin-dash/`
- `/mi-cuenta/`
- `/login-empresas/`
- `/recuperar-empresas/`
- `/login-usuarios/`
- `/registro-usuarios/`
- `/recuperar-usuarios/`
- `/proveedores/`
- `/ferias/`

---

## 4) Matriz de pruebas funcionales (por módulo)

Formato:

- **ID**: identificador del caso.
- **Rol**: tipo de usuario requerido.
- **Pasos**: secuencia de ejecución.
- **Resultado esperado**: criterio de aceptación.

### A) Activación, instalación y datos base

**TC-A01 – Activación correcta del plugin**  
Rol: Admin

- Pasos:
  1. Activar el plugin.
  2. Ir a Páginas, Roles, CPT y ajustes.
- Resultado esperado:
  - Plugin activo sin errores fatales.
  - Se crean páginas frontend clave.
  - Se registran roles y CPTs.

**TC-A02 – Dependencia ACF/SCF ausente**  
Rol: Admin

- Pasos:
  1. Desactivar ACF/SCF.
  2. Intentar activar el plugin.
- Resultado esperado:
  - Mensaje de dependencia requerida.
  - No se activa en condiciones inválidas.

**TC-A03 – Seeder inicial**  
Rol: Admin

- Pasos:
  1. Activar por primera vez.
  2. Revisar proveedores y ferias.
- Resultado esperado:
  - Existen categorías/ciudades/servicios demo.
  - Existen proveedores y ferias demo vinculadas.

### B) Roles, permisos y redirecciones

**TC-B01 – Login proveedor redirige al dashboard de proveedor**  
Rol: Proveedor

- Pasos:
  1. Iniciar sesión como proveedor.
- Resultado esperado:
  - Redirección a `/admin-dash/`.

**TC-B02 – Login usuario pareja redirige a Mi Cuenta**  
Rol: Usuario pareja

- Pasos:
  1. Iniciar sesión como `usuario_pareja`.
- Resultado esperado:
  - Redirección a `/mi-cuenta/`.

**TC-B03 – Bloqueo wp-admin para proveedor/usuario**  
Rol: Proveedor / Usuario pareja

- Pasos:
  1. Ir a `/wp-admin/` estando logueado.
- Resultado esperado:
  - No entra al escritorio de WP.
  - Redirige a su dashboard frontend.

**TC-B04 – Admin conserva acceso total**  
Rol: Admin

- Pasos:
  1. Entrar a `/wp-admin/`.
  2. Editar un proveedor.
- Resultado esperado:
  - Acceso al escritorio y capacidades intactas.

### C) CPT Proveedor y contenido público

**TC-C01 – Archive proveedores**  
Rol: Público

- Pasos:
  1. Abrir `/proveedores/`.
- Resultado esperado:
  - Lista de proveedores publicada.

**TC-C02 – Single proveedor**  
Rol: Público

- Pasos:
  1. Abrir una ficha proveedor.
- Resultado esperado:
  - Muestra contenido del proveedor.
  - Carga componentes de ficha/galería/mapa si aplica.

**TC-C03 – Compatibilidad con Elementor Theme Builder**  
Rol: Admin

- Pasos:
  1. Asignar template de single/archive en Elementor Pro.
  2. Abrir proveedor/archive.
- Resultado esperado:
  - Se respeta template de Elementor y no se fuerza fallback del plugin.

### D) Dashboard Proveedor

**TC-D01 – Acceso restringido por rol**  
Rol: No proveedor

- Pasos:
  1. Entrar a `/admin-dash/` como usuario no proveedor.
- Resultado esperado:
  - Mensaje de acceso restringido.

**TC-D02 – Secciones del menú**  
Rol: Proveedor

- Pasos:
  1. Navegar por `?section=profile|gallery|faqs|leads|stats|plan|settings`.
- Resultado esperado:
  - Cada sección carga su bloque correspondiente.

**TC-D03 – Edición Perfil Empresa**  
Rol: Proveedor

- Pasos:
  1. Completar campos información básica y contacto.
  2. Guardar.
- Resultado esperado:
  - Cambios persistidos.
  - Estado de perfil sincroniza con estado de post cuando aplica.

**TC-D04 – Galería proveedor**  
Rol: Proveedor

- Pasos:
  1. Subir/editar imágenes en sección Galería.
  2. Guardar.
- Resultado esperado:
  - Imágenes visibles en widget/plantilla de galería.

**TC-D05 – FAQs proveedor**  
Rol: Proveedor

- Pasos:
  1. Cargar preguntas y respuestas.
  2. Guardar.
- Resultado esperado:
  - FAQs persistidas en el post proveedor.

### E) Leads (solicitudes de presupuesto)

**TC-E01 – Envío exitoso de lead desde single proveedor**  
Rol: Usuario pareja logueado

- Pasos:
  1. Abrir proveedor.
  2. Enviar formulario presupuesto con mensaje.
- Resultado esperado:
  - Redirige con `wm_contact_status=success`.
  - Se crea registro en tabla de leads.
  - Se incrementa métrica diaria.

**TC-E02 – Bloqueo para usuario no logueado**  
Rol: Público

- Pasos:
  1. Abrir proveedor con formulario.
- Resultado esperado:
  - Se muestra banner de iniciar sesión/registrarse.
  - No permite envío.

**TC-E03 – Rate limiting**  
Rol: Usuario pareja

- Pasos:
  1. Enviar 6 solicitudes dentro de 1 hora.
- Resultado esperado:
  - La 6ª retorna `wm_contact_status=rate_limited`.

**TC-E04 – Proveedor con presupuestos desactivados**  
Rol: Usuario pareja

- Pasos:
  1. Configurar proveedor con `acepta_presupuestos = false`.
  2. Enviar solicitud.
- Resultado esperado:
  - Resultado `wm_contact_status=closed`.

**TC-E05 – Bandeja de leads en dashboard proveedor**  
Rol: Proveedor

- Pasos:
  1. Abrir sección `leads`.
  2. Probar búsqueda, filtro por estado y fechas.
  3. Revisar paginación.
- Resultado esperado:
  - Listado filtrado correctamente.
  - Conteos coinciden con filtros aplicados.

**TC-E06 – Cierre de solicitud**  
Rol: Proveedor

- Pasos:
  1. Cerrar lead desde acción de fila.
- Resultado esperado:
  - Estado pasa a `cerrado`.
  - Fila se marca visualmente como cerrada.

**TC-E07 – Conversación proveedor ↔ usuario**  
Rol: Proveedor y Usuario pareja

- Pasos:
  1. Enviar respuesta desde modal proveedor.
  2. Verificar en modal de usuario.
  3. Responder desde usuario.
- Resultado esperado:
  - Mensajes quedan en hilo ordenado por fecha.
  - Estado pasa a `en_proceso` al responder.

**TC-E08 – Email de notificación**  
Rol: Sistema

- Pasos:
  1. Enviar lead nuevo.
- Resultado esperado:
  - Email al proveedor (admin o email_contacto).
  - Email de confirmación al usuario.

### F) Favoritos / Likes

**TC-F01 – Like/Unlike por AJAX**  
Rol: Usuario logueado

- Pasos:
  1. Click en botón like de proveedor.
  2. Repetir click para quitar.
- Resultado esperado:
  - Cambia clase visual `liked`.
  - Conteo sube/baja en tiempo real.

**TC-F02 – Like con usuario no logueado**  
Rol: Público

- Pasos:
  1. Click en botón like sin sesión.
- Resultado esperado:
  - Mensaje de iniciar sesión.
  - No persiste favorito.

**TC-F03 – Favoritos en Mi Cuenta**  
Rol: Usuario pareja

- Pasos:
  1. Dar like a varios proveedores.
  2. Revisar sección `Mis Favoritos`.
- Resultado esperado:
  - Lista de favoritos coincide con likes guardados.

### G) Dashboard Usuario

**TC-G01 – Mi Cuenta accesible para usuario pareja**  
Rol: Usuario pareja

- Pasos:
  1. Entrar a `/mi-cuenta/`.
- Resultado esperado:
  - Muestra menú y secciones de cuenta.

**TC-G02 – Editar datos de boda**  
Rol: Usuario pareja

- Pasos:
  1. Ir a sección `Mi Boda`.
  2. Editar y guardar.
- Resultado esperado:
  - Redirección con `update=success`.
  - Datos persistidos en user_meta.

**TC-G03 – Historial de solicitudes enviadas**  
Rol: Usuario pareja

- Pasos:
  1. Abrir sección `Solicitudes Enviadas`.
  2. Buscar/filtrar por fecha.
- Resultado esperado:
  - Se listan leads del usuario y se puede entrar al modal de conversación.

### H) Registro, login y recuperación

**TC-H01 – Registro usuario exitoso**  
Rol: Público

- Pasos:
  1. Completar formulario `/registro-usuarios/` con email único.
- Resultado esperado:
  - Se crea usuario con rol `usuario_pareja`.
  - Inicia sesión automática o redirección a login con success.

**TC-H02 – Registro con email repetido**  
Rol: Público

- Pasos:
  1. Registrar usando email existente.
- Resultado esperado:
  - Error `register=exists`.

**TC-H03 – Login empresas**  
Rol: Proveedor

- Pasos:
  1. Login en `/login-empresas/`.
- Resultado esperado:
  - Redirección a `/admin-dash/`.

**TC-H04 – Recuperación contraseña (usuarios/empresas)**  
Rol: Público

- Pasos:
  1. Solicitar recuperación en cada página.
  2. Probar enlace válido e inválido.
- Resultado esperado:
  - Flujo estándar de reset de WordPress funcionando.

### I) Grid y búsqueda de proveedores

**TC-I01 – Shortcode proveedor_grid básico**  
Rol: Público

- Pasos:
  1. Insertar `[proveedor_grid]` en una página.
  2. Abrir página.
- Resultado esperado:
  - Muestra tarjetas de proveedores.

**TC-I02 – Filtros GET de grid**  
Rol: Público

- Pasos:
  1. Usar filtros categoría/ciudad/servicio/búsqueda.
- Resultado esperado:
  - Query responde acorde a filtros.

### J) Ferias

**TC-J01 – Archive de ferias**  
Rol: Público

- Pasos:
  1. Abrir `/ferias/`.
- Resultado esperado:
  - Se visualizan cards de ferias.

**TC-J02 – Single feria con participantes**  
Rol: Público

- Pasos:
  1. Abrir una feria con proveedores asociados.
- Resultado esperado:
  - Muestra detalle de feria y proveedores participantes.

**TC-J03 – Query Elementor feria_proveedores**  
Rol: Admin/Editor Elementor

- Pasos:
  1. Crear loop Elementor con query `feria_proveedores`.
  2. Probar en single feria.
- Resultado esperado:
  - Lista solo los proveedores vinculados a la feria actual.

### K) Widgets Elementor

**TC-K01 – Ficha Proveedor**

- Resultado esperado: renderiza título, imagen, categoría y botón según configuración.

**TC-K02 – Galería Proveedor**

- Resultado esperado: renderiza imágenes de `galeria_fotos` con columnas configurables.

**TC-K03 – Botón Me gusta**

- Resultado esperado: integra flujo AJAX de likes y estilos del widget.

**TC-K04 – Grid Proveedores**

- Resultado esperado: respeta `posts_per_page`, tax filters y columnas.

**TC-K05 – Mapa Proveedor**

- Resultado esperado: muestra enlace a Google Maps con lat/lng de ACF `mapa`.

**TC-K06 – Formulario Presupuesto**

- Resultado esperado: aplica estados (`success/error/rate_limited/closed/login_required`) y envía al endpoint correcto.

**TC-K07 – Menú Usuario**

- Resultado esperado: renderiza estado de sesión y dropdown con estilos configurables.

### L) Ajustes de email

**TC-L01 – Guardado de colores**  
Rol: Admin

- Pasos:
  1. Cambiar color primario/fondo en ajustes.
  2. Guardar.
- Resultado esperado:
  - Opciones persisten.
  - El preview refleja cambios.

---

## 5) Pruebas técnicas y de seguridad recomendadas

### 5.1 Seguridad

- Verificar nonces inválidos en:
  - toggle like,
  - reply/status lead,
  - register/update usuario,
  - contacto proveedor.
- Resultado esperado: petición rechazada (error o redirect seguro).

### 5.2 Integridad de datos

- Confirmar creación y lectura de tablas:
  - `wp_proveedor_likes`
  - `wp_wm_presupuestos`
  - `wp_wm_presupuesto_mensajes`

### 5.3 Rendimiento básico

- Cargar dashboard proveedor con > 200 leads.
- Verificar paginado y filtros sin timeout.

### 5.4 Compatibilidad de roles

- Probar con cuentas `administrator`, `proveedor`, `usuario_pareja`, `subscriber`, usuario anónimo.

---

## 6) Checklist de salida a producción

- [ ] Dependencias ACF/SCF y Elementor activas.
- [ ] Páginas clave creadas y publicadas.
- [ ] Roles y redirecciones validadas.
- [ ] Flujo completo lead (crear, responder, cerrar, email) validado.
- [ ] Likes/favoritos funcionando en frontend y dashboard usuario.
- [ ] Plantillas de proveedor y feria verificadas.
- [ ] Widgets Elementor críticos validados en entorno real.
- [ ] Ajustes de email revisados con preview.
- [ ] Datos demo revisados/limpiados según necesidad.

---

## 7) Observaciones QA (importante)

Durante pruebas de aceptación, revisar especialmente:

1. **Exportación CSV de leads**: validar descarga real del archivo y contenido.
2. **Vista previa de email en ajustes**: validar render y ausencia de errores fatales.
3. **Desinstalación**: comprobar que elimina todas las tablas/opciones/páginas esperadas según política del proyecto.

> Si alguno de estos 3 puntos falla, registrar incidencia como **alta prioridad** porque impacta operación y mantenimiento.
