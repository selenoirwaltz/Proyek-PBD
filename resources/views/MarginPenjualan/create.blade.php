@extends('layouts.app')

@section('title', 'Tambah Margin Penjualan')

@section('content')
    <div class="page-head"><h1 class="page-title">Tambah Margin Penjualan</h1></div>

    <form method="POST" action="{{ route('marginpenjualan.store') }}" class="form-box">
        @csrf
        @include('marginpenjualan._form')
        <div class="form-actions">
            <button type="submit" class="btn">Simpan</button>
            <a href="{{ route('marginpenjualan.index') }}" class="btn-link">Batal</a>
        </div>
    </form>
@endsection
