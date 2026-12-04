@extends('pelanggan.layout')
@section('title', 'Checkout | TokoKita')
@section('content')
<div class="page-heading"><span class="eyebrow">SATU LANGKAH LAGI</span><h1>Selesaikan pesananmu</h1><p class="muted">Masukkan identitas agar pesanan dapat diproses.</p></div>
@if(empty($keranjang) || count($keranjang) === 0)
<div class="empty-state"><div>🛒</div><h2>Belum ada produk untuk checkout</h2><a href="{{ url('/katalog') }}" class="btn btn-primary">Kembali ke katalog</a></div>
@else
<form method="POST" action="{{ url('/checkout') }}" class="checkout-layout">@csrf
<section class="checkout-card"><div class="section-title"><span class="step-number">1</span><div><h2>Informasi pelanggan</h2><p class="muted">Data ini digunakan untuk mencatat pesananmu.</p></div></div>
<div class="form-grid"><div class="form-field full-field"><label for="nama">Nama lengkap</label><input id="nama" name="nama" type="text" maxlength="100" value="{{ old('nama', $pelanggan->nama ?? '') }}" placeholder="Masukkan nama lengkap" required></div><div class="form-field"><label for="kota">Kota</label><input id="kota" name="kota" type="text" maxlength="80" value="{{ old('kota', $pelanggan->kota ?? '') }}" placeholder="Contoh: Surabaya" required></div><div class="form-field"><label for="email">Email</label><input id="email" name="email" type="email" maxlength="120" value="{{ old('email', $pelanggan->email ?? '') }}" placeholder="nama@email.com" required></div></div>
<div class="checkout-hint">Pastikan alamat email yang dimasukkan aktif dan penulisan data sudah benar.</div></section>
<aside class="summary-card order-summary"><h3>Ringkasan pesanan</h3>@foreach($keranjang as $item)<div class="order-line"><span>{{ $item['nama_produk'] }} <small>× {{ $item['jumlah'] }}</small></span><b>Rp{{ number_format($item['harga'] * $item['jumlah'],0,',','.') }}</b></div>@endforeach<div class="summary-row summary-total"><span>Total pembayaran</span><strong>Rp{{ number_format($total ?? 0,0,',','.') }}</strong></div><button type="submit" class="btn btn-primary btn-full" data-confirm="Buat pesanan sekarang?">Buat Pesanan</button><a href="{{ url('/keranjang') }}" class="back-link centered-link">← Kembali ke keranjang</a></aside>
</form>
@endif
@endsection
