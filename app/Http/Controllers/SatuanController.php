<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SatuanController extends Controller
{
    public function index()
    {
        $data = DB::SELECT('SELECT * FROM v_satuan');
        return view('satuan.index', compact('data'));
    }

    public function create()
    {
        return view('satuan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_satuan' => 'required|string|max:45',
            'status'      => 'required|in:0,1',
        ]);

        try {
            DB::statement('CALL sp_insertsatuan (?, ?)', [$request->nama_satuan, $request->status]);
        } catch (\Throwable $e) {
            return back()->withInput()->withErrors(['nama_satuan' => $this->pesanDb($e)]);
        }

        return redirect()->route('satuan.index')->with('success', 'Satuan berhasil ditambahkan');
    }

    public function edit(string $id)
    {
        $d = DB::selectOne('SELECT * FROM satuan WHERE idsatuan = ?', [$id]);
        abort_if(!$d, 404);
        return view('satuan.edit', compact('d'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_satuan' => 'required|string|max:45',
            'status'      => 'required|in:0,1',
        ]);

        try {
            DB::statement('CALL sp_updatesatuan (?, ?, ?)', [$id, $request->nama_satuan, $request->status]);
        } catch (\Throwable $e) {
            return back()->withInput()->withErrors(['nama_satuan' => $this->pesanDb($e)]);
        }

        return redirect()->route('satuan.index')->with('success', 'Satuan berhasil diubah');
    }

    public function destroy(string $id)
    {
        try {
            $hasil = DB::select('CALL sp_deletesatuan (?)', [$id]);
        } catch (\Throwable $e) {
            return back()->withErrors(['db' => $this->pesanDb($e)]);
        }

        if ($hasil[0]->pesan != 'OK') {
            return back()->withErrors(['db' => $hasil[0]->pesan]);
        }

        return redirect()->route('satuan.index')->with('success', 'Satuan berhasil dihapus');
    }
}
