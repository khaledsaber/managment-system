@extends('layouts.app')

@section('title', 'Edit Task - ' . config('app.name'))

@section('content')
    <div class="page-head">
        <h1>Edit Task</h1>
    </div>

    <div class="card" style="max-width:560px;">
        <form method="POST" action="{{ route('tasks.update', $task) }}">
            @csrf
            @method('PUT')

            <label for="title">Title</label>
            <input id="title" type="text" name="title" value="{{ old('title', $task->title) }}" required autofocus>
            @error('title')
                <p class="error">{{ $message }}</p>
            @enderror

            <label for="description">Description</label>
            <textarea id="description" name="description" rows="4">{{ old('description', $task->description) }}</textarea>
            @error('description')
                <p class="error">{{ $message }}</p>
            @enderror

            <label for="status">Status</label>
            <select id="status" name="status">
                @foreach (['todo' => 'To do', 'in_progress' => 'In progress', 'done' => 'Done'] as $value => $label)
                    <option value="{{ $value }}" {{ old('status', $task->status) === $value ? 'selected' : '' }}>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
            @error('status')
                <p class="error">{{ $message }}</p>
            @enderror

            <label>Assign to</label>
            <div style="margin-bottom:1.25rem; border:1px solid #e5e7eb; border-radius:0.5rem; padding:0.75rem 1rem; max-height:180px; overflow-y:auto;">
                @forelse ($users as $user)
                    <label style="display:flex; align-items:center; gap:0.5rem; font-weight:400; margin-bottom:0.5rem;">
                        <input type="checkbox" name="user_ids[]" value="{{ $user->id }}"
                               {{ in_array($user->id, old('user_ids', $task->users->pluck('id')->all())) ? 'checked' : '' }}>
                        {{ $user->name }} <span style="color:#9ca3af;">({{ $user->email }})</span>
                    </label>
                @empty
                    <span style="color:#9ca3af; font-size:0.8rem;">No users available.</span>
                @endforelse
            </div>
            @error('user_ids.*')
                <p class="error">{{ $message }}</p>
            @enderror

            <div style="display:flex; gap:0.75rem;">
                <button type="submit" class="btn">Save changes</button>
                <a href="{{ route('tasks.show', $task) }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection
