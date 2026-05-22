@extends('layouts.app')

@section('content')
<h1>Nuevo Dueño</h1>

<!-- BOTON PARA VOLVER AL LISTADO -->
<a href="/duenos" class="btn btn-secondary mb-3">
    ← Volver al listado
</a>

<!--ERROR DE VALIDACION -->
@if($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach($errors->all() as $error)
        <li>{{$error}}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="card p-4">

    <h5 class="mb-3">Formulario de registro</h5>

    <!-- FORMULARIO PARA REGISTRAR DUEÑO -->
    <form action="/duenos" method="POST">

        @csrf

        <!-- NOMBRE -->
        <label class="form-label fw-bold">Nombre</label>
        <input type="text" name="nombre" placeholder="Nombre completo del dueño" class="form-control mb-3" value="{{ old('nombre') }}">

        <!-- TELEFONO -->
        <label class="form-label fw-bold">Teléfono</label>
        <input type="text" name="telefono" placeholder="Número de teléfono" class="form-control mb-3" value="{{ old('telefono') }}">

        <!-- DIRECCION -->
        <label class="form-label fw-bold">Dirección</label>
        <input type="text" name="direccion" placeholder="Dirección de residencia" class="form-control mb-3" value="{{ old('direccion') }}">

        <!-- BOTONES-->
        <div class="d-flex gap-2 mt-2">
            <button class="btn btn-success">Guardar</button>
            <a href="/duenos" class="btn btn-secondary">Cancelar</a>
        </div>

    </form>

</div>

@endsection