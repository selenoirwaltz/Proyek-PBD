@extends('layouts.app')

@section('title', 'Pengadaan')

@section('content')
    @include('partials.list', [
        'title'     => 'Pengadaan',
        'routeBase' => 'pengadaan',
        'createLabel' => 'Tambah Pengadaan',
        'canCreate'   => in_array(session('user_role'), [1, 2]),
        'canEdit'   => false,
        'detail'    => true,
        'columns'   => [
            ['key' => 'No.', 'label' => 'No.'],
            ['key' => 'Waktu', 'label' => 'Waktu'],
            ['key' => 'Kode Pengguna', 'label' => 'Kode Pengguna'],
            ['key' => 'Status Pengadaan', 'label' => 'Status Pengadaan'],
            ['key' => 'Kode Vendor', 'label' => 'Kode Vendor'],
            ['key' => 'Total Pengadaan', 'label' => 'Total Pengadaan', 'type' => 'money'],
            ['key' => 'Pajak', 'label' => 'Pajak'],
            ['key' => 'Total Pajak', 'label' => 'Total Pajak', 'type' => 'money'],
        ],
    ])
@endsection
