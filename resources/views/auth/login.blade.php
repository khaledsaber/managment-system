@extends('layouts.auth')

@section('title', 'Log in - ' . config('app.name'))

@section('content')
    <h1>Welcome back</h1>
    <p class="subtitle">Log in to your account to continue</p>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email">
        @error('email')
            <p class="error">{{ $message }}</p>
        @enderror

        <label for="password">Password</label>
        <input id="password" type="password" name="password" required autocomplete="current-password">
        @error('password')
            <p class="error">{{ $message }}</p>
        @enderror

        <div class="field-row">
            <label class="remember" for="remember">
                <input id="remember" type="checkbox" name="remember">
                Remember me
            </label>
        </div>

        <button type="submit">Log in</button>
    </form>

    <p class="switch">Don't have an account? <a href="{{ route('register') }}">Sign up</a></p>
@endsection
