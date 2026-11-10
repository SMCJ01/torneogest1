@if (session('exito'))
    <div class="alert alert-success">
        {{ session('exito') }}
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger">
        Revisa los campos marcados en el formulario.
    </div>
@endif
