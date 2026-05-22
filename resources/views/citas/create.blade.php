@extends('layouts.app')

@section('content')

<!-- TITULO DEL FORMULARIO -->
<h1>Nueva Cita</h1>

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

    <h5 class="mb-3">Formulario de registro</h5>

    <!-- FORMULARIO PARA REGISTRAR CITA -->
    <form action="/citas" method="POST">

        @csrf

        <!-- MASCOTA -->
        <label class="form-label fw-bold">Mascota</label>
        <input type="text" name="mascota" placeholder="Nombre de la mascota" class="form-control mb-3" value="{{ old('mascota') }}">
        <!-- DUEÑO -->
        <label class="form-label fw-bold">Dueño</label>
        <input type="text" name="dueno" placeholder="Nombre del dueño" class="form-control mb-3" value="{{ old('dueno') }}">
        <!-- FECHA -->
        <label class="form-label fw-bold">Fecha</label>
        <input type="date" name="fecha" class="form-control mb-3" value="{{ old('fecha') }}">
        <!-- MOTIVO -->
        <label class="form-label fw-bold">Motivo</label>
        <input type="text" name="motivo" placeholder="Motivo de la cita" class="form-control mb-3" value="{{ old('motivo') }}">
        <!-- BOTONES-->
        <div class="d-flex gap-2 mt-2">
            <button class="btn btn-success">Guardar</button>
            <a href="/citas" class="btn btn-secondary">Cancelar</a>
        </div>

    </form>

</div>

@endsection