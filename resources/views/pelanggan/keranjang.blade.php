@extends('pelanggan.layout')
@section('title', 'Keranjang Belanja | TokoKita')
@section('content')
<div class="page-heading"><span class="eyebrow">BELANJA KAMU</span><h1>Keranjang belanja</h1><p class="muted">Periksa kembali produk sebelum melanjutkan ke checkout.</p></div>
@if(empty($keranjang) || count($keranjang) === 0)
<div class="empty-state empty-cart"><div>🛒</div><h2>Keranjangmu masih kosong</h2><p>Yuk, temukan produk yang kamu suka.</p><a href="{{ url('/katalog') }}" class="btn btn-primary">Mulai Belanja</a></div>
@else
<div class="cart-layout"><section class="cart-list"><div class="cart-list-head"><span>Produk</span><span>Harga</span><span>Jumlah</span><span>Subtotal</span></div>
@foreach($keranjang as $item)
<div class="cart-item"><div class="cart-product"><div class="mini-product-icon">{{ ($item['kategori'] ?? '') == 'Elektronik' ? '⌘' : ((($item['kategori'] ?? '') == 'Fashion') ? '✧' : '✎') }}</div><div><b>{{ $item['nama_produk'] }}</b><small>{{ $item['kategori'] ?? 'Produk' }}</small></div></div><div class="cart-price">Rp{{ number_format($item['harga'],0,',','.') }}</div>
<form method="POST" action="{{ url('/keranjang/update') }}" class="quantity-form">@csrf<input type="hidden" name="id_produk" value="{{ $item['id_produk'] }}"><input type="number" name="jumlah" min="1" max="{{ $item['stok'] }}" value="{{ $item['jumlah'] }}" aria-label="Jumlah {{ $item['nama_produk'] }}"><button type="submit" class="text-action">Perbarui</button></form>
<div class="cart-subtotal">Rp{{ number_format($item['harga'] * $item['jumlah'],0,',','.') }}<form method="POST" action="{{ url('/keranjang/hapus') }}" class="remove-form">@csrf<input type="hidden" name="id_produk" value="{{ $item['id_produk'] }}"><button type="submit" class="text-danger" data-confirm="Hapus produk ini dari keranjang?">Hapus</button></form></div></div>
@endforeach
<a href="{{ url('/katalog') }}" class="back-link">← Lanjut belanja</a></section>
<aside class="summary-card"><h3>Ringkasan belanja</h3><div class="summary-row"><span>Total produk</span><b>{{ $jumlahKeranjang ?? count($keranjang) }} item</b></div><div class="summary-row summary-total"><span>Total harga</span><strong>Rp{{ number_format($total ?? 0,0,',','.') }}</strong></div><p class="summary-note">Ongkos kirim atau biaya tambahan (jika ada) akan diinformasikan oleh toko.</p><a href="{{ url('/checkout') }}" class="btn btn-primary btn-full">Lanjut Checkout →</a></aside></div>
@endif
@endsection
