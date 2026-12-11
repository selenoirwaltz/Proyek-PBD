@extends('layouts.app')

@section('title', 'Tambah User')

@section('content')
    <div class="page-head"><h1 class="page-title">Tambah User</h1></div>

    <form method="POST" action="{{ route('user.store') }}" class="form-box">
        @csrf
        @include('user._form')
        <div class="form-actions">
            <button type="submit" class="btn">Simpan</button>
            <a href="{{ route('user.index') }}" class="btn-link">Batal</a>
        </div>
    </form>
@endsection
