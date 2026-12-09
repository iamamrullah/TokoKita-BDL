@extends('layouts.admin')

@section('title', 'Dashboard | TokoKita')
@section('header-title', 'Dashboard')

@section('content')

@php
    $namaBulan = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];

    $pendapatanMaksimum = max(
        1,
        (float) collect($pendapatanPerBulan)->max('pendapatan')
    );

    $statusLabels = [
        'diproses' => 'Diproses',
        'dikirim' => 'Dikirim',
        'selesai' => 'Selesai',
        'batal' => 'Batal',
    ];

    $statusClasses = [
        'diproses' => 'processing',
        'dikirim' => 'waiting',
        'selesai' => 'completed',
        'batal' => 'cancelled',
    ];
@endphp

    {{-- Sambutan --}}
    <div class="welcome-section">
        <div>
            <h2>Selamat Datang, Admin! 👋</h2>
            <p>Berikut ringkasan aktivitas toko TokoKita.</p>
        </div>
    </div>

    {{-- Ringkasan Data --}}
    <div class="dashboard-cards">

        <div class="dashboard-card">
            <div class="card-icon blue">▣</div>
            <div>
                <p>Total Produk</p>
                <h3>{{ number_format($totalProduk, 0, ',', '.') }}</h3>
                <span>Produk terdaftar</span>
            </div>
        </div>

        <div class="dashboard-card">
            <div class="card-icon purple">♙</div>
            <div>
                <p>Total Pelanggan</p>
                <h3>{{ number_format($totalPelanggan, 0, ',', '.') }}</h3>
                <span>Pelanggan terdaftar</span>
            </div>
        </div>

        <div class="dashboard-card">
            <div class="card-icon orange">▤</div>
            <div>
                <p>Total Pesanan</p>
                <h3>{{ number_format($totalPesanan, 0, ',', '.') }}</h3>
                <span>Seluruh status pesanan</span>
            </div>
        </div>

        <div class="dashboard-card">
            <div class="card-icon green">Rp</div>
            <div>
                <p>Total Pendapatan</p>
                <h3>Rp {{ number_format((float) $totalPendapatan, 0, ',', '.') }}</h3>
                <span>Dari pesanan selesai</span>
            </div>
        </div>

    </div>

    {{-- Grafik Dashboard --}}
    <div class="dashboard-chart-grid">

        {{-- Grafik Pendapatan Bulanan --}}
        <div class="dashboard-panel">
            <h3>Grafik Pendapatan Bulanan</h3>
            <p class="chart-description">
                Pendapatan setiap bulan selama tahun 2026,
                tidak termasuk pesanan batal.
            </p>

            @if (count($pendapatanPerBulan) > 0)

                <div class="bar-chart">

                    @foreach ($pendapatanPerBulan as $item)

                        @php
                            $tinggi = ((float) $item->pendapatan / $pendapatanMaksimum) * 100;
                            $bulan = $namaBulan[(int) $item->bulan] ?? $item->bulan;
                        @endphp

                        <div class="bar-item">
                            <div class="bar-value">
                                {{ number_format((float) $item->pendapatan / 1000000, 1, ',', '.') }} jt
                            </div>

                            <div
                                class="bar blue-bar"
                                style="height: {{ $tinggi }}%;"
                                title="Rp {{ number_format((float) $item->pendapatan, 0, ',', '.') }}"
                            ></div>

                            <span>{{ $bulan }}</span>
                        </div>

                    @endforeach

                </div>

            @else
                <p>Belum ada data pendapatan untuk tahun 2026.</p>
            @endif
        </div>

        {{-- Grafik Status Pesanan --}}
        <div class="dashboard-panel">
            <h3>Status Pesanan</h3>
            <p class="chart-description">
                Jumlah pesanan berdasarkan status saat ini.
            </p>

            @if ($totalPesanan > 0)

                <div class="order-chart">

                    @foreach ($pesananPerStatus as $status => $jumlah)

                        @php
                            $persentase = ($jumlah / $totalPesanan) * 100;
                        @endphp

                        <div class="order-chart-item">

                            <div class="order-chart-info">
                                <span>{{ $statusLabels[$status] ?? ucfirst($status) }}</span>
                                <strong>{{ number_format($jumlah, 0, ',', '.') }}</strong>
                            </div>

                            <div class="order-progress">
                                <div
                                    class="progress-fill {{ $statusClasses[$status] ?? 'waiting' }}"
                                    style="width: {{ $persentase }}%;"
                                ></div>
                            </div>

                        </div>

                    @endforeach

                </div>

            @else
                <p>Belum ada data pesanan.</p>
            @endif

            <div class="chart-note">
                Total seluruh pesanan:
                {{ number_format($totalPesanan, 0, ',', '.') }}
            </div>
        </div>

    </div>

    {{-- Tabel Produk Terlaris --}}
    <div class="dashboard-panel" style="margin-bottom: 20px;">
        <h3>5 Produk Terlaris</h3>
        <p class="chart-description">
            Produk berdasarkan jumlah unit yang terjual.
        </p>

        <div class="table-wrapper">
            <table class="product-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Produk</th>
                        <th>Total Terjual</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($produkTerlaris as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->nama_produk }}</td>
                            <td>{{ number_format((int) $item->total_terjual, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3">Belum ada data produk terjual.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Tabel Pelanggan Prioritas --}}
    <div class="dashboard-panel" style="margin-bottom: 20px;">
        <h3>Pelanggan Prioritas</h3>
        <p class="chart-description">
            Pelanggan dengan total belanja tahun 2026 di atas Rp10 juta.
        </p>

        <div class="table-wrapper">
            <table class="product-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Pelanggan</th>
                        <th>Total Belanja</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($pelangganPrioritas as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->nama }}</td>
                            <td>
                                Rp {{ number_format((float) $item->total_belanja, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3">Belum ada pelanggan yang memenuhi kriteria.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Tabel Pendapatan Per Kategori --}}
    <div class="dashboard-panel" style="margin-bottom: 20px;">
        <h3>Pendapatan Per Kategori</h3>
        <p class="chart-description">
            Pendapatan berdasarkan kategori dari pesanan selesai.
        </p>

        <div class="table-wrapper">
            <table class="product-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kategori</th>
                        <th>Pendapatan</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($pendapatanPerKategori as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->kategori }}</td>
                            <td>
                                Rp {{ number_format((float) $item->pendapatan, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3">Belum ada data pendapatan per kategori.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Aktivitas Toko --}}
    <div class="dashboard-panel">
        <h3>Aktivitas Toko</h3>
        <p>
            Kelola produk, pelanggan, dan pesanan toko melalui menu
            navigasi di sebelah kiri.
        </p>
    </div>

@endsection
