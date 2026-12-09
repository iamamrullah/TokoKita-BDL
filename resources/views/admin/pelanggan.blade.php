@extends('layouts.admin')

@section('title', 'Pelanggan | TokoKita')
@section('header-title', 'Manajemen Pelanggan')

@section('content')

    <div class="welcome-section">
        <h2>Data Pelanggan</h2>
        <p>Kelola seluruh data pelanggan yang terdaftar di TokoKita.</p>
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

        {{-- Header Daftar Pelanggan --}}
        <div class="product-header">
            <div>
                <h3>Daftar Pelanggan</h3>
                <p>Berikut adalah daftar pelanggan toko.</p>
            </div>

            <a href="{{ route('admin.pelanggan.create') }}" class="btn-primary">
                + Tambah Pelanggan
            </a>
        </div>

        {{-- Pencarian --}}
        @include('partials.admin.search', [
            'action' => route('admin.pelanggan.index'),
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
                            <td>{{ $pelanggan->firstItem() + $index }}</td>
                            <td>{{ $item->id_pelanggan }}</td>
                            <td>{{ $item->nama }}</td>
                            <td>{{ $item->kota ?? '-' }}</td>
                            <td>{{ $item->email ?? '-' }}</td>

                            <td>
                                {{-- Edit --}}
                                <a
                                    href="{{ route('admin.pelanggan.edit', $item->id_pelanggan) }}"
                                    class="btn-secondary">
                                    Edit
                                </a>

                                {{-- Hapus --}}
                                <form
                                    action="{{ route('admin.pelanggan.destroy', $item->id_pelanggan) }}"
                                    method="POST"
                                    style="display: inline;"
                                    onsubmit="return confirm('Apakah kamu yakin ingin menghapus pelanggan {{ $item->nama }}?')">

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
                            <td colspan="6">Belum ada data pelanggan.</td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div style="margin-top: 20px;">
            {{ $pelanggan->links() }}
        </div>

    </div>

@endsection
