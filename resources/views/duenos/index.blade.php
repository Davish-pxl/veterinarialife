@extends('layouts.app')

@section('content')
<h1>Dueños</h1>

<!-- BOTON PARA REGISTRAR NUEVO DUEÑO -->
<a href="/duenos/create" class="btn btn-primary mb-3">
    Nuevo Dueño
</a>

<div class="card p-3">

    <!-- TABLA DE DUEÑOS -->
    <table class="table table-hover">

        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Teléfono</th>
                <th>Dirección</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
            @foreach($duenos as $d)
            <tr>
                <td>{{$d->id}}</td>
                <td>{{$d->nombre}}</td>
                <td>{{$d->telefono}}</td>
                <td>{{$d->direccion}}</td>

                <td>
                    <!-- BOTON EDITAR -->
                    <a href="/duenos/{{$d->id}}/edit" class="btn btn-warning btn-sm">Editar</a>
                    <!-- FORMULARIO ELIMINAR -->
                    <form action="/duenos/{{$d->id}}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">Eliminar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>

    </table>

</div>

@endsection