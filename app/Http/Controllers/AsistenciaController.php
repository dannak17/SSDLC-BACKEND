<?php

namespace App\Http\Controllers;

use App\Models\Asistencia;
use Illuminate\Http\Request;

class AsistenciaController extends Controller
{
    public function index()
    {
        return Asistencia::with('empleado')->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'empleado_id' => 'required|exists:employees,id',
            'fecha' => 'required|date',
            'hora_entrada' => 'nullable|date_format:H:i',
            'hora_salida' => 'nullable|date_format:H:i',
            'presente' => 'boolean',
        ]);

        $asistencia = Asistencia::create($validated);

        return response()->json($asistencia, 201);
    }

    public function show($id)
    {
        return Asistencia::with('empleado')->findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $asistencia = Asistencia::findOrFail($id);

        $validated = $request->validate([
            'hora_entrada' => 'nullable|date_format:H:i',
            'hora_salida' => 'nullable|date_format:H:i',
            'presente' => 'boolean',
        ]);

        $asistencia->update($validated);

        return response()->json($asistencia);
    }

    public function destroy($id)
    {
        $asistencia = Asistencia::findOrFail($id);
        $asistencia->delete();

        return response()->json(['message' => 'Asistencia eliminada correctamente']);
    }
}
