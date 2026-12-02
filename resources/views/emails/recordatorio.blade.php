<p>Hola {{ $equipo->capitan->name }}:</p>

<p>Te recordamos que tu equipo <b>{{ $equipo->nombre }}</b> tiene un partido programado.</p>

<ul>
    <li>Torneo: {{ $partido->torneo->nombre }}</li>
    <li>Partido: {{ $partido->local->nombre }} vs {{ $partido->visitante->nombre }}</li>
    <li>Fecha: {{ \Carbon\Carbon::parse($partido->fecha)->format('d/m/Y H:i') }}</li>
    <li>Sede: {{ $partido->sede }}</li>
</ul>

<p>TorneoGest</p>
