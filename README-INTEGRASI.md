# Frontend pelanggan TokoKita (Blade)

Paket ini berisi tampilan sisi pelanggan: katalog + filter kategori/rentang harga, keranjang, dan checkout. Desain mengikuti wireframe TokoKita pada PDF tugas (halaman 17–18) dan struktur database `db_tokodaring` yang diberikan.

## File yang disalin ke project Laravel

- `resources/views/pelanggan/layout.blade.php`
- `resources/views/pelanggan/katalog.blade.php`
- `resources/views/pelanggan/keranjang.blade.php`
- `resources/views/pelanggan/checkout.blade.php`
- `public/css/pelanggan.css`
- `public/js/pelanggan.js`

## Kontrak data yang dibutuhkan view

### `katalog.blade.php`
- `$produks`: hasil query produk (Paginator atau Collection) dengan kolom `id_produk`, `nama_produk`, `kategori`, `harga`, `stok`.
- `$kategoriList`: daftar kategori; opsional. Jika tidak dikirim, view memakai tiga kategori dari data demo.
- `$jumlahKeranjang`: jumlah seluruh barang di keranjang; opsional.

Parameter GET: `q`, `kategori`, `min`, `max`, `urut`.

### `keranjang.blade.php` dan `checkout.blade.php`
- `$keranjang`: array item dengan key `id_produk`, `nama_produk`, `kategori`, `harga`, `stok`, `jumlah`.
- `$total`: total harga semua item.
- `$jumlahKeranjang`: jumlah unit di keranjang.
- `$pelanggan`: opsional, untuk mengisi otomatis data pelanggan yang sudah ditemukan.

## URL/form yang dipakai sebagai kesepakatan integrasi backend

| Method | URL | Fungsi |
|---|---|---|
| GET | `/katalog` | Menampilkan katalog dan filter |
| POST | `/keranjang/tambah` | Menambahkan produk (`id_produk`, `jumlah`) |
| GET | `/keranjang` | Menampilkan keranjang |
| POST | `/keranjang/update` | Mengubah jumlah (`id_produk`, `jumlah`) |
| POST | `/keranjang/hapus` | Menghapus produk (`id_produk`) |
| GET | `/checkout` | Menampilkan form checkout |
| POST | `/checkout` | Membuat pesanan dari form (`nama`, `kota`, `email`) |

Sesuaikan URL di atribut `action` jika backend anggota kelompok menggunakan route yang berbeda. Route POST harus memakai middleware CSRF Laravel.

## Catatan penting untuk backend

1. Filter katalog harus mengambil produk dari tabel `produk`; kategori dan harga memakai parameter binding. Rentang harga menggunakan `BETWEEN` ketika nilai minimum dan maksimum diberikan.
2. Keranjang dapat disimpan dalam session. Validasi jumlah tidak boleh melebihi `produk.stok`.
3. Saat checkout, backend perlu mencari pelanggan berdasarkan email. Jika belum ada, masukkan data ke tabel `pelanggan`; jika sudah ada, perbarui data seperlunya sesuai kesepakatan kelompok.
4. Pembuatan `pesanan`, `detail_pesanan`, dan pengurangan `produk.stok` wajib dalam satu transaksi database (`DB::transaction`). Simpan harga saat checkout ke `detail_pesanan.harga_satuan`, bukan mengambil harga historis dari pesanan lain.
5. Jika stok tidak cukup atau penyimpanan gagal, rollback transaksi dan kirim pesan error melalui `session('error')`. Jika berhasil, kosongkan keranjang dan kirim `session('success')`.
6. Database yang diberikan tidak memiliki kolom gambar produk, jadi kartu produk menggunakan ilustrasi sederhana berdasarkan kategori. Tidak perlu menambahkan kolom gambar untuk menjalankan tampilan ini.

Paket ini adalah bagian frontend Blade. Controller, route, validasi server, query PDO/Eloquent, dan transaksi checkout tetap perlu dibuat oleh anggota backend.
