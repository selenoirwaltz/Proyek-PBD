<?php

namespace App\Http\Controllers;

use Illuminate\Database\QueryException;

abstract class Controller
{
    protected function pesanDb(\Throwable $e): string
    {
        if ($e instanceof QueryException && ($e->errorInfo[1] ?? null) === 1644) {
            return $e->errorInfo[2];
        }
        return config('app.debug') ? $e->getMessage() : 'Terjadi kesalahan pada database.';
    }
}
