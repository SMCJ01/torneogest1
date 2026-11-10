# Tabla de avance del módulo · Hito 2

Módulo principal del cliente: **Participante** (usuario final que crea equipos y los inscribe en torneos).

| Funcionalidad del módulo | Estado | Commit o pull request | Observaciones |
|---|---|---|---|
| Tablas, modelos y datos de prueba | Completada | `feat: agrega tablas y modelos del modulo participante`, `feat: seeder con datos de prueba...` | 5 tablas nuevas y seeder `DatosPruebaSeeder`. |
| Mis equipos (listar y crear equipo) | Completada | `feat: listado y registro de equipos del participante en la base de datos` | Valida nombre único, disciplina y número de integrantes. |
| Inscripciones (listar y solicitar) | Completada | `feat: solicitud y listado de inscripciones del participante en la base de datos` | Solo torneos con inscripciones abiertas; evita duplicados y disciplinas distintas. |
| Mi calendario de partidos | Completada | `feat: calendario de partidos y resumen del panel del participante con datos reales` | Muestra mi equipo y el rival de cada partido. |
| Resumen del panel del participante | Completada | `feat: calendario de partidos y resumen del panel...` | Cuenta equipos, inscripciones activas y próximo partido. |
| Preferencias de notificación | Completada | `feat: guarda las preferencias de notificacion del participante` | Se guardan en la tabla `users`. |
| Envío real de recordatorios (correo) | Pendiente | — | Se hará en un siguiente hito. |
| Agregar integrantes al equipo por correo | Pendiente | — | Por ahora se registra solo el número de integrantes. |
| Cancelar una inscripción pendiente | Pendiente | — | — |

Pull request: `feature/modulo-participante` → `develop` → `main`.
