<?php

namespace App\Http\Controllers;

use App\Models\Interes;
use Illuminate\Http\Request;

/**
 * Registro de intereses que luego se asignan a las personas.
 */
class InteresController extends Controller
{
    /**
     * Muestra el formulario para crear un interés.
     */
    public function create()
    {
        return view('intereses.create');
    }

    /**
     * Valida y guarda un interés nuevo.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
        ]);

        Interes::create($request->all());

        return redirect()
            ->route('intereses.create')
            ->with('success', 'Interés creado.');
    }
}
