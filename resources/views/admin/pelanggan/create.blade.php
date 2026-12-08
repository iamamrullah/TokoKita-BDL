
@extends('layouts.admin')

@section('title', 'Tambah Pelanggan | TokoKita')

@section('header-title', 'Tambah Pelanggan')

@section('content')

    <div class="content-header">
        <div>
            <h2>Tambah Pelanggan</h2>
            <p>Masukkan informasi pelanggan baru ke dalam TokoKita.</p>
        </div>
    </div>

    <div class="form-container">

        <form id="formTambahPelanggan">

            <div class="form-group">
                <label for="id_pelanggan">ID Pelanggan</label>
                <input
                    type="text"
                    id="id_pelanggan"
                    name="id_pelanggan"
                    placeholder="Contoh: C07"
                    required>
            </div>

            <div class="form-group">
                <label for="nama">Nama Pelanggan</label>
                <input
                    type="text"
                    id="nama"
                    name="nama"
                    placeholder="Masukkan nama pelanggan"
                    required>
            </div>

            <div class="form-group">
                <label for="kota">Kota</label>
                <input
                    type="text"
                    id="kota"
                    name="kota"
                    placeholder="Masukkan kota asal pelanggan"
                    required>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Contoh: pelanggan@email.com"
                    required>
            </div>

            <div class="form-actions">
                <a href="{{ url('/admin/pelanggan') }}" class="btn-cancel">
                    Batal
                </a>

                <button type="submit" class="btn-primary">
                    Simpan Pelanggan
                </button>
            </div>

        </form>

    </div>

    <script>
        document.getElementById('formTambahPelanggan')
            .addEventListener('submit', function(event) {
                event.preventDefault();

                alert('Form berhasil divalidasi! Penyimpanan data akan dihubungkan dengan backend.');

                this.reset();
            });
    </script>

@endsection
