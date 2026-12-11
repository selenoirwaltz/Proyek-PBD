@extends('layouts.app')

@section('title', 'Ubah Role')

@section('content')
    <div class="page-head"><h1 class="page-title">Ubah Role</h1></div>

    <form method="POST" action="{{ route('role.update', $d->idrole) }}" class="form-box">
        @csrf
        @method('PUT')
        @include('role._form')
        <div class="form-actions">
            <button type="submit" class="btn">Perbarui</button>
            <a href="{{ route('role.index') }}" class="btn-link">Batal</a>
        </div>
    </form>
@endsection
