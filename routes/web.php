
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

Route::get('/', function () {
    return view('welcome');
});

// ==========================================
// DASHBOARD ADMIN
// ==========================================

Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
});


// ==========================================
// PRODUK ADMIN
// ==========================================

// Route Halaman Tambah Produk
Route::get('/admin/produk/tambah', function () {
    return view('admin.produk.create');
});

// Route Preview Halaman Edit Produk
Route::get('/admin/produk/edit-preview', function () {
    return view('admin.produk.edit');
});

// Route Daftar Produk
Route::get('/admin/produk', function () {

    $query = request('q');

    $produk = DB::table('produk')
        ->when($query, function ($db) use ($query) {
            $db->where('nama_produk', 'like', '%' . $query . '%');
        })
        ->get();

    return view('admin.produk', compact('produk'));
});


// ==========================================
// PELANGGAN ADMIN - PREVIEW FRONTEND
// ==========================================

// Route Daftar Pelanggan
Route::get('/admin/pelanggan', function () {

    // Data contoh untuk preview tampilan
    $pelanggan = collect([
        (object) [
            'id_pelanggan' => 'C01',
            'nama' => 'Andi Pratama',
            'kota' => 'Surabaya',
            'email' => 'andi@email.com',
        ],
        (object) [
            'id_pelanggan' => 'C02',
            'nama' => 'Budi Santoso',
            'kota' => 'Jakarta',
            'email' => 'budi@email.com',
        ],
        (object) [
            'id_pelanggan' => 'C03',
            'nama' => 'Citra Amelia',
            'kota' => 'Medan',
            'email' => 'citra@email.com',
        ],
    ]);

    // Pencarian nama pelanggan
    $query = request('q');

    if ($query) {
        $pelanggan = $pelanggan->filter(function ($item) use ($query) {
            return stripos($item->nama, $query) !== false;
        });
    }

    return view('admin.pelanggan', compact('pelanggan'));
});

// Route Preview Tambah Pelanggan
Route::get('/admin/pelanggan/tambah', function () {
    return view('admin.pelanggan.create');
});

// Route Preview Edit Pelanggan
Route::get('/admin/pelanggan/edit-preview', function () {
    return view('admin.pelanggan.edit');
});


// ==========================================
// PESANAN ADMIN - PREVIEW FRONTEND
// ==========================================

// Route Daftar Pesanan
Route::get('/admin/pesanan', function () {

    // Data contoh untuk preview tampilan
    $pesanan = collect([
        (object) [
            'id_pesanan' => 'ORD001',
            'id_pelanggan' => 'C01',
            'tanggal_pesanan' => '2026-12-01',
            'total_harga' => 7500000,
            'status' => 'Selesai',
        ],
        (object) [
            'id_pesanan' => 'ORD002',
            'id_pelanggan' => 'C02',
            'tanggal_pesanan' => '2026-12-02',
            'total_harga' => 250000,
            'status' => 'Diproses',
        ],
        (object) [
            'id_pesanan' => 'ORD003',
            'id_pelanggan' => 'C03',
            'tanggal_pesanan' => '2026-12-03',
            'total_harga' => 450000,
            'status' => 'Menunggu',
        ],
    ]);

    // Pencarian ID pesanan atau pelanggan
    $query = request('q');

    if ($query) {
        $pesanan = $pesanan->filter(function ($item) use ($query) {
            return stripos($item->id_pesanan, $query) !== false
                || stripos($item->id_pelanggan, $query) !== false;
        });
    }

    return view('admin.pesanan', compact('pesanan'));
});


// Route Detail Pesanan
Route::get('/admin/pesanan/{id}', function ($id) {

    // Data contoh detail pesanan
    $dataDetail = [
        'ORD001' => [
            'id_pesanan' => 'ORD001',
            'id_pelanggan' => 'C01',
            'nama_pelanggan' => 'Andi Pratama',
            'kota' => 'Surabaya',
            'tanggal_pesanan' => '2026-12-01',
            'status' => 'Selesai',
            'produk' => [
                [
                    'nama_produk' => 'Laptop 14 inci',
                    'jumlah' => 1,
                    'harga' => 7500000,
                ],
            ],
            'total_harga' => 7500000,
        ],

        'ORD002' => [
            'id_pesanan' => 'ORD002',
            'id_pelanggan' => 'C02',
            'nama_pelanggan' => 'Budi Santoso',
            'kota' => 'Jakarta',
            'tanggal_pesanan' => '2026-12-02',
            'status' => 'Diproses',
            'produk' => [
                [
                    'nama_produk' => 'Mouse Nirkabel',
                    'jumlah' => 1,
                    'harga' => 250000,
                ],
            ],
            'total_harga' => 250000,
        ],

        'ORD003' => [
            'id_pesanan' => 'ORD003',
            'id_pelanggan' => 'C03',
            'nama_pelanggan' => 'Citra Amelia',
            'kota' => 'Medan',
            'tanggal_pesanan' => '2026-12-03',
            'status' => 'Menunggu',
            'produk' => [
                [
                    'nama_produk' => 'Sepatu Lari',
                    'jumlah' => 1,
                    'harga' => 450000,
                ],
            ],
            'total_harga' => 450000,
        ],
    ];

    // Periksa apakah ID pesanan tersedia
    if (!isset($dataDetail[$id])) {
        abort(404);
    }

    $detail = $dataDetail[$id];

    return view('admin.pesanan.detail', compact('detail'));

});
