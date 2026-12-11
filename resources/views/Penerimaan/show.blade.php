@extends('layouts.app')

@section('title', 'Detail Penerimaan #' . $p->idpenerimaan)

@section('content')
    <div class="page-head">
        <h1 class="page-title">Penerimaan #{{ $p->idpenerimaan }}</h1>
        <a href="{{ route('penerimaan.index') }}" class="btn-link">Kembali</a>
    </div>

    <dl class="info">
        <div><dt>Tanggal</dt><dd>{{ $p->created_at }}</dd></div>
        <div><dt>Pengadaan</dt><dd><a href="{{ route('pengadaan.show', $p->idpengadaan) }}">#{{ $p->idpengadaan }}</a></dd></div>
        <div><dt>Diterima oleh</dt><dd>{{ $p->username }}</dd></div>
    </dl>

    <div class="card">
        <div class="table-scroll">
            <table class="data">
                <thead>
                    <tr><th>Barang</th><th class="right">Harga</th><th class="right">Jumlah Terima</th><th class="right">Subtotal</th></tr>
                </thead>
                <tbody>
                    @forelse ($detail as $d)
                        <tr>
                            <td>{{ $d->nama }}</td>
                            <td class="right">Rp {{ number_format($d->harga_satuan_terima, 0, ',', '.') }}</td>
                            <td class="right">{{ $d->jumlah_terima }}</td>
                            <td class="right">Rp {{ number_format($d->sub_total_terima, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td class="empty" colspan="4">Belum ada barang diterima.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if (in_array(session('user_role'), [1, 2]))
        <h2 class="sub-title">Terima barang</h2>
        @if (count($sisa) === 0)
            <p class="muted">Semua barang pada pengadaan ini sudah diterima.</p>
        @else
            <form method="POST" action="{{ route('penerimaan.detail', $p->idpenerimaan) }}" class="inline-form">
                @csrf
                <select name="idbarang" required>
                    @foreach ($sisa as $r)
                        <option value="{{ $r->idbarang }}">{{ $r->nama }} (sisa {{ $r->pesan - $r->terima }} dari {{ $r->pesan }})</option>
                    @endforeach
                </select>
                <input class="qty" type="number" name="jumlah" min="1" value="{{ old('jumlah', 1) }}" required>
                <button type="submit" class="btn">Terima</button>
            </form>
        @endif
    @endif
@endsection
