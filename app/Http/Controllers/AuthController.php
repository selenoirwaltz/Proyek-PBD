<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // id role untuk pendaftar baru (tabel role: 3 = customer)
    private const ROLE_DEFAULT = 3;

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:45',
            'password' => 'required|string',
        ]);

        $u = DB::selectOne(
            'SELECT u.iduser, u.username, u.password, u.idrole, r.nama_role
             FROM user u LEFT JOIN role r ON r.idrole = u.idrole
             WHERE u.username = ? LIMIT 1',
            [$request->username]
        );

        $ok = false;
        if ($u) {
            $isHash = str_starts_with($u->password, '$2y$');
            if ($isHash) {
                $ok = Hash::check($request->password, $u->password);
            } else {
                // password lama masih teks biasa: cocokkan, lalu otomatis di-hash
                $ok = hash_equals((string) $u->password, (string) $request->password);
                if ($ok) {
                    DB::update('UPDATE user SET password = ? WHERE iduser = ?', [Hash::make($request->password), $u->iduser]);
                }
            }
        }

        if (!$ok) {
            return back()->withInput($request->only('username'))
                ->withErrors(['username' => 'Username atau password salah.']);
        }

        $request->session()->regenerate();
        $request->session()->put('auth', [
            'iduser'    => $u->iduser,
            'username'  => $u->username,
            'nama_role' => $u->nama_role,   // hanya untuk ditampilkan di navbar
        ]);
        // cara akses ikut materi: simpan idrole di session, dicek middleware CheckRole
        session(['user_role' => $u->idrole]);

        return redirect()->intended($this->halamanAwal($u->idrole));
    }

    // halaman pertama setelah login: kasir -> penjualan, staff -> pengadaan, lainnya -> barang
    private function halamanAwal($idrole): string
    {
        return match ((int) $idrole) {
            4       => route('penjualan.index'),
            1       => route('pengadaan.index'),
            default => route('barang.index'),
        };
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:45',
            'password' => 'required|string|min:6|max:100|confirmed',
        ]);

        if (DB::selectOne('SELECT 1 AS x FROM user WHERE username = ?', [$request->username])) {
            return back()->withInput($request->only('username'))
                ->withErrors(['username' => 'Username sudah dipakai.']);
        }

        DB::statement('CALL sp_insertuser (?, ?, ?)', [
            $request->username,
            Hash::make($request->password),
            self::ROLE_DEFAULT,
        ]);

        return redirect()->route('login')->with('success', 'Akun berhasil dibuat, silakan login.');
    }

    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
