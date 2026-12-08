@extends('pelanggan.layout')

@section('title', 'Checkout | TokoKita')

@section('content')
    <div class="page-heading">
        <span class="eyebrow">SATU LANGKAH LAGI</span>
        <h1>Selesaikan pesananmu</h1>
        <p class="muted">Pilih pelanggan untuk mencatat pesanan.</p>
    </div>

    @if(empty($keranjang) || count($keranjang) === 0)
        <div class="empty-state">
            <div>🛒</div>
            <h2>Belum ada produk untuk checkout</h2>
            <a href="{{ url('/katalog') }}" class="btn btn-primary">
                Kembali ke katalog
            </a>
        </div>
    @else
        <form method="POST" action="{{ url('/checkout') }}" class="checkout-layout">
            @csrf

            <section class="checkout-card">
                <div class="section-title">
                    <span class="step-number">1</span>
                    <div>
                        <h2>Informasi pelanggan</h2>
                        <p class="muted">
                            Pilih pelanggan yang sudah terdaftar.
                        </p>
                    </div>
                </div>

                <div class="form-grid">
                    <div class="form-field full-field">
                        <label for="id_pelanggan">
                            Pelanggan
                        </label>

                        <select id="id_pelanggan" name="id_pelanggan" required>
                            <option value="">
                                -- Pilih pelanggan --
                            </option>

                            @foreach($pelangganList as $pelanggan)
                                <option value="{{ $pelanggan->id_pelanggan }}" {{ old('id_pelanggan') == $pelanggan->id_pelanggan ? 'selected' : '' }}>
                                    {{ $pelanggan->id_pelanggan }}
                                    - {{ $pelanggan->nama }}
                                    ({{ $pelanggan->kota }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="checkout-hint">
                    Pastikan pelanggan yang dipilih sudah sesuai
                    sebelum membuat pesanan.
                </div>
            </section>

            <aside class="summary-card order-summary">
                <h3>Ringkasan pesanan</h3>

                @foreach($keranjang as $item)
                    <div class="order-line">
                        <span>
                            {{ $item['nama_produk'] }}
                            <small>× {{ $item['jumlah'] }}</small>
                        </span>

                        <b>
                            Rp{{ number_format(
                        $item['harga'] * $item['jumlah'],
                        0,
                        ',',
                        '.'
                    ) }}
                        </b>
                    </div>
                @endforeach

                <div class="summary-row summary-total">
                    <span>Total pembayaran</span>
                    <strong>
                        Rp{{ number_format($total ?? 0, 0, ',', '.') }}
                    </strong>
                </div>

                <button type="submit" class="btn btn-primary btn-full" data-confirm="Buat pesanan sekarang?">
                    Buat Pesanan
                </button>

                <a href="{{ url('/keranjang') }}" class="back-link centered-link">
                    ← Kembali ke keranjang
                </a>
            </aside>
        </form>
    @endif
@endsection