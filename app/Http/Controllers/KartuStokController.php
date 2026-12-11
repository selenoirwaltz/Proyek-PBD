<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KartuStokController extends Controller
{
    public function index(){
        $data=DB::SELECT('SELECT * FROM v_kartustok');
        return view('kartustok.index', compact('data'));
    }
}
