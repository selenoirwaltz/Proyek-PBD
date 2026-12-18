<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MarginPenjualanController extends Controller
{
    public function index()
    {
        $data = DB::SELECT('SELECT * FROM v_marginpenjualan');
        return view('marginpenjualan.index', compact('data'));
    }

    public function create()
    {
        return view('marginpenjualan.create');
    }

    public function store(Request $request)
    {
        $request->validate($this->aturan());

        try {
            DB::statement('CALL sp_insertmargin (?, ?, ?)', [
                $request->persen,
                $request->status,
                session('auth.iduser'),
            ]);
        } catch (\Throwable $e) {
            return back()->withInput()->withErrors(['persen' => $this->pesanDb($e)]);
        }

        return redirect()->route('marginpenjualan.index')->with('success', 'Margin penjualan berhasil ditambahkan');
    }

    public function edit(string $id)
    {
        $d = DB::selectOne('SELECT * FROM margin_penjualan WHERE idmargin_penjualan = ?', [$id]);
        abort_if(!$d, 404);
        return view('marginpenjualan.edit', compact('d'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate($this->aturan());

        try {
            DB::statement('CALL sp_updatemargin (?, ?, ?)', [$id, $request->persen, $request->status]);
        } catch (\Throwable $e) {
            return back()->withInput()->withErrors(['persen' => $this->pesanDb($e)]);
        }

        return redirect()->route('marginpenjualan.index')->with('success', 'Margin penjualan berhasil diubah');
    }

    public function destroy(string $id)
    {
        try {
            $hasil = DB::select('CALL sp_deletemargin (?)', [$id]);
        } catch (\Throwable $e) {
            return back()->withErrors(['db' => $this->pesanDb($e)]);
        }

        if ($hasil[0]->pesan != 'OK') {
            return back()->withErrors(['db' => $hasil[0]->pesan]);
        }

        return redirect()->route('marginpenjualan.index')->with('success', 'Margin penjualan berhasil dihapus');
    }

    private function aturan(): array
    {
        return [
            'persen' => ['required', 'numeric', 'min:0', 'max:100', function ($attr, $value, $fail) {
                if ($value > 0 && $value < 1) {
                    $fail('Isi persen dengan angka utuh, misalnya 10 untuk 10%.');
                }
            }],
            'status' => 'required|in:0,1',
        ];
    }
}
