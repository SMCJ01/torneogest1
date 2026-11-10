# TorneoGest

Aplicación web para crear y administrar torneos deportivos: inscripción de equipos, generación del fixture, registro de resultados y tabla de posiciones.

Proyecto del curso **Lenguaje de Programación III** · Universidad de Huánuco · Docente: Mg. Omar Sulca Correa.

## Integrantes

| Integrante | Usuario de GitHub |
|---|---|
| Solórzano Moya, Crilmer Juan | @SMCJ01 |

## Estado: Hito 2

Módulo principal del cliente (**participante**) conectado a la base de datos MySQL:

- **Mis equipos**: listar y crear equipos (se guardan en la tabla `equipos`).
- **Inscripciones**: listar y solicitar la inscripción de un equipo en un torneo (tabla `inscripciones`).
- **Mi calendario**: partidos de mis equipos (tabla `partidos`).
- **Notificaciones**: guardar preferencias de recordatorio (columnas `notif_*` de `users`).
- **Panel**: resumen con el número de equipos, inscripciones activas y próximo partido.
- Datos de prueba con `database/seeders/DatosPruebaSeeder.php`.
- Documentación: [docs/hito2/](docs/hito2/) (avance, casos de prueba y capturas).

## Hito 1

- Autenticación con el starter kit Livewire de Laravel 13 (registro, inicio y cierre de sesión).
- Tres tipos de usuario (administrador, organizador y participante) más el invitado.
- Vistas Blade con formularios y tablas de datos de ejemplo, sin consultas a la base de datos.
- Navegación y rutas protegidas por tipo de usuario (middleware `auth` y `rol`).
- Paleta de colores aplicada con variables CSS ([docs/branding.md](docs/branding.md)).

## Tecnologías

- Laravel 13.40 (PHP 8.3+, probado con PHP 8.5 en Laragon), arquitectura MVC
- Starter kit Livewire (Laravel Fortify) y pruebas con Pest
- MySQL 8
- Blade con el layout y los componentes Flux del starter kit Livewire (Tailwind CSS), con los colores de TorneoGest en `resources/css/app.css`
- Interfaz y mensajes de validación en español (`laravel-lang/common`, `APP_LOCALE=es`)

> Requisito en Laragon: la extensión `zip` de PHP debe estar habilitada en `php.ini` (`extension=zip`) para que Composer pueda instalar dependencias.

## Instalación

```bash
git clone https://github.com/SMCJ01/torneogest1.git
cd torneogest1
composer install
npm install
npm run build
cp .env.example .env
php artisan key:generate
```

Configura la base de datos en `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=torneogest
DB_USERNAME=root
DB_PASSWORD=
```

Crea la base de datos `torneogest` y ejecuta:

```bash
php artisan migrate:fresh --seed
php artisan serve
```

Abre http://127.0.0.1:8000

Para ejecutar las pruebas automatizadas (usan SQLite en memoria, no tocan la base MySQL):

```bash
php artisan test
```

## Credenciales de prueba

Solo datos de prueba creados por `database/seeders/UserSeeder.php` y `DatosPruebaSeeder.php`.

| Tipo de usuario | Correo | Contraseña |
|---|---|---|
| Administrador | admin@torneogest.test | Admin2026* |
| Organizador | organizador@torneogest.test | Organiza2026* |
| Participante | participante@torneogest.test | Participa2026* |
| Participante (equipos rivales) | rival@torneogest.test | Rival2026* |

Los usuarios que se registran desde el formulario de registro reciben el rol **participante**.

## Tipos de usuario y módulos

| Tipo | Vistas con formulario | Vistas con tabla |
|---|---|---|
| Invitado | Registro, inicio de sesión | Torneos públicos, tabla de posiciones |
| Administrador | Registrar usuario, nueva disciplina | Usuarios, disciplinas |
| Organizador | Crear torneo, registrar resultado, aprobar/rechazar inscripción | Mis torneos, inscripciones, fixture de partidos |
| Participante | Crear equipo, solicitar inscripción, preferencias de notificación | Mis equipos, mis inscripciones, mi calendario |

La matriz completa de navegación está en [docs/navegacion.md](docs/navegacion.md).

## Estructura principal

```
app/Http/Controllers/
├── Admin/            UsuarioController, DisciplinaController
├── Organizador/      TorneoController, InscripcionController, PartidoController
├── Participante/     EquipoController, InscripcionController, CalendarioController, NotificacionController
├── DashboardController.php
├── InicioController.php
└── PublicoController.php
app/Http/Middleware/VerificarRol.php
app/Models/           User, Disciplina, Torneo, Equipo, Inscripcion, Partido
database/seeders/     UserSeeder, DatosPruebaSeeder
resources/views/
├── layouts/torneogest.blade.php
├── partials/         alertas, estado, resumen
├── admin/  organizador/  participante/  publico/  errors/
└── inicio.blade.php
resources/css/app.css   colores de TorneoGest y clase .tabla
docs/                 branding.md, navegacion.md, bitacora.md, bitacora.docx, evidencias/
```

## Protección de rutas

- `auth`: un invitado que abre una ruta privada es enviado a `/login`.
- `rol:administrador`, `rol:organizador`, `rol:participante`: el middleware `VerificarRol` responde **403** si el usuario no tiene el rol de esa sección, aunque escriba la URL directamente.

## Evidencias

- Capturas: [docs/evidencias/](docs/evidencias/) (índice en [docs/evidencias/LEEME.md](docs/evidencias/LEEME.md))
- Bitácora: [docs/bitacora.md](docs/bitacora.md) y [docs/bitacora.docx](docs/bitacora.docx)
- Matriz de navegación: [docs/navegacion.md](docs/navegacion.md)
- Paleta de colores: [docs/branding.md](docs/branding.md)

## Flujo de trabajo con Git

Ramas `main`, `develop` y `feature/...`. Cada funcionalidad se desarrolla en su rama `feature/...` y se integra a `develop` mediante pull request; `develop` se integra a `main` para cada entrega.

| Rama | Contenido | Pull request |
|---|---|---|
| `feature/roles` | Columnas `rol`/`telefono`, seeder de usuarios de prueba, middleware `VerificarRol` | `feature/roles` → `develop` |
| `feature/vistas` | Layout común, vistas por módulo y rutas protegidas por rol | `feature/vistas` → `develop` |
| `feature/branding` | Paleta de colores con variables CSS y su documentación | `feature/branding` → `develop` |
| `feature/documentacion` | Traducción al español, README, matriz de navegación, bitácora y evidencias | `feature/documentacion` → `develop` |
| `develop` | Integración del Hito 1 | `develop` → `main` |
| `feature/modulo-participante` | Hito 2: módulo del participante con base de datos | `feature/modulo-participante` → `develop` → `main` |

Formato de los mensajes de commit: `tipo: descripción` (`feat`, `style`, `docs`, `test`, `chore`).
