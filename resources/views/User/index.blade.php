@extends('layouts.app')

@section('title', 'Tabel User')

@section('content')
    @include('partials.list', [
        'title'       => 'Tabel User',
        'routeBase'   => 'user',
        'createLabel' => 'Tambah User',
        'canCreate'   => in_array(session('user_role'), [2]),
        'canEdit'     => in_array(session('user_role'), [2]),
        'detail'      => false,
        'columns'     => [
            ['key' => 'Kode Pengguna', 'label' => 'Kode Pengguna'],
            ['key' => 'Nama Pengguna', 'label' => 'Nama Pengguna'],
            ['key' => 'Kata Sandi', 'label' => 'Kata Sandi', 'type' => 'mask'],
            ['key' => 'Kode Role', 'label' => 'Kode Role'],
        ],
    ])
@endsection
