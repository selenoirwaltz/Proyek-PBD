@extends('layouts.app')

@section('title', 'Ubah Margin Penjualan')

@section('content')
    <div class="page-head"><h1 class="page-title">Ubah Margin Penjualan</h1></div>

    <form method="POST" action="{{ route('marginpenjualan.update', $d->idmargin_penjualan) }}" class="form-box">
        @csrf
        @method('PUT')
        @include('marginpenjualan._form')
        <div class="form-actions">
            <button type="submit" class="btn">Perbarui</button>
            <a href="{{ route('marginpenjualan.index') }}" class="btn-link">Batal</a>
        </div>
    </form>
@endsection
