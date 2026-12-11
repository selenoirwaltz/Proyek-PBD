@extends('layouts.guest')

@section('title', 'Login')

@section('content')
    <form method="POST" action="{{ route('login') }}" class="auth-form">
        @csrf
        <label>Username
            <input type="text" name="username" value="{{ old('username') }}" required autofocus>
        </label>
        @error('username') <div class="field-error">{{ $message }}</div> @enderror

        <label>Password
            <input type="password" name="password" required>
        </label>
        @error('password') <div class="field-error">{{ $message }}</div> @enderror

        <button type="submit" class="btn">Masuk</button>
    </form>
    <p class="auth-alt">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
@endsection
