<?php

namespace App\Http\Controllers;

use App\Models\User;

/**
 * Listado de los usuarios registrados.
 */
class UserController extends Controller
{
    /**
     * Muestra todos los usuarios.
     */
    public function index()
    {
        $usuarios = User::all();

        return view(
            'usuarios.index',
            compact('usuarios')
        );
    }
}
