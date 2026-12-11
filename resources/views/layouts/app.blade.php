<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Bake Your Own')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/erp.css') }}">
</head>
<body>
@php
    $is = fn (...$p) => request()->routeIs(...$p) ? 'active' : '';

    // idrole: 1 = staff, 2 = admin, 3 = customer, 4 = kasir
    $role = session('user_role');

    // item menu Master Data yang boleh dilihat role ini: [label, role yang boleh]
    $master = collect([
        'satuan' => ['Satuan', [1, 2]],
        'vendor' => ['Vendor', [1, 2]],
        'barang' => ['Barang', [1, 2, 3]],
        'role'   => ['Role', [2]],
        'user'   => ['User', [2]],
    ])->filter(fn ($m) => in_array($role, $m[1]));
@endphp

<header class="topbar">
    <span class="brand">Bake Your Own</span>

    {{-- Menu tampil sesuai role (session user_role) --}}
    <nav class="nav">
        @if ($master->isNotEmpty())
            <div class="nav-item has-menu">
                <button type="button" class="nav-link {{ $is('satuan.*', 'vendor.*', 'barang.*', 'role.*', 'user.*') }}">Master Data</button>
                <div class="menu">
                    @foreach ($master as $menu => $m)
                        <a class="{{ $is($menu . '.*') }}" href="{{ route($menu . '.index') }}">{{ $m[0] }}</a>
                    @endforeach
                </div>
            </div>
        @endif
        @if (in_array($role, [2]))
            <div class="nav-item"><a class="nav-link {{ $is('marginpenjualan.*') }}" href="{{ route('marginpenjualan.index') }}">Margin Penjualan</a></div>
        @endif
        @if (in_array($role, [2, 3, 4]))
            <div class="nav-item"><a class="nav-link {{ $is('penjualan.*') }}" href="{{ route('penjualan.index') }}">{{ $role == 3 ? 'Pembelian Saya' : 'Penjualan' }}</a></div>
        @endif
        @if (in_array($role, [1, 2]))
            <div class="nav-item"><a class="nav-link {{ $is('pengadaan.*') }}" href="{{ route('pengadaan.index') }}">Pengadaan</a></div>
        @endif
        @if (in_array($role, [1, 2]))
            <div class="nav-item"><a class="nav-link {{ $is('penerimaan.*') }}" href="{{ route('penerimaan.index') }}">Penerimaan</a></div>
        @endif
        @if (in_array($role, [1, 2, 4]))
            <div class="nav-item"><a class="nav-link {{ $is('kartustok.*') }}" href="{{ route('kartustok.index') }}">Kartu Stok</a></div>
        @endif
    </nav>

    <div class="who">
        <span>{{ session('auth.username') }} ({{ session('auth.nama_role') }})</span>
        <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit">Logout</button></form>
    </div>
</header>

<main class="page">
    @if (session('success'))
        <div class="flash">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="flash error">{{ $errors->first() }}</div>
    @endif

    @yield('content')
</main>
</body>
</html>
