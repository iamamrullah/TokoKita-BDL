<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $input = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        $kataKunci = trim($input['q'] ?? '');

        $query = DB::table('produk')
            ->select('id_produk', 'nama_produk', 'kategori', 'harga', 'stok');

        if ($kataKunci !== '') {
            $query->where('nama_produk', 'like', '%' . $kataKunci . '%');
        }

        $produk = $query->orderBy('id_produk')
            ->paginate(10)
            ->withQueryString();

        return response()->json($produk);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_produk' => ['required', 'string', 'size:3', 'unique:produk,id_produk'],
            'nama_produk' => ['required', 'string', 'max:50'],
            'kategori' => ['required', 'string', 'max:30'],
            'harga' => ['required', 'numeric', 'decimal:0,2', 'min:0', 'max:9999999999.99'],
            'stok' => ['required', 'integer', 'min:0', 'max:2147483647'],
        ]);

        DB::table('produk')->insert($data);

        return redirect()
            ->route('admin.produk.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }
}