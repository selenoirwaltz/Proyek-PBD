<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index()
    {
        $data = DB::SELECT('SELECT * FROM v_user');
        return view('user.index', compact('data'));
    }

    public function create()
    {
        $roles = DB::select('SELECT idrole, nama_role FROM role');
        return view('user.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:45',
            'password' => 'required|string|min:6|max:100|confirmed',
            'idrole'   => 'required|integer|exists:role,idrole',
        ]);

        if (DB::selectOne('SELECT 1 AS x FROM user WHERE username = ?', [$request->username])) {
            return back()->withInput($request->only('username', 'idrole'))->withErrors(['username' => 'Username sudah dipakai.']);
        }

        try {
            DB::statement('CALL sp_insertuser (?, ?, ?)', [
                $request->username,
                Hash::make($request->password),
                $request->idrole,
            ]);
        } catch (\Throwable $e) {
            return back()->withInput($request->only('username', 'idrole'))->withErrors(['username' => $this->pesanDb($e)]);
        }

        return redirect()->route('user.index')->with('success', 'User berhasil ditambahkan');
    }

    public function edit(string $id)
    {
        $d = DB::selectOne('SELECT iduser, username, idrole FROM user WHERE iduser = ?', [$id]);
        abort_if(!$d, 404);
        $roles = DB::select('SELECT idrole, nama_role FROM role');
        return view('user.edit', compact('d', 'roles'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'username' => 'required|string|max:45',
            'password' => 'nullable|string|min:6|max:100|confirmed',
            'idrole'   => 'required|integer|exists:role,idrole',
        ]);

        if (DB::selectOne('SELECT 1 AS x FROM user WHERE username = ? AND iduser <> ?', [$request->username, $id])) {
            return back()->withInput($request->only('username', 'idrole'))->withErrors(['username' => 'Username sudah dipakai.']);
        }

        // admin tidak boleh menurunkan role akunnya sendiri (nanti terkunci dari menu admin)
        if ((int) $id === (int) session('auth.iduser') && (int) $request->idrole !== 2) {
            return back()->withInput($request->only('username', 'idrole'))->withErrors(['idrole' => 'Role akun yang sedang dipakai tidak boleh diubah.']);
        }

        try {
            DB::statement('CALL sp_updateuser (?, ?, ?, ?)', [
                $id,
                $request->username,
                $request->filled('password') ? Hash::make($request->password) : null,
                $request->idrole,
            ]);
        } catch (\Throwable $e) {
            return back()->withInput($request->only('username', 'idrole'))->withErrors(['username' => $this->pesanDb($e)]);
        }

        return redirect()->route('user.index')->with('success', 'User berhasil diubah');
    }

    public function destroy(string $id)
    {
        if ((int) $id === (int) session('auth.iduser')) {
            return back()->withErrors(['db' => 'Akun yang sedang dipakai tidak bisa dihapus.']);
        }

        try {
            $hasil = DB::select('CALL sp_deleteuser (?)', [$id]);
        } catch (\Throwable $e) {
            return back()->withErrors(['db' => $this->pesanDb($e)]);
        }

        if ($hasil[0]->pesan != 'OK') {
            return back()->withErrors(['db' => $hasil[0]->pesan]);
        }

        return redirect()->route('user.index')->with('success', 'User berhasil dihapus');
    }
}
