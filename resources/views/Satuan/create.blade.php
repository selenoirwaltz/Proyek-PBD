@extends('layouts.app')

@section('title', 'Tambah Satuan')

@section('content')
    <div class="page-head"><h1 class="page-title">Tambah Satuan</h1></div>

    <form method="POST" action="{{ route('satuan.store') }}" class="form-box">
        @csrf
        @include('satuan._form')
        <div class="form-actions">
            <button type="submit" class="btn">Simpan</button>
            <a href="{{ route('satuan.index') }}" class="btn-link">Batal</a>
        </div>
    </form>
@endsection
