<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KartuStokController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'page' => 'nullable|integer|min:1',
        ]);

        $perHalaman = 10;

        $total        = DB::selectOne('SELECT COUNT(*) AS total FROM v_kartustok')->total;
        $totalHalaman = max(1, (int) ceil($total / $perHalaman));

        $halaman = min(max(1, (int) $request->query('page', 1)), $totalHalaman);
        $offset  = ($halaman - 1) * $perHalaman;

        $data = DB::select("SELECT * FROM v_kartustok LIMIT $perHalaman OFFSET $offset");

        return view('kartustok.index', compact('data', 'total', 'halaman', 'totalHalaman', 'perHalaman'));
    }
}
