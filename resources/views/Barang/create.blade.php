@extends('layouts.app')

@section('title', 'Tambah Barang')

@section('content')
    <div class="page-head"><h1 class="page-title">Tambah Barang</h1></div>

    <form method="POST" action="{{ route('barang.store') }}" class="form-box">
        @csrf
        @include('barang._form')
        <div class="form-actions">
            <button type="submit" class="btn">Simpan</button>
            <a href="{{ route('barang.index') }}" class="btn-link">Batal</a>
        </div>
    </form>
@endsection
