<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VendorController extends Controller
{
    public function index()
    {
        $data = DB::SELECT('SELECT * FROM v_vendor');
        return view('vendor.index', compact('data'));
    }

    public function create()
    {
        return view('vendor.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_vendor' => 'required|string|max:100',
            'badan_hukum' => 'required|in:a,b,c',
            'status'      => 'required|in:0,1',
        ]);

        try {
            DB::statement('CALL sp_insertvendor (?, ?, ?)', [$request->nama_vendor, $request->badan_hukum, $request->status]);
        } catch (\Throwable $e) {
            return back()->withInput()->withErrors(['nama_vendor' => $this->pesanDb($e)]);
        }

        return redirect()->route('vendor.index')->with('success', 'Data vendor berhasil ditambahkan');
    }

    public function edit(string $id)
    {
        $d = DB::selectOne('SELECT * FROM vendor WHERE idvendor = ?', [$id]);
        abort_if(!$d, 404);
        return view('vendor.edit', compact('d'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_vendor' => 'required|string|max:100',
            'badan_hukum' => 'required|in:a,b,c',
            'status'      => 'required|in:0,1',
        ]);

        try {
            DB::statement('CALL sp_updatevendor (?, ?, ?, ?)', [$id, $request->nama_vendor, $request->badan_hukum, $request->status]);
        } catch (\Throwable $e) {
            return back()->withInput()->withErrors(['nama_vendor' => $this->pesanDb($e)]);
        }

        return redirect()->route('vendor.index')->with('success', 'Data vendor berhasil diubah');
    }

    public function destroy(string $id)
    {
        try {
            $hasil = DB::select('CALL sp_deletevendor (?)', [$id]);
        } catch (\Throwable $e) {
            return back()->withErrors(['db' => $this->pesanDb($e)]);
        }

        if ($hasil[0]->pesan != 'OK') {
            return back()->withErrors(['db' => $hasil[0]->pesan]);
        }

        return redirect()->route('vendor.index')->with('success', 'Data vendor berhasil dihapus');
    }
}
