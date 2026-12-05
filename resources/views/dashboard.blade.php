@extends('layouts.app')

@section('title', 'Dashboard - ' . config('app.name'))

@section('content')
    <div class="card" style="max-width:480px; text-align:center;">
        <h1 style="margin-bottom:0.5rem;">Hello, {{ auth()->user()->name }}</h1>
        <p style="font-size:0.875rem; color:#6b7280; margin-bottom:1.5rem;">
            You are logged in as {{ auth()->user()->email }}
            @if (auth()->user()->role === 'admin')
                <span class="badge badge-todo" style="margin-left:0.35rem;">admin</span>
            @endif
        </p>
        <a href="{{ route('tasks.index') }}" class="btn">View tasks</a>
    </div>
@endsection
