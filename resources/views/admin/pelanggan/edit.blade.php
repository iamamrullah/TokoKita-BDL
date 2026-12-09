@extends('layouts.admin')

@section('title', 'Edit Pelanggan | TokoKita')
@section('header-title', 'Edit Pelanggan')

@section('content')

    <div class="content-header">
        <div>
            <h2>Edit Pelanggan</h2>
            <p>Perbarui informasi pelanggan yang terdaftar di TokoKita.</p>
        </div>
    </div>

    <div class="form-container">

        <form action="{{ route('admin.pelanggan.update', $pelanggan->id_pelanggan) }}" method="POST">
            @csrf
            @method('PATCH')

            {{-- ID Pelanggan --}}
            <div class="form-group">
                <label for="id_pelanggan">ID Pelanggan</label>
                <input
                    type="text"
                    id="id_pelanggan"
                    value="{{ $pelanggan->id_pelanggan }}"
                    readonly>
            </div>

            {{-- Nama Pelanggan --}}
            <div class="form-group">
                <label for="nama">Nama Pelanggan</label>
                <input
                    type="text"
                    id="nama"
                    name="nama"
                    value="{{ old('nama', $pelanggan->nama) }}"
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
                    value="{{ old('kota', $pelanggan->kota) }}"
                    placeholder="Masukkan kota pelanggan"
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
                    value="{{ old('email', $pelanggan->email) }}"
                    placeholder="Masukkan email pelanggan"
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
                    Simpan Perubahan
                </button>
            </div>

        </form>

    </div>

@endsection
