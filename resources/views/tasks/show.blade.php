@extends('layouts.app')

@section('title', $task->title . ' - ' . config('app.name'))

@section('content')
    <div class="page-head">
        <h1>{{ $task->title }}</h1>
        <span class="badge badge-{{ $task->status }}">{{ str_replace('_', ' ', $task->status) }}</span>
    </div>

    <div class="card" style="max-width:640px;">
        @if ($task->description)
            <p style="color:#374151; font-size:0.9rem; margin-bottom:1.5rem; white-space:pre-line;">{{ $task->description }}</p>
        @else
            <p style="color:#9ca3af; font-size:0.9rem; margin-bottom:1.5rem; font-style:italic;">No description.</p>
        @endif

        <div style="font-size:0.8rem; color:#6b7280; margin-bottom:1.5rem;">
            <div><strong>Created by:</strong> {{ $task->createdBy->name }}</div>
            <div style="margin-top:0.35rem;"><strong>Created:</strong> {{ $task->created_at->format('M j, Y') }}</div>
            <div style="margin-top:0.35rem;">
                <strong>Assigned to:</strong>
                @forelse ($task->users as $user)
                    <span style="display:inline-block; background:#eef2ff; color:#4338ca; border-radius:9999px; padding:0.15rem 0.6rem; margin-left:0.35rem;">{{ $user->name }}</span>
                @empty
                    <span style="color:#d1d5db;"> Unassigned</span>
                @endforelse
            </div>
        </div>

        <div style="display:flex; gap:0.75rem;">
            <a href="{{ route('tasks.edit', $task) }}" class="btn">Edit</a>
            <form method="POST" action="{{ route('tasks.destroy', $task) }}"
                  onsubmit="return confirm('Delete this task?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Delete</button>
            </form>
            <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </div>
@endsection
