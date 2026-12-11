@extends('layouts.app')

@section('title', 'Ubah User')

@section('content')
    <div class="page-head"><h1 class="page-title">Ubah User</h1></div>

    <form method="POST" action="{{ route('user.update', $d->iduser) }}" class="form-box">
        @csrf
        @method('PUT')
        @include('user._form')
        <div class="form-actions">
            <button type="submit" class="btn">Perbarui</button>
            <a href="{{ route('user.index') }}" class="btn-link">Batal</a>
        </div>
    </form>
@endsection
