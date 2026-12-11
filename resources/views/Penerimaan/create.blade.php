@extends('layouts.app')

@section('title', 'Tambah Penerimaan')

@section('content')
    <div class="page-head"><h1 class="page-title">Tambah Penerimaan</h1></div>

    @if (count($pengadaan) === 0)
        <p class="muted">Tidak ada pengadaan berstatus Proses yang menunggu penerimaan.</p>
        <a href="{{ route('penerimaan.index') }}" class="btn-link">Kembali</a>
    @else
        <form method="POST" action="{{ route('penerimaan.store') }}" class="form-box">
            @csrf
            <label>Pengadaan
                <select name="idpengadaan" required>
                    @foreach ($pengadaan as $p)
                        <option value="{{ $p->idpengadaan }}" @selected((int) old('idpengadaan') === (int) $p->idpengadaan)>
                            #{{ $p->idpengadaan }} — {{ $p->nama_vendor }} ({{ $p->timestamp }})
                        </option>
                    @endforeach
                </select>
            </label>
            <p class="muted">Setelah dibuat, isi barang yang diterima di halaman detail.</p>
            <div class="form-actions">
                <button type="submit" class="btn">Buat Penerimaan</button>
                <a href="{{ route('penerimaan.index') }}" class="btn-link">Batal</a>
            </div>
        </form>
    @endif
@endsection
