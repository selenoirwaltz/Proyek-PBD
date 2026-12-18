<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BarangController extends Controller
{
    public function index()
    {
        if (session('user_role') == 3) {
            $items = DB::select('SELECT * FROM v_katalog');
            return view('barang.katalog', compact('items'));
        }

        $data = DB::select('SELECT * FROM v_barang');
        return view('barang.index', compact('data'));
    }

    public function create()
    {
        $s = DB::select('SELECT * FROM satuan WHERE status = 1');
        return view('barang.create', compact('s'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'jenis'    => 'required|in:a,b,c',
            'nama'     => 'required|string|max:45',
            'idsatuan' => 'required|integer',
            'harga'    => 'required|integer|min:0',
        ]);

        DB::statement('CALL sp_insertbarang (?, ?, ?, ?, ?)', [
            $request->jenis,
            $request->nama,
            $request->idsatuan,
            1,
            $request->harga,
        ]);

        return redirect()->route('barang.index')->with('success', 'Data Berhasil Ditambahkan');
    }

    public function edit(string $id)
    {
        $b = DB::selectOne('SELECT * FROM barang WHERE idbarang = ?', [$id]);
        abort_if(!$b, 404);
        $s = DB::select('SELECT * FROM satuan WHERE status = 1');
        return view('barang.edit', compact('b', 's'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'jenis'    => 'required|in:a,b,c',
            'nama'     => 'required|string|max:45',
            'idsatuan' => 'required|integer',
            'harga'    => 'required|integer|min:0',
            'status'   => 'required|in:0,1',
        ]);

        DB::statement('CALL sp_updatebarang (?, ?, ?, ?, ?, ?)', [
            $id,
            $request->jenis,
            $request->nama,
            $request->idsatuan,
            $request->status,
            $request->harga,
        ]);

        return redirect()->route('barang.index')->with('success', 'Data Berhasil Diedit');
    }

    public function destroy(string $id)
    {
        $hasil = DB::select('CALL sp_deletebarang (?)', [$id]);

        if ($hasil[0]->pesan != 'OK') {
            return back()->withErrors(['db' => $hasil[0]->pesan]);
        }

        return redirect()->route('barang.index')->with('success', 'Data Berhasil Dihapus');
    }
}
