
@extends('layouts.admin')

@section('title', 'Detail Pesanan | TokoKita')
@section('header-title', 'Detail Pesanan')

@section('content')

@if (session('success'))
    <div class="status-feedback success">
        {{ session('success') }}
    </div>
@endif

@if ($errors->has('status'))
    <div class="status-feedback error">
        {{ $errors->first('status') }}
    </div>
@endif

    {{-- Header Halaman --}}
    <div class="welcome-section detail-page-header">
        <div>
            <h2>Detail Pesanan</h2>
            <p>Informasi lengkap transaksi pelanggan TokoKita.</p>
        </div>

        <a href="{{ url('/admin/pesanan') }}" class="btn-secondary">
            ← Kembali
        </a>
    </div>

    {{-- Informasi Pesanan --}}
    <div class="dashboard-panel">

        <div class="detail-header">
            <div>
                <h3>Pesanan {{ $detail['id_pesanan'] }}</h3>
                <p>Tanggal: {{ $detail['tanggal_pesanan'] }}</p>
            </div>


        <div class="status-management">

            {{-- Status saat ini --}}
            <span class="status-badge">
                {{ ucfirst($detail['status']) }}
            </span>

            {{-- Status diproses --}}
            @if ($detail['status'] === 'diproses')

                <form
                    action="{{ route('admin.pesanan.update-status', $detail['id_pesanan']) }}"
                    method="POST"
                    class="status-update-form"
                >
                    @csrf
                    @method('PATCH')

                    <select name="status" required>
                        <option value="">Pilih status berikutnya</option>
                        <option value="dikirim">Dikirim</option>
                        <option value="batal">Dibatalkan</option>
                    </select>

                    <button
                        type="submit"
                        class="btn-primary"
                        onclick="return confirm('Yakin ingin mengubah status pesanan?')"
                    >
                        Simpan Status
                    </button>
                </form>

            {{-- Status dikirim --}}
            @elseif ($detail['status'] === 'dikirim')

                <form
                    action="{{ route('admin.pesanan.update-status', $detail['id_pesanan']) }}"
                    method="POST"
                    class="status-update-form"
                >
                    @csrf
                    @method('PATCH')

                    <input type="hidden" name="status" value="selesai">

                    <button
                        type="submit"
                        class="btn-primary"
                        onclick="return confirm('Konfirmasi pesanan telah selesai?')"
                    >
                        Tandai Selesai
                    </button>
                </form>

            {{-- Status akhir --}}
            @else

                <small class="status-final-note">
                    Status pesanan sudah final dan tidak dapat diubah.
                </small>

            @endif

        </div>

        </div>

        <hr>

        {{-- Informasi Pelanggan --}}
        <h3 class="detail-section-title">Informasi Pelanggan</h3>

        <div class="detail-info-grid">
            <div>
                <span>ID Pelanggan</span>
                <strong>{{ $detail['id_pelanggan'] }}</strong>
            </div>

            <div>
                <span>Nama Pelanggan</span>
                <strong>{{ $detail['nama_pelanggan'] }}</strong>
            </div>

            <div>
                <span>Kota</span>
                <strong>{{ $detail['kota'] }}</strong>
            </div>
        </div>

        <hr>

        {{-- Daftar Produk --}}
        <h3 class="detail-section-title">Daftar Produk</h3>

        <div class="table-wrapper">
            <table class="product-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Produk</th>
                        <th>Jumlah</th>
                        <th>Harga</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($detail['produk'] as $index => $produk)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $produk['nama_produk'] }}</td>
                            <td>{{ $produk['jumlah'] }}</td>
                            <td>
                                Rp {{ number_format($produk['harga'], 0, ',', '.') }}
                            </td>
                            <td>
                                Rp {{ number_format($produk['jumlah'] * $produk['harga'], 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Total Pembayaran --}}
        <div class="detail-total">
            <span>Total Pembayaran</span>
            <strong>
                Rp {{ number_format($detail['total_harga'], 0, ',', '.') }}
            </strong>
        </div>

    </div>

@endsection
