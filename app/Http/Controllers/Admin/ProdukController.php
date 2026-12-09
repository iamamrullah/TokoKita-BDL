<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProdukController extends Controller
{
    // Menampilkan daftar produk, pencarian, dan pagination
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

        return view('admin.produk', compact('produk'));
    }

    // Menampilkan form tambah produk
    public function create()
    {
        return view('admin.produk.create');
    }

    // Menyimpan produk baru
    public function store(Request $request)
    {
        $data = $request->validate([
            'id_produk' => [
                'required',
                'string',
                'size:3',
                'unique:produk,id_produk'
            ],
            ...$this->aturanDataProduk(),
        ]);

        DB::table('produk')->insert($data);

        return redirect()
            ->route('admin.produk.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    // Menampilkan form edit produk
    public function edit(string $idProduk)
    {
        $produk = DB::table('produk')
            ->where('id_produk', $idProduk)
            ->first();

        abort_if($produk === null, 404, 'Produk tidak ditemukan.');

        return view('admin.produk.edit', compact('produk'));
    }

    // Memperbarui produk
    public function update(Request $request, string $idProduk)
    {
        $query = DB::table('produk')
            ->where('id_produk', $idProduk);

        abort_unless($query->exists(), 404, 'Produk tidak ditemukan.');

        $data = $request->validate($this->aturanDataProduk());

        $query->update($data);

        return redirect()
            ->route('admin.produk.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    // Menghapus produk
    public function destroy(Request $request, string $idProduk)
    {
        try {
            $jumlahTerhapus = DB::table('produk')
                ->where('id_produk', $idProduk)
                ->delete();

        } catch (QueryException $error) {

            if ((int) ($error->errorInfo[1] ?? 0) !== 1451) {
                throw $error;
            }

            $pesan = 'Produk tidak bisa dihapus karena sudah pernah dipesan.';

            if ($request->expectsJson()) {
                return response()->json(['message' => $pesan], 409);
            }

            return redirect()
                ->route('admin.produk.index')
                ->with('error', $pesan);
        }

        abort_if($jumlahTerhapus === 0, 404, 'Produk tidak ditemukan.');

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Produk berhasil dihapus.',
            ]);
        }

        return redirect()
            ->route('admin.produk.index')
            ->with('success', 'Produk berhasil dihapus.');
    }

    // Aturan validasi data produk
    private function aturanDataProduk(): array
    {
        return [
            'nama_produk' => ['required', 'string', 'max:50'],
            'kategori' => ['required', 'string', 'max:30'],
            'harga' => [
                'required',
                'numeric',
                'decimal:0,2',
                'min:0',
                'max:9999999999.99'
            ],
            'stok' => [
                'required',
                'integer',
                'min:0',
                'max:2147483647'
            ],
        ];
    }
}
