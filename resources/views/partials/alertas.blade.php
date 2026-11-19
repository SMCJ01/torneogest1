@if (session('exito'))
    <flux:callout variant="success" icon="check-circle" heading="{{ session('exito') }}" class="mb-4" />
@endif

@if ($errors->any())
    <flux:callout variant="danger" icon="x-circle" heading="Revisa los campos marcados en el formulario." class="mb-4" />
@endif
