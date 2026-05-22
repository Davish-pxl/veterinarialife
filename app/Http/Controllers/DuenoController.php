<?php

namespace App\Http\Controllers;

// IMPORTAR MODELO DUEÑO
use App\Models\Dueno;

// IMPORTAR REQUEST
use Illuminate\Http\Request;

class DuenoController extends Controller
{

    // MOSTRAR LISTA DE DUEÑOS
    public function index(){

        // OBTENER TODOS LOS DUEÑOS
        $duenos = Dueno::all();

        // ENVIAR DATOS A LA VISTA
        return view('duenos.index', compact('duenos'));
    }


    // MOSTRAR FORMULARIO PARA CREAR DUEÑO
    public function create(){

        return view('duenos.create');
    }


    // GUARDAR NUEVO DUEÑO
    public function store(Request $request){

        // VALIDAR CAMPOS DEL FORMULARIO
        $request->validate([
            'nombre' => 'required',
            'telefono' => 'required',
            'direccion' => 'required'
        ]);

        // CREAR NUEVO DUEÑO
        Dueno::create($request->all());

        // REDIRECCIONAR A LA LISTA
        return redirect('/duenos')->with('success','Dueño registrado');
    }


    // MOSTRAR FORMULARIO PARA EDITAR DUEÑO
    public function edit(Dueno $dueno){

        // ENVIAR DATOS A LA VISTA
        return view('duenos.edit', compact('dueno'));
    }


    // ACTUALIZAR DUEÑO
    public function update(Request $request, Dueno $dueno){

        // VALIDAR CAMPOS
        $request->validate([
            'nombre' => 'required',
            'telefono' => 'required',
            'direccion' => 'required'
        ]);

        // ACTUALIZAR INFORMACION
        $dueno->update($request->all());

        // REDIRECCIONAR
        return redirect('/duenos')->with('success','Dueño actualizado');
    }


    // ELIMINAR DUEÑO
    public function destroy(Dueno $dueno){

        // ELIMINAR REGISTRO
        $dueno->delete();

        // REDIRECCIONAR
        return redirect('/duenos')->with('success','Dueño eliminado');
    }
}