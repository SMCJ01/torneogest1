# Casos de prueba · Hito 2

Usuario de prueba: `participante@torneogest.test` / `Participa2026*` (base sembrada con `php artisan migrate:fresh --seed`).

| N.º | Caso de prueba | Pasos | Resultado esperado / obtenido | Estado |
|---|---|---|---|---|
| 1 | Crear equipo con campos vacíos | Ir a Mis equipos → Crear equipo, dejar todo vacío y enviar. | Muestra «El campo nombre es obligatorio» y «El campo disciplina es obligatorio» / Se muestran los errores y no se guarda nada. | Aprobado |
| 2 | Crear equipo correctamente | Escribir «Los Pumas», elegir Fútbol, 8 integrantes y enviar. | Mensaje «Equipo creado correctamente» y el equipo aparece en la tabla y en la tabla `equipos` / Correcto. | Aprobado |
| 3 | Crear equipo con nombre repetido | Crear un equipo llamado «Los Halcones». | Error «Ya existe un equipo con ese nombre» / Correcto. | Aprobado |
| 4 | Solicitar inscripción sin aceptar el reglamento | Inscripciones → Solicitar, elegir torneo y equipo, no marcar el reglamento. | Error en el campo reglamento / Correcto. | Aprobado |
| 5 | Inscribir un equipo de otra disciplina | Elegir «Liga Barrial Amarilis» (Fútbol) y «Kotosh Gaming» (eSports). | Error «El equipo no es de la misma disciplina que el torneo» / Correcto. | Aprobado |
| 6 | Solicitar inscripción correctamente | Elegir «Liga Barrial Amarilis» y «Los Pumas», aceptar reglamento y enviar. | Mensaje de éxito y la inscripción aparece como Pendiente / Correcto. | Aprobado |
| 7 | Inscripción duplicada | Repetir la solicitud anterior. | Error «Este equipo ya tiene una solicitud en este torneo» / Correcto. | Aprobado |
| 8 | Guardar preferencias de notificación | Notificaciones → cambiar canal a push y 48 horas → Guardar. | Mensaje «Preferencias guardadas correctamente» y al recargar se mantienen los valores / Correcto. | Aprobado |
| 9 | Acceso de otro rol | Iniciar sesión como organizador y abrir `/participante/equipos`. | Página 403 / Correcto. | Aprobado |

Pruebas automáticas: `tests/Feature/ModuloParticipanteTest.php` (4 pruebas). `php artisan test` → 40 de 40 aprobadas.
