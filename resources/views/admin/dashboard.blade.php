
@extends('layouts.admin')

@section('title', 'Dashboard | TokoKita')
@section('header-title', 'Dashboard')

@section('content')

    <div class="welcome-section">
        <div>
            <h2>Selamat Datang, Admin! 👋</h2>
            <p>Berikut ringkasan aktivitas toko TokoKita hari ini.</p>
        </div>
    </div>

    {{-- Ringkasan Data --}}
    <div class="dashboard-cards">

        <div class="dashboard-card">
            <div class="card-icon blue">▣</div>
            <div>
                <p>Total Produk</p>
                <h3>8</h3>
                <span>Produk tersedia</span>
            </div>
        </div>

        <div class="dashboard-card">
            <div class="card-icon purple">♙</div>
            <div>
                <p>Total Pelanggan</p>
                <h3>6</h3>
                <span>Pelanggan terdaftar</span>
            </div>
        </div>

        <div class="dashboard-card">
            <div class="card-icon orange">▤</div>
            <div>
                <p>Total Pesanan</p>
                <h3>8</h3>
                <span>Data pesanan</span>
            </div>
        </div>

        <div class="dashboard-card">
            <div class="card-icon green">Rp</div>
            <div>
                <p>Total Pendapatan</p>
                <h3>Rp 0</h3>
                <span>Ringkasan pendapatan</span>
            </div>
        </div>

    </div>

    {{-- Grafik Dashboard --}}
    <div class="dashboard-chart-grid">

        {{-- Grafik Pendapatan --}}
        <div class="dashboard-panel">
            <h3>Grafik Pendapatan Bulanan</h3>
            <p class="chart-description">
                Contoh perkembangan pendapatan toko selama enam bulan.
            </p>

            <div class="bar-chart">
                <div class="bar-item">
                    <div class="bar-value">2 jt</div>
                    <div class="bar blue-bar" style="height: 40%;"></div>
                    <span>Juli</span>
                </div>

                <div class="bar-item">
                    <div class="bar-value">3 jt</div>
                    <div class="bar blue-bar" style="height: 60%;"></div>
                    <span>Agustus</span>
                </div>

                <div class="bar-item">
                    <div class="bar-value">2,5 jt</div>
                    <div class="bar blue-bar" style="height: 50%;"></div>
                    <span>September</span>
                </div>

                <div class="bar-item">
                    <div class="bar-value">4 jt</div>
                    <div class="bar blue-bar" style="height: 80%;"></div>
                    <span>Oktober</span>
                </div>

                <div class="bar-item">
                    <div class="bar-value">3,5 jt</div>
                    <div class="bar blue-bar" style="height: 70%;"></div>
                    <span>November</span>
                </div>

                <div class="bar-item">
                    <div class="bar-value">5 jt</div>
                    <div class="bar blue-bar" style="height: 100%;"></div>
                    <span>Desember</span>
                </div>
            </div>
        </div>

        {{-- Grafik Status Pesanan --}}
        <div class="dashboard-panel">
            <h3>Status Pesanan</h3>
            <p class="chart-description">
                Contoh pembagian status pesanan toko.
            </p>

            <div class="order-chart">

                <div class="order-chart-item">
                    <div class="order-chart-info">
                        <span>Selesai</span>
                        <strong>4</strong>
                    </div>
                    <div class="order-progress">
                        <div class="progress-fill completed" style="width: 50%;"></div>
                    </div>
                </div>

                <div class="order-chart-item">
                    <div class="order-chart-info">
                        <span>Diproses</span>
                        <strong>2</strong>
                    </div>
                    <div class="order-progress">
                        <div class="progress-fill processing" style="width: 25%;"></div>
                    </div>
                </div>

                <div class="order-chart-item">
                    <div class="order-chart-info">
                        <span>Menunggu</span>
                        <strong>2</strong>
                    </div>
                    <div class="order-progress">
                        <div class="progress-fill waiting" style="width: 25%;"></div>
                    </div>
                </div>

            </div>

            <div class="chart-note">
                Total contoh pesanan: 8
            </div>
        </div>

    </div>

    <div class="dashboard-panel">
        <h3>Aktivitas Toko</h3>
        <p>
            Kelola produk, pelanggan, dan pesanan toko melalui menu
            navigasi di sebelah kiri.
        </p>
    </div>

@endsection
