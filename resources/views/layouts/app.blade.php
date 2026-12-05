<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name'))</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            min-height: 100vh;
            font-family: ui-sans-serif, system-ui, sans-serif;
            background: #f3f4f6;
        }
        nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #312e81;
            color: #fff;
            padding: 0.75rem 1.5rem;
        }
        nav .brand { font-weight: 700; font-size: 1.125rem; }
        nav a { color: #c7d2fe; text-decoration: none; font-size: 0.875rem; font-weight: 500; margin-right: 1.25rem; }
        nav a:hover { color: #fff; }
        nav .right { display: flex; align-items: center; gap: 1rem; }
        nav .user-name { font-size: 0.875rem; color: #c7d2fe; }
        nav button {
            background: transparent;
            border: 1px solid #818cf8;
            color: #e0e7ff;
            border-radius: 0.375rem;
            padding: 0.375rem 0.875rem;
            font-size: 0.8rem;
            cursor: pointer;
        }
        nav button:hover { background: #4338ca; }
        .container { max-width: 1100px; margin: 0 auto; padding: 2rem 1.5rem; }
        .flash {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
            border-radius: 0.5rem;
            padding: 0.75rem 1rem;
            margin-bottom: 1.5rem;
            font-size: 0.875rem;
        }
        .page-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.5rem; }
        h1 { font-size: 1.375rem; font-weight: 700; color: #111827; }
        .card {
            background: #fff;
            border-radius: 0.75rem;
            padding: 1.5rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.08);
        }
        label { display: block; font-size: 0.875rem; font-weight: 500; color: #374151; margin-bottom: 0.375rem; }
        input[type="text"], input[type="email"], textarea, select {
            width: 100%;
            padding: 0.625rem 0.875rem;
            border: 1px solid #d1d5db;
            border-radius: 0.5rem;
            font-size: 0.875rem;
            margin-bottom: 1rem;
            font-family: inherit;
        }
        input:focus, textarea:focus, select:focus {
            outline: none;
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99,102,241,0.2);
        }
        .btn {
            display: inline-block;
            padding: 0.625rem 1.25rem;
            background: #4f46e5;
            color: #fff;
            border: none;
            border-radius: 0.5rem;
            font-size: 0.875rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
        }
        .btn:hover { background: #4338ca; }
        .btn-secondary { background: #fff; color: #374151; border: 1px solid #d1d5db; }
        .btn-secondary:hover { background: #f9fafb; }
        .btn-danger { background: #dc2626; }
        .btn-danger:hover { background: #b91c1c; }
        .error { color: #dc2626; font-size: 0.75rem; margin-top: -0.75rem; margin-bottom: 0.75rem; }
        .badge {
            display: inline-block;
            font-size: 0.7rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            padding: 0.2rem 0.6rem;
            border-radius: 9999px;
        }
        .badge-todo { background: #e0e7ff; color: #3730a3; }
        .badge-in_progress { background: #fef3c7; color: #92400e; }
        .badge-done { background: #d1fae5; color: #065f46; }
    </style>
</head>
<body>
    <nav>
        <div>
            <span class="brand">{{ config('app.name') }}</span>
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ route('tasks.index') }}">Tasks</a>
        </div>
        <div class="right">
            <span class="user-name">{{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Log out</button>
            </form>
        </div>
    </nav>

    <main class="container">
        @if (session('success'))
            <div class="flash">{{ session('success') }}</div>
        @endif

        @yield('content')
    </main>
</body>
</html>
