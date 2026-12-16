<?php

namespace App\Http\Controllers;

use App\Models\Interes;
use App\Models\Persona;
use Illuminate\Http\Request;

/**
 * Registro de personas con sus intereses.
 */
class PersonaController extends Controller
{
    /**
     * Muestra el formulario con la lista de intereses para elegir.
     */
    public function create()
    {
        $intereses = Interes::all();
        return view('personas.create', compact('intereses'));
    }

    /**
     * Valida y guarda la persona, y luego enlaza los intereses elegidos.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre'     => 'required|string|max:255',
            'email'      => 'required|email|unique:personas',
            'intereses'  => 'array',
        ]);

        // only() evita que los intereses lleguen a la tabla personas; van a la tabla pivote
        $persona = Persona::create($request->only('nombre', 'email'));

        if ($request->has('intereses')) {
            $persona->intereses()->attach($request->intereses);
        }

        return redirect()->route('personas.create')
            ->with('success', 'Persona creada exitosamente.');
    }
}
