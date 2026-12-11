@extends('layouts.app')

@section('title', 'Tabel Role')

@section('content')
    @include('partials.list', [
        'title'       => 'Tabel Role',
        'routeBase'   => 'role',
        'createLabel' => 'Tambah Role',
        'canCreate'   => in_array(session('user_role'), [2]),
        'canEdit'     => in_array(session('user_role'), [2]),
        'detail'      => false,
        'columns'     => [
            ['key' => 'No.', 'label' => 'No.'],
            ['key' => 'Role', 'label' => 'Role'],
        ],
    ])
@endsection
