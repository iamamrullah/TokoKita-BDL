
@extends('layouts.admin')

@section('title', 'Pesanan | TokoKita')

@section('header-title', 'Manajemen Pesanan')

@section('content')

    {{-- Judul Halaman --}}
    <div class="welcome-section">
        <h2>Data Pesanan</h2>
        <p>Kelola dan pantau seluruh transaksi pesanan pelanggan TokoKita.</p>
    </div>

    <div class="dashboard-panel">

        {{-- Header Daftar Pesanan --}}
        <div class="product-header">
            <div>
                <h3>Daftar Pesanan</h3>
                <p>Berikut adalah daftar transaksi pesanan pelanggan.</p>
            </div>
        </div>

        {{-- Komponen Pencarian --}}
        @include('partials.admin.search', [
            'action' => url('/admin/pesanan'),
            'placeholder' => 'Cari ID pesanan atau pelanggan...'
        ])

        {{-- Tabel Pesanan --}}
        <div class="table-wrapper">
            <table class="product-table">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>ID Pesanan</th>
                        <th>ID Pelanggan</th>
                        <th>Tanggal Pesanan</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($pesanan as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->id_pesanan }}</td>
                            <td>{{ $item->id_pelanggan }}</td>
                            <td>{{ $item->tanggal_pesanan }}</td>

                            <td>
                                Rp {{ number_format($item->total_harga, 0, ',', '.') }}
                            </td>

                            <td>{{ $item->status }}</td>

                            <td>
                                <a
                                    href="{{ url('/admin/pesanan/' . $item->id_pesanan) }}"
                                    class="btn-secondary">
                                    Detail
                                </a>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="7">Belum ada data pesanan.</td>
                        </tr>
                    @endforelse

                </tbody>

            </table>
        </div>

    </div>

@endsection
