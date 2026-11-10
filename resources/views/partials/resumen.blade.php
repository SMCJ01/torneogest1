<div class="row mb-4">
    @foreach ($resumen as $item)
        <div class="col-md-4 mb-2">
            <div class="card">
                <div class="card-body">
                    <p class="mb-1">{{ $item['titulo'] }}</p>
                    <h3>{{ $item['valor'] }}</h3>
                </div>
            </div>
        </div>
    @endforeach
</div>
