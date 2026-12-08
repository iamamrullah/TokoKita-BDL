<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    public function index(Request $request)
    {

        $request->validate([
            'search' => 'nullable|string|max:50',
            'kategori' => 'nullable|string|max:30',
            'harga_min' => 'nullable|numeric|min:0',
            'harga_max' => 'nullable|numeric|min:0|gte:harga_min',
            'sort' => 'nullable|in:harga_asc,harga_desc,nama',
        ]);

        $query = Produk::query();

        
        if ($request->filled('search')) {
            $query->where(
                'nama_produk',
                'like',
                '%' . $request->search . '%'
            );
        }

        
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        if ($request->filled('harga_min')) {
            $query->where('harga', '>=', $request->harga_min);
        }

        if ($request->filled('harga_max')) {
            $query->where('harga', '<=', $request->harga_max);
        }

        switch ($request->input('sort')) {
            case 'harga_asc':
                $query->orderBy('harga', 'asc');
                break;

            case 'harga_desc':
                $query->orderBy('harga', 'desc');
                break;

            case 'nama':
                $query->orderBy('nama_produk', 'asc');
                break;

            default:
                $query->orderBy('nama_produk', 'asc');
                break;
        }

        $produk = $query->paginate(10)->withQueryString();

        return view('katalog.index', compact('produk'));
    }

    public function show(string $id)
    {
        $produk = Produk::where('id_produk', $id)->firstOrFail();

        return view('katalog.show', compact('produk'));
    }
}
