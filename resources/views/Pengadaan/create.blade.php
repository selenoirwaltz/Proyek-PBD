@extends('layouts.app')

@section('title', 'Tambah Pengadaan')

@section('content')
    <div class="page-head"><h1 class="page-title">Tambah Pengadaan</h1></div>

    <form method="POST" action="{{ route('pengadaan.store') }}" class="form-box">
        @csrf
        <label>Vendor
            <select name="idvendor" required>
                @foreach ($vendors as $v)
                    <option value="{{ $v->idvendor }}" @selected((int) old('idvendor') === (int) $v->idvendor)>{{ $v->nama_vendor }}</option>
                @endforeach
            </select>
        </label>
        <p class="muted">Setelah dibuat, barang yang dipesan ditambahkan di halaman detail.</p>
        <div class="form-actions">
            <button type="submit" class="btn">Buat Pengadaan</button>
            <a href="{{ route('pengadaan.index') }}" class="btn-link">Batal</a>
        </div>
    </form>
@endsection
