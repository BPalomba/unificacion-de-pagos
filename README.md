<div align="center">

# 🏥 Unificación de Pagos Duplicados

**Sistema de conciliación de copagos para facturación hospitalaria**

[![PHP](https://img.shields.io/badge/PHP-8.3-777BB4?logo=php&logoColor=white)](https://www.php.net/)
[![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?logo=laravel&logoColor=white)](https://laravel.com/)
[![Docker](https://img.shields.io/badge/Docker-ready-2496ED?logo=docker&logoColor=white)](https://www.docker.com/)
[![License](https://img.shields.io/badge/license-privado-lightgrey)](#-licencia)

### 🌐 [Probar la demo → unificacion-pagos.vercel.app](https://unificacion-pagos.vercel.app/)

<sub>Cualquiera puede entrar con la cuenta de demostración: las credenciales y un Excel de ejemplo con datos ficticios están en la pantalla de login. Ver <a href="#-probar-la-demo">Probar la demo</a>.</sub>

[Reportar un bug](../../issues) · [Pedir una funcionalidad](../../issues)

</div>

---

## 📋 Índice

- [Para qué sirve](#-para-qué-sirve)
- [Probar la demo](#-probar-la-demo)
- [Capturas de pantalla](#-capturas-de-pantalla)
- [Características](#-características)
- [Cómo funciona](#-cómo-funciona)
- [Stack tecnológico](#-stack-tecnológico)
- [Instalación](#-instalación)
- [Acceso y MFA](#-acceso-y-mfa)
- [Despliegue en Vercel](#️-despliegue-en-vercel)
- [Comandos útiles](#-comandos-útiles)
- [Modelo de datos](#-modelo-de-datos)
- [Estructura del proyecto](#-estructura-del-proyecto)
- [Solución de problemas](#-solución-de-problemas)
- [Roadmap](#-roadmap)
- [Colaboradores](#-colaboradores)
- [Licencia](#-licencia)

---

## 🎯 Para qué sirve

En el sistema de facturación del hospital, cuando un paciente paga una prestación con una cobertura (obra social/prepaga) que exige un pago adicional, el sistema genera **dos registros separados** para un mismo pago: uno para la parte que cubre la cobertura y otro para el **"Bono a Persona"** que paga el paciente.

Este proyecto detecta esos pares duplicados, los **unifica en un solo registro consolidado** (sin perder ninguno de los comprobantes originales), y permite exportar el resultado a un Excel limpio, listo para conciliar.

Los datos se cargan subiendo el **Excel (`.xlsx`, también se acepta `.xls`)** que exporta el sistema del hospital. Los archivos `.csv` no están soportados.

---

## 🧪 Probar la demo

La instancia pública en **https://unificacion-pagos.vercel.app/** tiene habilitada una cuenta de demostración compartida, para probar el sistema sin pedir un usuario:

1. Entrá a https://unificacion-pagos.vercel.app/. En la pantalla de login están el email y la contraseña de la demo; el botón **Completar** los carga en el formulario. Esta cuenta no pide verificación en dos pasos.
2. Descargá el **Excel de ejemplo** (link en el login o en el aviso amarillo una vez adentro). Tiene datos 100% ficticios y un caso de cada tipo: pares con confianza alta y media, pares con ESTADO distinto, filas sin duplicado y grupos que quedan para revisión manual.
3. En la pantalla principal, tocá **Nuevo informe** y subí ese Excel (o uno propio con el mismo formato).
4. Se abre la página del informe: resumen de filas leídas, unificadas, sin duplicado y grupos a revisar, la tabla con filtros por médico, paciente, obra social y período, y el botón **Descargar Excel** con el resultado unificado.
5. Desde la pantalla principal se vuelve a cualquier informe vigente. También se puede eliminar un informe en el momento con **Eliminar informe**.

> ⚠️ **La cuenta es compartida:** todos los visitantes ven (y pueden eliminar) los informes vigentes de la demo. **No subas datos reales de pacientes.** Los informes se borran solos a las 2 horas.

---

## 📸 Capturas de pantalla

<div align="center">

<table>
<tr>
<td align="center"><b>Login</b></td>
<td align="center"><b>Pantalla principal</b></td>
</tr>
<td><img width="2880" height="2688" src="https://github.com/user-attachments/assets/03f74b45-c4e9-4334-8c8a-80e9ae7c74ff" /></td>
<td><img width="2880" height="2688" src="https://github.com/user-attachments/assets/7b93143c-b807-4517-9822-1760b144f6f0" /> </td>
</tr>
<tr>
<td align="center"><b>Carga de Excel</b></td>
<td align="center"><b>Vista de informe</b></td>
</tr>
<tr>
<td><img width="2880" height="2688" src="https://github.com/user-attachments/assets/08e44f01-08bc-4c8e-b586-879052f60d88" /> </td>
<td><img width="2880" height="4032" src="https://github.com/user-attachments/assets/e33a6332-24ed-4717-9f2a-2dd8bbb870cb" /> </td>
</tr>
</table>

</div>

---

## ✨ Características

- ✅ Detección automática de pares duplicados (cobertura + Bono a Persona)
- ✅ Unificación en un solo registro, sumando montos y sin perder trazabilidad de los comprobantes originales
- ✅ Cola de **revisión manual** para los casos ambiguos (3+ registros, combinaciones inesperadas de TIPO)
- ✅ Carga por **Excel** de reportes del hospital
- ✅ **Informes temporales por usuario**: cada Excel subido queda disponible solo para quien lo subió durante 2 horas (configurable) y después se borra
- ✅ Vista previa de cada informe con filtros (médico, paciente, obra social, período) y tabla paginada
- ✅ Descarga a Excel del resultado ya unificado, todas las veces que haga falta mientras el informe esté vigente
- ✅ Comando Artisan para correrlo desde consola / automatizarlo
- ✅ Login con **verificación en dos pasos obligatoria** (Google / Microsoft Authenticator)
- ✅ **Cuenta de demostración** opcional, con Excel de ejemplo, para que cualquiera pueda probar el sistema
- ✅ Dockerizado, con SQLite listo para desarrollo sin configuración extra
- ✅ Desplegado en **Vercel** como contenedor, con limpieza diaria por Vercel Cron

---

## ⚙️ Cómo funciona

1. **Normaliza** cada fila del Excel (montos, fechas, horas) y calcula una *clave de negocio* que identifica que dos filas son del mismo turno/prestación (mismo paciente, fecha, hora, prestación y otros campos: la clave se arma con 12 en total).
2. **Agrupa** las filas por esa clave. Si un grupo tiene una fila de cobertura y una de "Bono a Persona", las **unifica**, sumando los montos.
3. Lo que no se puede unificar solo (por ejemplo, grupos con 3 o más filas) queda separado para **revisión manual**, sin tocarse.
4. El resultado se guarda como un **informe temporal** del usuario que subió el Excel. Al subirlo se abre la página del informe, con la vista previa y el botón para **descargar el Excel** unificado. Desde la pantalla principal se accede a los informes vigentes.
5. Pasado `PAYMENTS_REPORT_TTL_MINUTES` (120 por defecto), el informe deja de verse y se **borra de la base** junto con sus pagos. Son datos de pacientes: no se conservan. El Excel original tampoco se guarda.

<p align="center">
  <img src="docs/flujo-unificacion.png" alt="Diagrama de flujo de la unificación de pagos duplicados" width="680">
</p>

Cada par unificado queda con confianza **alta** (los `NUMERO` de las dos filas tienen el mismo prefijo y se registraron con 5 segundos o menos de diferencia) o **media** (solo coincide la clave de negocio). Si las dos filas tienen `ESTADO` distinto, el registro unificado toma el de mayor prioridad según `estado_priority` en `config/payments.php` (regla pendiente de confirmar con facturación, ver el [Roadmap](#-roadmap)).

La limpieza corre en cuatro momentos: al abrir la pantalla principal y al subir un Excel, a mano con `php artisan informes:purgar`, cada 15 minutos con el scheduler de Laravel (en servidores donde corre `php artisan schedule:work` o el cron de `schedule:run`; en Vercel no hay scheduler) y con un Vercel Cron diario (`/cron/purgar-informes`). Borra los informes vencidos y **todo pago que no pertenezca a un informe vigente**.

---

## 🛠 Stack tecnológico

| Capa | Tecnología |
|---|---|
| Backend | PHP 8.3 + Laravel 12 |
| Autenticación y MFA (TOTP) | Laravel Fortify |
| Lectura/escritura de Excel | Maatwebsite/Laravel-Excel (PhpSpreadsheet) |
| Base de datos | SQLite (desarrollo) · PostgreSQL o MySQL externa (producción) |
| Front-end | Blade + Bootstrap 5 |
| Contenedores | Docker + Docker Compose (desarrollo) · FrankenPHP (producción) |
| Hosting | Vercel (contenedor + Vercel Cron) |

---

## 🚀 Instalación

### Con Docker (recomendado)

```bash
# 1. Clonar el repositorio
git clone https://github.com/BPalomba/unificacion-de-pagos.git
cd unificacion-de-pagos

# 2. Copiar las variables de entorno
cp .env.example .env

# 3. Levantar todo con Docker (instala dependencias, genera la key,
#    crea la base SQLite y corre las migraciones automáticamente)
docker compose up -d --build
```

La app queda corriendo en **http://localhost:8000**, y la pantalla principal en **http://localhost:8000/**.

> ⚠️ **Requisito de PHP: 8.3.** No es compatible con versiones superiores (8.5+), ya que `phpoffice/phpspreadsheet` todavía no las soporta. La imagen Docker ya viene fijada en PHP 8.3, así que si usás Docker no tenés que preocuparte por esto — solo aplica si corrés el proyecto sin contenedores.

<details>
<summary>Instalación manual (sin Docker)</summary>

```bash
git clone https://github.com/BPalomba/unificacion-de-pagos.git
cd unificacion-de-pagos
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite   # la base SQLite de desarrollo
php artisan migrate
php artisan serve
```

</details>

Después de instalar, creá tu usuario para poder entrar (ver [Acceso y MFA](#-acceso-y-mfa)):

```bash
docker compose exec app php artisan user:create   # con Docker
php artisan user:create                           # sin Docker
```

### Variables de configuración

Además de las habituales de Laravel (`APP_KEY`, `DB_*`, etc.), el proyecto usa estas variables en el `.env`:

| Variable | Para qué | Por defecto |
|---|---|---|
| `PAYMENTS_REPORT_TTL_MINUTES` | Minutos que dura cada informe antes de borrarse. | `120` |
| `PAYMENTS_DISPLAY_TIMEZONE` | Zona horaria con la que se muestran las horas de subida y vencimiento (la app guarda todo en UTC). | `America/Argentina/Buenos_Aires` |
| `CRON_SECRET` | Secreto que Vercel Cron manda como `Authorization: Bearer` a `/cron/purgar-informes`. Sin secreto, esa ruta responde 404. | vacío |
| `DEMO_USER_EMAIL` / `DEMO_USER_PASSWORD` | Habilitan la [cuenta de demostración](#cuenta-de-demostración). | vacío |
| `PAYMENTS_ENDPOINT_URL` / `PAYMENTS_ENDPOINT_TOKEN` | URL y token del endpoint del hospital. Solo se usan con `pagos:unificar --source=endpoint` (la URL también se puede pasar con `--url`). No vienen en `.env.example`. | sin definir |

---

## 🔐 Acceso y MFA

Todo el sistema requiere iniciar sesión, con **verificación en dos pasos (MFA) obligatoria** mediante una app autenticadora (TOTP). Está implementado con [Laravel Fortify](https://laravel.com/docs/fortify).

- **No hay registro público ni "olvidé mi contraseña"**: las cuentas las administra alguien con acceso a la consola.
- **Primer ingreso:** después de la contraseña, el sistema pide escanear un código QR con **Google Authenticator** o **Microsoft Authenticator** y confirmar con el código de 6 dígitos. Hasta hacerlo no se puede usar nada más.
- **Códigos de recuperación:** al activar el MFA se muestran 8 códigos **una sola vez**. Cada uno sirve para entrar una vez sin el celular.
- **Ingresos siguientes:** email + contraseña + código de la app.
- Hay un límite de 5 intentos por minuto, tanto para la contraseña como para el código.

### Administración de usuarios

| Comando | Para qué |
|---|---|
| `php artisan user:create` | Crea un usuario (pide nombre, email y contraseña de mínimo 10 caracteres). |
| `php artisan user:reset-password {email}` | Cambia la contraseña y cierra las sesiones abiertas del usuario. |
| `php artisan user:reset-2fa {email}` | Desvincula la app autenticadora (si perdió el celular y los códigos). En el próximo ingreso vuelve a escanear el QR. |
| `php artisan user:delete {email}` | Da de baja al usuario y cierra sus sesiones. |
| `php artisan user:demo` | Crea o actualiza la [cuenta de demostración](#cuenta-de-demostración) a partir de `DEMO_USER_EMAIL` y `DEMO_USER_PASSWORD`. |

Con Docker, anteponer `docker compose exec app`. En producción (Vercel), correrlos desde tu máquina apuntando a la base externa, igual que las migraciones:

```bash
DB_CONNECTION=pgsql DB_URL="postgres://..." php artisan user:create
```

> ℹ️ Los secretos del MFA se guardan **cifrados con `APP_KEY`**. Si esa clave cambia, todos los usuarios tienen que volver a configurar el MFA (`user:reset-2fa`).

> ℹ️ El nombre que aparece en la app autenticadora es `APP_NAME` (por defecto, "Sistema de Copago").

### Cuenta de demostración

Para que cualquiera pueda probar el sistema sin pedir un usuario, se puede habilitar **una cuenta compartida**. Es la que usa la [demo pública](https://unificacion-pagos.vercel.app/). Es opcional: sin las dos variables no existe la cuenta demo y el login no muestra credenciales (en la instancia real del hospital se dejan vacías).

```bash
# .env (o variables del proyecto en Vercel)
DEMO_USER_EMAIL=demo@ejemplo.com
DEMO_USER_PASSWORD=una-clave-publica

php artisan user:demo   # crea el usuario (o lo actualiza si ya existe)
```

Con la demo habilitada:

- **El login muestra el email y la contraseña**, con un botón para completarlos y un link al **Excel de ejemplo** (`/demo/excel-ejemplo`). El Excel tiene datos 100% ficticios y trae un caso de cada tipo: pares con confianza alta y media, ESTADO distinto, filas sin duplicado y grupos para revisión.
- **La cuenta no usa MFA y no se le puede activar**: las rutas de configuración del MFA le devuelven 403 o redirigen al inicio. Así nadie puede dejar afuera a los demás visitantes. Desde la web tampoco se puede cambiar la contraseña.
- **Se puede subir cualquier Excel**, pero se muestra un aviso fijo de que la cuenta es compartida: todos los visitantes ven (y pueden eliminar) los informes vigentes de la demo, así que **no hay que subir datos reales**. Los informes vencen igual que los de cualquier usuario.

Para cambiar la clave, se modifica `DEMO_USER_PASSWORD` y se vuelve a correr `user:demo` (también cierra las sesiones abiertas). Para darla de baja: `php artisan user:delete <email>` y borrar las dos variables.

---

## ☁️ Despliegue en Vercel

**Producción:** https://unificacion-pagos.vercel.app/

La app se despliega como contenedor en Vercel con FrankenPHP, siguiendo [la guía oficial](https://vercel.com/kb/guide/laravel-php-with-docker). Los archivos que usa son:

| Archivo | Para qué |
|---|---|
| `Dockerfile.vercel` | Imagen de producción (FrankenPHP + PHP 8.3). El `Dockerfile` es el de desarrollo (Docker Compose). |
| `Caddyfile` | Sirve solo `public/` y escucha en el puerto `PORT` que pasa Vercel. |
| `vercel.json` | Declara el servicio contenedor y manda todas las rutas a él. |
| `.dockerignore` | Deja afuera `.env`, `vendor`, la base SQLite local, etc. |

> ⚠️ **En Vercel el disco no persiste**, así que SQLite no sirve: los datos se perderían. Hace falta una base externa, PostgreSQL (por ejemplo, Neon desde el Marketplace de Vercel) o MySQL. La imagen ya trae `pdo_pgsql` y `pdo_mysql`.

### Pasos

```bash
npm install -g vercel
vercel login
vercel link                       # crea/vincula el proyecto en Vercel

# Variables de entorno (repetir para Production / Preview según corresponda)
php artisan key:generate --show   # copiar el valor base64:...
vercel env add APP_KEY
vercel env add APP_URL            # ej: https://tu-proyecto.vercel.app
vercel env add DB_CONNECTION      # pgsql o mysql
vercel env add DB_URL             # cadena de conexión completa de la base externa
                                  # (o DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD)
vercel env add CRON_SECRET        # cadena aleatoria larga; Vercel la manda al cron de limpieza
vercel env add PAYMENTS_REPORT_TTL_MINUTES   # opcional, por defecto 120
vercel env add DEMO_USER_EMAIL    # opcional: cuenta de demostración compartida
vercel env add DEMO_USER_PASSWORD # (ver "Cuenta de demostración")

# Migraciones: se corren UNA vez desde tu máquina contra la base externa,
# nunca al arrancar el contenedor
DB_CONNECTION=pgsql DB_URL="postgres://..." php artisan migrate --force

# Crear los usuarios que van a ingresar (también contra la base externa)
DB_CONNECTION=pgsql DB_URL="postgres://..." php artisan user:create

# Opcional: crear la cuenta demo (con las mismas DEMO_USER_* que cargaste en Vercel)
DB_CONNECTION=pgsql DB_URL="postgres://..." DEMO_USER_EMAIL=... DEMO_USER_PASSWORD=... php artisan user:demo

# Desplegar
vercel deploy          # preview
vercel deploy --prod   # producción
```

Las sesiones se guardan en la base (`SESSION_DRIVER=database`) porque el disco del contenedor no persiste y puede haber varias instancias atendiendo requests. La cache también va a la base (`CACHE_STORE=database`): con `array` el límite de intentos de login y la protección contra reusar un código MFA no funcionarían, porque se reiniciarían en cada request. Los logs salen por `stderr` y se ven en *Runtime Logs* de Vercel.

### Limitaciones a tener en cuenta

- **Vercel limita el cuerpo de cada request a 4.5 MB**: un Excel más grande va a fallar con un error 413.
- Cada request tiene un tiempo máximo de ejecución, así que los archivos muy grandes pueden cortarse a mitad de camino (ver el Roadmap: mover la persistencia a un Job).
- **Vercel Cron en el plan Hobby corre como máximo una vez por día** (`vercel.json` lo programa a las 06:00 hora argentina). Entre corridas, los informes vencidos ya no se ven y se borran la próxima vez que alguien use la app.
- Para probar la imagen localmente: `docker build -f Dockerfile.vercel -t unificacion-vercel .`

---

## 🔧 Comandos útiles

```bash
# Correr el comando de unificación por consola, dentro del contenedor
docker compose exec app php artisan pagos:unificar --source=excel --file=/var/www/html/storage/app/pagos.xlsx --dry-run

# Lo mismo, pero guardándolo como informe temporal de un usuario
docker compose exec app php artisan pagos:unificar --source=excel --file=/var/www/html/storage/app/pagos.xlsx --user=ana@hospital.test

# Borrar ya los informes vencidos (y todo pago sin informe vigente)
docker compose exec app php artisan informes:purgar

# Correr los tests
docker compose exec app php artisan test

# Desde el endpoint del hospital en vez de Excel
# (requiere PAYMENTS_ENDPOINT_URL en el .env, o pasar --url=...)
docker compose exec app php artisan pagos:unificar --source=endpoint --dry-run

# Entrar a una shell del contenedor
docker compose exec app bash

# Ver logs en vivo
docker compose logs -f app

# Parar todo
docker compose down

# Reconstruir (después de cambiar el Dockerfile o composer.json)
docker compose up -d --build
```

---

## 💾 Modelo de datos

<p align="center">
  <img src="docs/modelo-de-datos.png" alt="Modelo de datos: tablas y relaciones" width="900">
</p>

- `payment_reports` es el informe temporal de cada usuario. Las filas de `payments`, `unified_payments` y `payment_review_groups` se asocian a él por `import_batch_id` (relación lógica: no hay clave foránea en la base). Al vencer o eliminarse un informe se borran sus filas en las tres tablas.
- Cada registro de `unified_payments` conserva las dos filas originales (`payment_cobertura_id` y `payment_bono_persona_id`), así que ningún comprobante se pierde.
- El diagrama muestra solo las columnas principales; el detalle completo está en `database/migrations/`.

---

## 📁 Estructura del proyecto

```
app/
├── Console/Commands/          # pagos:unificar, informes:purgar, user:* (usuarios y cuenta demo)
├── Exports/                   # Excel del resultado unificado y Excel de ejemplo de la demo
├── Http/
│   ├── Controllers/           # Informes, MFA y Excel de ejemplo
│   └── Middleware/            # MFA obligatorio y bloqueos de la cuenta demo
├── Imports/                   # Lectura del Excel de entrada
├── Models/                    # User, PaymentReport, Payment, UnifiedPayment, PaymentReviewGroup
└── Services/Payments/
    ├── DataSources/           # Fuentes de datos: Excel / Endpoint
    ├── PaymentNormalizer.php       # Parseo de fechas, montos, clave de negocio
    ├── PaymentDeduplicationService.php  # Lógica central de detección/unificación
    ├── PaymentReportService.php    # Crear, eliminar y purgar informes temporales
    └── UnifiedPaymentsQuery.php    # Consulta compartida (tabla web + export)
config/payments.php            # Clave de negocio, prioridad de ESTADO, duración de informes
config/demo.php                # Cuenta de demostración
database/migrations/           # users, payment_reports, payments, unified_payments, payment_review_groups
docs/                          # Diagramas del README (PNG y SVG editable)
resources/views/               # Login/MFA, pantalla principal e informe (Blade + Bootstrap)
tests/Feature/                 # Login, MFA, informes, cuenta demo, comandos de usuarios
Dockerfile, docker/            # Imagen de desarrollo y su entrypoint.sh
Dockerfile.vercel, Caddyfile   # Imagen de producción para Vercel
vercel.json                    # Servicio contenedor y cron de limpieza
```

---

## 🩹 Solución de problemas

<details>
<summary><strong>Error "could not find driver" (SQLite)</strong></summary>

Falta habilitar la extensión `pdo_sqlite` en tu `php.ini`. Si usás Docker, ya viene resuelto en la imagen.
</details>

<details>
<summary><strong>Composer no puede instalar maatwebsite/excel</strong></summary>

Estás usando una versión de PHP demasiado nueva (8.5+). `phpoffice/phpspreadsheet` requiere PHP `<8.5`. Usá PHP 8.3 (o corré con Docker, que ya lo tiene fijado).
</details>

<details>
<summary><strong>Las columnas FECHA/HORA aparecen vacías o mal</strong></summary>

Excel puede entregar esas celdas en varios formatos (texto, número de serie, con coma decimal en configuración regional argentina). El normalizador (`PaymentNormalizer`) ya contempla estos casos — si encontrás un formato que no cubre, revisá `normalizeFecha()` / `normalizeHora()`.
</details>

<details>
<summary><strong>Un pago que debería unificarse queda "para revisión manual"</strong></summary>

Revisá que ambas filas (cobertura y Bono a Persona) tengan **exactamente** los mismos valores en los campos de la clave de negocio (paciente, DNI, fecha, hora, prestación, código, cantidad, etc. — ver `config/payments.php`). Cualquier diferencia, aunque sea de formato, hace que no se agrupen.
</details>

---

## 🗺 Roadmap

- [ ] Confirmar con el equipo de facturación la prioridad de `ESTADO` cuando cobertura y bono difieren
- [ ] Soporte para `.csv`
- [ ] Exportar respetando los filtros activos en el panel web
- [ ] Mover la persistencia a un Job en cola para archivos muy grandes

---

## 👥 Colaboradores

| | Nombre | GitHub | LinkedIn |
|---|---|---|---|
| <img src="https://github.com/BPalomba.png" width="48" style="border-radius:50%"> | Bruno Palombarini | [@BPalomba](https://github.com/BPalomba) | [LinkedIn](https://www.linkedin.com/in/bruno-palombarini-b43850285/) |
| <img src="https://github.com/L-LopezMartin.png" width="48" style="border-radius:50%"> | Leandro Lopez | [@L-LopezMartin](https://github.com/L-LopezMartin) | [LinkedIn](https://www.linkedin.com/in/leandro-a-lopez-martin/) |
| <img src="https://github.com/gaab2305.png" width="48" style="border-radius:50%"> | Gabriela Guzmán Muñoz | [@gaab2305](https://github.com/gaab2305) | [LinkedIn](https://www.linkedin.com/in/gabriela-guzm%C3%A1n-mu%C3%B1oz-09a99970/) |
| <img src="https://github.com/EmilianoBarroso.png" width="48" style="border-radius:50%"> | Emiliano  Barroso | [@EmilianoBarroso](https://github.com/EmilianoBarroso) | [LinkedIn](https://www.linkedin.com/in/emiliano-agust%C3%ADn-barroso-verdejo/) |

---

## 📄 Licencia

Proyecto desarrollado para uso interno del Hospital Universitario. <!-- Reemplazar por la licencia real si corresponde (MIT, propietaria, etc.) -->
