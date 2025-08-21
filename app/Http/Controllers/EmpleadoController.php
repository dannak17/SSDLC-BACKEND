<?php

namespace App\Http\Controllers;

use App\Models\Empleado;
use Illuminate\Http\Request;

class EmpleadoController extends Controller
{
    public function index()
    {
        return Empleado::all();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'email' => 'required|email|unique:employees,email',
            'telefono' => 'nullable|string|max:20',
            'puesto' => 'required|string|max:255',
            'fecha_ingreso' => 'required|date',
        ]);

        $empleado = Empleado::create($validated);

        return response()->json($empleado, 201);
    }
}
