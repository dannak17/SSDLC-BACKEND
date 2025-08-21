<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\ReportController;
use App\Http\Controllers\EmpleadoController;
use App\Http\Controllers\AsistenciaController;

// ✅ Ruta pública de login (DEBE estar FUERA del middleware)
Route::post('/login', [AuthController::class, 'login']);

// Rutas protegidas
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', fn() => auth()->user());
    
    // Empleados
    Route::get('/empleados', [EmpleadoController::class, 'index']);
    Route::post('/empleados', [EmpleadoController::class, 'store']);
    
    // Asistencias
    Route::get('/asistencias', [AsistenciaController::class, 'index']);
    Route::post('/asistencias', [AsistenciaController::class, 'store']);
    
    // Reports
    Route::get('/reports', [ReportController::class, 'index']);
    Route::post('/reports', [ReportController::class, 'store']);
    Route::patch('/reports', [ReportController::class, 'updateStatus']);
});