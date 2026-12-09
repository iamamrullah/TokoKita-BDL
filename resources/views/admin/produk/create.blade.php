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

        <form action="{{ route('admin.produk.store') }}" method="POST">
            @csrf

            {{-- ID Produk --}}
            <div class="form-group">
                <label for="id_produk">ID Produk</label>
                <input
                    type="text"
                    id="id_produk"
                    name="id_produk"
                    value="{{ old('id_produk') }}"
                    placeholder="Contoh: P09"
                    maxlength="3"
                    required>

                @error('id_produk')
                    <small>{{ $message }}</small>
                @enderror
            </div>

            {{-- Nama Produk --}}
            <div class="form-group">
                <label for="nama_produk">Nama Produk</label>
                <input
                    type="text"
                    id="nama_produk"
                    name="nama_produk"
                    value="{{ old('nama_produk') }}"
                    placeholder="Masukkan nama produk"
                    maxlength="50"
                    required>

                @error('nama_produk')
                    <small>{{ $message }}</small>
                @enderror
            </div>

            {{-- Kategori --}}
            <div class="form-group">
                <label for="kategori">Kategori</label>
                <select id="kategori" name="kategori" required>
                    <option value="">Pilih Kategori</option>
                    <option value="Elektronik" {{ old('kategori') === 'Elektronik' ? 'selected' : '' }}>Elektronik</option>
                    <option value="Fashion" {{ old('kategori') === 'Fashion' ? 'selected' : '' }}>Fashion</option>
                    <option value="Alat Tulis" {{ old('kategori') === 'Alat Tulis' ? 'selected' : '' }}>Alat Tulis</option>
                </select>

                @error('kategori')
                    <small>{{ $message }}</small>
                @enderror
            </div>

            {{-- Harga --}}
            <div class="form-group">
                <label for="harga">Harga</label>
                <input
                    type="number"
                    id="harga"
                    name="harga"
                    value="{{ old('harga') }}"
                    placeholder="Masukkan harga produk"
                    min="0"
                    max="9999999999.99"
                    step="0.01"
                    required>

                @error('harga')
                    <small>{{ $message }}</small>
                @enderror
            </div>

            {{-- Stok --}}
            <div class="form-group">
                <label for="stok">Stok</label>
                <input
                    type="number"
                    id="stok"
                    name="stok"
                    value="{{ old('stok') }}"
                    placeholder="Masukkan jumlah stok"
                    min="0"
                    step="1"
                    required>

                @error('stok')
                    <small>{{ $message }}</small>
                @enderror
            </div>

            {{-- Tombol Aksi --}}
            <div class="form-actions">
                <a href="{{ route('admin.produk.index') }}" class="btn-cancel">
                    Batal
                </a>

                <button type="submit" class="btn-primary">
                    Simpan Produk
                </button>
            </div>

        </form>

    </div>

@endsection
