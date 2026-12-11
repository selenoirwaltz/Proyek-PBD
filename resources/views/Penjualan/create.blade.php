@extends('layouts.app')

@section('title', 'Tambah Penjualan')

@section('content')
    <div class="page-head"><h1 class="page-title">Tambah Penjualan</h1></div>
    <p class="muted hint">Isi jumlah barang yang dijual. Harga sudah termasuk margin aktif; stok dan total dihitung otomatis.</p>

    @include('partials.katalog', [
        'items'  => $items,
        'action' => route('penjualan.store'),
        'submit' => 'Simpan Transaksi',
    ])
@endsection
