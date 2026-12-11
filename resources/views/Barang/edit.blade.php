@extends('layouts.app')

@section('title', 'Ubah Barang')

@section('content')
    <div class="page-head"><h1 class="page-title">Ubah Barang</h1></div>

    <form method="POST" action="{{ route('barang.update', $b->idbarang) }}" class="form-box">
        @csrf
        @method('PUT')
        @include('barang._form')

        <label>Status
            <select name="status" required>
                <option value="1" @selected((string) old('status', $b->status) === '1')>Aktif</option>
                <option value="0" @selected((string) old('status', $b->status) === '0')>Nonaktif</option>
            </select>
        </label>

        <div class="form-actions">
            <button type="submit" class="btn">Perbarui</button>
            <a href="{{ route('barang.index') }}" class="btn-link">Batal</a>
        </div>
    </form>
@endsection
