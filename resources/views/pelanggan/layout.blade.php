<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TokoKita')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/pelanggan.css') }}">
    @stack('styles')
</head>
<body>
<header class="topbar">
    <div class="container nav-wrap">
        <a href="{{ url('/katalog') }}" class="brand"><span class="brand-mark">T</span><span>Toko<span class="brand-accent">Kita</span></span></a>
        <form class="nav-search" method="GET" action="{{ url('/katalog') }}">
            <span class="search-icon">⌕</span>
            <input type="search" name="q" placeholder="Cari produk..." value="{{ request('q') }}" aria-label="Cari produk">
            <button type="submit">Cari</button>
        </form>
        <nav class="nav-actions">
            <a href="{{ url('/keranjang') }}" class="cart-link"><span>♧</span> Keranjang <b class="cart-count">{{ $jumlahKeranjang ?? 0 }}</b></a>
            <a href="{{ url('/checkout') }}" class="login-link">Checkout</a>
        </nav>
    </div>
</header>
<main class="container page-content">
    @if (session('success'))
        <div class="alert alert-success">✓ {{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-error">! {{ session('error') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-error">Periksa kembali data yang dimasukkan: {{ $errors->first() }}</div>
    @endif
    @yield('content')
</main>
<footer class="footer"><div class="container footer-inner"><a href="{{ url('/katalog') }}" class="brand"><span class="brand-mark">T</span><span>Toko<span class="brand-accent">Kita</span></span></a><span>Belanja mudah, nyaman, dan praktis.</span><span>© {{ date('Y') }} TokoKita</span></div></footer>
<script src="{{ asset('js/pelanggan.js') }}"></script>
@stack('scripts')
</body>
</html>
