<aside class="sidebar">

    {{-- Logo TokoKita --}}
    <div class="sidebar-brand">
        <div class="brand-logo">T</div>
        <span>TokoKita</span>
    </div>

    {{-- Menu Sidebar --}}
    <nav class="sidebar-menu">

        <p class="sidebar-label">MENU UTAMA</p>

        {{-- Dashboard --}}
        <a href="{{ url('/admin/dashboard') }}"
           class="sidebar-link {{ request()->is('admin/dashboard') ? 'active' : '' }}">
            <span class="menu-icon">▦</span>
            <span>Dashboard</span>
        </a>

        {{-- Produk --}}
        <a href="{{ url('/admin/produk') }}"
           class="sidebar-link {{ request()->is('admin/produk*') ? 'active' : '' }}">
            <span class="menu-icon">▣</span>
            <span>Produk</span>
        </a>

        {{-- Pelanggan --}}
        <a href="{{ url('/admin/pelanggan') }}"
           class="sidebar-link {{ request()->is('admin/pelanggan*') ? 'active' : '' }}">
            <span class="menu-icon">♙</span>
            <span>Pelanggan</span>
        </a>

        {{-- Laporan --}}
        <a href="{{ route('admin.laporan.index') }}"
           class="sidebar-link {{ request()->is('admin/laporan*') ? 'active' : '' }}">
            <span class="menu-icon">&#128196;</span>
            <span>Laporan</span>
        </a>

        {{-- Pesanan --}}
        <a href="{{ url('/admin/pesanan') }}"
           class="sidebar-link {{ request()->is('admin/pesanan*') ? 'active' : '' }}">
            <span class="menu-icon">▤</span>
            <span>Pesanan</span>
        </a>

    </nav>

</aside>
