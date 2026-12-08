<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Throwable;

class CheckoutController extends Controller
{
    public function index(Request $request)
    {
        $keranjang = $request->session()->get('cart', []);

        if (empty($keranjang)) {
            return redirect('/keranjang')
                ->with('error', 'Keranjang masih kosong.');
        }

        $pelangganList = DB::table('pelanggan')
            ->orderBy('id_pelanggan')
            ->get();

        $total = collect($keranjang)->sum(function ($item) {
            return $item['harga'] * $item['jumlah'];
        });

        $jumlahKeranjang = collect($keranjang)->sum('jumlah');

        return view('pelanggan.checkout', compact(
            'keranjang',
            'pelangganList',
            'total',
            'jumlahKeranjang'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_pelanggan' => 'required|exists:pelanggan,id_pelanggan',
        ]);

        $keranjang = $request->session()->get('cart', []);

        if (empty($keranjang)) {
            return redirect('/keranjang')
                ->with('error', 'Keranjang masih kosong.');
        }

        // Lock bernama untuk mencegah dua checkout
        // menentukan ID pesanan yang sama.
        $lock = DB::select(
            'SELECT GET_LOCK(?, 10) AS acquired',
            ['tokokita_order_id']
        );

        if (($lock[0]->acquired ?? 0) != 1) {
            return back()->with(
                'error',
                'Sistem sedang memproses pesanan lain. Coba kembali.'
            );
        }

        try {
            DB::transaction(function () use ($request, $keranjang, &$idPesanan) {

                $ids = array_keys($keranjang);
                sort($ids);

                // Lock stok produk selama checkout
                $produkList = DB::table('produk')
                    ->whereIn('id_produk', $ids)
                    ->orderBy('id_produk')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id_produk');

                if ($produkList->count() !== count($keranjang)) {
                    throw ValidationException::withMessages([
                        'cart' => 'Ada produk yang sudah tidak tersedia.',
                    ]);
                }

                // Validasi stok dan kuantitas
                foreach ($keranjang as $id => $item) {
                    $produk = $produkList[$id];

                    if (
                        !is_numeric($item['jumlah']) ||
                        (int) $item['jumlah'] < 1 ||
                        (int) $item['jumlah'] > $produk->stok
                    ) {
                        throw ValidationException::withMessages([
                            'cart' => "Stok {$produk->nama_produk} tidak mencukupi.",
                        ]);
                    }
                }

                // ID manual, tanpa mengubah struktur tabel
                $maxId = DB::table('pesanan')
                    ->max('id_pesanan');

                $idPesanan = ($maxId ?? 1000) + 1;

                DB::table('pesanan')->insert([
                    'id_pesanan' => $idPesanan,
                    'id_pelanggan' => $request->id_pelanggan,
                    'tgl_pesan' => now()->toDateString(),
                    'status' => 'diproses',
                ]);

                foreach ($keranjang as $id => $item) {
                    $produk = $produkList[$id];
                    $jumlah = (int) $item['jumlah'];

                    DB::table('detail_pesanan')->insert([
                        'id_pesanan' => $idPesanan,
                        'id_produk' => $id,
                        'jumlah' => $jumlah,
                        'harga_satuan' => $produk->harga,
                    ]);

                    DB::table('produk')
                        ->where('id_produk', $id)
                        ->decrement('stok', $jumlah);
                }
            });

            // Hapus cart hanya setelah transaksi sukses
            $request->session()->forget('cart');

            return redirect('/katalog')->with(
                'success',
                "Pesanan #{$idPesanan} berhasil dibuat."
            );

        } catch (Throwable $e) {
            report($e);

            return back()->with(
                'error',
                'Checkout gagal. Pesanan tidak disimpan dan stok tidak berubah.'
            )->withInput();

        } finally {
            DB::select(
                'SELECT RELEASE_LOCK(?)',
                ['tokokita_order_id']
            );
        }
    }
}
