<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function produkBelumDipesan()
    {
        $hasil = DB::select(<<<'SQL'
            -- Soal 3e: Produk yang belum pernah dipesan
            SELECT p.nama_produk
            FROM produk AS p
            LEFT JOIN detail_pesanan AS d ON d.id_produk = p.id_produk
            WHERE d.id_produk IS NULL
            ORDER BY p.id_produk
            SQL);

        return response()->json($hasil);
    }

    public function pelangganPerKota()
    {
        $hasil = DB::select(<<<'SQL'
            -- Soal 3f: Jumlah pelanggan per kota
            SELECT kota, COUNT(*) AS jumlah_pelanggan
            FROM pelanggan
            GROUP BY kota
            ORDER BY jumlah_pelanggan DESC, MIN(id_pelanggan)
            SQL);

        return response()->json($hasil);
    }

    public function pelangganBelumMemesan()
    {
        $hasil = DB::select(<<<'SQL'
            -- Soal 3i: Pelanggan yang belum pernah memesan
            SELECT p.nama, p.email
            FROM pelanggan AS p
            LEFT JOIN pesanan AS ps ON ps.id_pelanggan = p.id_pelanggan
            WHERE ps.id_pesanan IS NULL
            ORDER BY p.id_pelanggan
            SQL);

        return response()->json($hasil);
    }
}