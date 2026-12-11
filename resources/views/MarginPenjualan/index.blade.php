@extends('layouts.app')

@section('title', 'Margin Penjualan')

@section('content')
    @include('partials.list', [
        'title'       => 'Margin Penjualan',
        'routeBase'   => 'marginpenjualan',
        'createLabel' => 'Tambah Margin',
        'canCreate'   => in_array(session('user_role'), [2]),
        'canEdit'     => in_array(session('user_role'), [2]),
        'detail'      => false,
        'columns'     => [
            ['key' => 'No.', 'label' => 'No.'],
            ['key' => 'Dibuat', 'label' => 'Dibuat'],
            ['key' => 'Persentase', 'label' => 'Persentase'],
            ['key' => 'Status Margin', 'label' => 'Status Margin'],
            ['key' => 'Kode Pengguna', 'label' => 'Kode Pengguna'],
        ],
    ])
@endsection
