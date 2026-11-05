# Matriz de navegación

Leyenda: **✔** acceso permitido · **→ login** redirige al inicio de sesión · **403** acceso denegado · **→ dashboard** redirige al panel (rutas de invitado).

| Ruta | Nombre | Invitado | Participante | Organizador | Administrador |
|---|---|---|---|---|---|
| `/` | home | ✔ | ✔ | ✔ | ✔ |
| `/torneos-publicos` | publico.torneos | ✔ | ✔ | ✔ | ✔ |
| `/posiciones` | publico.posiciones | ✔ | ✔ | ✔ | ✔ |
| `/login` | login | ✔ | → dashboard | → dashboard | → dashboard |
| `/register` | register | ✔ | → dashboard | → dashboard | → dashboard |
| `/dashboard` | dashboard | → login | ✔ (panel participante) | ✔ (panel organizador) | ✔ (panel administrador) |
| `/settings/profile` | perfil (starter kit) | → login | ✔ | ✔ | ✔ |
| `/admin/usuarios` | admin.usuarios.index | → login | 403 | 403 | ✔ |
| `/admin/usuarios/crear` | admin.usuarios.create | → login | 403 | 403 | ✔ |
| `/admin/disciplinas` | admin.disciplinas.index | → login | 403 | 403 | ✔ |
| `/admin/disciplinas/crear` | admin.disciplinas.create | → login | 403 | 403 | ✔ |
| `/organizador/torneos` | organizador.torneos.index | → login | 403 | ✔ | 403 |
| `/organizador/torneos/crear` | organizador.torneos.create | → login | 403 | ✔ | 403 |
| `/organizador/inscripciones` | organizador.inscripciones.index | → login | 403 | ✔ | 403 |
| `/organizador/partidos` | organizador.partidos.index | → login | 403 | ✔ | 403 |
| `/organizador/partidos/{id}/resultado` | organizador.partidos.resultado | → login | 403 | ✔ | 403 |
| `/participante/equipos` | participante.equipos.index | → login | ✔ | 403 | 403 |
| `/participante/equipos/crear` | participante.equipos.create | → login | ✔ | 403 | 403 |
| `/participante/inscripciones` | participante.inscripciones.index | → login | ✔ | 403 | 403 |
| `/participante/inscripciones/solicitar` | participante.inscripciones.create | → login | ✔ | 403 | 403 |
| `/participante/calendario` | participante.calendario.index | → login | ✔ | 403 | 403 |
| `/participante/notificaciones` | participante.notificaciones.edit | → login | ✔ | 403 | 403 |

## Menú visible por tipo de usuario

| Opción del menú | Invitado | Participante | Organizador | Administrador |
|---|---|---|---|---|
| Torneos, Posiciones | ✔ | ✔ | ✔ | ✔ |
| Iniciar sesión, Registrarse | ✔ | | | |
| Dashboard, Mi cuenta, Cerrar sesión | | ✔ | ✔ | ✔ |
| Usuarios, Disciplinas | | | | ✔ |
| Mis torneos, Inscripciones, Partidos | | | ✔ | |
| Mis equipos, Inscripciones, Mi calendario, Notificaciones | | ✔ | | |

El menú se controla con `@guest`, `@auth` y `auth()->user()->rol` en `resources/views/partials/menu.blade.php`. Ocultar el enlace no basta: cada grupo de rutas usa el middleware `rol:...` en `routes/web.php`.
