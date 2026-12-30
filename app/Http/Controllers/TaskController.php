<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use App\Models\Task;    
use Inertia\Inertia;

class TaskController extends Controller
{
    public function index()
    {
        $user= auth() -> user();
        $tasks = $user->tasks()
            ->where('done', false)
            ->orderBy('created_at')
            ->get();
        return Inertia::render('tasks/index', ['tasks' => $tasks]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'task' => 'required|string|max:255',
            'priority' => 'sometimes|required|integer|between:1,5',
        ]);

        Task::create([
            'task' => $validated['task'],
            'user_id' => auth()->id(),
            'done' => false,
            'priority' => $validated['priority'] ?? 3,
        ]);

        return redirect()->route('tasks.index');
    }
    
    public function delete(Task $task): RedirectResponse
    {
      
        // Comprovar si la tasca pertany a l'usuari autenticat
        if ($task->user_id !== auth()->id()) {
            abort(403, 'No tens permís per eliminar aquesta tasca.');
        }

        $task->done = true;
        $task->update();

        return to_route('tasks.index');
    }

    public function update(Request $request, Task $task): RedirectResponse
{
    if ($task->user_id !== auth()->id()) {
        abort(403);
    }

    $validated = $request->validate([
        'task' => 'required|string|max:255',
        'priority' => 'sometimes|required|integer|between:1,5',
    ]);

    $task->update($validated);

    return to_route('tasks.index');
}
}
