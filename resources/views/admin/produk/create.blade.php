
@extends('layouts.admin')

@section('title', 'Tambah Produk | TokoKita')
@section('header-title', 'Tambah Produk')

@section('content')

    <div class="content-header">
        <div>
            <h2>Tambah Produk</h2>
            <p>Masukkan informasi produk baru ke dalam TokoKita.</p>
        </div>
    </div>

    <div class="form-container">

        <form id="formTambahProduk">

            {{-- ID Produk --}}
            <div class="form-group">
                <label for="id_produk">ID Produk</label>
                <input
                    type="text"
                    id="id_produk"
                    name="id_produk"
                    placeholder="Contoh: P09"
                    required>
            </div>

            {{-- Nama Produk --}}
            <div class="form-group">
                <label for="nama_produk">Nama Produk</label>
                <input
                    type="text"
                    id="nama_produk"
                    name="nama_produk"
                    placeholder="Masukkan nama produk"
                    required>
            </div>

            {{-- Kategori --}}
            <div class="form-group">
                <label for="kategori">Kategori</label>
                <select id="kategori" name="kategori" required>
                    <option value="">Pilih Kategori</option>
                    <option value="Electronics">Electronics</option>
                    <option value="Fashion">Fashion</option>
                    <option value="Alat Tulis">Alat Tulis</option>
                </select>
            </div>

            {{-- Harga --}}
            <div class="form-group">
                <label for="harga">Harga</label>
                <input
                    type="number"
                    id="harga"
                    name="harga"
                    placeholder="Masukkan harga produk"
                    min="0"
                    required>
            </div>

            {{-- Stok --}}
            <div class="form-group">
                <label for="stok">Stok</label>
                <input
                    type="number"
                    id="stok"
                    name="stok"
                    placeholder="Masukkan jumlah stok"
                    min="0"
                    required>
            </div>

            {{-- Tombol Aksi --}}
            <div class="form-actions">
                <a href="{{ url('/admin/produk') }}" class="btn-cancel">
                    Batal
                </a>

                <button type="submit" class="btn-primary">
                    Simpan Produk
                </button>
            </div>

        </form>

    </div>

    <script>
        document.getElementById('formTambahProduk')
            .addEventListener('submit', function(event) {
                event.preventDefault();

                alert('Form berhasil divalidasi! Penyimpanan produk akan dihubungkan dengan backend.');

                this.reset();
            });
    </script>

@endsection
