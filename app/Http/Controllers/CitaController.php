<?php

namespace App\Http\Controllers;

// IMPORTAR MODELO CITA
use App\Models\Cita;

// IMPORTAR REQUEST
use Illuminate\Http\Request;

class CitaController extends Controller
{

    // MOSTRAR LISTA DE CITAS
    public function index(){

        // OBTENER TODAS LAS CITAS
        $citas = Cita::all();

        // ENVIAR DATOS A LA VISTA
        return view('citas.index', compact('citas'));
    }


    // MOSTRAR FORMULARIO PARA CREAR CITA
    public function create(){

        return view('citas.create');
    }


    // GUARDAR NUEVA CITA
    public function store(Request $request){

        // VALIDAR CAMPOS DEL FORMULARIO
        $request->validate([
            'mascota' => 'required',
            'dueno' => 'required',
            'fecha' => 'required',
            'motivo' => 'required',
            'doctora' => 'required'
        ]);

        // CREAR NUEVA CITA EN LA BASE DE DATOS
        Cita::create($request->all());

        // REDIRECCIONAR A LA LISTA DE CITAS
        return redirect('/citas')->with('success','Cita registrada');
    }


    // MOSTRAR FORMULARIO PARA EDITAR CITA
    public function edit(Cita $cita){

        // ENVIAR DATOS A LA VISTA
        return view('citas.edit', compact('cita'));
    }


    // ACTUALIZAR CITA
    public function update(Request $request, Cita $cita){

        // VALIDAR CAMPOS
        $request->validate([
            'mascota' => 'required',
            'dueno' => 'required',
            'fecha' => 'required',
            'motivo' => 'required'
            'doctora' => 'required'
        ]);

        // ACTUALIZAR INFORMACION
        $cita->update($request->all());

        // REDIRECCIONAR
        return redirect('/citas')->with('success','Cita actualizada');
    }


    // ELIMINAR CITA
    public function destroy(Cita $cita){

        // ELIMINAR REGISTRO
        $cita->delete();

        // REDIRECCIONAR
        return redirect('/citas')->with('success','Cita eliminada');
    }
}