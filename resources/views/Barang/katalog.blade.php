@extends('layouts.app')

@section('title', 'Barang')

@section('content')
    <div class="page-head">
        <h1 class="page-title">Barang</h1>
    </div>
    <p class="muted hint">Isi jumlah pada barang yang ingin dibeli, lalu tekan Beli.</p>

    @include('partials.katalog', [
        'items'  => $items,
        'action' => route('penjualan.store'),
        'submit' => 'Beli',
    ])
@endsection
