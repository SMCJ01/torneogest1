<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo', 'Inicio') · TorneoGest</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/branding.css') }}" rel="stylesheet">
</head>
<body>
    @include('partials.menu')

    @hasSection('encabezado')
        <header class="tg-encabezado py-3 mb-4">
            <div class="container">
                @yield('encabezado')
            </div>
        </header>
    @endif

    <main class="container pb-5">
        @include('partials.alertas')
        @yield('contenido')
    </main>

    @include('partials.pie')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
