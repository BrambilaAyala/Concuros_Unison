# Manual de Usuario del Sistema SICREFyM
**Sistema de Inscripción al Concurso Regional de Física y Matemáticas**  
**Universidad de Sonora — División de Ciencias Exactas y Naturales**  
*Versión 2026*

---

## Índice
1. [Introducción y Objetivos](#1-introducción-y-objetivos)
2. [Módulo de Aspirantes (Alumnos)](#2-módulo-de-aspirantes-alumnos)
   - 2.1 [Registro Inicial de Cuenta](#21-registro-inicial-de-cuenta)
   - 2.2 [Inicio de Sesión](#22-inicio-de-sesión)
   - 2.3 [Llenado del Perfil y Datos Escolares](#23-llenado-del-perfil-y-datos-escolares)
   - 2.4 [Información del Maestro Asesor / Tutor o Contacto Alternativo](#24-información-del-maestro-asesor--tutor-o-contacto-alternativo)
   - 2.5 [Selección de Concursos](#25-selección-de-concursos)
   - 2.6 [Carga de Documentación Obligatoria](#26-carga-de-documentación-obligatoria)
   - 2.7 [Envío de la Solicitud y Monitoreo de Estatus](#27-envío-de-la-solicitud-y-monitoreo-de-estatus)
   - 2.8 [Subsanación en caso de Rechazo](#28-subsanación-en-caso-de-rechazo)
   - 2.9 [Obtención de Folio e Identificación de Pase de Examen con QR](#29-obtención-de-folio-e-identificación-de-pase-de-examen-con-qr)
   - 2.10 [Recuperación de Contraseña](#210-recuperación-de-contraseña)
3. [Módulo Administrativo (Administrador, Revisores y Credencialización)](#3-módulo-administrativo-administrador-revisores-y-credencialización)
   - 3.1 [Acceso, Niveles de Acceso y Menú Lateral Retráctil](#31-acceso-niveles-de-acceso-y-menú-lateral-retráctil)
   - 3.2 [Panel General y Estadísticas (Dashboard)](#32-panel-general-y-estadísticas-dashboard)
   - 3.3 [Control de Convocatoria (Manual y Programado por Fecha/Hora)](#33-control-de-convocatoria-manual-y-programado-por-fechahora)
   - 3.4 [Bandeja de Espera de Revisión](#34-bandeja-de-espera-de-revisión)
   - 3.5 [Mesa de Trabajo para Validación de Documentos y Asesor](#35-mesa-de-trabajo-para-validación-de-documentos-y-asesor)
   - 3.6 [Padrón Oficial de Alumnos Inscritos (Filtros, Edición, Credencial e Impresión)](#36-padrón-oficial-de-alumnos-inscritos-filtros-edición-credencial-e-impresión)
   - 3.7 [Directorio General de Asistentes](#37-directorio-general-de-asistentes)
   - 3.8 [Inscripción Manual / Extemporánea](#38-inscripción-manual--extemporánea)
   - 3.9 [Gestión de Usuarios y Roles (Solo Administrador)](#39-gestión-de-usuarios-y-roles-solo-administrador)
   - 3.10 [Cierre de Sesión Seguro](#310-cierre-de-sesión-seguro)

---

## 1. Introducción y Objetivos

El **SICREFyM** es la plataforma informática desarrollada para gestionar el ciclo de vida completo de las inscripciones al Concurso Regional de Física y Matemáticas de la Universidad de Sonora. Su propósito es garantizar la correcta acreditación de los estudiantes de bachillerato y secundaria, registrar debidamente a sus maestros asesores o tutores, facilitar la validación digital de documentos por parte del comité organizador y emitir las credenciales oficiales con folio único para el acceso a las sedes de examen.

---

## 2. Módulo de Aspirantes (Alumnos)

### 2.1. Registro Inicial de Cuenta
1. Ingrese al portal principal: `http://127.0.0.1:8000/`.
2. Presione el botón **"Registrarse"** en la esquina superior derecha o en la tarjeta de bienvenida (si la convocatoria está abierta).
3. Complete los campos obligatorios:
   * **Nombre(s)**
   * **Apellido paterno**
   * **Apellido materno**
   * **Correo electrónico** (debe ser un correo real al que tenga acceso permanente).
   * **Contraseña** (mínimo 8 caracteres).
   * **Confirmar Contraseña**.
4. Haga clic en **"Registrar"**. El sistema creará su cuenta de aspirante y lo redirigirá a su área personal.

![Registro](Registro.png)

> [!NOTE]  
> Asegúrese de registrar correctamente sus nombres y apellidos con acentos, ya que estos datos se imprimirán tal cual en su diploma y credencial oficial.

### 2.2. Inicio de Sesión
1. Desde el portal principal, haga clic en **"Acceder"**.
2. Introduzca su correo electrónico y su contraseña.
3. Haga clic en **"Iniciar Sesión"**.

![Acceso](Acceso.png)

### 2.3. Llenado del Perfil y Datos Escolares
Una vez dentro, diríjase a la sección **"Perfil"**:
1. Llene su información personal y de contacto:
   * **CURP:** 18 caracteres alfanuméricos en mayúsculas.
   * **Fecha de nacimiento:** Seleccione día, mes y año.
   * **Escuela de origen (Catálogo Oficial SEC/SEP):** Utilice el buscador autocompletable para seleccionar su preparatoria oficial en Sonora escribiendo el nombre, municipio, CCT o siglas comunes (por ejemplo: `COBACH`, `CBTIS`, `CECYTE`, `CONALEP`, `CETIS`, `CBTA`).
     * Si su escuela es foránea (fuera de Sonora) o no aparece en la lista, marque la casilla *"Mi escuela es foránea o no aparece en el catálogo oficial"* para escribir el nombre manualmente.
   * **Teléfono personal:** 10 dígitos.

   ![Participante](Perfil-Participante1.png)

### 2.4. Información del Maestro Asesor / Tutor o Contacto Alternativo
Antes de llenar los datos del profesor, el formulario le preguntará: **"¿Cuentas con un Maestro Asesor / Tutor Escolar para el concurso?"**:
1. **Si elige "Sí, tengo Maestro Asesor / Tutor":** Complete los campos del docente:
   * **Nombre(s) del Asesor**, **Apellido Paterno**, **Apellido Materno** (opcional), **Correo Electrónico**, **Teléfono (10 dígitos)** y **Escuela del Asesor** (opcional).

   ![Asesor](Perfil-Asesor.png)

2. **Si elige "No cuento con Tutor":** El formulario ocultará los campos del asesor y le solicitará capturar al menos uno de estos datos de contacto alternativo:
   * **Segundo Teléfono o Teléfono de la Escuela (10 dígitos)**.
   * **Otro Correo Electrónico de contacto**.

   ![Participante](No_Tutor_Asesor.png)

3. Esta información quedará respaldada en su expediente y en la ficha de revisión del comité.

### 2.5. Selección de Concursos
En la sección **"Formulario de Inscripción"**:
1. Marque la casilla correspondiente al o los concursos en los que desea competir (**Concurso Regional de Física**, **Concurso Regional de Matemáticas** y/o **Preselectivo para la Olimpiada Nacional de Física**).
2. Debajo de la tabla encontrará el aviso confirmándole que puede inscribirse a **uno o más concursos** simultáneamente.

![Opciones](Opcion_Concurso1.png)


### 2.6. Carga de Documentación Obligatoria
Deberá adjuntar digitalmente **dos archivos obligatorios** en formato de imagen (`JPG`, `PNG`):

1. **Fotografía para credencial:**
   * Foto reciente, a color, de frente, fondo blanco o claro, rostro descubierto.
   * Al seleccionarla, se abre la ventana de recorte y, tras confirmar, se muestra inmediatamente una **vista previa** de la fotografía ya recortada debajo del campo.

   ![Fotografia](Fotografia_credencial.png)

2. **Constancia o Credencial Escolar:**
   * Documento oficial o fotografía nítida de su credencial escolar vigente.
   * Al adjuntarla, el sistema muestra de inmediato una **vista previa de la imagen** con el nombre y peso del archivo antes de enviarlo.

![CargasDocumentos](Constancia_estudio.png)

> [!IMPORTANT]  
> El **Acta de Nacimiento** ya no es un requisito obligatorio en esta edición.

### 2.7. Envío de la Solicitud y Monitoreo de Estatus
1. Una vez cargados ambos archivos, completado el asesor y el perfil, presione el botón **"Enviar Solicitud de Inscripción"**.
2. Su estatus cambiará a **"En Espera de Revisión"**.
3. Su expediente pasará a la bandeja del Comité Revisor de la UNISON. Deberá estar atento a su correo electrónico.

![Revision](Paricipante_Revision.png)

> [!NOTE]  
> Usuario de ejemplo de las imagenes proporcionadas. No son datos verdaderos.

### 2.8. Subsanación en caso de Rechazo
Si alguno de sus documentos no cumple con los criterios de legibilidad:
1. Recibirá un correo titulado *"CRFyM - Inscripción pendiente"*, indicando qué documento fue rechazado y el motivo detallado.
2. Ingrese a la plataforma y diríjase a **"Editar"**.
3. Verá sus **concursos actuales ya marcados y etiquetados** (`Inscrito actualmente`) para confirmarlos o ajustarlos si es necesario.
4. Reemplace únicamente el archivo rechazado verificándolo en la **vista previa inmediata** antes de enviar.
5. Presione **"Reenviar solicitud de inscripción"**. Su expediente regresará a la fila de espera sin costo ni penalización.

![Participante Rechazado](Participante_Rechazado.png)
![Documento Nuevo](Documento_Nuevo.png)

### 2.9. Obtención de Folio e Identificación de Pase de Examen con QR
1. Cuando el revisor apruebe su documentación, recibirá un correo con el asunto *"CRFyM - Confirmación de inscripción"*.
2. El correo y su perfil mostrarán su **Número de Folio Oficial** (por ejemplo: `2026-110-001`).
3. En su perfil aparecerá el botón **"Ver y Descargar Identificación de Pase de Examen"**.
4. Esta identificación incluye su fotografía, folio oficial, datos escolares, concursos acreditados y un **Código QR dinámico único** (con su Folio, Nombre, CURP, Escuela y Concursos codificados) listo para imprimir o presentar el día del examen.

![CredencialBoton](Credencial_Boton.png)
![Credencial_Ver](Credencial_Ver.png)

### 2.10. Recuperación de Contraseña
1. En la pantalla de login, haga clic en *"¿Olvidaste tu contraseña?"*.
2. Introduzca su correo registrado.
3. Recibirá un enlace seguro para restablecer su clave de acceso.

---

## 3. Módulo Administrativo (Administrador, Revisores y Credencialización)

### 3.1. Acceso, Niveles de Acceso y Menú Lateral Retráctil
1. Ingrese a la URL: `http://127.0.0.1:8000/admin` (o `http://127.0.0.1:8000/revisores`).
2. El sistema cuenta con **3 niveles de acceso** diferenciados:
   * **Administrador:** Acceso completo a todas las ventanas, edición de inscripciones en el padrón oficial, control de convocatoria y gestión de usuarios.
   * **Revisor:** Acceso a *Panel General* (solo estadísticas), *En Espera de Revisión* (Validar), *Inscritos con Folio* (Ver Ficha, Vista Previa de Credencial e Imprimir Lista), *Directorio de Asistentes* e *Inscripción Manual*.
   * **Credencialización:** Al iniciar sesión entra directamente a *Inscritos con Folio* y únicamente tiene acceso a las acciones de **Ver Ficha**, **Vista Previa de Credencial** e **Imprimir Lista**.
3. **Menú Lateral Retráctil Dual:**
   * Con el botón de menú (`☰`) puede contraer o expandir la barra lateral.
   * El botón **`Modo: Parcial / Ocultar`** en la barra superior permite elegir si al retraerse se muestran parcialmente los íconos de acceso rápido o se oculta la barra por completo para ampliar el espacio de trabajo.

![AdminLogin](Admin_Login.png)
---

### 3.2. Panel General y Estadísticas (Dashboard)
Al ingresar a **"Panel General"** (disponible para *Administrador* y *Revisor*), encontrará:
* **Año y Edición Automáticos:** El encabezado, el portal público, las credenciales y los folios actualizan automáticamente el año y la edición romana (por ejemplo, de *LV • 2026* a *LVI • 2027* al entrar el 1 de enero).
* **Tarjetas de Monitoreo:** Total de Registrados, En Espera de Revisión, Inscritos con Folio y Documentos Rechazados.
* **Inscripciones por Concurso:** Avance porcentual y conteo por concurso.

![Cartas](Cartas_Login.png)
---

### 3.3. Control de Convocatoria (Manual y Programado por Fecha/Hora)
Visible exclusivamente para el rol **Administrador** en la parte superior del Dashboard:
1. **Interruptor Manual Inmediato:**
   * Muestra el estado real: **ABIERTA** o **CERRADA**, con los botones **"Cerrar Convocatoria Ahora"** o **"Reabrir Convocatoria"** para actuar al instante sin editar código.
2. **Programación Automática por Fechas y Hora (Opcional):**
   * Permite capturar **Fecha de Apertura**, **Hora Apertura (Opcional)**, **Fecha de Cierre** y **Hora Cierre (Opcional)** (por ejemplo, abrir el 10 de enero de 2027 y cerrar el 12 de marzo de 2027).
   * Al activar la casilla *"Activar apertura y cierre automático según estas fechas y horas"*, el portal se abrirá y cerrará automáticamente en el rango configurado (si se omite la hora, aplica el día completo).
3. **Mensaje Oficial de Cierre:**
   * Permite personalizar el texto visible en el portal público mientras el registro esté cerrado.

![Concurso_Estado](Abierta_Solicitudes.png)
![Estado_Cerrado](Solicitud_Cerrada.png)
![Ruta_Cerrada](Ruta_Cerrada.png)

---

### 3.4. Bandeja de Espera de Revisión
Acceda mediante la opción **"En Espera de Revisión"**:
1. Muestra todas las solicitudes enviadas por los alumnos pendientes de dictamen.
2. **Concursos Solicitados compactos:** Los concursos se muestran abreviados (`Física (CRF)`, `Matemáticas (CRM)`, `Preselectivo ONF`) para visualizar **Fecha de Envío** y **Acción Requerida** sin desplazarse horizontalmente (al pasar el cursor se ve el nombre completo).
3. Buscador en tiempo real por nombre, CURP, escuela o correo, y botón **`[Revisar y Validar]`**.

![EnEspera](Bandera_Espera.png)
---

### 3.5. Mesa de Trabajo para Validación de Documentos y Asesor
Esta pantalla funciona como una estación de dictamen ergonómica dividida en dos columnas:

#### Columna Izquierda (Expediente del Aspirante y Asesor):
* **Ficha del Aspirante:** Muestra avatar con iniciales, nombre, CURP, fecha de nacimiento, escuela, teléfono y concursos asignados.
* **Datos del Maestro Asesor / Tutor:** Muestra el nombre completo del profesor asesor, su correo electrónico, teléfono y escuela vinculada.
* **Tarjeta de Dictamen Dinámico:** Monitorea en vivo las decisiones tomadas en la columna derecha:
  * Si ambos documentos están aceptados: Muestra alerta verde y el botón principal **`[Aprobar y Asignar Folio]`**.
  * Si se rechaza al menos un documento: La tarjeta cambia a color rojo y el botón se transforma en **`[Notificar Rechazo para Reenvío]`**.

#### Columna Derecha (Inspección de Archivos):
* **1. Fotografía para Credencial:**
  * Previsualización con dimensiones confinadas.
  * Selector tipo botón: `[Aceptar Fotografía]` o `[Rechazar]` (con campo obligatorio para redactar el motivo de rechazo).
* **2. Constancia o Credencial Escolar:**
  * Previsualización confinada y enlace a tamaño original.
  * Selector: `[Aceptar Constancia]` o `[Rechazar]` con campo de motivo.

![EnEspera](Validar_Documentos.png)
#### Finalización del Dictamen:
* **Si Aprueba:** El sistema calcula el folio con la regla oficial `Año-Concursos-Consecutivo` (ej. `2026-110-005`), almacena la fecha y su ID de revisor, y envía el correo automático de aprobación al alumno.

![EnEspera](Aprobar_Documento.png)

* **Si Rechaza:** El sistema compila los comentarios, marca el expediente como "Rechazado" y envía el correo con las observaciones precisas para que el alumno subsane.

![EnEspera](Denegar_Documento.png)

---

### 3.6. Padrón Oficial de Alumnos Inscritos (Filtros, Edición, Credencial e Impresión)
Ubicado en la opción **"Inscritos con Folio"** (accesible para los 3 roles):
1. **Concursos Acreditados abreviados:** Muestra etiquetas compactas (`Física (CRF)`, `Matemáticas (CRM)`, `Preselectivo ONF`) para mantener visibles todas las columnas y acciones sin barra horizontal.
2. **Sección de Filtros de Búsqueda (Contraíble):**
   * Puede contraer o expandir la tarjeta con el botón **`-` / `+`** manteniendo siempre visible el contador **`Mostrando X de Y participantes`**.
   * Permite combinar filtros por texto (Nombre, Folio, CURP, Correo), Escuela de Procedencia, Estado de Tutor (`Con Tutor` / `Sin Tutor`) y selección de Concurso(s).
   * **Coincidencia exacta por concursos:** Si marca únicamente *Física (CRF)* filtrará solo quienes tengan exclusivamente Física; si marca *Física (CRF)* y *Matemáticas (CRM)* filtrará exclusivamente quienes tengan ambos concursos.
3. **Botón `[Imprimir Lista]`:** Genera una impresión limpia mostrando únicamente las 4 columnas requeridas: **Folio Oficial**, **Nombre del Alumno**, **Escuela de Procedencia** y **Concursos Acreditados**.
4. **Acciones por participante:**
   * **`[Ficha]`** *(Todos los roles)*: Muestra el expediente modal con datos personales, escuela, concursos, asesor o contacto alternativo y documentos.
   * **Vista Previa de Credencial** *(Ícono de credencial — Todos los roles)*: Abre directamente en nueva pestaña la **Identificación de Pase de Examen** con su Código QR dinámico **sin necesidad de iniciar sesión como participante**.
   * **Editar Inscripción** *(Ícono de lápiz — Exclusivo Administrador)*: Permite modificar datos personales, escuela SEC/SEP, concursos, tutor/contacto alternativo, folio y documentos del participante inscrito.

![Inscritos](Inscritos2.png)
![FichaInscrito](Ficha_Inscrito.png)
---

### 3.7. Directorio General de Asistentes
Ubicado en **"Directorio de Asistentes"** (*Administrador* y *Revisor*):
1. Presenta un panorama global de todos los registros en la base de datos con sus 4 contadores KPI y etiquetas compactas en **Concursos Registrados** para visualizar **Estatus** y **Acciones** sin desplazamiento horizontal.
2. Badges de estatus: **Inscrito** (Verde), **En Espera** (Amarillo), **Reenvío** (Rojo) y **Enviando** (Gris).
3. Botón directo de **`Validar`** para solicitudes en espera y **`Ficha`** con expediente completo (incluyendo datos del asesor o contacto alternativo).

![FichaInscrito](Directorio_Asistente.png)
---

### 3.8. Inscripción Manual / Extemporánea
Para casos excepcionales donde un alumno requiere registro directo (*Administrador* y *Revisor*):
1. En el menú lateral, haga clic en **"Inscripción Manual"**.
2. Capture los datos del alumno, seleccione la **Escuela de Origen** desde el catálogo oficial SEC/SEP (o marque escuela foránea), elija los concursos e indique si cuenta con **Tutor / Asesor** o **Contacto Alternativo**.
3. Puede adjuntar fotografía y constancia con **vista previa inmediata** antes de enviar.
4. Presione **"Inscribir y Generar Folio Oficial"**.

![FichaInscrito](Inscripcion_Manual.png)
---

### 3.9. Gestión de Usuarios y Roles (Solo Administrador)
Ubicado en **"Usuarios y Roles"** en el menú lateral:
* Permite al Administrador visualizar todas las cuentas de staff, cambiar su nivel de acceso entre **Administrador**, **Revisor** y **Credencialización**, y crear nuevas cuentas con su rol asignado.

---

### 3.10. Cierre de Sesión Seguro
* Al concluir sus actividades, haga clic en el botón **"Cerrar Sesión"** en la esquina superior derecha.
* Esto destruye la sesión del guard `revisor` y protege el acceso al panel administrativo.

> [!IMPORTANT]  
> Las vistas estan sujetas al cambio, por eso no sera 100% exactas las imagenes.
