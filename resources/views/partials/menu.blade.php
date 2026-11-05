<nav class="navbar navbar-expand-lg tg-navbar">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">Torneo<span class="tg-marca-acento">Gest</span></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipal" aria-controls="menuPrincipal" aria-expanded="false" aria-label="Abrir menú">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menuPrincipal">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-lg-1">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('publico.torneos') ? 'active' : '' }}" href="{{ route('publico.torneos') }}">Torneos</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('publico.posiciones') ? 'active' : '' }}" href="{{ route('publico.posiciones') }}">Posiciones</a></li>

                @auth
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a></li>

                    @if (auth()->user()->rol === 'administrador')
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.usuarios.*') ? 'active' : '' }}" href="{{ route('admin.usuarios.index') }}">Usuarios</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.disciplinas.*') ? 'active' : '' }}" href="{{ route('admin.disciplinas.index') }}">Disciplinas</a></li>
                    @endif

                    @if (auth()->user()->rol === 'organizador')
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('organizador.torneos.*') ? 'active' : '' }}" href="{{ route('organizador.torneos.index') }}">Mis torneos</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('organizador.inscripciones.*') ? 'active' : '' }}" href="{{ route('organizador.inscripciones.index') }}">Inscripciones</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('organizador.partidos.*') ? 'active' : '' }}" href="{{ route('organizador.partidos.index') }}">Partidos</a></li>
                    @endif

                    @if (auth()->user()->rol === 'participante')
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('participante.equipos.*') ? 'active' : '' }}" href="{{ route('participante.equipos.index') }}">Mis equipos</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('participante.inscripciones.*') ? 'active' : '' }}" href="{{ route('participante.inscripciones.index') }}">Inscripciones</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('participante.calendario.*') ? 'active' : '' }}" href="{{ route('participante.calendario.index') }}">Mi calendario</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('participante.notificaciones.*') ? 'active' : '' }}" href="{{ route('participante.notificaciones.edit') }}">Notificaciones</a></li>
                    @endif
                @endauth
            </ul>

            <ul class="navbar-nav mb-2 mb-lg-0 gap-lg-1">
                @guest
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Iniciar sesión</a></li>
                    @if (Route::has('register'))
                        <li class="nav-item"><a class="btn btn-warning btn-sm mt-1" href="{{ route('register') }}">Registrarse</a></li>
                    @endif
                @endguest

                @auth
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            {{ auth()->user()->name }} ({{ ucfirst(auth()->user()->rol) }})
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ url('/settings/profile') }}">Mi cuenta</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item">Cerrar sesión</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>
