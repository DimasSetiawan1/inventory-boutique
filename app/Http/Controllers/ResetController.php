<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class ResetController extends Controller
{
    public function resetData()
    {
        if (!Session::has('user_id')) {
            return redirect('/');
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        DB::table('barang_masuk')->truncate();
        DB::table('barang_keluar')->truncate();

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        return redirect('/barang-masuk')
            ->with('success', 'Semua data berhasil direset!');
    }
}