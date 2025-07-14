<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


use App\Http\Controllers\Api\TaskController; // Importa tu controlador API

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// --- Tus nuevas rutas API para tareas ---
// GET /api/tasks           -> Obtener todas las tareas
// GET /api/tasks/{task}    -> Obtener una tarea específica
// POST /api/tasks          -> Crear una nueva tarea
// PUT/PATCH /api/tasks/{task} -> Actualizar una tarea
// DELETE /api/tasks/{task} -> Eliminar una tarea
Route::apiResource('tasks', TaskController::class); // Esta línea crea las 5 rutas RESTful estándar
// ----------------------------------------