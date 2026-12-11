@extends('layouts.app')

@section('title', 'Penerimaan')

@section('content')
    @include('partials.list', [
        'title'     => 'Penerimaan',
        'routeBase' => 'penerimaan',
        'createLabel' => 'Tambah Penerimaan',
        'canCreate'   => in_array(session('user_role'), [1, 2]),
        'canEdit'   => false,
        'detail'    => true,
        'columns'   => [
            ['key' => 'No.', 'label' => 'No.'],
            ['key' => 'Dibuat', 'label' => 'Dibuat'],
            ['key' => 'Status Penerimaan', 'label' => 'Status Penerimaan'],
            ['key' => 'Kode Pengadaan', 'label' => 'Kode Pengadaan'],
            ['key' => 'Kode Pengguna', 'label' => 'Kode Pengguna'],
        ],
    ])
@endsection
