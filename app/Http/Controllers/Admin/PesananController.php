<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PesananController extends Controller
{
    // ==========================================
    // MENAMPILKAN DAFTAR PESANAN
    // ==========================================

    public function index(Request $request)
    {
        $input = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        $kataKunci = trim($input['q'] ?? '');

        $query = DB::table('pesanan as p')
            ->leftJoin(
                'detail_pesanan as d',
                'd.id_pesanan',
                '=',
                'p.id_pesanan'
            )
            ->select(
                'p.id_pesanan',
                'p.id_pelanggan',
                'p.tgl_pesan as tanggal_pesanan',
                'p.status'
            )
            ->selectRaw(
                'COALESCE(SUM(d.jumlah * d.harga_satuan), 0) AS total_harga'
            )
            ->groupBy(
                'p.id_pesanan',
                'p.id_pelanggan',
                'p.tgl_pesan',
                'p.status'
            );

        // Pencarian berdasarkan ID pesanan atau pelanggan
        if ($kataKunci !== '') {
            $query->where(function ($builder) use ($kataKunci) {
                $builder->where(
                    'p.id_pelanggan',
                    'like',
                    '%' . $kataKunci . '%'
                )->orWhereRaw(
                    'CAST(p.id_pesanan AS CHAR) LIKE ?',
                    ['%' . $kataKunci . '%']
                );
            });
        }

        $pesanan = $query
            ->orderByDesc('p.tgl_pesan')
            ->orderByDesc('p.id_pesanan')
            ->paginate(10)
            ->withQueryString();

        return view('admin.pesanan', compact('pesanan'));
    }


    // ==========================================
    // MENAMPILKAN DETAIL PESANAN
    // ==========================================

    public function show(string $idPesanan)
    {
        // Mengambil informasi pesanan dan pelanggan
        $pesanan = DB::table('pesanan as p')
            ->join(
                'pelanggan as pl',
                'pl.id_pelanggan',
                '=',
                'p.id_pelanggan'
            )
            ->where('p.id_pesanan', $idPesanan)
            ->select(
                'p.id_pesanan',
                'p.id_pelanggan',
                'p.tgl_pesan',
                'p.status',
                'pl.nama as nama_pelanggan',
                'pl.kota'
            )
            ->first();

        abort_if(
            $pesanan === null,
            404,
            'Pesanan tidak ditemukan.'
        );

        // Mengambil produk dalam pesanan
        $produk = DB::table('detail_pesanan as d')
            ->join(
                'produk as pr',
                'pr.id_produk',
                '=',
                'd.id_produk'
            )
            ->where('d.id_pesanan', $idPesanan)
            ->select(
                'pr.nama_produk',
                'd.jumlah',
                'd.harga_satuan as harga'
            )
            ->orderBy('pr.nama_produk')
            ->get()
            ->map(function ($item) {
                return [
                    'nama_produk' => $item->nama_produk,
                    'jumlah' => (int) $item->jumlah,
                    'harga' => (float) $item->harga,
                ];
            })
            ->all();

        // Menghitung total pembayaran
        $totalHarga = collect($produk)->sum(function ($item) {
            return $item['jumlah'] * $item['harga'];
        });

        // Menyesuaikan struktur data dengan Blade Orang 2
        $detail = [
            'id_pesanan' => $pesanan->id_pesanan,
            'id_pelanggan' => $pesanan->id_pelanggan,
            'tanggal_pesanan' => $pesanan->tgl_pesan,
            'status' => $pesanan->status,
            'nama_pelanggan' => $pesanan->nama_pelanggan,
            'kota' => $pesanan->kota,
            'produk' => $produk,
            'total_harga' => $totalHarga,
        ];

        return view('admin.pesanan.detail', compact('detail'));
    }
}
