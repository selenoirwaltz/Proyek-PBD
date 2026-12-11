@extends('layouts.app')

@section('title', 'Detail Pengadaan #' . $p->idpengadaan)

@section('content')
@php
    $label = ['P' => 'Proses', 'S' => 'Selesai', 'B' => 'Batal'][$p->status] ?? $p->status;
    $kelola = in_array(session('user_role'), [1, 2]);
@endphp

    <div class="page-head">
        <h1 class="page-title">Pengadaan #{{ $p->idpengadaan }}</h1>
        <a href="{{ route('pengadaan.index') }}" class="btn-link">Kembali</a>
    </div>

    <dl class="info">
        <div><dt>Waktu</dt><dd>{{ $p->timestamp }}</dd></div>
        <div><dt>Vendor</dt><dd>{{ $p->nama_vendor }}</dd></div>
        <div><dt>Dibuat oleh</dt><dd>{{ $p->username }}</dd></div>
        <div><dt>Status</dt><dd>{{ $label }}</dd></div>
        <div><dt>Subtotal</dt><dd>Rp {{ number_format($p->subtotal_nilai, 0, ',', '.') }}</dd></div>
        <div><dt>PPN</dt><dd>{{ $p->ppn }}%</dd></div>
        <div><dt>Total</dt><dd><b>Rp {{ number_format($p->total_nilai, 0, ',', '.') }}</b></dd></div>
    </dl>

    <div class="card">
        <div class="table-scroll">
            <table class="data">
                <thead>
                    <tr><th>Barang</th><th class="right">Harga</th><th class="right">Jumlah</th><th class="right">Subtotal</th></tr>
                </thead>
                <tbody>
                    @forelse ($detail as $d)
                        <tr>
                            <td>{{ $d->nama }}</td>
                            <td class="right">Rp {{ number_format($d->harga_satuan, 0, ',', '.') }}</td>
                            <td class="right">{{ $d->jumlah }}</td>
                            <td class="right">Rp {{ number_format($d->sub_total, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td class="empty" colspan="4">Belum ada barang.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($kelola && $p->status === 'P')
        <h2 class="sub-title">Tambah barang</h2>
        <form method="POST" action="{{ route('pengadaan.detail', $p->idpengadaan) }}" class="inline-form">
            @csrf
            <select name="idbarang" required>
                @foreach ($barang as $b)
                    <option value="{{ $b->idbarang }}">{{ $b->nama }}</option>
                @endforeach
            </select>
            <input class="qty" type="number" name="jumlah" min="1" value="{{ old('jumlah', 1) }}" required>
            <button type="submit" class="btn">Tambah</button>
        </form>

        @unless ($adaPenerimaan)
            <form method="POST" action="{{ route('pengadaan.status', $p->idpengadaan) }}" class="inline-form"
                  onsubmit="return confirm('Batalkan pengadaan ini?')">
                @csrf
                <input type="hidden" name="status" value="B">
                <button type="submit" class="btn-danger">Batalkan Pengadaan</button>
            </form>
        @endunless
    @endif
@endsection
