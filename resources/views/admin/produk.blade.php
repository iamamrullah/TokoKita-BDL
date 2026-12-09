@extends('layouts.admin')

@section('title', 'Produk | TokoKita')
@section('header-title', 'Manajemen Produk')

@section('content')

    <div class="welcome-section">
        <h2>Data Produk</h2>
        <p>Kelola seluruh produk yang tersedia di toko TokoKita.</p>
    </div>

    {{-- Pesan berhasil --}}
    @if (session('success'))
        <div class="dashboard-panel" style="margin-bottom: 20px; border-left: 4px solid #239B62;">
            {{ session('success') }}
        </div>
    @endif

    {{-- Pesan gagal --}}
    @if (session('error'))
        <div class="dashboard-panel" style="margin-bottom: 20px; border-left: 4px solid #DC2626;">
            {{ session('error') }}
        </div>
    @endif

    {{-- Pesan validasi --}}
    @if ($errors->any())
        <div class="dashboard-panel" style="margin-bottom: 20px;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="dashboard-panel">

        <div class="product-header">
            <div>
                <h3>Daftar Produk</h3>
                <p>Berikut adalah daftar produk toko.</p>
            </div>

            <a href="{{ route('admin.produk.create') }}" class="btn-primary">
                + Tambah Produk
            </a>
        </div>

        {{-- Pencarian --}}
        @include('partials.admin.search', [
            'action' => route('admin.produk.index'),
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
                            <td>{{ $produk->firstItem() + $index }}</td>
                            <td>{{ $item->id_produk }}</td>
                            <td>{{ $item->nama_produk }}</td>
                            <td>{{ $item->kategori }}</td>
                            <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                            <td>{{ $item->stok }}</td>

                            <td>
                                {{-- Edit --}}
                                <a
                                    href="{{ route('admin.produk.edit', $item->id_produk) }}"
                                    class="btn-secondary">
                                    Edit
                                </a>

                                {{-- Hapus --}}
                                <form
                                    action="{{ route('admin.produk.destroy', $item->id_produk) }}"
                                    method="POST"
                                    style="display: inline;"
                                    onsubmit="return confirm('Apakah kamu yakin ingin menghapus produk ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn-danger">
                                        Hapus
                                    </button>
                                </form>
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

        {{-- Pagination --}}
        <div style="margin-top: 20px;">
            {{ $produk->links() }}
        </div>

    </div>

@endsection
