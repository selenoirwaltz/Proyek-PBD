@extends('layouts.app')

@section('title', 'Tabel Satuan')

@section('content')
    @include('partials.list', [
        'title'       => 'Tabel Satuan',
        'routeBase'   => 'satuan',
        'createLabel' => 'Tambah Satuan',
        'canCreate'   => in_array(session('user_role'), [2]),
        'canEdit'     => in_array(session('user_role'), [2]),
        'detail'      => false,
        'columns'     => [
            ['key' => 'No.', 'label' => 'No.'],
            ['key' => 'Satuan', 'label' => 'Satuan'],
            ['key' => 'Status Satuan', 'label' => 'Status Satuan'],
        ],
    ])
@endsection
