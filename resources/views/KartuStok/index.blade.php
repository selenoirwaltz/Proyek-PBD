@extends('layouts.app')

@section('title', 'Kartu Stok')

@section('content')
    @include('partials.list', [
        'title'     => 'Kartu Stok',
        'routeBase' => 'kartustok',
        'canCreate'   => in_array(session('user_role'), [1, 2, 4]),
        'canEdit'   => false,
        'columns'   => [
            ['key' => 'Kode', 'label' => 'No.'],
            ['key' => 'Jenis', 'label' => 'Jenis'],
            ['key' => 'Barang Masuk', 'label' => 'Barang Masuk'],
            ['key' => 'Barang Keluar', 'label' => 'Barang Keluar'],
            ['key' => 'Stok', 'label' => 'Stok'],
            ['key' => 'Tanggal', 'label' => 'Tanggal'],
            ['key' => 'Kode Transaksi', 'label' => 'Kode Transaksi'],
            ['key' => 'Kode Barang', 'label' => 'Kode Barang'],
        ],
    ])

    @php
        // nomor halaman yang ditampilkan: 2 di kiri dan kanan halaman aktif
        $dari   = max(1, $halaman - 2);
        $sampai = min($totalHalaman, $halaman + 2);
        $awal   = $total > 0 ? ($halaman - 1) * $perHalaman + 1 : 0;
        $akhir  = min($total, $halaman * $perHalaman);
    @endphp

    <style>
        .halaman { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px; margin-top: 14px; }
        .halaman-nav { display: flex; flex-wrap: wrap; align-items: center; gap: 6px; }
        .halaman-nav a, .halaman-nav span { min-width: 34px; padding: 6px 10px; text-align: center; border-radius: 8px;
            border: 1px solid var(--line); background: var(--surface); color: var(--ink); text-decoration: none; }
        .halaman-nav a:hover { background: var(--tint); }
        .halaman-nav .aktif { background: var(--brand); border-color: var(--brand); color: #fff; font-weight: 600; }
        .halaman-nav .mati { color: var(--soft); background: transparent; }
    </style>

    <div class="halaman">
        <span class="muted">Menampilkan {{ $awal }}-{{ $akhir }} dari {{ $total }} data</span>

        @if ($totalHalaman > 1)
            <div class="halaman-nav">
                @if ($halaman > 1)
                    <a href="{{ route('kartustok.index', ['page' => $halaman - 1]) }}">&laquo; Sebelumnya</a>
                @else
                    <span class="mati">&laquo; Sebelumnya</span>
                @endif

                @if ($dari > 1)
                    <a href="{{ route('kartustok.index', ['page' => 1]) }}">1</a>
                    @if ($dari > 2) <span class="mati">...</span> @endif
                @endif

                @for ($i = $dari; $i <= $sampai; $i++)
                    @if ($i == $halaman)
                        <span class="aktif">{{ $i }}</span>
                    @else
                        <a href="{{ route('kartustok.index', ['page' => $i]) }}">{{ $i }}</a>
                    @endif
                @endfor

                @if ($sampai < $totalHalaman)
                    @if ($sampai < $totalHalaman - 1) <span class="mati">...</span> @endif
                    <a href="{{ route('kartustok.index', ['page' => $totalHalaman]) }}">{{ $totalHalaman }}</a>
                @endif

                @if ($halaman < $totalHalaman)
                    <a href="{{ route('kartustok.index', ['page' => $halaman + 1]) }}">Berikutnya &raquo;</a>
                @else
                    <span class="mati">Berikutnya &raquo;</span>
                @endif
            </div>
        @endif
    </div>
@endsection
