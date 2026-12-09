@extends('layouts.admin')

@section('title', 'Edit Produk | TokoKita')
@section('header-title', 'Edit Produk')

@section('content')

    <div class="content-header">
        <div>
            <h2>Edit Produk</h2>
            <p>Perbarui informasi produk yang tersedia di TokoKita.</p>
        </div>
    </div>

    <div class="form-container">

        <form action="{{ route('admin.produk.update', $produk->id_produk) }}" method="POST">
            @csrf
            @method('PATCH')

            {{-- Nama Produk --}}
            <div class="form-group">
                <label for="nama_produk">Nama Produk</label>
                <input
                    type="text"
                    id="nama_produk"
                    name="nama_produk"
                    value="{{ old('nama_produk', $produk->nama_produk) }}"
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
                    <option value="Elektronik" {{ old('kategori', $produk->kategori) === 'Elektronik' ? 'selected' : '' }}>Elektronik</option>
                    <option value="Fashion" {{ old('kategori', $produk->kategori) === 'Fashion' ? 'selected' : '' }}>Fashion</option>
                    <option value="Alat Tulis" {{ old('kategori', $produk->kategori) === 'Alat Tulis' ? 'selected' : '' }}>Alat Tulis</option>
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
                    value="{{ old('harga', $produk->harga) }}"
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
                    value="{{ old('stok', $produk->stok) }}"
                    placeholder="Masukkan jumlah stok"
                    min="0"
                    max="2147483647"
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
                    Simpan Perubahan
                </button>
            </div>

        </form>

    </div>

@endsection
