{{-- Layout de TorneoGest basado en el starter kit Livewire --}}
@auth
    {{-- Usuario con sesión: menú lateral del starter kit --}}
    <x-layouts::app :title="$__env->yieldContent('titulo')">
        @yield('encabezado')
        @include('partials.alertas')
        @yield('contenido')
    </x-layouts::app>
@else
    {{-- Invitado: barra superior simple --}}
    <!DOCTYPE html>
    <html lang="es" class="dark">
    <head>
        @include('partials.head', ['title' => $__env->yieldContent('titulo')])
    </head>
    <body class="min-h-screen bg-white dark:bg-zinc-800">
        <flux:header container class="border-b border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
            <x-app-logo href="{{ route('home') }}" />

            <flux:navbar class="ms-4">
                <flux:navbar.item :href="route('publico.torneos')">Torneos</flux:navbar.item>
                <flux:navbar.item :href="route('publico.posiciones')">Posiciones</flux:navbar.item>
            </flux:navbar>

            <flux:spacer />

            <flux:navbar>
                <flux:navbar.item :href="route('login')">Iniciar sesión</flux:navbar.item>
                <flux:navbar.item :href="route('register')">Registrarse</flux:navbar.item>
            </flux:navbar>
        </flux:header>

        <flux:main container>
            @yield('encabezado')
            @include('partials.alertas')
            @yield('contenido')
        </flux:main>

        @fluxScripts
    </body>
    </html>
@endauth
