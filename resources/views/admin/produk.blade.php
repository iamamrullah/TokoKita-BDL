
@extends('layouts.admin')

@section('title', 'Produk | TokoKita')

@section('header-title', 'Manajemen Produk')

@section('content')

    <div class="welcome-section">
        <h2>Data Produk</h2>
        <p>Kelola seluruh produk yang tersedia di toko TokoKita.</p>
    </div>

    <div class="dashboard-panel">

        <div class="product-header">
            <div>
                <h3>Daftar Produk</h3>
                <p>Berikut adalah daftar produk toko.</p>
            </div>

            {{-- Tombol Tambah Produk --}}
            <a href="{{ url('/admin/produk/tambah') }}" class="btn-primary">
                + Tambah Produk
            </a>
        </div>

        {{-- Komponen Pencarian --}}
        @include('partials.admin.search', [
            'action' => url('/admin/produk'),
            'placeholder' => 'Cari nama produk...'
        ])

        {{-- Tabel Produk --}}
        <div class="table-wrapper">
            <table class="product-table">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>ID Produk</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($produk as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->id_produk }}</td>
                            <td>{{ $item->nama_produk }}</td>
                            <td>{{ $item->kategori }}</td>
                            <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                            <td>{{ $item->stok }}</td>

                            <td>
                                {{-- Tombol Edit --}}
                                <a href="{{ url('/admin/produk/edit-preview') }}"
                                   class="btn-secondary">
                                    Edit
                                </a>

                                {{-- Komponen Konfirmasi Hapus --}}
                                @include('partials.admin.delete-confirmation', [
                                    'nama' => $item->nama_produk
                                ])
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="7">Belum ada data produk.</td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </div>

@endsection
