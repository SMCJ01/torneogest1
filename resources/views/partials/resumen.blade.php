<div class="row g-3 mb-4">
    @foreach ($resumen as $item)
        <div class="col-md-4">
            <div class="card tg-tarjeta-resumen h-100">
                <div class="card-body">
                    <div class="text-secondary small">{{ $item['titulo'] }}</div>
                    <div class="valor">{{ $item['valor'] }}</div>
                </div>
            </div>
        </div>
    @endforeach
</div>
