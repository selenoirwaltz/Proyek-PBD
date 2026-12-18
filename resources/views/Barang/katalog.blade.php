@extends('layouts.app')

@section('title', 'Produk')

@section('content')
    <div class="page-head">
        <h1 class="page-title">Produk</h1>
    </div>
    <p class="muted hint">Isi jumlah pada barang yang ingin dibeli, lalu tekan Beli.</p>

    @include('partials.katalog', [
        'items'  => $items,
        'action' => route('penjualan.store'),
        'submit' => 'Beli',
    ])
@endsection
