<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RoleController extends Controller
{
    public function index()
    {
        $data = DB::SELECT('SELECT * FROM v_role');
        return view('role.index', compact('data'));
    }

    public function create()
    {
        return view('role.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_role' => 'required|string|max:100',
        ]);

        try {
            DB::statement('CALL sp_insertrole (?)', [$request->nama_role]);
        } catch (\Throwable $e) {
            return back()->withInput()->withErrors(['nama_role' => $this->pesanDb($e)]);
        }

        return redirect()->route('role.index')->with('success', 'Role berhasil ditambahkan');
    }

    public function edit(string $id)
    {
        $d = DB::selectOne('SELECT * FROM role WHERE idrole = ?', [$id]);
        abort_if(!$d, 404);
        return view('role.edit', compact('d'));
    }


    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_role' => 'required|string|max:100',
        ]);

        try {
            DB::statement('CALL sp_updaterole (?, ?)', [$id, $request->nama_role]);
        } catch (\Throwable $e) {
            return back()->withInput()->withErrors(['nama_role' => $this->pesanDb($e)]);
        }

        return redirect()->route('role.index')->with('success', 'Role berhasil diubah');
    }

    public function destroy(string $id)
    {
        try {
            $hasil = DB::select('CALL sp_deleterole (?)', [$id]);
        } catch (\Throwable $e) {
            return back()->withErrors(['db' => $this->pesanDb($e)]);
        }

        if ($hasil[0]->pesan != 'OK') {
            return back()->withErrors(['db' => $hasil[0]->pesan]);
        }

        return redirect()->route('role.index')->with('success', 'Role berhasil dihapus');
    }
}
