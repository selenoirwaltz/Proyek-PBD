@extends('layouts.app')

@section('title', 'Ubah Satuan')

@section('content')
    <div class="page-head"><h1 class="page-title">Ubah Satuan</h1></div>

    <form method="POST" action="{{ route('satuan.update', $d->idsatuan) }}" class="form-box">
        @csrf
        @method('PUT')
        @include('satuan._form')
        <div class="form-actions">
            <button type="submit" class="btn">Perbarui</button>
            <a href="{{ route('satuan.index') }}" class="btn-link">Batal</a>
        </div>
    </form>
@endsection
