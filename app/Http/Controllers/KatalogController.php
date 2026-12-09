<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'q' => 'nullable|string|max:50',
            'kategori' => 'nullable|string|max:30',
            'min' => 'nullable|numeric|min:0',
            'max' => 'nullable|numeric|min:0|gte:min',
            'urut' => 'nullable|in:default,termurah,termahal,nama',
        ]);

        $query = Produk::query();

        // Pencarian nama produk
        if ($request->filled('q')) {
            $query->where(
                'nama_produk',
                'like',
                '%' . $request->q . '%'
            );
        }

        // Filter kategori
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        // Filter harga minimum
        if ($request->filled('min')) {
            $query->where('harga', '>=', $request->min);
        }

        // Filter harga maksimum
        if ($request->filled('max')) {
            $query->where('harga', '<=', $request->max);
        }

        // Pengurutan produk
        switch ($request->input('urut', 'default')) {
            case 'termurah':
                $query->orderBy('harga', 'asc');
                break;

            case 'termahal':
                $query->orderBy('harga', 'desc');
                break;

            case 'nama':
                $query->orderBy('nama_produk', 'asc');
                break;

            default:
                $query->orderBy('id_produk', 'asc');
                break;
        }

        $produks = $query->paginate(10)->withQueryString();

        // Daftar kategori untuk filter
        $kategoriList = Produk::query()
            ->select('kategori')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        // Jumlah seluruh barang di keranjang
        $cart = $request->session()->get('cart', []);

        $jumlahKeranjang = collect($cart)
            ->sum('jumlah');

        return view('pelanggan.katalog', compact(
            'produks',
            'kategoriList',
            'jumlahKeranjang'
        ));
    }

    public function show(string $id)
    {
        $produk = Produk::where('id_produk', $id)->firstOrFail();

        return view('katalog.show', compact('produk'));
    }
}
