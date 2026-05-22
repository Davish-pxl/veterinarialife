@extends('layouts.app')

@section('content')

<h1>Nueva Mascota</h1>

<!-- BOTON PARA VOLVER AL LISTADO -->
<a href="/mascotas" class="btn btn-secondary mb-3">
    ← Volver al listado
</a>

<!-- ERROR DE VALIDACION -->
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

    <!-- FORMULARIO PARA REGISTRAR MASCOTA -->
    <form action="/mascotas" method="POST">

        @csrf

        <!--  NOMBRE -->
        <label class="form-label fw-bold">Nombre</label>
        <input type="text" name="nombre" placeholder="Nombre de la mascota" class="form-control mb-3" value="{{ old('nombre') }}">

        <!--  ESPECIE -->
        <label class="form-label fw-bold">Especie</label>
        <input type="text" name="especie" placeholder="Ej: Perro, Gato, Ave, etc." class="form-control mb-3" value="{{ old('especie') }}">

        <!--  RAZA -->
        <label class="form-label fw-bold">Raza</label>
        <input type="text" name="raza" placeholder="Raza de la mascota" class="form-control mb-3" value="{{ old('raza') }}">

        <!--  EDAD -->
        <label class="form-label fw-bold">Edad</label>
        <input type="number" name="edad" placeholder="Edad en años" class="form-control mb-3" value="{{ old('edad') }}">

        <!-- BOTONES -->
        <div class="d-flex gap-2 mt-2">
            <button class="btn btn-success">Guardar Mascota</button>
            <a href="/mascotas" class="btn btn-secondary">Cancelar</a>
        </div>

    </form>

</div>

@endsection