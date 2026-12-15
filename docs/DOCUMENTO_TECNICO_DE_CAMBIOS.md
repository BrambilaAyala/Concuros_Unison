# Documento Técnico de Cambios del Sistema SICREFyM
**Sistema de Inscripción al Concurso Regional de Física y Matemáticas**  
**Universidad de Sonora — División de Ciencias Exactas y Naturales**  
*Edición LV (2026)*

---

## 1. Resumen Ejecutivo de la Modernización

El proyecto **SICREFyM** presentaba diversas limitaciones acumuladas a lo largo de ediciones previas, entre ellas: inconsistencias en el flujo de registro de aspirantes, fallas en la carga de archivos de alta resolución, dependencias de documentos obligatorios ya no solicitados (como el acta de nacimiento), redirecciones cruzadas entre las sesiones de aspirantes y revisores, y una interfaz de administración sobrecargada, poco intuitiva y con problemas de visualización de evidencias fotográficas.

Se llevó a cabo una refactorización arquitectónica en tres ejes fundamentales:
1. **Diseño y Experiencia de Usuario (UI/UX):** Homogeneización con la identidad institucional de la UNISON, eliminación de ruidos visuales estridentes y optimización de flujos de trabajo ergonómicos.
2. **FrontEnd:** Modernización de vistas Blade, saneamiento del DOM para compatibilidad con scripts en tiempo real, previsualización adaptativa de documentos y diseño responsive.
3. **Backend:** Desacoplamiento de campos obsoletos, optimización de consultas SQL (resolviendo el problema N+1), robustecimiento del sistema de correos y generación garantizada de folios oficiales.

---

## 2. Cambios en Backend y Arquitectura

### 2.1. Base de Datos y Migraciones
* **Flexibilización de `acta_asistente`:**
  * Se generó la migración `2026_10_01_000001_make_acta_asistente_nullable_in_documentos.php`.
  * La columna `acta_asistente` en la tabla `documentos` ahora admite valores `NULL`. Esto permitió eliminar el requerimiento obligatorio de subir un acta de nacimiento, alineando la plataforma a las bases oficiales de la convocatoria actual.

### 2.2. Proveedores de Servicios y Estado Global (`app/Providers/AppServiceProvider.php`)
* **Inyección Global del Contador de Espera:**
  * Se implementó un `View::composer` sobre todas las vistas administrativas (`layouts.app_admin`, `includes.admin.navbar`, `revisor.*`).
  * Consulta optimizada:
    ```php
    $conteoEsperaGlobal = \App\Validaciones::where('estado', 'Espera')->count();
    $view->with('conteoEsperaGlobal', $conteoEsperaGlobal);
    ```
  * Esto permite que en todo momento el administrador visualice en el menú el número exacto de solicitudes pendientes en tiempo real sin recalcularlo en cada controlador.

### 2.3. Controladores de Revisión y Validación
* **`app/Http/Controllers/RevisoresController.php`:**
  * **Eager Loading Anti N+1:** Se optimizaron las consultas de `listaEspera()`, `listaInscritos()` y `listaAsistentes()`, precargando las relaciones `documentos.validaciones` y `concursos`.
  * **Módulo de Inscripción Manual:** Se agregó el método `createAsistente()`, `storeAsistente(Request $request)`,  permitiendo al administrador registrar directamente alumnos extemporáneos, asignarles sus concursos y generarles folio oficial sin depender del flujo del alumno.
* **`app/Http/Controllers/ValidacionesController.php`:**
  * **Resiliencia en el Envío de Correos:** Se protegieron las llamadas a `Mail::send` con bloques `try-catch (\Throwable $e)` registrando en log cualquier incidencia SMTP sin interrumpir la transacción ni arrojar errores 500 al revisor.
  * **Trazabilidad de Auditoría:** Ahora se guarda explícitamente el `id_revisor` del usuario autenticado que dictaminó la solicitud (`$validacion->id_revisor = auth('revisor')->id();`).
  * **Generación Robusta de Folio:** Inclusión del folio en la carga de datos del correo de confirmación y en la sesión flash de retroalimentación inmediata.
  * **Vinculación de Modelos:** Paso conjunto de `$validacion` y `$asistente` a la vista `revisor.validacion` para preservar la relación de concursos asignados intacta.

### 2.4. Controladores de Aspirantes y Registro
* **`app/Http/Controllers/DocumentosController.php`:**
  * Se eliminó la validación estricta de subida de acta de nacimiento.
  * Se ajustaron las reglas MIME para admitir `jpg, jpeg, png, pdf` con límites de hasta 10 MB por archivo.
  * Se implementó el almacenamiento seguro en `storage/app/public/` asegurando su disponibilidad pública vía el enlace simbólico.
* **`app/Http/Controllers/Auth/RegisterController.php` y `AsistenteController.php`:**
  * Corrección del flujo de confirmación por correo: se garantiza que el aspirante reciba su token de verificación y pueda restablecer contraseña si lo requiere.

### 2.5. Autenticación y Protección de Sesiones
* **`app/Http/Middleware/RedirectIfAuthenticated.php`:**
  * Se corrigió la redirección cruzada entre el guard por defecto (`web` para aspirantes) y el guard `revisor` para administradores.
  * Si un usuario tiene abierta una sesión de revisor en `/revisores`, el middleware ya no lo redirige erróneamente a `/asistentes`, respetando la separación de dominios de acceso.

### 2.6. Blindaje de Seguridad y Control de Acceso Directo por URL
* **Protección Estricta del Módulo Administrativo:**
  * Se asignó el middleware `auth:revisor` a todo el grupo de rutas `/revisores/*` y al endpoint `/wsgetuserdata/{userID}`.
  * Se agregó el constructor con `$this->middleware('auth:revisor')` en `ValidacionesController.php` (Defensa en Profundidad), impidiendo que cualquier tercero o aspirante consulte o dictamine expedientes escribiendo URLs en el navegador.
* **Protección Anti-IDOR (Insecure Direct Object Reference):**
  * Se implementó el middleware `app/Http/Middleware/EnsureOwnProfile.php` registrado como `'own.profile'`.
  * Valida que si un participante autenticado intenta modificar o consultar `/asistentes/{id}/edit` o `/documentos-rechazados/{id}`, el `{id}` pertenezca forzosamente a su propia cuenta.
  * Verificaciones redundantes a nivel de controlador en `AsistenteController@show`, `edit`, `update` y `DocumentosController@actualizarDocumentosRechazados`. Si se detecta manipulación de ID, el sistema aborta inmediatamente con un error HTTP 403 Forbidden.
* **Redirección Contextual en `Authenticate.php`:**
  * Si un usuario no autenticado escribe rutas de administración en la URL, se le redirige automáticamente a `/admin` con una notificación de advertencia.
  * Si escribe rutas privadas de aspirantes, se le redirige a `/login`.
* **Vistas de Excepción Personalizadas:**
  * Creación de `resources/views/errors/403.blade.php` y `404.blade.php` con identidad visual UNISON y opciones seguras de retorno.

### 2.7. Módulo del Maestro Asesor o Tutor Escolar
* **Ampliación del Esquema (`asesores`):**
  * Migración `database/migrations/2026_10_09_000001_update_asesores_table_schema.php`.
  * Corrección de desbordamiento de enteros: el campo `telefono` fue elevado a `BIGINT UNSIGNED` para soportar números móviles mexicanos de 10 dígitos (anteriormente limitados a 4,294,967,295 por `INT UNSIGNED`).
  * Los campos `apellido_materno` y `escuela_origen` se configuraron como `NULLABLE` para soportar registros flexibles.
* **Modelos y Relaciones Eloquent:**
  * [`app/Asistente.php`](/sicrefym/app/Asistente.php): Relación `asesor() { return $this->hasOne(Asesor::class, 'id_asistente'); }`.
  * [`app/Asesor.php`](/sicrefym/app/Asesor.php): `$fillable` configurado y relación inversa `asistente() { return $this->belongsTo(Asistente::class, 'id_asistente'); }`.
* **Persistencia y Flujo Operativo:**
  * En [`AsistenteController@update`](/sicrefym/app/Http/Controllers/AsistenteController.php), se validan los campos (`asesor_nombre`, `asesor_apellido_paterno`, `asesor_correo`, `asesor_telefono` con 10 dígitos) y se persiste mediante `updateOrCreate`.
  * En [`RevisoresController@storeAsistente`](/sicrefym/app/Http/Controllers/RevisoresController.php), se admiten campos opcionales del asesor al realizar inscripciones manuales/extemporáneas.
* **Visualización Multicanal:**
  * Perfil del alumno ([`perfil.blade.php`](/sicrefym/resources/views/asistente/perfil.blade.php)): Tarjeta informativa con los datos del tutor escolar.
  * Mesa de revisión ([`validacion.blade.php`](/sicrefym/resources/views/revisor/validacion.blade.php)): Bloque de datos del asesor en el expediente lateral izquierdo del dictaminador.
  * Modales de consulta rápida ([`admin.js`](/sicrefym/public/js/admin.js), [`listaAsistentes.blade.php`](/sicrefym/resources/views/revisor/listaAsistentes.blade.php) y [`listaInscritos.blade.php`](/sicrefym/resources/views/revisor/listaInscritos.blade.php)): Eager loading en `wsGetUserData` y pintado dinámico en la ficha modal.

### 2.8. Módulo de Control de Convocatoria (Apertura y Cierre Automatizado)
* **Persistencia de Estado del Concurso (`eventos`):**
  * Migración `database/migrations/2026_10_09_000002_add_activo_to_eventos_table.php` agregando `activo` (boolean, default true) y `mensaje_cierre` (text, nullable).
  * Inyección global mediante `AppServiceProvider.php` compartiendo `$eventoGlobal` a todas las vistas Blade del sistema.
  * **Control Automático por Fechas y Horas Opcionales:**
    * Migraciones `2026_12_11_000001_add_fechas_programadas_to_eventos_table.php` y `2026_12_11_000004_add_horas_programadas_to_eventos_table.php`, agregando `fecha_apertura`, `hora_apertura`, `fecha_cierre`, `hora_cierre` y `usar_fechas_programadas`.
    * En `App\Evento`, los métodos `estaActiva()`, `motivoEstado()`, `aperturaDateTime()` y `cierreDateTime()` evalúan en zona horaria `America/Hermosillo` si el portal debe permanecer abierto o cerrado automáticamente según el rango programado (considerando todo el día si no se especifica hora).
* **Control en el Panel de Administración:**
  * En [`revisor/index.blade.php`](/sicrefym/resources/views/revisor/index.blade.php), esta tarjeta es exclusiva para el rol **Administrador** y muestra el estatus en tiempo real (`ABIERTA` o `CERRADA`), el interruptor manual inmediato (`toggle-convocatoria`), la programación automática por fecha/hora (`actualizar-fechas-convocatoria`) y el formulario del mensaje oficial de clausura.
  * Elimina completamente la necesidad de comentar o modificar código PHP/Blade en el servidor al concluir el concurso.
* **Comportamiento Dinámico del Portal Público:**
  * En [`header.blade.php`](/sicrefym/resources/views/includes/header.blade.php): Evalúa `$eventoGlobal->estaActiva()`, oculta **"Registro"** al cerrarse y muestra dinámicamente la fecha/hora de cierre configurada.
  * En [`welcome.blade.php`](/sicrefym/resources/views/welcome.blade.php): Evalúa `estaActiva()`, muestra la fecha límite y el mensaje de cierre oficial dinámicos, manteniendo acceso a los alumnos inscritos para descargar su **Identificación de Pase de Examen**.
  * En [`RegisterController.php`](/sicrefym/app/Http/Controllers/Auth/RegisterController.php): Bloqueo estricto mediante `estaActiva()` tanto en `showRegistrationForm()` como en `register()` redirigiendo con alerta ante intentos directos por URL.

### 2.9. Control de Acceso por 3 Niveles (Administrador, Revisor, Credencialización)
* **Esquema de Roles (`revisores`):**
  * Migración `2026_12_11_000002_update_rol_enum_in_revisores_table.php`: amplía el `ENUM` de `rol` a `('Revisor','Visualizador','Administrador','Credencializacion')` y actualiza `admin@unison.mx` al rol `Administrador`.
  * En `App\Revisores`: helpers `esAdministrador()`, `esRevisor()`, `esCredencializacion()` y `etiquetaRol()`.
* **Middleware y Rutas Protegidas:**
  * Middleware `app/Http/Middleware/CheckRevisorRole.php` registrado como `'role.revisor'` en `app/Http/Kernel.php` y aplicado en `routes/web.php`:
    * **Administrador:** Acceso total a todas las vistas, edición de inscritos (`editAsistente`/`updateAsistente`), control de convocatoria y gestión de usuarios/roles (`revisores.usuarios`).
    * **Revisor:** Panel General (solo estadísticas), En Espera de Revisión (`validaciones.*`), Inscritos con Folio (Ficha, Vista Previa de Credencial e Imprimir Lista), Directorio de Asistentes e Inscripción Manual.
    * **Credencialización:** Redirección automática en `LoginRevisorController` y `CheckRevisorRole` hacia `revisores.lista-inscritos`; acceso exclusivo a `Inscritos con Folio` con acciones de **Ver Ficha**, **Vista Previa de Credencial** e **Imprimir Lista** (bloqueo `403` en el resto de rutas).

### 2.10. Identificación de Pase de Examen con Código QR Dinámico y Vista Previa Admin
* **Renombre y QR en Tiempo Real:**
  * En [`resources/views/asistente/credencial.blade.php`](/sicrefym/resources/views/asistente/credencial.blade.php), se actualizó el título a **`Identificación de Pase de Examen`** y se sustituyó el SVG decorativo por un código QR real generado en cliente con `public/js/qrcode.min.js`.
  * El QR codifica en texto plano verificable sin internet: `FOLIO`, `NOMBRE`, `CURP`, `ESCUELA` y `CONCURSOS`.
* **Vista Previa sin Sesión de Participante:**
  * Ruta `GET /revisores/credencial/{asistente}` (`RevisoresController@verCredencial`), habilitada para `Administrador`, `Revisor` y `Credencializacion`, corrigiendo el enlace anterior en `listaInscritos.blade.php` que apuntaba a la ruta privada del alumno (`asistentes.credencial`).

### 2.11. Catálogo Oficial de Escuelas SEC Sonora, Tutor Opcional y Previsualización de Documentos
* **Catálogo Oficial SEC Sonora (`public/data/escuelas_sonora.json`):**
  * Extracción de 288 planteles oficiales de Nivel Medio Superior (Bachillerato y Profesional Técnico) desde el portal oficial de la Secretaría de Educación y Cultura de Sonora (`planeacion.sec.gob.mx/upeo/ccts/`) con su Clave de Centro de Trabajo (CCT) y municipio.
  * Componente reutilizable `resources/views/includes/school_selector.blade.php` integrado en `formInscripcion.blade.php`, `crearAsistente.blade.php` y `editarAsistente.blade.php`, con búsqueda por nombre, CCT, municipio o siglas (`COBACH`, `CBTIS`, `CECYTE`, `CONALEP`, `CETIS`, `CBTA`, `CETMAR`) y casilla de respaldo para escuelas foráneas fuera de Sonora.
* **Tutor / Asesor Opcional y Contacto Alternativo:**
  * Migración `2026_12_11_000003_add_tutor_toggle_and_alt_contact_to_asistentes_table.php` añadiendo `escuela_cct`, `tiene_asesor`, `telefono_alternativo` y `correo_alternativo` en `asistentes`.
  * En `formInscripcion.blade.php` y `AsistenteController@update`, el participante elige previamente si cuenta con Tutor (`Sí`/`No`). Si selecciona `No`, se solicitan medios de contacto alternativos (segundo teléfono/teléfono escolar y/o correo alternativo), visibles también en `perfil.blade.php` y la ficha modal en `admin.js`.
* **Vista Previa en Carga de Documentos y Subsanación de Rechazos:**
  * `resources/views/includes/doc_preview_script.blade.php` y `layouts/app.blade.php` muestran en tiempo real la vista previa de la fotografía recortada y de la constancia escolar antes de enviar.
  * En `AsistenteController@indexRechazados`, `DocumentosController@actualizarDocumentosRechazados` y `editarDocumentos.blade.php`, se corrigió el marcado automático (`checked`) de los concursos activos del participante y se agregó la nota informativa indicando que puede inscribirse a uno o más concursos.

### 2.12. Mejoras en Tablas, Filtrado Avanzado, Edición e Impresión Administrativa
* **Etiquetas Compactas de Concursos:** `App\Concursos::nombreCorto()` / `abreviar()` abrevia los nombres largos en `listaInscritos`, `listaAsistentes` y `listaEspera` (`Física (CRF)`, `Matemáticas (CRM)`, `Preselectivo ONF`) conservando el nombre completo en el atributo `title` y en los campos de búsqueda para evitar barras de desplazamiento horizontal.
* **Padrón Oficial (`listaInscritos.blade.php`):**
  * Tarjeta de **Filtros de Búsqueda contraíble** (`data-card-widget="collapse"`) con filtrado por texto, escuela, tutor/asesor y selección de concursos con **coincidencia exacta de la combinación elegida** y contador en vivo (`Mostrando X de Y participantes`).
  * Impresión (`@media print`) restringida estrictamente a las 4 columnas: `Folio Oficial`, `Nombre del Alumno`, `Escuela de Procedencia` y `Concursos Acreditados`.
  * Edición administrativa de inscripciones (`revisor/editarAsistente.blade.php` y `RevisoresController@editAsistente`/`updateAsistente`), exclusiva para el rol `Administrador`.
* **Resiliencia de Correo en Restablecimiento:** `ForgotPasswordController@sendResetLinkEmail` protegido con `try-catch (\Throwable $e)` registrando incidencias SMTP vía `Log::warning`.

### 2.13. Año y Edición Romana Automáticos por Fecha (`Evento` y `AppServiceProvider`)
* **Eliminación de Año y Edición Estáticos:**
  * En [`app/Evento.php`](/sicrefym/app/Evento.php), se incorporó una lógica vinculada a la fecha actual en zona horaria `America/Hermosillo` usando la constante `ANIO_BASE_EDICION = 1971` (de modo que `2026 - 1971 = 55 -> LV`, y al entrar enero de `2027` cambia automáticamente a `2027 - 1971 = 56 -> LVI`):
    * `Evento::anioActual()`
    * `Evento::edicionNumero()`
    * `Evento::numeroARomano()` y `Evento::edicionRomana()`
    * `Evento::tituloOficial()`
  * En [`app/Providers/AppServiceProvider.php`](/sicrefym/app/Providers/AppServiceProvider.php), el `View::composer('*', ...)` comparte globalmente `$anioEdicionGlobal`, `$edicionRomanaGlobal` y `$tituloConcursoGlobal` con todas las vistas y plantillas de correo.
* **Cobertura en el Sistema:**
  * Actualización automática en portal público (`header.blade.php`, `welcome.blade.php`), **Identificación de Pase de Examen** y cabecera del QR (`credencial.blade.php`), panel administrativo (`navbar.blade.php`, `app_admin.blade.php`, `revisor/index.blade.php`), correo de aprobación (`email_aprobado.blade.php`), comando `SendTestMail.php` y valores por defecto en `RevisoresController.php`.
  * Los folios oficiales generados en `ValidacionesController.php` y `RevisoresController@storeAsistente` utilizan igualmente `$fecha_actual->year` de forma dinámica (`2026-XXX-001` -> `2027-XXX-001`).

---

## 3. Cambios en FrontEnd

### 3.1. Navegación y Estructura Base (`resources/views/`)
* **`includes/admin/navbar.blade.php`:**
  * **Barra Horizontal Despejada:** Se eliminaron botones secundarios redundantes y se integró el conmutador **`Modo: Parcial / Ocultar`** junto al botón del menú lateral.
  * **Menú Lateral Retráctil Dual e Iconografía por Rol:** Se incorporaron íconos Font Awesome (`nav-icon`) y filtrado de enlaces según el nivel de acceso (`Administrador`, `Revisor`, `Credencialización`), permitiendo retraer parcialmente (solo íconos con tooltip) u ocultar por completo la barra lateral (`body.sidebar-full-hide.sidebar-collapse`), guardando la preferencia en `localStorage`.
* **`layouts/app_admin.blade.php`:**
  * Se integraron las directivas `@stack('styles')` y `@stack('scripts')`, estilos CSS para el modo de retracción total del menú lateral y script de persistencia de preferencia.
  * Se restauró el fondo gris oscuro clásico `#343a40` en el menú lateral, combinando con una cabecera de marca en `#2c3136`.
  * Fondo de contenido suave en `#f8fafc` que reduce la fatiga visual.

### 3.2. Mesa de Validación Ergonómica (`revisor/validacion.blade.php`)
* **Problema Previo:** Imágenes sin contención CSS (`<img>` crudos) que al provenir de cámaras de teléfonos móviles (4000x3000px) desbordaban la pantalla, empujando los controles fuera del campo visual.
* **Solución Implementada:**
  * **Diseño en 2 Columnas:**
    * **Columna Izquierda:** Expediente con datos del alumno (CURP, fecha de nacimiento, escuela, teléfono, concursos solicitados) y tarjeta de Dictamen Global interactiva.
    * **Columna Derecha:** Cajas de previsualización confinadas (`max-height: 280px; object-fit: contain;`) con enlace *"Ver tamaño original"* para inspección en alta resolución en pestaña separada.
  * **Controles Interactivos de Decisión:** Toggles visuales de Aceptar/Rechazar. Al seleccionar rechazo, se expande suavemente el área de texto con validación de motivo y el botón de envío cambia en tiempo real a color rojo indicando *"Notificar Rechazo para Reenvío"*.

### 3.3. Padrón Oficial de Inscritos (`revisor/listaInscritos.blade.php`)
* Visualización destacada del Folio Oficial (ej. `2026-110-001`) y etiquetas compactas de concursos (`Física (CRF)`, `Matemáticas (CRM)`, `Preselectivo ONF`) que evitan desplazamiento horizontal.
* Tarjeta de **Filtros de Búsqueda contraíble** con filtrado acumulable (texto, escuela, tutor y coincidencia exacta de concursos) y contador en tiempo real.
* Botón de impresión rápida (`window.print()`) optimizado con `@media print` para imprimir únicamente las 4 columnas oficiales (`Folio Oficial`, `Nombre del Alumno`, `Escuela de Procedencia`, `Concursos Acreditados`).
* Acciones diferenciadas por rol: `Ver Ficha` y `Vista Previa de Credencial` (sin sesión de alumno) para los 3 roles, más `Editar` exclusivo para `Administrador`.
* Modal de expediente completo de 2 columnas con previsualización cuidada de documentos y contacto del asesor o contacto alternativo.

### 3.4. Directorio General de Asistentes (`revisor/listaAsistentes.blade.php`)
* **Tarjetas de Estadísticas (KPIs Rápidos):** 4 métricas superiores (Total Registrados, En Revisión, Acreditados con Folio, Reenvío Solicitado).
* **Compatibilidad DOM con `admin.js`:** Se mantuvieron los cuatro elementos `<p>` requeridos por el algoritmo de búsqueda nativo (`nombre`, `folio`, `concursos`, `estado`) garantizando búsqueda sin excepciones de JavaScript.
* **Badges Semánticos:** Indicadores visuales claros para los 4 estados posibles (*Inscrito*, *En Espera*, *Reenvío*, *Enviando*).

### 3.5. Bandeja de Espera (`revisor/listaEspera.blade.php`)
* Buscador integrado en cabecera de tarjeta.
* Botón directo de acción: `[Revisar y Validar]`.
* Estado vacío amigable cuando el contador de pendientes llega a cero.

---

## 4. Cambios en Diseño y Experiencia de Usuario (UI/UX)

| Aspecto | Antes | Ahora |
| :--- | :--- | :--- |
| **Paleta de Colores** | Mezcla de amarillos intensos, rojos y verdes en el menú lateral | Fondo gris carbón sobrio (`#343a40`), acentos institucionales UNISON (`#004990`) y tonos neutros |
| **Menú Lateral** | Íconos de colores discordantes y títulos pesados | Tipografía limpia, sin iconografía distractora, enlaces con espaciado ergonómico |
| **Barra Superior** | Saturada con 5 botones de colores que competían por atención | Minimalista, solo muestra título contextual, usuario activo y salida |
| **Inspección de Fotos** | Fotos gigantes desbordadas vertical y horizontalmente | Contenedor centrado y adaptativo con apertura a pantalla completa |
| **Retroalimentación** | Alertas JavaScript intrusivas (`alert()`) | Notificaciones estilizadas de Bootstrap 4 y badges interactivos |
| **Impresión** | Páginas no optimizadas con menús visibles en el papel | Hoja limpia con estilos `@media print` para emitir listas de asistencia |



---

## 5. Matriz de Archivos Modificados

```
app/
├── Asesor.php                                    (Fillable y relación con asistente)
├── Asistente.php                                 (Relaciones, escuela_cct, tiene_asesor y contacto alternativo)
├── Concursos.php                                 (Helpers abreviar() y nombreCorto() para tablas compactas)
├── Console/Commands/SendTestMail.php             (Asunto con año dinámico vía Evento::anioActual())
├── Documentos.php                                (Flexibilización de acta_asistente)
├── Evento.php                                    (Programación fecha/hora, estaActiva(), anioActual() y edicionRomana())
├── Revisores.php                                 (Helpers de rol: Administrador, Revisor, Credencializacion)
├── Http/
│   ├── Kernel.php                                (Registro del middleware 'role.revisor')
│   ├── Controllers/
│   │   ├── AsistenteController.php               (Flujos de registro, tutor opcional, escuela CCT, indexRechazados)
│   │   ├── Auth/
│   │   │   ├── ForgotPasswordController.php      (Try-catch resiliente ante fallos SMTP)
│   │   │   ├── LoginRevisorController.php        (Redirección por rol para Credencialización)
│   │   │   └── RegisterController.php            (Bloqueo de registro con convocatoria cerrada/fuera de fechas)
│   │   ├── DocumentosController.php              (Manejo de archivos, validación y sincronización de concursos)
│   │   ├── RevisoresController.php               (Edición de inscritos, credencial admin, fechas/hora, usuarios/roles)
│   │   └── ValidacionesController.php            (Dictamen, auditoría y correos resilientes)
│   └── Middleware/
│       ├── CheckRevisorRole.php                  (Control de acceso por 3 niveles de rol)
│       ├── EnsureOwnProfile.php                  (Prevención anti-IDOR en perfil y documentos)
│       └── RedirectIfAuthenticated.php           (Prevención de colisión de sesiones)
└── Providers/
    └── AppServiceProvider.php                    (View composer de conteo global y $eventoGlobal)

database/
└── migrations/
    ├── 2026_10_01_000001_make_acta_asistente_nullable_in_documentos.php
    ├── 2026_10_09_000001_update_asesores_table_schema.php
    ├── 2026_10_09_000002_add_activo_to_eventos_table.php
    ├── 2026_12_11_000001_add_fechas_programadas_to_eventos_table.php
    ├── 2026_12_11_000002_update_rol_enum_in_revisores_table.php
    ├── 2026_12_11_000003_add_tutor_toggle_and_alt_contact_to_asistentes_table.php
    └── 2026_12_11_000004_add_horas_programadas_to_eventos_table.php

public/
├── data/escuelas_sonora.json                     (Catálogo oficial SEC Sonora de 288 planteles Media Superior)
└── js/
    ├── admin.js                                  (Renderizado dinámico de asesor o contacto alternativo en modal)
    └── qrcode.min.js                             (Generador QR local para Identificación de Pase de Examen)

resources/views/
├── asistente/
│   ├── credencial.blade.php                      (Título Identificación de Pase de Examen + QR dinámico real)
│   ├── editarDocumentos.blade.php                (Preselección de concursos activos + vista previa en vivo)
│   ├── formInscripcion.blade.php                 (Escuelas SEC, tutor opcional, nota concursos, vista previa docs)
│   └── perfil.blade.php                          (Visualización de asesor/contacto alternativo y pase de examen)
├── includes/
│   ├── admin/navbar.blade.php                    (Menú lateral por rol, íconos y botón Modo Parcial/Ocultar)
│   ├── doc_preview_script.blade.php              (Script compartido para vista previa de archivos adjuntos)
│   ├── header.blade.php                          (Visibilidad condicional de Registro y fecha/hora dinámica)
│   └── school_selector.blade.php                 (Buscador autocompletable de escuelas oficiales SEC/SEP)
├── layouts/
│   ├── app.blade.php                             (Stacks, FontAwesome, vista previa Croppie y validación concursos)
│   └── app_admin.blade.php                       (Layout administrativo + modo sidebar-full-hide persistente)
├── revisor/
│   ├── crearAsistente.blade.php                  (Escuelas SEC, tutor opcional y vista previa de archivos)
│   ├── editarAsistente.blade.php                 (Edición administrativa completa de participante inscrito)
│   ├── index.blade.php                           (Dashboard + Control de Convocatoria con fechas/horas para Admin)
│   ├── listaAsistentes.blade.php                 (Directorio general con concursos abreviados y modal ampliado)
│   ├── listaEspera.blade.php                     (Bandeja de revisión con concursos abreviados)
│   ├── listaInscritos.blade.php                  (Filtros contraíbles, coincidencia exacta, impresión 4 cols, edición)
│   ├── usuarios.blade.php                        (Gestión de usuarios y roles: Admin, Revisor, Credencialización)
│   └── validacion.blade.php                      (Mesa de inspección con expediente de asesor)
├── welcome.blade.php                             (Aviso dinámico de cierre y fecha/hora límite configurada)
└── vendor/notifications/
    ├── email_aprobado.blade.php                  (Notificación con folio oficial)
    └── email_rechazado.blade.php                 (Notificación con retroalimentación)
```
