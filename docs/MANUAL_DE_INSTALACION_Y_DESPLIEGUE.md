# Manual de Instalación, Configuración y Despliegue
**Sistema de Inscripción al Concurso Regional de Física y Matemáticas (SICREFyM)**  
**Universidad de Sonora — División de Ciencias Exactas y Naturales**  
*Versión 2026*

---

## Índice
1. [Especificaciones y Requisitos del Entorno](#1-especificaciones-y-requisitos-del-entorno)
   - 1.1 [Lenguaje y Runtime](#11-lenguaje-y-runtime)
   - 1.2 [Extensiones de PHP Obligatorias](#12-extensiones-de-php-obligatorias)
   - 1.3 [Ajustes en `php.ini`](#13-ajustes-en-phpini)
   - 1.4 [Base de Datos](#14-base-de-datos)
   - 1.5 [Node.js y Gestores de Paquetes](#15-nodejs-y-gestores-de-paquetes)
2. [Matriz de Librerías y Dependencias](#2-matriz-de-librerías-y-dependencias)
   - 2.1 [Dependencias Backend (Composer)](#21-dependencias-backend-composer)
   - 2.2 [Dependencias FrontEnd (NPM)](#22-dependencias-frontend-npm)
3. [Guía de Instalación Paso a Paso](#3-guía-de-instalación-paso-a-paso)
   - 3.1 [Descarga o Clonación del Proyecto](#31-descarga-o-clonación-del-proyecto)
   - 3.2 [Instalación de Paquetes PHP (Composer)](#32-instalación-de-paquetes-php-composer)
   - 3.3 [Instalación y Compilación de Assets (NPM)](#33-instalación-y-compilación-de-assets-npm)
   - 3.4 [Configuración de Variables de Entorno (`.env`)](#34-configuración-de-variables-de-entorno-env)
   - 3.5 [Generación de Llave de Aplicación](#35-generación-de-llave-de-aplicación)
   - 3.6 [Creación y Migración de la Base de Datos](#36-creación-y-migración-de-la-base-de-datos)
   - 3.7 [Carga de Semillas Iniciales (Seeders)](#37-carga-de-semillas-iniciales-seeders)
   - 3.8 [Enlace Simbólico de Almacenamiento](#38-enlace-simbólico-de-almacenamiento)
   - 3.9 [Permisos de Carpetas](#39-permisos-de-carpetas)
4. [Configuración del Servicio de Correos](#4-configuración-del-servicio-de-correos)
5. [Despliegue y Ejecución](#5-despliegue-y-ejecución)
   - 5.1 [En Entorno de Desarrollo Local](#51-en-entorno-de-desarrollo-local)
   - 5.2 [En Servidor de Producción (Apache / Nginx)](#52-en-servidor-de-producción-apache--nginx)
6. [Checklist Obligatorio de Cambios para Subir al Servidor de Producción](#6-checklist-obligatorio-de-cambios-para-subir-al-servidor-de-producción)
   - 6.1 [Archivo `.env` (Entorno, Depuración, URL, Base de Datos y Correo)](#61-archivo-env-entorno-depuración-url-base-de-datos-y-correo)
   - 6.2 [Pantalla "Modo Local / Desarrollo detectado:" (`verify.blade.php`)](#62-pantalla-modo-local--desarrollo-detectado-verifybladephp)
   - 6.3 [Configuración de Correo (`config/mail.php`), Plantillas y Prueba SMTP](#63-configuración-de-correo-configmailphp-plantillas-y-prueba-smtp)
   - 6.4 [Textos de Edición y Año (si cambia de edición/año)](#64-textos-de-edición-y-año-si-cambia-de-ediciónaño)
   - 6.5 [Base de Datos, Limpieza de Pruebas, Roles y Convocatoria](#65-base-de-datos-limpieza-de-pruebas-roles-y-convocatoria)
   - 6.6 [Enlace Simbólico, Recursos Estáticos, Permisos y Cachés](#66-enlace-simbólico-recursos-estáticos-permisos-y-cachés)
7. [Diagnóstico y Resolución de Problemas (Troubleshooting)](#7-diagnóstico-y-resolución-de-problemas-troubleshooting)

---

## 1. Especificaciones y Requisitos del Entorno

### 1.1. Lenguaje y Runtime
* **Lenguaje:** PHP `>= 7.2.5` hasta `8.0.x` (Recomendado oficialmente: **PHP 8.0.30 x64**).
* **Framework:** Laravel `7.30.7` (LTS).

### 1.2. Extensiones de PHP Obligatorias
Verifique que las siguientes extensiones se encuentren descomentadas y activas en su archivo `php.ini`:
* `extension=fileinfo` *(Imprescindible para la detección segura del tipo MIME de fotografías y constancias)*.
* `extension=pdo_mysql` *(Conexión a la base de datos)*.
* `extension=mbstring` *(Manejo de cadenas UTF-8 y acentuación)*.
* `extension=openssl` *(Cifrado de contraseñas y tokens)*.
* `extension=tokenizer` *(Compilación de plantillas Blade)*.
* `extension=xml` / `extension=dom` *(Generación de documentos y exportaciones)*.
* `extension=ctype`
* `extension=json`
* `extension=gd` o `extension=imagick` *(Procesamiento de fotos para credenciales)*.
* `extension=curl` *(Comunicaciones externas y servicios web)*.

### 1.3. Ajustes en `php.ini`
Debido a que los estudiantes suelen subir fotografías de alta resolución tomadas directamente con sus celulares, configure los siguientes valores mínimos en su `php.ini`:

```ini
upload_max_filesize = 32M
post_max_size = 32M
memory_limit = 256M
max_execution_time = 120
date.timezone = America/Hermosillo
```

### 1.4. Base de Datos
* **Motor compatible:** MySQL `5.7+` o `8.0+` / MariaDB `10.3+`.
* **Cotejamiento recomendado:** `utf8mb4` con collation `utf8mb4_unicode_ci`.

### 1.5. Node.js y Gestores de Paquetes
* **Composer:** Versión `2.2.x` o superior.
* **Node.js:** Versión `14.x` a `18.x` LTS.
* **NPM:** Versión `6.x` a `9.x`.

---

## 2. Matriz de Librerías y Dependencias

### 2.1. Dependencias Backend (Composer - `composer.json`)
| Paquete | Versión | Propósito |
| :--- | :--- | :--- |
| `php` | `^7.2.5 \| ^8.0` | Entorno de ejecución |
| `laravel/framework` | `^7.29` | Núcleo del framework MVC |
| `laravel/ui` | `^2.4` | Andamiaje de autenticación y vistas |
| `twbs/bootstrap` | `4.6.0` | Framework de diseño CSS y componentes interactivos |
| `fideloper/proxy` | `^4.4` | Manejo seguro de headers detrás de proxies inversos |
| `fruitcake/laravel-cors` | `^2.0` | Políticas de CORS para servicios REST |
| `guzzlehttp/guzzle` | `^7.0.1` | Cliente HTTP para consumo de APIs |
| `laravel/tinker` | `^2.5` | Consola interactiva REPL de depuración |
| `laravel-lang/lang` | `~7.0` | Diccionario de localización en español |

### 2.2. Dependencias FrontEnd (NPM - `package.json`)
| Paquete | Versión | Propósito |
| :--- | :--- | :--- |
| `bootstrap` | `^4.0.0` | Estilos base de componentes e interfaz |
| `jquery` | `^3.5.1` | Manipulación del DOM y peticiones asíncronas |
| `popper.js` | `^1.12` | Posicionamiento de tooltips, dropdowns y modales |
| `laravel-mix` | `^5.0.1` | Wrapper de Webpack para compilación de estilos y scripts |
| `sass` / `sass-loader` | `^1.15.2` / `^8.0.0` | Preprocesador de hojas de estilo SCSS |
| `axios` | `^0.21.1` | Cliente de peticiones HTTP en cliente |

---

## 3. Guía de Instalación Paso a Paso

### 3.1. Descarga o Clonación del Proyecto
Sitúese en la raíz donde alojará la aplicación:
```bash
git clone <URL_DEL_REPOSITORIO> sicrefym
cd sicrefym
```

### 3.2. Instalación de Paquetes PHP (Composer)
Ejecute la instalación de dependencias optimizadas:
```bash
composer install --optimize-autoloader
```
*(En servidores de producción use: `composer install --optimize-autoloader --no-dev`)*.

### 3.3. Instalación y Compilación de Assets (NPM)
Instale las dependencias de Node.js y compile los estilos y scripts:
```bash
npm install
npm run prod
```

### 3.4. Configuración de Variables de Entorno (`.env`)
Copie la plantilla base si no existe el archivo `.env`:
```bash
cp .env.example .env
```
Abra el archivo `.env` y configure los parámetros clave:

```env
APP_NAME=SICREFyM
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

LOG_CHANNEL=stack

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sicrefym
DB_USERNAME=root
DB_PASSWORD=tu_password

BROADCAST_DRIVER=log
CACHE_DRIVER=file
QUEUE_CONNECTION=sync
SESSION_DRIVER=file
SESSION_LIFETIME=120

FILESYSTEM_DRIVER=public
```

### 3.5. Generación de Llave de Aplicación
Genere la clave de cifrado única para la sesión y cookies:
```bash
php artisan key:generate
```

### 3.6. Creación y Migración de la Base de Datos
1. Inicie su servidor MySQL y cree la base de datos con cotejamiento UTF-8:
   ```sql
   CREATE DATABASE sicrefym CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
2. Ejecute las migraciones de Laravel para crear y actualizar todas las tablas (incluyendo control por fecha/hora de convocatoria, roles `Administrador`/`Revisor`/`Credencializacion`, catálogo CCT de escuelas y tutor opcional):
   ```bash
   php artisan migrate
   ```

### 3.7. Carga de Semillas Iniciales (Seeders)
Pueble la base de datos con los concursos oficiales (Física y Matemáticas) y las cuentas de revisores predeterminadas:
```bash
php artisan db:seed
```

> [!NOTE]  
> Esto cargará automáticamente los registros base en las tablas `concursos`, `revisores` y `validacion_definiciones`. Además, la migración de roles asigna el nivel `Administrador` a `admin@unison.mx`, desde donde se pueden crear cuentas de `Revisor` y `Credencializacion` en la sección **Usuarios y Roles**.
> Verifique también que existan los recursos estáticos locales [escuelas_sonora.json](/public/data/escuelas_sonora.json) y [qrcode.min.js](/public/js/qrcode.min.js).

### 3.8. Enlace Simbólico de Almacenamiento
Para que las fotografías y credenciales escolares almacenadas en `storage/app/public/` sean accesibles desde el navegador mediante `/storage/...`, es **estrictamente obligatorio** crear el enlace simbólico:
```bash
php artisan storage:link
```

### 3.9. Permisos de Carpetas (Entornos Linux / Producción)
Asegúrese de que el servidor web (`www-data`, `apache` o `nginx`) tenga permisos de escritura en los directorios de caché y almacenamiento:
```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```
> [!Advertencia]  
> El entorno variara, puede que los permisos cambien o se necesiten nuevos. Por eso se necesita tener cuidado al momento de la ejecucion.
---

## 4. Configuración del Servicio de Correos

### Opción A: Modo Pruebas / Desarrollo Local (`APP_DEBUG=true` + `MAIL_MAILER=log`)
En el archivo `.env`:
```env
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

MAIL_MAILER=log
```
* Todos los correos emitidos por el sistema (verificación, aprobación, rechazo, folios, restablecimiento de contraseña) se escribirán completos en: 📁 `storage/logs/laravel.log`.
* Además, al mantener `APP_DEBUG=true`, la pantalla de verificación muestra el recuadro **"Modo Local / Desarrollo detectado"** con el botón directo para confirmar correos de prueba con un clic.

### Opción B: Modo Producción (Servidor Oficial UNISON - `registro.mat.uson.mx`)
Configure en el `.env` del servidor de producción:
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=http://registro.mat.uson.mx

MAIL_MAILER=smtp
MAIL_HOST=mail.mat.uson.mx
MAIL_PORT=25
MAIL_USERNAME=noreply@mat.uson.mx
MAIL_PASSWORD=COMIL781A
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS=noreply@mat.uson.mx
MAIL_FROM_NAME="Universidad de Sonora"
```
Tras modificar `.env`, limpie la caché de configuración y verifique el despacho ejecutando:
```bash
php artisan config:clear
php artisan mail:test correo_de_prueba@unison.mx
```
> [!NOTE]  
> El servidor institucional `mail.mat.uson.mx` (puerto 25) solo autoriza reenvío (*relay*) hacia dominios externos (`@unison.mx`, `@outlook.com`, `@gmail.com`) desde las direcciones IP de servidores autorizados en `mynetworks` (como el servidor de producción `registro.mat.uson.mx`), bloqueando el relay desde equipos en redes Wi-Fi (`10.10.x.x`) o redes domésticas. Por ello, en desarrollo local en laptop se debe mantener `MAIL_MAILER=log`.
---

## 5. Despliegue y Ejecución

### 5.1. En Entorno de Desarrollo Local
Inicie el servidor embebido de PHP / Artisan:
```bash
php artisan serve --port=8000
```
* Portal de Aspirantes: [http://127.0.0.1:8000](http://127.0.0.1:8000)
* Panel de Revisores: [http://127.0.0.1:8000/revisores](http://127.0.0.1:8000/revisores)

### 5.2. En Servidor de Producción (Apache)
Cree un archivo de configuración de VirtualHost (ej. `/etc/apache2/sites-available/sicrefym.conf`):

```apache
<VirtualHost *:80>
    ServerName registro.mat.uson.mx
    DocumentRoot /var/www/html/sicrefym/public

    <Directory /var/www/html/sicrefym/public>
        Options -Indexes +FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/sicrefym_error.log
    CustomLog ${APACHE_LOG_DIR}/sicrefym_access.log combined
</VirtualHost>
```
Habilite el módulo de reescritura y el sitio:
```bash
sudo a2enmod rewrite
sudo a2ensite sicrefym.conf
sudo systemctl restart apache2
```

---

## 6. Checklist Obligatorio de Cambios para Subir al Servidor de Producción

Antes de poner el sistema en línea en el servidor oficial (`registro.mat.uson.mx`), verifique y aplique **todos** los puntos siguientes para pasar del entorno de pruebas locales al entorno productivo sin exponer herramientas de desarrollo ni información de depuración.

### 6.1. Archivo `.env` (Entorno, Depuración, URL, Base de Datos y Correo)
El archivo `.env` está excluido de Git en [`.gitignore`](/.gitignore), por lo que debe crearse o editarse directamente en el servidor:

```env
APP_NAME=SICREFyM
APP_ENV=production
APP_KEY=base64:...               # Generada o conservada de forma segura
APP_DEBUG=false                  # OBLIGATORIO en false (oculta trazas de error y el modo local)
APP_URL=http://registro.mat.uson.mx

LOG_CHANNEL=stack

DB_CONNECTION=mysql
DB_HOST=127.0.0.1                # O el host MySQL asignado en el servidor
DB_PORT=3306
DB_DATABASE=nombre_bd_produccion
DB_USERNAME=usuario_mysql
DB_PASSWORD=contrasena_segura

MAIL_MAILER=smtp                 # Cambiar de 'log' a 'smtp'
MAIL_HOST=mail.mat.uson.mx
MAIL_PORT=25
MAIL_USERNAME=noreply@mat.uson.mx
MAIL_PASSWORD=COMIL781A
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS=noreply@mat.uson.mx
MAIL_FROM_NAME="Universidad de Sonora"
```

### 6.2. Pantalla "Modo Local / Desarrollo detectado:" (`verify.blade.php`)
En [resources/views/auth/verify.blade.php](/resources/views/auth/verify.blade.php#L19-L27) existe un recuadro de ayuda para pruebas que muestra el botón **"Confirmar mi correo automáticamente"** sin depender del correo electrónico:

```blade
@if(config('app.debug') && Auth::user() && Auth::user()->confirmation_code)
    <div class="alert alert-info mt-3" style="border-left: 4px solid #17a2b8;">
        <h5><i class="fa fa-flask"></i> Modo Local / Desarrollo detectado:</h5>
        ...
    </div>
@endif
```

* **Desactivación automática (recomendada):** Al establecer `APP_DEBUG=false` en el `.env` del servidor y limpiar cachés (`php artisan config:clear && php artisan view:clear`), la condición `config('app.debug')` pasa a `false` y **la tarjeta desaparece por completo**; todos los participantes deberán verificar su cuenta exclusivamente mediante el enlace enviado a su correo electrónico.
* **Verificación visual:** Registre un usuario de prueba tras desplegar y confirme que en `/email/verify` ya **no** aparece el recuadro *"Modo Local / Desarrollo detectado:"*.
* *(Opcional)* Si por políticas de seguridad desea retirar por completo el bloque del código fuente antes de subir a producción, puede eliminar o comentar las líneas 19–27 de `resources/views/auth/verify.blade.php`.

### 6.3. Configuración de Correo (`config/mail.php`), Plantillas y Prueba SMTP
1. **Validación de `config/mail.php`:**
   * Con `MAIL_ENCRYPTION=null` en el puerto `25` desde la red de servidores de Matemáticas (`148.225.83.x`), el servidor `mail.mat.uson.mx` procesa el envío directamente.
   * Si en algún momento se cambia a `MAIL_ENCRYPTION=tls`, asegúrese de configurar la sección `'stream' => ['ssl' => ['verify_peer' => false, 'verify_peer_name' => false, 'allow_self_signed' => true]]` dentro de `'smtp'` en [config/mail.php](/config/mail.php#L37-L47) si el entorno PHP del servidor presenta errores de verificación de certificado.
2. **Enlaces dentro de plantillas de correo:**
   * [email_validacion.blade.php](/resources/views/vendor/notifications/email_validacion.blade.php) utiliza `url('/register/verify/' . $confirmation_code)` (toma el dominio desde la petición web o `APP_URL`, por lo que `APP_URL` debe apuntar a `http://registro.mat.uson.mx` y no a `http://127.0.0.1:8000`).
   * [email_reset.blade.php](/resources/views/vendor/notifications/email_reset.blade.php) utiliza `redirect()->getUrlGenerator()->previous() . '/' . $token`.
   * Las plantillas de aprobación, rechazo, validación y restablecimiento referencian el sitio informativo `https://concursofismat.uson.mx/` y el correo `concurso.fismat@unison.mx`.
3. **Prueba obligatoria en el servidor antes de abrir convocatoria:**
   ```bash
   php artisan config:clear
   php artisan mail:test tu_correo@unison.mx
   ```
   Confirme que el comando responda `✔ ¡ÉXITO!` y que el correo llegue realmente a la bandeja de entrada (y no quede en `storage/logs/laravel.log`).

### 6.4. Edición, Año Automático y Fechas de Convocatoria
* **Cambio automático de año y edición romana:** El sistema calcula automáticamente el año vigente (`Evento::anioActual()`) y la edición en números romanos (`Evento::edicionRomana()`, donde `2026 -> LV`, `2027 -> LVI`, `2028 -> LVII`) a partir de la fecha del servidor en zona `America/Hermosillo`. Al iniciar enero de cada nuevo año, el encabezado del portal, el panel administrativo, la **Identificación de Pase de Examen**, el texto del Código QR, el correo de aprobación y los nuevos folios cambian **automáticamente** sin editar código fuente.
* **Qué sí actualizar manualmente al cambiar de edición:**
  * **Base de datos (`eventos`) / Panel General:** Actualice `fecha_apertura`, `hora_apertura`, `fecha_cierre`, `hora_cierre` y, si personalizó el `mensaje_cierre` en la base de datos con un año o edición anterior, actualice ese texto desde **Panel General -> Control de Convocatoria**.
  * *(Nota de mantenimiento)* Si en algún año futuro la numeración romana oficial del concurso cambiara respecto a `anio - 1971`, basta ajustar la constante `ANIO_BASE_EDICION` en [app/Evento.php](/app/Evento.php).

### 6.5. Base de Datos, Limpieza de Pruebas, Roles y Convocatoria
1. **Migraciones:** Ejecute `php artisan migrate` en el servidor para asegurar que existan las columnas de fechas/horas de convocatoria, `Credencializacion` en `revisores.rol` y campos de tutor opcional/CCT en `asistentes`.
2. **Limpieza de registros de prueba:** Antes de abrir inscripciones reales, elimine los aspirantes de prueba (respetando llaves foráneas en `validaciones`, `documentos`, `asesores`, `asistente_concurso` y `asistentes`) para que el consecutivo de **Folios Oficiales** inicie limpio desde `001`.
3. **Cuentas administrativas (`revisores`):**
   * Ingrese a `/admin` con la cuenta `Administrador` (`admin@unison.mx`) y abra **Usuarios y Roles**.
   * Asegure contraseñas seguras en producción (cambie cualquier contraseña por defecto de seeders/pruebas).
   * Verifique que cada integrante tenga su nivel correcto: `Administrador`, `Revisor` o `Credencializacion`.
4. **Estado inicial de la convocatoria:** En **Panel General -> Control de Convocatoria**, establezca las fechas y horas oficiales de apertura/cierre o cierre temporalmente el portal con el interruptor manual hasta el día de inicio.

### 6.6. Enlace Simbólico, Recursos Estáticos, Permisos y Cachés
1. **Enlace simbólico de archivos:** Dado que `/public/storage` y `/storage/app/public/*` están en `.gitignore`, ejecute en el servidor:
   ```bash
   php artisan storage:link
   ```
2. **Recursos estáticos requeridos:** Compruebe que existan en el servidor:
   * `public/data/escuelas_sonora.json` (catálogo oficial SEC Sonora de 288 escuelas).
   * `public/js/qrcode.min.js` (generador QR local).
3. **Permisos en Linux:**
   ```bash
   chmod -R 775 storage bootstrap/cache
   chown -R www-data:www-data storage bootstrap/cache
   ```
4. **Limpieza y generación de caché en producción:**
   ```bash
   php artisan config:clear
   php artisan view:clear
   php artisan route:clear
   php artisan cache:clear
   php artisan config:cache
   ```
   > [!IMPORTANT]  
   > Si realiza cualquier modificación posterior al archivo `.env` en el servidor, debe ejecutar nuevamente `php artisan config:clear` (y `php artisan config:cache` si usa caché de configuración) para que Laravel tome los cambios.

---

## 7. Diagnóstico y Resolución de Problemas (Troubleshooting)

### Error 1: *"Subir foto asistente ha fallado"*
* **Causa:** La extensión `fileinfo` no está activada en `php.ini`, o el peso de la imagen excede el parámetro `upload_max_filesize`.
* **Solución:**
  1. Abra su `php.ini` y verifique que `extension=fileinfo` no tenga `;` al inicio.
  2. Incremente `upload_max_filesize = 32M` y `post_max_size = 32M`.
  3. Reinicie su servidor web o servicio PHP.

### Error 2: *"Las imágenes de los alumnos se ven rotas en el panel de revisores"*
* **Causa:** No se ha generado el enlace simbólico entre `public/storage` y `storage/app/public`.
* **Solución:**
  Ejecute en la raíz del proyecto:
  ```bash
  php artisan storage:link
  ```

### Error 3: *"Error 419 - Page Expired"*
* **Causa:** La sesión expiró por inactividad o la directiva `@csrf` no fue enviada en un formulario.
* **Solución:**
  Limpie las cookies del navegador y verifique los permisos en `storage/framework/sessions`. Ejecute:
  ```bash
  php artisan view:clear
  php artisan cache:clear
  ```

### Error 4: *"Redirección infinita o colisión al abrir /admin teniendo abierta la sesión de alumno"*
* **Causa:** Las sesiones de los guards `web` y `revisor` se encontraban entrelazadas en middleware previo.
* **Solución:**
  Se solucionó con el middleware actualizado `RedirectIfAuthenticated.php`. Si ocurre en desarrollo, abra una ventana de incógnito o borre la cookie `sicrefym_session`.

### Error 5: *"554 5.7.1 Relay access denied" al probar correos hacia @unison.mx o @outlook.com*
* **Causa:** El servidor `mail.mat.uson.mx` rechaza el reenvío hacia correos externos cuando la petición sale de la subred Wi-Fi del campus (`10.10.x.x`) o de una red doméstica, aunque el usuario y contraseña sean válidos.
* **Solución:**
  * En entorno local (laptop), utilice `MAIL_MAILER=log` y `APP_DEBUG=true` en `.env` (y ejecute `php artisan config:clear`).
  * En el servidor oficial de producción (`registro.mat.uson.mx`), cuya IP pertenece al segmento autorizado del Departamento de Matemáticas, configure `MAIL_MAILER=smtp`, `MAIL_ENCRYPTION=null` y valide con `php artisan mail:test`.

> [!NOTE]  
> Los errores pueden ver variados, estos son los errores mas comunes para este proyecto. Y las soluciones tambien pueden ser variadas, asi que los errores y soluciones pueden no ser iguales a las documentadas.