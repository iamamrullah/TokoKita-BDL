
@extends('layouts.admin')

@section('title', 'Pelanggan | TokoKita')

@section('header-title', 'Manajemen Pelanggan')

@section('content')

    {{-- Judul Halaman --}}
    <div class="welcome-section">
        <h2>Data Pelanggan</h2>
        <p>Kelola seluruh data pelanggan yang terdaftar di TokoKita.</p>
    </div>

    <div class="dashboard-panel">

        {{-- Header Daftar Pelanggan --}}
        <div class="product-header">
            <div>
                <h3>Daftar Pelanggan</h3>
                <p>Berikut adalah daftar pelanggan toko.</p>
            </div>

            {{-- Tombol Tambah Pelanggan --}}
            <a href="{{ url('/admin/pelanggan/tambah') }}" class="btn-primary">
                + Tambah Pelanggan
            </a>
        </div>

        {{-- Komponen Pencarian --}}
        @include('partials.admin.search', [
            'action' => url('/admin/pelanggan'),
            'placeholder' => 'Cari nama pelanggan...'
        ])

        {{-- Tabel Pelanggan --}}
        <div class="table-wrapper">
            <table class="product-table">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>ID Pelanggan</th>
                        <th>Nama</th>
                        <th>Kota</th>
                        <th>Email</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($pelanggan as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->id_pelanggan }}</td>
                            <td>{{ $item->nama }}</td>
                            <td>{{ $item->kota }}</td>
                            <td>{{ $item->email }}</td>

                            <td>
                                {{-- Tombol Edit --}}
                                <a href="{{ url('/admin/pelanggan/edit-preview') }}"
                                   class="btn-secondary">
                                    Edit
                                </a>

                                {{-- Komponen Konfirmasi Hapus --}}
                                @include('partials.admin.delete-confirmation', [
                                    'nama' => $item->nama
                                ])
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="6">Belum ada data pelanggan.</td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </div>

@endsection
