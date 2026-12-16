<?php

namespace App\Http\Controllers;

use App\Models\Persona;
use App\Models\Interes;
use App\Models\User;

/**
 * Panel principal con los totales del sistema.
 */
class DashboardController extends Controller
{
    /**
     * Muestra el panel con el total de personas, intereses y usuarios.
     */
    public function index()
    {
        $totalPersonas  = Persona::count();
        $totalIntereses = Interes::count();
        $totalUsuarios  = User::count();

        return view('dashboard', compact(
            'totalPersonas',
            'totalIntereses',
            'totalUsuarios'
        ));
    }
}
