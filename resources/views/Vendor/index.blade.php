@extends('layouts.app')

@section('title', 'Tabel Vendor')

@section('content')
    @include('partials.list', [
        'title'       => 'Tabel Vendor',
        'routeBase'   => 'vendor',
        'createLabel' => 'Tambah Vendor',
        'canCreate'   => in_array(session('user_role'), [2]),
        'canEdit'     => in_array(session('user_role'), [2]),
        'detail'      => false,
        'columns'     => [
            ['key' => 'No.', 'label' => 'No.'],
            ['key' => 'Vendor', 'label' => 'Vendor'],
            ['key' => 'Jenis Badan Hukum', 'label' => 'Jenis Badan Hukum'],
            ['key' => 'Status Vendor', 'label' => 'Status Vendor'],
        ],
    ])
@endsection
