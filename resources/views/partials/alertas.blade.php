@if (session('exito'))
    <flux:callout variant="success" icon="check-circle" heading="{{ session('exito') }}" class="mb-4" />
@endif

@if ($errors->any())
    <flux:callout variant="danger" icon="x-circle" heading="Revisa los datos:" class="mb-4">
        <flux:callout.text>
            @foreach ($errors->all() as $error)
                {{ $error }}<br>
            @endforeach
        </flux:callout.text>
    </flux:callout>
@endif
