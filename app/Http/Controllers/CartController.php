<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $keranjang = $request->session()->get('cart', []);

        $total = 0;
        $jumlahKeranjang = 0;

        foreach ($keranjang as $item) {
            $total += $item['harga'] * $item['jumlah'];
            $jumlahKeranjang += $item['jumlah'];
        }

        return view('pelanggan.keranjang', compact(
            'keranjang',
            'total',
            'jumlahKeranjang'
        ));
    }

    public function add(Request $request)
    {
        $request->validate([
            'id_produk' => 'required|string',
            'jumlah' => 'required|integer|min:1',
        ]);

        $produk = Produk::where(
            'id_produk',
            $request->id_produk
        )->firstOrFail();

        $cart = $request->session()->get('cart', []);

        $jumlahSaatIni = $cart[$produk->id_produk]['jumlah'] ?? 0;
        $jumlahBaru = $jumlahSaatIni + $request->jumlah;

        if ($produk->stok < 1) {
            return back()->with('error', 'Produk sedang habis.');
        }

        if ($jumlahBaru > $produk->stok) {
            return back()->with(
                'error',
                'Jumlah produk melebihi stok tersedia.'
            );
        }

        $cart[$produk->id_produk] = [
            'id_produk' => $produk->id_produk,
            'nama_produk' => $produk->nama_produk,
            'kategori' => $produk->kategori,
            'harga' => $produk->harga,
            'stok' => $produk->stok,
            'jumlah' => $jumlahBaru,
        ];

        $request->session()->put('cart', $cart);

        return redirect('/keranjang')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function update(Request $request)
    {
        $request->validate([
            'id_produk' => 'required|string',
            'jumlah' => 'required|integer|min:1',
        ]);

        $cart = $request->session()->get('cart', []);
        $id = $request->id_produk;

        if (!isset($cart[$id])) {
            return back()->with('error', 'Produk tidak ditemukan di keranjang.');
        }

        $produk = Produk::where('id_produk', $id)->firstOrFail();

        if ($request->jumlah > $produk->stok) {
            return back()->with('error', 'Jumlah melebihi stok tersedia.');
        }

        $cart[$id]['jumlah'] = $request->jumlah;
        $cart[$id]['harga'] = $produk->harga;
        $cart[$id]['stok'] = $produk->stok;

        $request->session()->put('cart', $cart);

        return back()->with('success', 'Keranjang berhasil diperbarui.');
    }

    public function remove(Request $request)
    {
        $request->validate([
            'id_produk' => 'required|string',
        ]);

        $cart = $request->session()->get('cart', []);

        unset($cart[$request->id_produk]);

        $request->session()->put('cart', $cart);

        return back()->with('success', 'Produk dihapus dari keranjang.');
    }
}
