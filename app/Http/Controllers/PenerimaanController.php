<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenerimaanController extends Controller
{
    public function index()
    {
        $data = DB::SELECT('SELECT * FROM v_penerimaan');
        return view('penerimaan.index', compact('data'));
    }

    public function create()
    {
        $pengadaan = DB::select('SELECT * FROM v_dropdownpenerimaan');
        return view('penerimaan.create', compact('pengadaan'));
    }

    public function store(Request $request)
    {
        $request->validate(['idpengadaan' => 'required|integer']);

        try {
            $id = DB::transaction(function () use ($request) {
                DB::statement('CALL sp_insert_penerimaan (?, ?)', [$request->idpengadaan, session('auth.iduser')]);
                return DB::selectOne('SELECT LAST_INSERT_ID() AS id')->id;
            });
        } catch (\Throwable $e) {
            return back()->withInput()->withErrors(['idpengadaan' => $this->pesanDb($e)]);
        }

        return redirect()->route('penerimaan.show', $id)->with('success', 'Penerimaan dibuat, silakan isi barang yang diterima');
    }

    public function show(string $id)
    {
        $rows = DB::select('SELECT * FROM v_detailpenerimaan WHERE idpenerimaan = ? ORDER BY iddetail_penerimaan', [$id]);
        abort_if(empty($rows), 404);

        $p = $rows[0];
        $detail = array_values(array_filter($rows, fn ($r) => !is_null($r->iddetail_penerimaan)));

        $sisa = DB::select('SELECT * FROM v_sisapenerimaan WHERE idpengadaan = ?', [$p->idpengadaan]);

        return view('penerimaan.show', compact('p', 'detail', 'sisa'));
    }

    public function tambahDetail(Request $request, string $id)
    {
        $request->validate([
            'idbarang' => 'required|integer',
            'jumlah'   => 'required|integer|min:1',
        ]);

        try {
            DB::statement('CALL sp_insert_detail_penerimaan (?, ?, ?)', [$id, $request->idbarang, $request->jumlah]);
        } catch (\Throwable $e) {
            return back()->withInput()->withErrors(['jumlah' => $this->pesanDb($e)]);
        }

        return back()->with('success', 'Barang diterima dan stok bertambah');
    }
}
