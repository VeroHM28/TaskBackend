<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Models\Task;


class TaskController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth:sanctum'); 
    }

    /**
     * Mostrar todas las tareas del usuario autentificado
     */
    public function index(Request $request)
    {
        Log::info('Usuario autenticado: ' . Auth::id());
        $tasks = Task::where('user_id', Auth::id())->get();
        return response()->json($tasks);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'=> 'required|min:3',
            'description'=> 'nullable|max:255',
            'status'=> 'in:por_iniciar,en_progreso,completada'
        ]);

        $task = Task::create([
            'title' => $request->title,
            'description' => $request->description,
            'status' => $request->status,
            'user_id' => auth()->id(), 
        ]);

        return response()->json([
            'message' => 'Tarea creada correctamente',
            'task' => $task
        ], 201);
    }

    /**
     * Mostrar una tarea específica (solo si pertenece al usuario).
     */
    public function show(string $id)
    {
        $task = Task::ofUser(Auth::id())->findOrFail($id);
        return response()->json($task);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
         $task = Task::ofUser(Auth::id())->findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|min:3|max:255',
            'description' => 'nullable|max:500',
            'status' => 'in:por_iniciar,en_progreso,completada',
        ]);

        $task->update($validated);

        return response()->json([
            'message' => 'Tarea actualizada correctamente',
            'task' => $task
        ]);
    }

    /**
     * Eliminar una tarea.
     */
    public function destroy(string $id)
    {
        $task = Task::ofUser(Auth::id())->findOrFail($id);
        $task->delete();

        return response()->json(['message' => 'Tarea eliminada correctamente']);
    }
}
