@extends('layouts.admin')

@section('title', 'Laporan | TokoKita')
@section('header-title', 'Laporan Admin')

@section('content')

    <div class="welcome-section">
        <h2>Laporan TokoKita</h2>
        <p>Informasi dan ringkasan data transaksi toko.</p>
    </div>

    {{-- LAPORAN 3E --}}
    <div class="dashboard-panel" style="margin-bottom: 20px;">

        <h3>1. Produk Belum Pernah Dipesan</h3>
        <p class="chart-description">
            Daftar produk yang belum pernah masuk ke dalam pesanan.
        </p>

        <div class="table-wrapper">
            <table class="product-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Produk</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($produkBelumDipesan as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->nama_produk }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2">
                                Semua produk sudah pernah dipesan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

    {{-- LAPORAN 3F --}}
    <div class="dashboard-panel" style="margin-bottom: 20px;">

        <h3>2. Jumlah Pelanggan Per Kota</h3>
        <p class="chart-description">
            Rekapitulasi jumlah pelanggan berdasarkan kota.
        </p>

        <div class="table-wrapper">
            <table class="product-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kota</th>
                        <th>Jumlah Pelanggan</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($pelangganPerKota as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->kota ?? 'Belum diisi' }}</td>
                            <td>
                                {{ number_format($item->jumlah_pelanggan, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3">Belum ada data pelanggan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

    {{-- LAPORAN 3I --}}
    <div class="dashboard-panel" style="margin-bottom: 20px;">

        <h3>3. Pelanggan Belum Pernah Memesan</h3>
        <p class="chart-description">
            Daftar pelanggan yang belum pernah melakukan pemesanan.
        </p>

        <div class="table-wrapper">
            <table class="product-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Pelanggan</th>
                        <th>Email</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($pelangganBelumMemesan as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->nama }}</td>
                            <td>{{ $item->email ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3">
                                Semua pelanggan sudah pernah memesan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

@endsection
