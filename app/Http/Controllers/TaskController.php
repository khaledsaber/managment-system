<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index():View
    {
        $tasks = Task::with('users')->latest()->get();
        return view('tasks.index', compact('tasks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('tasks.create',['users' => \App\Models\User::all()]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
      $validated=  $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'user_ids' => ['sometimes','array'],
            'user_ids.*' => ['integer','distinct', 'exists:users,id'],
            
        ]);
        
        $task  = $request->user()->createdTasks()->create([
            collect($validated)->except('user_ids')->toArray()
        ]); 
        $task->users()->sync($validated['user_ids'] ?? []);
      
        
        return redirect()->route('tasks.index')->with('success', 'Task created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Task $task):View
    {
        return View('tasks.show', compact('task'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Task $task):View
    {
        return view('tasks.edit', ['task' => $task, 'users' => User::all()]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Task $task): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['required','in:todo,in_progress,done'],
            'user_ids' => ['sometimes','array'],
            'user_ids.*' => ['sometimes','integer','distinct', 'exists:users,id'],
        ]);

        $task->update(collect($validated)->except('user_ids')->toArray());
        $task->users()->sync($validated['user_ids'] ?? []);

    return redirect()->route('tasks.index')->with('success', 'Task updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task): RedirectResponse
    {
        $task->delete();
        return redirect()->route('tasks.index')->with('success', 'Task deleted successfully.');
    }
}
