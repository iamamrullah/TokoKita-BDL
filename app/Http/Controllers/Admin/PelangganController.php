<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PelangganController extends Controller
{
    public function index(Request $request)
    {
        $input = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        $kataKunci = trim($input['q'] ?? '');

        $query = DB::table('pelanggan')
            ->select('id_pelanggan', 'nama', 'kota', 'email');

        if ($kataKunci !== '') {
            $query->where('nama', 'like', '%' . $kataKunci . '%');
        }

        $pelanggan = $query->orderBy('id_pelanggan')
            ->paginate(10)
            ->withQueryString();

        return response()->json($pelanggan);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_pelanggan' => ['required', 'string', 'size:3', 'unique:pelanggan,id_pelanggan'],
            'nama' => ['required', 'string', 'max:50'],
            'kota' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:50', 'unique:pelanggan,email'],
        ]);

        DB::table('pelanggan')->insert($data);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Pelanggan berhasil ditambahkan.',
                'id_pelanggan' => $data['id_pelanggan'],
            ], 201);
        }

        return redirect()
            ->route('admin.pelanggan.index')
            ->with('success', 'Pelanggan berhasil ditambahkan.');
    }

    public function edit(string $idPelanggan)
    {
        $pelanggan = DB::table('pelanggan')
            ->where('id_pelanggan', $idPelanggan)
            ->first();

        abort_if($pelanggan === null, 404, 'Pelanggan tidak ditemukan.');

        return response()->json($pelanggan);
    }

    public function update(Request $request, string $idPelanggan)
    {
        $query = DB::table('pelanggan')->where('id_pelanggan', $idPelanggan);
        $pelanggan = $query->first();

        abort_if($pelanggan === null, 404, 'Pelanggan tidak ditemukan.');

        $emailUnik = \Illuminate\Validation\Rule::unique('pelanggan', 'email')
            ->ignore($pelanggan->id_pelanggan, 'id_pelanggan');

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:50'],
            'kota' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:50', $emailUnik],
        ]);

        $query->update($data);

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Pelanggan berhasil diperbarui.']);
        }

        return redirect()->route('admin.pelanggan.index')
            ->with('success', 'Pelanggan berhasil diperbarui.');
    }

    public function destroy(Request $request, string $idPelanggan)
    {
        try {
            $jumlahTerhapus = DB::table('pelanggan')
                ->where('id_pelanggan', $idPelanggan)
                ->delete();
        } catch (\Illuminate\Database\QueryException $error) {
            if ((int) ($error->errorInfo[1] ?? 0) !== 1451) {
                throw $error;
            }

            $pesan = 'Pelanggan tidak bisa dihapus karena memiliki riwayat pesanan.';

            if ($request->expectsJson()) {
                return response()->json(['message' => $pesan], 409);
            }

            return redirect()->route('admin.pelanggan.index')->with('error', $pesan);
        }

        abort_if($jumlahTerhapus === 0, 404, 'Pelanggan tidak ditemukan.');

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Pelanggan berhasil dihapus.']);
        }

        return redirect()->route('admin.pelanggan.index')
            ->with('success', 'Pelanggan berhasil dihapus.');
    }
}
