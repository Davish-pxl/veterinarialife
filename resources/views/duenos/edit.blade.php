@extends('layouts.app')

@section('content')

<h1>Editar Dueño</h1>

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

    <h5 class="mb-3">Formulario de edición</h5>

    <!-- FORMULARIO PARA ACTUALIZAR DUEÑO -->
    <form action="/duenos/{{$dueno->id}}" method="POST">

        @csrf
        @method('PUT')

        <!-- NOMBRE -->
        <label class="form-label fw-bold">Nombre</label>
        <input type="text" name="nombre" value="{{$dueno->nombre}}" class="form-control mb-3" placeholder="Nombre completo del dueño">

        <!-- TELEFONO -->
        <label class="form-label fw-bold">Teléfono</label>
        <input type="text" name="telefono" value="{{$dueno->telefono}}" class="form-control mb-3" placeholder="Número de teléfono">

        <!-- DIRECCION -->
        <label class="form-label fw-bold">Dirección</label>
        <input type="text" name="direccion" value="{{$dueno->direccion}}" class="form-control mb-3" placeholder="Dirección de residencia">

        <!-- BOTONES -->
        <div class="d-flex gap-2 mt-2">
            <button class="btn btn-primary">Actualizar</button>
            <a href="/duenos" class="btn btn-secondary">Cancelar</a>
        </div>

    </form>

</div>

@endsection