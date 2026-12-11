@extends('layouts.app')

@section('title', 'Ubah Vendor')

@section('content')
    <div class="page-head"><h1 class="page-title">Ubah Vendor</h1></div>

    <form method="POST" action="{{ route('vendor.update', $d->idvendor) }}" class="form-box">
        @csrf
        @method('PUT')
        @include('vendor._form')
        <div class="form-actions">
            <button type="submit" class="btn">Perbarui</button>
            <a href="{{ route('vendor.index') }}" class="btn-link">Batal</a>
        </div>
    </form>
@endsection
