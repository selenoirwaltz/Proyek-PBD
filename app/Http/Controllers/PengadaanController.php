<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PengadaanController extends Controller
{
    public function index()
    {
        $data = DB::SELECT('SELECT * FROM v_pengadaan');
        return view('pengadaan.index', compact('data'));
    }

    public function create()
    {
        $vendors = DB::select('SELECT * FROM v_dropdownpengadaan');
        return view('pengadaan.create', compact('vendors'));
    }

    public function store(Request $request)
    {
        $request->validate(['idvendor' => 'required|integer']);

        try {
            $id = DB::transaction(function () use ($request) {
                DB::statement('CALL sp_insert_pengadaan (?, ?)', [session('auth.iduser'), $request->idvendor]);
                return DB::selectOne('SELECT LAST_INSERT_ID() AS id')->id;
            });
        } catch (\Throwable $e) {
            return back()->withInput()->withErrors(['idvendor' => $this->pesanDb($e)]);
        }

        return redirect()->route('pengadaan.show', $id)->with('success', 'Pengadaan dibuat, silakan tambah barang');
    }

    public function show(string $id)
    {
        $rows = DB::select('SELECT * FROM v_detail_pengadaan WHERE idpengadaan = ? ORDER BY iddetail_pengadaan',[$id]);
        abort_if(empty($rows), 404);

        $p = $rows[0];
        $detail = array_values(array_filter($rows, fn ($r) => !is_null($r->iddetail_pengadaan)));
        $barang = DB::select('SELECT * FROM v_barang_aktif');
        $adaPenerimaan = (bool) DB::selectOne('SELECT 1 AS x FROM penerimaan WHERE idpengadaan = ? LIMIT 1', [$id]);

        return view('pengadaan.show', compact('p', 'detail', 'barang', 'adaPenerimaan'));
    }

    public function tambahDetail(Request $request, string $id)
    {
        $request->validate([
            'idbarang' => 'required|integer',
            'jumlah'   => 'required|integer|min:1',
        ]);

        try {
            $hasil = DB::select('CALL sp_insert_detail_pengadaan (?, ?, ?)', [$id, $request->idbarang, $request->jumlah]);
        } catch (\Throwable $e) {
            return back()->withInput()->withErrors(['jumlah' => $this->pesanDb($e)]);
        }

        if ($hasil[0]->pesan != 'OK') {
            return back()->withInput()->withErrors(['jumlah' => $hasil[0]->pesan]);
        }

        return back()->with('success', 'Barang ditambahkan ke pengadaan');
    }

    public function ubahStatus(Request $request, string $id)
    {
        $request->validate(['status' => 'required|in:B']);

        try {
            $hasil = DB::select('CALL sp_update_status_pengadaan (?, ?)', [$id, $request->status]);
        } catch (\Throwable $e) {
            return back()->withErrors(['status' => $this->pesanDb($e)]);
        }

        if ($hasil[0]->pesan != 'OK') {
            return back()->withErrors(['status' => $hasil[0]->pesan]);
        }

        return back()->with('success', 'Status pengadaan diubah menjadi Batal');
    }
}
