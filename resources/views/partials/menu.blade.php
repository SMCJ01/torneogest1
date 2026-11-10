<nav class="navbar navbar-expand-lg tg-navbar">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">TorneoGest</a>
        <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipal">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menuPrincipal">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('publico.torneos') ? 'active' : '' }}" href="{{ route('publico.torneos') }}">Torneos</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('publico.posiciones') ? 'active' : '' }}" href="{{ route('publico.posiciones') }}">Posiciones</a></li>

                @auth
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Panel</a></li>

                    @if (auth()->user()->rol == 'administrador')
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.usuarios.*') ? 'active' : '' }}" href="{{ route('admin.usuarios.index') }}">Usuarios</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.disciplinas.*') ? 'active' : '' }}" href="{{ route('admin.disciplinas.index') }}">Disciplinas</a></li>
                    @endif

                    @if (auth()->user()->rol == 'organizador')
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('organizador.torneos.*') ? 'active' : '' }}" href="{{ route('organizador.torneos.index') }}">Mis torneos</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('organizador.inscripciones.*') ? 'active' : '' }}" href="{{ route('organizador.inscripciones.index') }}">Inscripciones</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('organizador.partidos.*') ? 'active' : '' }}" href="{{ route('organizador.partidos.index') }}">Partidos</a></li>
                    @endif

                    @if (auth()->user()->rol == 'participante')
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('participante.equipos.*') ? 'active' : '' }}" href="{{ route('participante.equipos.index') }}">Mis equipos</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('participante.inscripciones.*') ? 'active' : '' }}" href="{{ route('participante.inscripciones.index') }}">Inscripciones</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('participante.calendario.*') ? 'active' : '' }}" href="{{ route('participante.calendario.index') }}">Calendario</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('participante.notificaciones.*') ? 'active' : '' }}" href="{{ route('participante.notificaciones.edit') }}">Notificaciones</a></li>
                    @endif
                @endauth
            </ul>

            <ul class="navbar-nav">
                @guest
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Iniciar sesión</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Registrarse</a></li>
                @endguest

                @auth
                    <li class="nav-item"><span class="nav-link">{{ auth()->user()->name }}</span></li>
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-light btn-sm mt-1">Salir</button>
                        </form>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>
