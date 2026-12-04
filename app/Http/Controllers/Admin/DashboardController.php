<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Tahun laporan sesuai soal 3d dan 3h.
        $periode = [
            'awal' => '2026-01-01',
            'akhir' => '2027-01-01',
        ];

        $produkTerlaris = DB::select(<<<'SQL'
            -- Soal 3c: Lima produk terlaris berdasarkan jumlah unit
            SELECT p.nama_produk, SUM(d.jumlah) AS total_terjual
            FROM produk AS p
            JOIN detail_pesanan AS d ON d.id_produk = p.id_produk
            GROUP BY p.id_produk, p.nama_produk
            ORDER BY total_terjual DESC, p.id_produk
            LIMIT 5
            SQL);

        $pelangganPrioritas = DB::select(<<<'SQL'
            -- Soal 3d: Pelanggan dengan total belanja 2026 di atas Rp10 juta
            SELECT pl.nama, SUM(d.jumlah * d.harga_satuan) AS total_belanja
            FROM pelanggan AS pl
            JOIN pesanan AS p ON p.id_pelanggan = pl.id_pelanggan
            JOIN detail_pesanan AS d ON d.id_pesanan = p.id_pesanan
            WHERE p.tgl_pesan >= :awal AND p.tgl_pesan < :akhir
            GROUP BY pl.id_pelanggan, pl.nama
            HAVING SUM(d.jumlah * d.harga_satuan) > 10000000
            ORDER BY total_belanja DESC, pl.id_pelanggan
            SQL, $periode);

        $pendapatanPerKategori = DB::select(<<<'SQL'
            -- Soal 3g: Pendapatan per kategori dari pesanan selesai
            SELECT pr.kategori, SUM(d.jumlah * d.harga_satuan) AS pendapatan
            FROM pesanan AS p
            JOIN detail_pesanan AS d ON d.id_pesanan = p.id_pesanan
            JOIN produk AS pr ON pr.id_produk = d.id_produk
            WHERE p.status = 'selesai'
            GROUP BY pr.kategori
            ORDER BY pendapatan DESC, pr.kategori
            SQL);

        $pendapatanPerBulan = DB::select(<<<'SQL'
            -- Soal 3h: Pendapatan bulanan 2026 tanpa pesanan batal
            SELECT MONTH(p.tgl_pesan) AS bulan,
                   SUM(d.jumlah * d.harga_satuan) AS pendapatan
            FROM pesanan AS p
            JOIN detail_pesanan AS d ON d.id_pesanan = p.id_pesanan
            WHERE p.tgl_pesan >= :awal AND p.tgl_pesan < :akhir
              AND p.status <> 'batal'
            GROUP BY MONTH(p.tgl_pesan)
            ORDER BY bulan
            SQL, $periode);

        return response()->json(compact(
            'produkTerlaris',
            'pelangganPrioritas',
            'pendapatanPerKategori',
            'pendapatanPerBulan',
        ));
    }
}