<?php

namespace App\Http\Controllers;

// IMPORTAR MODELO MASCOTA
use App\Models\Mascota;

// IMPORTAR REQUEST
use Illuminate\Http\Request;

class MascotaController extends Controller
{

    // MOSTRAR LISTA DE MASCOTAS
    public function index(){

        // OBTENER TODAS LAS MASCOTAS
        $mascotas = Mascota::all();

        // ENVIAR DATOS A LA VISTA
        return view('mascotas.index', compact('mascotas'));
    }


    // MOSTRAR FORMULARIO PARA CREAR MASCOTA
    public function create(){

        return view('mascotas.create');
    }


    // GUARDAR NUEVA MASCOTA
    public function store(Request $request){

        // VALIDAR CAMPOS DEL FORMULARIO
        $request->validate([
            'nombre' => 'required',
            'especie' => 'required',
            'raza' => 'required',
            'edad' => 'required'
        ]);

        // CREAR NUEVA MASCOTA
        Mascota::create($request->all());

        // REDIRECCIONAR A LA LISTA
        return redirect('/mascotas')->with('success','Mascota registrada');
    }


    // MOSTRAR FORMULARIO PARA EDITAR MASCOTA
    public function edit(Mascota $mascota){

        // ENVIAR DATOS A LA VISTA
        return view('mascotas.edit', compact('mascota'));
    }


    // ACTUALIZAR MASCOTA
    public function update(Request $request, Mascota $mascota){

        // VALIDAR CAMPOS
        $request->validate([
            'nombre' => 'required',
            'especie' => 'required',
            'raza' => 'required',
            'edad' => 'required'
        ]);

        // ACTUALIZAR INFORMACION
        $mascota->update($request->all());

        // REDIRECCIONAR
        return redirect('/mascotas')->with('success','Mascota actualizada');
    }


    // ELIMINAR MASCOTA
    public function destroy(Mascota $mascota){

        // ELIMINAR REGISTRO
        $mascota->delete();

        // REDIRECCIONAR
        return redirect('/mascotas')->with('success','Mascota eliminada');
    }
}