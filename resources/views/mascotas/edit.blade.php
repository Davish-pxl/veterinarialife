@extends('layouts.app')

@section('content')

<h1>Editar Mascota</h1>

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

    <h5 class="mb-3">Formulario de edición</h5>

    <!-- FORMULARIO PARA ACTUALIZAR MASCOTA -->
    <form action="/mascotas/{{$mascota->id}}" method="POST">

        @csrf
        @method('PUT')

        <!-- NOMBRE -->
        <label class="form-label fw-bold">Nombre</label>
        <input type="text" name="nombre" value="{{$mascota->nombre}}" class="form-control mb-3" placeholder="Nombre de la mascota">

        <!-- ESPECIE -->
        <label class="form-label fw-bold">Especie</label>
        <input type="text" name="especie" value="{{$mascota->especie}}" class="form-control mb-3" placeholder="Ej: Perro, Gato, Ave, etc.">

        <!-- RAZA -->
        <label class="form-label fw-bold">Raza</label>
        <input type="text" name="raza" value="{{$mascota->raza}}" class="form-control mb-3" placeholder="Raza de la mascota">

        <!-- EDAD -->
        <label class="form-label fw-bold">Edad</label>
        <input type="number" name="edad" value="{{$mascota->edad}}" class="form-control mb-3" placeholder="Edad en años">

        <!-- BOTONES  -->
        <div class="d-flex gap-2 mt-2">
            <button class="btn btn-primary">Actualizar Mascota</button>
            <a href="/mascotas" class="btn btn-secondary">Cancelar</a>
        </div>

    </form>

</div>

@endsection