<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $cart = $request->session()->get('cart', []);

        return response()->json([
            'cart' => $cart,
            'total_item' => count($cart),
        ]);
    }

    public function add(Request $request, string $id)
    {
        $produk = Produk::where('id_produk', $id)->firstOrFail();

        $cart = $request->session()->get('cart', []);

        $jumlahSaatIni = $cart[$id]['jumlah'] ?? 0;

        if ($jumlahSaatIni + 1 > $produk->stok) {
            return response()->json([
                'message' => 'Jumlah produk melebihi stok tersedia.'
            ], 422);
        }

        if ($produk->stok < 1) {
            return response()->json([
                'message' => 'Produk sedang habis.'
            ], 422);
        }

        $cart[$id] = [
            'id_produk' => $produk->id_produk,
            'nama_produk' => $produk->nama_produk,
            'harga' => $produk->harga,
            'jumlah' => $jumlahSaatIni + 1,
        ];

        $request->session()->put('cart', $cart);

        return response()->json([
            'message' => 'Produk berhasil ditambahkan ke keranjang.',
            'cart' => $cart,
        ]);
    }
}