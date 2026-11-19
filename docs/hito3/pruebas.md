# Casos de prueba · Hito 3

Usuarios de prueba: ver README. Pruebas automáticas: `php artisan test` → 49 de 49 aprobadas.

| N.º | Caso de prueba | Pasos | Resultado esperado / obtenido | Estado |
|---|---|---|---|---|
| 1 | Registrar usuario con datos inválidos | Administrador → Usuarios → Registrar usuario; correo «correo-invalido», resto vacío; Guardar. | Errores en nombre, correo, rol y contraseña; no se guarda / Correcto. | Aprobado |
| 2 | Registrar usuario correctamente | Completar nombre, correo, teléfono, rol Organizador y contraseña; Guardar. | Mensaje «Usuario registrado correctamente», aparece en la tabla y en `users` con la contraseña cifrada / Correcto. | Aprobado |
| 3 | Registrar usuario con correo repetido | Registrar otro usuario con `admin@torneogest.test`. | Error «El campo correo ya ha sido registrado» / Correcto. | Aprobado |
| 4 | Registrar disciplina | Disciplinas → Nueva disciplina «Vóley», equipos, 3 y 0 puntos, sin empate; Guardar. | Mensaje de éxito y la disciplina aparece en la tabla / Correcto. | Aprobado |
| 5 | Crear torneo con fecha de fin anterior al inicio | Organizador → Mis torneos → Crear torneo; inicio 12/12/2026, fin 03/12/2026. | Error en fecha de fin; no se guarda / Correcto. | Aprobado |
| 6 | Crear torneo correctamente | Completar «Copa Verano Huánuco», Fútbol, Round-robin, 6 equipos y fechas válidas. | Mensaje de éxito y el torneo aparece en Mis torneos con 0 / 6 equipos / Correcto. | Aprobado |
| 7 | Rechazar inscripción sin motivo | Inscripciones → Rechazar sin escribir motivo. | Error «Debes indicar el motivo del rechazo» / Correcto. | Aprobado |
| 8 | Aprobar inscripción | Inscripciones → Aprobar la solicitud de «Los Cóndores». | Mensaje «Inscripción de Los Cóndores aprobada» y estado Aprobada / Correcto. | Aprobado |
| 9 | Aprobar inscripción sin cupos | Aprobar una solicitud en un torneo con los cupos llenos. | Error «El torneo ya no tiene cupos disponibles»; sigue Pendiente / Correcto. | Aprobado |
| 10 | Registrar resultado | Partidos → Registrar resultado de Real Pillco vs Los Halcones: 2 - 1. | Mensaje con el marcador y el partido pasa a Finalizado / Correcto. | Aprobado |
| 11 | Registrar empate en disciplina sin empate | Registrar 1 - 1 en un partido de una disciplina que no permite empate. | Error «La disciplina de este torneo no permite empates» / Correcto. | Aprobado |
| 12 | Acceso de un participante al módulo administrador | Iniciar sesión como participante y abrir `/admin/usuarios`. | Página 403 «Acceso denegado» / Correcto. | Aprobado |
| 13 | Organizador registra resultado de un torneo ajeno | Otro organizador envía el resultado de un partido que no es suyo. | Respuesta 403 / Correcto. | Aprobado |
