
@extends('layouts.admin')

@section('title', 'Edit Pelanggan | TokoKita')

@section('header-title', 'Edit Pelanggan')

@section('content')

    {{-- Judul Halaman --}}
    <div class="content-header">
        <div>
            <h2>Edit Pelanggan</h2>
            <p>Perbarui informasi pelanggan yang terdaftar di TokoKita.</p>
        </div>
    </div>

    {{-- Form Edit Pelanggan --}}
    <div class="form-container">

        <form action="#" method="POST">

            {{-- Nama Pelanggan --}}
            <div class="form-group">
                <label for="nama">Nama Pelanggan</label>
                <input
                    type="text"
                    id="nama"
                    name="nama"
                    placeholder="Masukkan nama pelanggan">
            </div>

            {{-- Kota --}}
            <div class="form-group">
                <label for="kota">Kota</label>
                <input
                    type="text"
                    id="kota"
                    name="kota"
                    placeholder="Masukkan kota pelanggan">
            </div>

            {{-- Email --}}
            <div class="form-group">
                <label for="email">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Masukkan email pelanggan">
            </div>

            {{-- Tombol Aksi --}}
            <div class="form-actions">
                <a href="{{ url('/admin/pelanggan') }}" class="btn-cancel">
                    Batal
                </a>

                <button type="submit" class="btn-primary">
                    Simpan Perubahan
                </button>
            </div>

        </form>

    </div>

@endsection
