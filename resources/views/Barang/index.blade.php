@extends('layouts.app')

@section('title', 'Tabel Barang')

@section('content')
    @include('partials.list', [
        'title'     => 'Tabel Barang',
        'routeBase' => 'barang',
        'createLabel' => 'Tambah Barang',
        'canCreate'   => in_array(session('user_role'), [2]),
        'canEdit'   => in_array(session('user_role'), [2]),
        'detail'    => false,
        'columns'   => [
            ['key' => 'No.', 'label' => 'No.'],
            ['key' => 'Produk', 'label' => 'Produk'],
            ['key' => 'Jenis Produk', 'label' => 'Jenis Produk'],
            ['key' => 'Kode Satuan', 'label' => 'Kode Satuan'],
            ['key' => 'Status Produk', 'label' => 'Status Produk'],
            ['key' => 'Harga Produk', 'label' => 'Harga Produk', 'type' => 'money'],
        ],
    ])
@endsection
