<ul>
    @foreach ($resumen as $item)
        <li>{{ $item['titulo'] }}: <b>{{ $item['valor'] }}</b></li>
    @endforeach
</ul>
