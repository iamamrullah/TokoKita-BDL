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

        // ==========================================
        // STATISTIK DASHBOARD
        // ==========================================

        // Total produk
        $totalProduk = DB::table('produk')->count();

        // Total pelanggan
        $totalPelanggan = DB::table('pelanggan')->count();

        // Total seluruh pesanan
        $totalPesanan = DB::table('pesanan')->count();

        // Total pendapatan hanya dari pesanan selesai
        $totalPendapatan = DB::table('pesanan AS p')
            ->join('detail_pesanan AS d', 'd.id_pesanan', '=', 'p.id_pesanan')
            ->where('p.status', 'selesai')
            ->sum(DB::raw('d.jumlah * d.harga_satuan'));

        // Jumlah pesanan berdasarkan status
        $jumlahPesananPerStatus = DB::table('pesanan')
            ->select('status')
            ->selectRaw('COUNT(*) AS jumlah')
            ->groupBy('status')
            ->pluck('jumlah', 'status');

        // Memastikan semua status tetap muncul meskipun jumlahnya 0
        $pesananPerStatus = collect([
            'diproses',
            'dikirim',
            'selesai',
            'batal',
        ])->mapWithKeys(function ($status) use ($jumlahPesananPerStatus) {
            return [
                $status => (int) ($jumlahPesananPerStatus[$status] ?? 0)
            ];
        });

        // ==========================================
        // QUERY DASHBOARD SESUAI SOAL
        // ==========================================

        // Soal 3c: Lima produk terlaris berdasarkan jumlah unit
        $produkTerlaris = DB::select(<<<'SQL'
            SELECT p.nama_produk, SUM(d.jumlah) AS total_terjual
            FROM produk AS p
            JOIN detail_pesanan AS d ON d.id_produk = p.id_produk
            GROUP BY p.id_produk, p.nama_produk
            ORDER BY total_terjual DESC, p.id_produk
            LIMIT 5
            SQL);

        // Soal 3d: Pelanggan dengan total belanja 2026 di atas Rp10 juta
        $pelangganPrioritas = DB::select(<<<'SQL'
            SELECT pl.nama, SUM(d.jumlah * d.harga_satuan) AS total_belanja
            FROM pelanggan AS pl
            JOIN pesanan AS p ON p.id_pelanggan = pl.id_pelanggan
            JOIN detail_pesanan AS d ON d.id_pesanan = p.id_pesanan
            WHERE p.tgl_pesan >= :awal AND p.tgl_pesan < :akhir
            GROUP BY pl.id_pelanggan, pl.nama
            HAVING SUM(d.jumlah * d.harga_satuan) > 10000000
            ORDER BY total_belanja DESC, pl.id_pelanggan
            SQL, $periode);

        // Soal 3g: Pendapatan per kategori dari pesanan selesai
        $pendapatanPerKategori = DB::select(<<<'SQL'
            SELECT pr.kategori, SUM(d.jumlah * d.harga_satuan) AS pendapatan
            FROM pesanan AS p
            JOIN detail_pesanan AS d ON d.id_pesanan = p.id_pesanan
            JOIN produk AS pr ON pr.id_produk = d.id_produk
            WHERE p.status = 'selesai'
            GROUP BY pr.kategori
            ORDER BY pendapatan DESC, pr.kategori
            SQL);

        // Soal 3h: Pendapatan bulanan 2026 tanpa pesanan batal
        $pendapatanPerBulan = DB::select(<<<'SQL'
            SELECT MONTH(p.tgl_pesan) AS bulan,
                   SUM(d.jumlah * d.harga_satuan) AS pendapatan
            FROM pesanan AS p
            JOIN detail_pesanan AS d ON d.id_pesanan = p.id_pesanan
            WHERE p.tgl_pesan >= :awal AND p.tgl_pesan < :akhir
              AND p.status <> 'batal'
            GROUP BY MONTH(p.tgl_pesan)
            ORDER BY bulan
            SQL, $periode);

        // ==========================================
        // KIRIM DATA KE DASHBOARD BLADE
        // ==========================================

        return view('admin.dashboard', compact(
            'totalProduk',
            'totalPelanggan',
            'totalPesanan',
            'totalPendapatan',
            'pesananPerStatus',
            'produkTerlaris',
            'pelangganPrioritas',
            'pendapatanPerKategori',
            'pendapatanPerBulan',
        ));
    }
}
