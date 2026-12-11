@extends('layouts.app')

@section('title', 'Detail Penjualan #' . $p->idpenjualan)

@section('content')
    <div class="page-head">
        <h1 class="page-title">Penjualan #{{ $p->idpenjualan }}</h1>
        <a href="{{ route('penjualan.index') }}" class="btn-link">Kembali</a>
    </div>

    <dl class="info">
        <div><dt>Tanggal</dt><dd>{{ $p->created_at }}</dd></div>
        <div><dt>Dibuat oleh</dt><dd>{{ $p->username }}</dd></div>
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
                            <td class="right">Rp {{ number_format($d->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td class="empty" colspan="4">Belum ada barang.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if (in_array(session('user_role'), [2, 4]))
        <h2 class="sub-title">Tambah barang ke transaksi ini</h2>
        <form method="POST" action="{{ route('penjualan.detail', $p->idpenjualan) }}" class="inline-form">
            @csrf
            <select name="idbarang" required>
                @foreach ($items as $it)
                    <option value="{{ $it->{'No.'} }}" @disabled($it->{'Stok'} <= 0)>{{ $it->{'Produk'} }} (Stok {{ $it->{'Stok'} }})</option>
                @endforeach
            </select>
            <input class="qty" type="number" name="jumlah" min="1" value="{{ old('jumlah', 1) }}" required>
            <button type="submit" class="btn">Tambah</button>
        </form>
    @endif
@endsection
