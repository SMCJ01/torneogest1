# Errores encontrados y corregidos · Hito 3

| N.º | Error | Cómo se detectó | Causa y solución | Commit |
|---|---|---|---|---|
| 1 | «Mis torneos» del organizador salía vacío después de agregar la columna `user_id` a `torneos`. | Al abrir la pantalla con el usuario organizador. | Los torneos ya registrados tenían `user_id` nulo. Se actualizó el seeder para asignar el organizador a cada torneo y se completaron los registros existentes. | `b2d2deb` |
| 2 | El formato del código no cumplía el estándar del proyecto (orden de `use` y tipos en los comentarios). | `vendor/bin/pint --test` marcó 10 controladores. | Los comentarios usaban nombres de clase completos y los `use` no estaban ordenados. Se corrigió con `vendor/bin/pint` antes de hacer commit. | `ee08491` |
| 3 | El mensaje de validación de «integrantes» al crear un equipo era confuso. | Prueba manual del formulario Crear equipo. | Se usaba el mensaje genérico de Laravel. Se agregaron mensajes personalizados en el controlador. | `890621d` |
| 4 | El próximo partido del panel del participante mostraba partidos que no correspondían. | Prueba manual del panel con datos del seeder. | `orWhereIn` anulaba el filtro de estado. Se agrupó la condición dentro de una función `where`. | `86daef8` |
