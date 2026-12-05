@extends('layouts.app')

@section('title', 'Tasks - ' . config('app.name'))

@section('content')
    <div class="page-head">
        <h1>All Tasks</h1>
    </div>

    @if ($tasks->isEmpty())
        <div class="card" style="text-align:center; padding: 3rem;">
            <p style="color:#6b7280; font-size:0.95rem;">No tasks added yet.</p>
            <p style="color:#9ca3af; font-size:0.8rem; margin-top:0.5rem;">Click the + button to create your first task.</p>
        </div>
    @else
        <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(300px, 1fr)); gap:1rem;">
            @foreach ($tasks as $task)
                <a href="{{ route('tasks.show', $task) }}" class="card" style="display:block; text-decoration:none; color:inherit;">
                    <div style="display:flex; justify-content:space-between; align-items:start; gap:0.5rem; margin-bottom:0.5rem;">
                        <strong style="font-size:0.95rem; color:#111827;">{{ $task->title }}</strong>
                        <span class="badge badge-{{ $task->status }}">{{ str_replace('_', ' ', $task->status) }}</span>
                    </div>
                    @if ($task->description)
                        <p style="font-size:0.8rem; color:#6b7280; margin-bottom:0.75rem;">{{ Str::limit($task->description, 100) }}</p>
                    @endif
                    <div style="font-size:0.75rem; color:#9ca3af;">
                        <div>Created by {{ $task->createdBy->name }}</div>
                        <div style="margin-top:0.25rem;">
                            @forelse ($task->users as $user)
                                <span style="display:inline-block; background:#eef2ff; color:#4338ca; border-radius:9999px; padding:0.15rem 0.6rem; margin:0.15rem 0.15rem 0 0;">{{ $user->name }}</span>
                            @empty
                                <span style="color:#d1d5db;">Unassigned</span>
                            @endforelse
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    @endif

    <a href="{{ route('tasks.create') }}" title="Add task"
       style="position:fixed; right:2rem; bottom:2rem; width:56px; height:56px; border-radius:50%; background:#4f46e5; color:#fff; display:flex; align-items:center; justify-content:center; font-size:1.75rem; text-decoration:none; box-shadow:0 10px 20px -5px rgba(79,70,229,0.5); z-index:50;">
        +
    </a>
@endsection
