@extends('layouts.app')

@section('content')

<!-- TITULO DEL FORMULARIO -->
<h1>Editar Cita</h1>
<!-- BOTON PARA VOLVER AL LISTADO -->
<a href="/citas" class="btn btn-secondary mb-3">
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

    <!-- FORMULARIO PARA ACTUALIZAR CITA -->
    <form action="/citas/{{$cita->id}}" method="POST">

        @csrf
        @method('PUT')

        <!-- MASCOTA -->
        <label class="form-label fw-bold">Mascota</label>
        <input type="text" name="mascota" value="{{$cita->mascota}}" class="form-control mb-3" placeholder="Nombre de la mascota">
        <!-- DUEÑO -->
        <label class="form-label fw-bold">Dueño</label>
        <input type="text" name="dueno" value="{{$cita->dueno}}" class="form-control mb-3" placeholder="Nombre del dueño">
        <!-- FECHA -->
        <label class="form-label fw-bold">Fecha</label>
        <input type="date" name="fecha" value="{{$cita->fecha}}" class="form-control mb-3">
        <!-- MOTIVO -->
        <label class="form-label fw-bold">Motivo</label>
        <input type="text" name="motivo" value="{{$cita->motivo}}" class="form-control mb-3" placeholder="Motivo de la cita">
        <!-- BOTONES -->
        <div class="d-flex gap-2 mt-2">
            <button class="btn btn-primary">Actualizar</button>
            <a href="/citas" class="btn btn-secondary">Cancelar</a>
        </div>

    </form>

</div>

@endsection