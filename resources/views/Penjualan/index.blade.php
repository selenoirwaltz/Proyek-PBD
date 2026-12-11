@extends('layouts.app')

@section('title', 'Penjualan')

@section('content')
    @include('partials.list', [
        'title'     => 'Penjualan',
        'routeBase' => 'penjualan',
        'createLabel' => 'Tambah Penjualan',
        'canCreate'   => in_array(session('user_role'), [2, 4]),
        'canEdit'   => false,
        'detail'    => true,
        'columns'   => [
            ['key' => 'No.', 'label' => 'No.'],
            ['key' => 'Dibuat', 'label' => 'Dibuat'],
            ['key' => 'Total', 'label' => 'Total', 'type' => 'money'],
            ['key' => 'Pajak', 'label' => 'Pajak'],
            ['key' => 'Total Pajak', 'label' => 'Total Pajak', 'type' => 'money'],
            ['key' => 'Kode Pengguna', 'label' => 'Kode Pengguna'],
            ['key' => 'Kode Margin', 'label' => 'Kode Margin'],
        ],
    ])
@endsection
