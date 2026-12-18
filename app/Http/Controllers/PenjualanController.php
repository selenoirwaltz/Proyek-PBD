<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenjualanController extends Controller
{
    public function index()
    {
        if (session('user_role') == 3) {
            $data = DB::select('SELECT * FROM v_penjualan WHERE `Kode Pengguna` = ?', [session('auth.iduser')]);
        } else {
            $data = DB::select('SELECT * FROM v_penjualan');
        }
        return view('penjualan.index', compact('data'));
    }

    public function create()
    {
        $items = DB::select('SELECT * FROM v_katalog');
        return view('penjualan.create', compact('items'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'qty'   => 'required|array',
            'qty.*' => 'nullable|integer|min:0',
        ]);

        $items = collect($request->qty)
            ->map(fn ($q) => (int) $q)
            ->filter(fn ($q) => $q > 0);

        if ($items->isEmpty()) {
            return back()->withInput()->withErrors(['qty' => 'Isi jumlah minimal satu barang.']);
        }

        try {
            DB::beginTransaction();

            $hasil = DB::select('CALL sp_insert_penjualan (?)', [session('auth.iduser')]);
            if ($hasil[0]->pesan != 'OK') {
                DB::rollBack();
                return back()->withInput()->withErrors(['qty' => $hasil[0]->pesan]);
            }
            $id = DB::selectOne('SELECT LAST_INSERT_ID() AS id')->id;

            foreach ($items as $idbarang => $jumlah) {
                $hasil = DB::select('CALL sp_insert_detail_penjualan (?, ?, ?)', [$id, (int) $idbarang, $jumlah]);
                if ($hasil[0]->pesan != 'OK') {
                    DB::rollBack();
                    return back()->withInput()->withErrors(['qty' => $hasil[0]->pesan]);
                }
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withInput()->withErrors(['qty' => $this->pesanDb($e)]);
        }

        return redirect()->route('penjualan.show', $id)->with('success', 'Transaksi berhasil dibuat');
    }

    public function show(string $id)
    {
        $rows = DB::select('SELECT * FROM v_detail_penjualan WHERE idpenjualan = ? ORDER BY iddetail_penjualan',[$id]);
        abort_if(empty($rows), 404);

        $p = $rows[0];

        if (session('user_role') == 3 && (int) $p->iduser !== (int) session('auth.iduser')) {
            abort(403, 'Ini bukan transaksi Anda.');
        }

        $detail = array_values(array_filter($rows, fn ($r) => !is_null($r->iddetail_penjualan)));
        $items = in_array(session('user_role'), [2, 4]) ? DB::select('SELECT * FROM v_katalog') : [];

        return view('penjualan.show', compact('p', 'detail', 'items'));
    }

    public function tambahDetail(Request $request, string $id)
    {
        $request->validate([
            'idbarang' => 'required|integer',
            'jumlah'   => 'required|integer|min:1',
        ]);

        try {
            $hasil = DB::select('CALL sp_insert_detail_penjualan (?, ?, ?)', [$id, $request->idbarang, $request->jumlah]);
        } catch (\Throwable $e) {
            return back()->withInput()->withErrors(['jumlah' => $this->pesanDb($e)]);
        }

        if ($hasil[0]->pesan != 'OK') {
            return back()->withInput()->withErrors(['jumlah' => $hasil[0]->pesan]);
        }

        return back()->with('success', 'Barang ditambahkan ke transaksi');
    }
}
