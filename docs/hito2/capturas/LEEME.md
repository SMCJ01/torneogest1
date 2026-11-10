# Capturas del Hito 2

Tomarlas con el proyecto en ejecución, después de `php artisan migrate:fresh --seed`, con el usuario `participante@torneogest.test`.

| Archivo | Qué debe mostrar |
|---|---|
| 01-panel-participante.png | Panel con el resumen real (equipos, inscripciones activas, próximo partido) |
| 02-mis-equipos.png | Tabla de Mis equipos |
| 03-crear-equipo-error.png | Formulario Crear equipo enviado vacío (errores de validación) |
| 04-crear-equipo-exito.png | Mensaje «Equipo creado correctamente» con el nuevo equipo en la tabla |
| 05-equipo-en-bd.png | El nuevo equipo en la tabla `equipos` (HeidiSQL / phpMyAdmin) |
| 06-solicitar-inscripcion.png | Formulario Solicitar inscripción |
| 07-inscripcion-error-disciplina.png | Error «El equipo no es de la misma disciplina que el torneo» |
| 08-mis-inscripciones.png | Tabla de inscripciones con la nueva solicitud en estado Pendiente |
| 09-inscripcion-en-bd.png | La inscripción en la tabla `inscripciones` |
| 10-mi-calendario.png | Tabla Mi calendario |
| 11-notificaciones-guardadas.png | Mensaje «Preferencias guardadas correctamente» |
| 12-antes-despues-equipos.png | Mis equipos del Hito 1 (docs/evidencias/15) junto a la versión actual |
| 13-antes-despues-inscripcion.png | Formulario del Hito 1 (docs/evidencias/14) junto a la versión actual |
| 14-github-commits-hito2.png | Historial de commits desde el Hito 1 |
| 15-github-pull-request-hito2.png | Pull request `feature/modulo-participante` |
