@extends('layouts.app')

@section('title', 'Tambah Role')

@section('content')
    <div class="page-head"><h1 class="page-title">Tambah Role</h1></div>

    <form method="POST" action="{{ route('role.store') }}" class="form-box">
        @csrf
        @include('role._form')
        <div class="form-actions">
            <button type="submit" class="btn">Simpan</button>
            <a href="{{ route('role.index') }}" class="btn-link">Batal</a>
        </div>
    </form>
@endsection
