@extends('layouts.app')

@section('content')

<!-- TITULO DE LA PAGINA -->
<h1>Mascotas</h1>

<!-- BOTON PARA REGISTRAR NUEVA MASCOTA -->
<a href="/mascotas/create" class="btn btn-primary mb-3">
    Nueva Mascota
</a>

<div class="card p-3">

    <!-- TABLA DE MASCOTAS -->
    <table class="table table-hover">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Especie</th>
                <th>Raza</th>
                <th>Edad</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
            @foreach($mascotas as $m)
            <tr>
                <td>{{$m->id}}</td>
                <td>{{$m->nombre}}</td>
                <td>{{$m->especie}}</td>
                <td>{{$m->raza}}</td>
                <td>{{$m->edad}} años</td>

                <td>
                    <!-- EDITAR -->
                    <a href="/mascotas/{{$m->id}}/edit" class="btn btn-warning btn-sm">
                        Editar
                    </a>

                    <!--  ELIMINAR -->
                    <form action="/mascotas/{{$m->id}}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">
                            Eliminar
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>

    </table>

    @if($mascotas->isEmpty())
    <div class="text-center py-4">
        <p class="text-muted mb-0">No hay mascotas registradas aún.</p>
        <a href="/mascotas/create" class="btn btn-sm btn-primary mt-2">Registrar primera mascota</a>
    </div>
    @endif

</div>

@endsection