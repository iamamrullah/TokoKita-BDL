@extends('pelanggan.layout')
@section('title', 'Katalog Produk | TokoKita')
@section('content')
<section class="hero">
    <div class="hero-copy"><span class="eyebrow">SELAMAT DATANG DI TOKOKITA</span><h1>Temukan barang yang<br><span>kamu butuhkan.</span></h1><p>Pilih produk favoritmu dan nikmati pengalaman belanja yang praktis.</p><a href="#daftar-produk" class="btn btn-primary">Jelajahi Produk <span>→</span></a></div>
    <div class="hero-art" aria-hidden="true"><div class="hero-circle"></div><div class="hero-bag">🛍️</div><span class="float-chip chip-one">Belanja mudah</span><span class="float-chip chip-two">Pilihan terbaik ✦</span></div>
</section>
<div class="catalog-heading" id="daftar-produk"><div><span class="eyebrow">ETALASE TOKO</span><h2>Produk pilihan</h2><p class="muted">Temukan produk sesuai kebutuhanmu.</p></div><div class="result-count">{{ $produks->total() ?? $produks->count() }} produk ditemukan</div></div>
<div class="catalog-layout">
    <aside class="filter-card">
        <div class="filter-title"><h3>Filter produk</h3><a href="{{ url('/katalog') }}">Reset</a></div>
        <form method="GET" action="{{ url('/katalog') }}" id="filter-form">
            @if(request('q')) <input type="hidden" name="q" value="{{ request('q') }}"> @endif
            <div class="filter-group"><label class="field-label">Kategori</label>
                @foreach(($kategoriList ?? ['Elektronik','Fashion','Alat Tulis']) as $kategori)
                <label class="check-row"><input type="radio" name="kategori" value="{{ $kategori }}" {{ request('kategori') == $kategori ? 'checked' : '' }}><span>{{ $kategori }}</span></label>
                @endforeach
                <label class="check-row"><input type="radio" name="kategori" value="" {{ !request('kategori') ? 'checked' : '' }}><span>Semua kategori</span></label>
            </div>
            <div class="filter-group"><label class="field-label">Rentang harga (Rp)</label><div class="price-inputs"><input type="number" name="min" min="0" placeholder="Minimum" value="{{ request('min') }}"><span>—</span><input type="number" name="max" min="0" placeholder="Maksimum" value="{{ request('max') }}"></div></div>
            <button class="btn btn-primary btn-full" type="submit">Terapkan Filter</button>
        </form>
    </aside>
    <section class="product-area">
        <div class="sort-row"><span class="muted">Menampilkan katalog produk</span><form method="GET" action="{{ url('/katalog') }}" class="sort-form">
            @foreach(request()->except('urut') as $key => $value)<input type="hidden" name="{{ $key }}" value="{{ $value }}">@endforeach
            <label for="urut">Urutkan:</label><select name="urut" id="urut" onchange="this.form.submit()"><option value="default" {{ request('urut') == 'default' ? 'selected' : '' }}>Terbaru</option><option value="termurah" {{ request('urut') == 'termurah' ? 'selected' : '' }}>Termurah</option><option value="termahal" {{ request('urut') == 'termahal' ? 'selected' : '' }}>Termahal</option><option value="nama" {{ request('urut') == 'nama' ? 'selected' : '' }}>Nama A–Z</option></select>
        </form></div>
        <div class="product-grid">
            @forelse($produks as $produk)
            <article class="product-card">
                <div class="product-visual visual-{{ strtolower(str_replace(' ', '-', $produk->kategori)) }}"><span class="product-category">{{ $produk->kategori }}</span><span class="product-emoji">{{ $produk->kategori == 'Elektronik' ? '⌘' : ($produk->kategori == 'Fashion' ? '✧' : '✎') }}</span></div>
                <div class="product-info"><h3>{{ $produk->nama_produk }}</h3><div class="product-price">Rp{{ number_format($produk->harga, 0, ',', '.') }}</div><div class="stock-line">Stok: <b>{{ $produk->stok }}</b></div>
                    <form method="POST" action="{{ url('/keranjang/tambah') }}" class="add-cart-form">@csrf<input type="hidden" name="id_produk" value="{{ $produk->id_produk }}"><label class="sr-only" for="qty-{{ $produk->id_produk }}">Jumlah</label><input id="qty-{{ $produk->id_produk }}" class="qty-input" type="number" name="jumlah" value="1" min="1" max="{{ $produk->stok }}" {{ $produk->stok < 1 ? 'disabled' : '' }}><button class="btn btn-dark" type="submit" {{ $produk->stok < 1 ? 'disabled' : '' }}>＋ Keranjang</button></form>
                </div>
            </article>
            @empty
            <div class="empty-state"><div>⌕</div><h3>Produk tidak ditemukan</h3><p>Coba ubah kata kunci atau filter produk.</p><a class="btn btn-primary" href="{{ url('/katalog') }}">Lihat semua produk</a></div>
            @endforelse
        </div>
        @if(method_exists($produks, 'links'))<div class="pagination-wrap">{{ $produks->withQueryString()->links() }}</div>@endif
    </section>
</div>
@endsection
