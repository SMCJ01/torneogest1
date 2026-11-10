# Branding de TorneoGest · Paleta de colores

Hito 1: solo colores. No se evalúan logotipos ni tipografías.

## Paleta

| Rol del color | Nombre | HEX | Uso en la interfaz |
|---|---|---|---|
| Primario | Azul estadio | `#1E3A8A` | Barra de menú, botones principales, encabezados, cabecera de tablas, enlaces |
| Secundario | Verde césped | `#15803D` | Botones de crear/guardar, borde del encabezado de página, estados aprobados o finalizados |
| Acento | Dorado trofeo | `#F59E0B` | Opción activa del menú, botón de registro, estados pendientes, borde de tarjetas de resumen |
| Fondo | Gris claro | `#F5F7FA` | Fondo general de las páginas |
| Texto | Grafito | `#1F2937` | Texto general y pie de página (como fondo) |

Colores de apoyo: superficie `#FFFFFF` (tarjetas y formularios), borde `#D9DEE7`, texto suave `#4B5563`, y tonos oscuros para *hover*: primario `#172C6B`, secundario `#116632`, acento `#D48806`.

## Aplicación

Los colores se aplican en `public/css/branding.css` con un estilo básico:

- Menú superior en azul primario `#1E3A8A` con texto blanco.
- Botones: azul (`.btn-primary`), verde (`.btn-success`) y amarillo (`.btn-warning`).
- El resto usa el estilo normal de Bootstrap: fondo blanco, tablas con borde y textos sin colores especiales.

En el Hito 2 se simplificó el estilo de toda la interfaz, incluidas las pantallas de inicio de sesión y registro, que ahora usan el mismo diseño que el resto del sistema.

## Legibilidad (contraste WCAG 2.1)

Mínimo exigido para texto normal (nivel AA): **4.5:1**.

| Texto | Fondo | Contraste | Resultado |
|---|---|---|---|
| Blanco `#FFFFFF` | Primario `#1E3A8A` | 10.36:1 | AA y AAA |
| Blanco `#FFFFFF` | Secundario `#15803D` | 5.02:1 | AA |
| Texto `#1F2937` | Acento `#F59E0B` | 6.83:1 | AA |
| Texto `#1F2937` | Fondo `#F5F7FA` | 13.68:1 | AA y AAA |
| Primario `#1E3A8A` | Fondo `#F5F7FA` | 9.65:1 | AA y AAA |
| Blanco `#FFFFFF` | Texto `#1F2937` (pie) | 14.68:1 | AA y AAA |
| Texto `#1F2937` | Borde `#D9DEE7` (estado neutro) | 10.87:1 | AA y AAA |

Regla aplicada: sobre el acento dorado siempre se usa texto oscuro, nunca blanco.
