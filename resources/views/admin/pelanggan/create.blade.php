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

        <form action="{{ route('admin.pelanggan.store') }}" method="POST">
            @csrf

            {{-- ID Pelanggan --}}
            <div class="form-group">
                <label for="id_pelanggan">ID Pelanggan</label>
                <input
                    type="text"
                    id="id_pelanggan"
                    name="id_pelanggan"
                    value="{{ old('id_pelanggan') }}"
                    placeholder="Contoh: C07"
                    maxlength="3"
                    required>

                @error('id_pelanggan')
                    <small>{{ $message }}</small>
                @enderror
            </div>

            {{-- Nama Pelanggan --}}
            <div class="form-group">
                <label for="nama">Nama Pelanggan</label>
                <input
                    type="text"
                    id="nama"
                    name="nama"
                    value="{{ old('nama') }}"
                    placeholder="Masukkan nama pelanggan"
                    maxlength="50"
                    required>

                @error('nama')
                    <small>{{ $message }}</small>
                @enderror
            </div>

            {{-- Kota --}}
            <div class="form-group">
                <label for="kota">Kota</label>
                <input
                    type="text"
                    id="kota"
                    name="kota"
                    value="{{ old('kota') }}"
                    placeholder="Masukkan kota asal pelanggan"
                    maxlength="30">

                @error('kota')
                    <small>{{ $message }}</small>
                @enderror
            </div>

            {{-- Email --}}
            <div class="form-group">
                <label for="email">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Contoh: pelanggan@email.com"
                    maxlength="50">

                @error('email')
                    <small>{{ $message }}</small>
                @enderror
            </div>

            {{-- Tombol Aksi --}}
            <div class="form-actions">
                <a href="{{ route('admin.pelanggan.index') }}" class="btn-cancel">
                    Batal
                </a>

                <button type="submit" class="btn-primary">
                    Simpan Pelanggan
                </button>
            </div>

        </form>

    </div>

@endsection
