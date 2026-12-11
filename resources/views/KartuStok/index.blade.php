@extends('layouts.app')

@section('title', 'Kartu Stok')

@section('content')
    @include('partials.list', [
        'title'     => 'Kartu Stok',
        'routeBase' => 'kartustok',
        'canCreate'   => in_array(session('user_role'), [1, 2, 4]),
        'canEdit'   => false,
        'columns'   => [
            ['key' => 'Kode', 'label' => 'No.'],
            ['key' => 'Jenis', 'label' => 'Jenis'],
            ['key' => 'Barang Masuk', 'label' => 'Barang Masuk'],
            ['key' => 'Barang Keluar', 'label' => 'Barang Keluar'],
            ['key' => 'Stok', 'label' => 'Stok'],
            ['key' => 'Tanggal', 'label' => 'Tanggal'],
            ['key' => 'Kode Transaksi', 'label' => 'Kode Transaksi'],
            ['key' => 'Kode Barang', 'label' => 'Kode Barang'],
        ],
    ])
@endsection
