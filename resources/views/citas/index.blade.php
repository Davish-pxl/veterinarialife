@extends('layouts.app')

@section('content')

<!-- TITULO DE LA PAGINA -->
<h1>Citas</h1>

<!-- BOTON PARA REGISTRAR NUEVA CITA -->
<a href="/citas/create" class="btn btn-primary mb-3">Nueva Cita</a>

<div class="card p-3">
    <!-- TABLA DE CITAS -->
    <table class="table table-hover">
        <!-- ENCABEZADO DE LA TABLA -->
        <tr>
            <th>ID</th>
            <th>Mascota</th>
            <th>Dueño</th>
            <th>Fecha</th>
            <th>Motivo</th>
            <th>Acciones</th>
        </tr>
        @foreach($citas as $c)
        <tr>
            <td>{{$c->id}}</td>
            <td>{{$c->mascota}}</td>
            <td>{{$c->dueno}}</td>
            <td>{{$c->fecha}}</td>
            <td>{{$c->motivo}}</td>
            <td>
                <!-- BOTON EDITAR -->
                <a href="/citas/{{$c->id}}/edit" class="btn btn-warning btn-sm">Editar</a>
                <!-- FORMULARIO ELIMINAR -->
                <form action="/citas/{{$c->id}}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm">Eliminar</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
</div>
@endsection