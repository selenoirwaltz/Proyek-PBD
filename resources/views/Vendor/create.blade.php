@extends('layouts.app')

@section('title', 'Tambah Vendor')

@section('content')
    <div class="page-head"><h1 class="page-title">Tambah Vendor</h1></div>

    <form method="POST" action="{{ route('vendor.store') }}" class="form-box">
        @csrf
        @include('vendor._form')
        <div class="form-actions">
            <button type="submit" class="btn">Simpan</button>
            <a href="{{ route('vendor.index') }}" class="btn-link">Batal</a>
        </div>
    </form>
@endsection
