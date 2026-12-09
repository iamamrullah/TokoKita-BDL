<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Throwable;

class CheckoutController extends Controller
{
    // Menampilkan halaman checkout
    public function index(Request $request)
    {
        $keranjang = $request->session()->get('cart', []);

        if (empty($keranjang)) {
            return redirect('/keranjang')
                ->with('error', 'Keranjang masih kosong.');
        }

        // Mengambil daftar pelanggan untuk dropdown
        $pelangganList = DB::table('pelanggan')
            ->select('id_pelanggan', 'nama', 'kota')
            ->orderBy('nama')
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

    // Memproses checkout
    public function store(Request $request)
    {
        $data = $request->validate([
            'id_pelanggan' => [
                'required',
                'string',
                'size:3',
                'exists:pelanggan,id_pelanggan'
            ],
        ]);

        $keranjang = $request->session()->get('cart', []);

        if (empty($keranjang)) {
            return redirect('/keranjang')
                ->with('error', 'Keranjang masih kosong.');
        }

        // Lock untuk mencegah benturan pembuatan ID pesanan
        $lock = DB::select(
            'SELECT GET_LOCK(?, 10) AS acquired',
            ['tokokita_order_id']
        );

        if (($lock[0]->acquired ?? 0) != 1) {
            return back()
                ->withInput()
                ->with('error', 'Sistem sedang memproses pesanan lain. Coba kembali.');
        }

        $idPesanan = null;

        try {
            DB::transaction(function () use (
                $data,
                $keranjang,
                &$idPesanan
            ) {

                // Memastikan pelanggan masih tersedia
                $pelanggan = DB::table('pelanggan')
                    ->where('id_pelanggan', $data['id_pelanggan'])
                    ->lockForUpdate()
                    ->first();

                if ($pelanggan === null) {
                    throw ValidationException::withMessages([
                        'id_pelanggan' => 'Pelanggan tidak ditemukan.',
                    ]);
                }

                // Mengunci stok produk selama checkout
                $ids = array_keys($keranjang);
                sort($ids);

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

                // Validasi stok dan jumlah pembelian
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

                // Membuat ID pesanan secara manual
                $maxId = DB::table('pesanan')
                    ->max('id_pesanan');

                $idPesanan = (int) ($maxId ?? 1000) + 1;

                // Menyimpan data pesanan
                DB::table('pesanan')->insert([
                    'id_pesanan' => $idPesanan,
                    'id_pelanggan' => $data['id_pelanggan'],
                    'tgl_pesan' => now()->toDateString(),
                    'status' => 'diproses',
                ]);

                // Menyimpan detail pesanan dan mengurangi stok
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

            // Mengosongkan keranjang setelah transaksi berhasil
            $request->session()->forget('cart');

            return redirect('/katalog')->with(
                'success',
                "Pesanan #{$idPesanan} berhasil dibuat."
            );

        } catch (ValidationException $e) {
            throw $e;

        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Checkout gagal. Pesanan tidak disimpan dan stok tidak berubah.');

        } finally {
            DB::select(
                'SELECT RELEASE_LOCK(?)',
                ['tokokita_order_id']
            );
        }
    }
}
