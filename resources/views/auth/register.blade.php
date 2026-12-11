@extends('layouts.guest')

@section('title', 'Register')

@section('content')
    <form method="POST" action="{{ route('register') }}" class="auth-form">
        @csrf
        <label>Username
            <input type="text" name="username" value="{{ old('username') }}" maxlength="45" required autofocus>
        </label>
        @error('username') <div class="field-error">{{ $message }}</div> @enderror

        <label>Password
            <input type="password" name="password" minlength="6" required>
        </label>
        @error('password') <div class="field-error">{{ $message }}</div> @enderror

        <label>Ulangi Password
            <input type="password" name="password_confirmation" required>
        </label>

        <button type="submit" class="btn">Daftar</button>
    </form>
    <p class="auth-alt">Sudah punya akun? <a href="{{ route('login') }}">Login</a></p>
@endsection
