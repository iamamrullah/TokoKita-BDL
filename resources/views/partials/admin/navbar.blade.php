<header class="admin-navbar">

    <div class="navbar-heading">
        <h1>@yield('header-title', 'Dashboard')</h1>
        <p>Selamat datang di panel admin TokoKita</p>
    </div>

    <div class="navbar-profile">

        {{-- Avatar Admin --}}
        <div class="profile-avatar">
            {{ strtoupper(substr(session('admin_name', 'Administrator'), 0, 1)) }}
        </div>

        {{-- Informasi Admin --}}
        <div class="profile-info">
            <span class="profile-name">
                {{ session('admin_name', 'Administrator') }}
            </span>

            <span class="profile-role">
                Admin TokoKita
            </span>
        </div>

        {{-- Tombol Logout --}}
        <form
            action="{{ route('admin.logout') }}"
            method="POST"
            class="logout-form"
        >
            @csrf

            <button type="submit" class="btn-logout">
                Keluar
            </button>
        </form>

    </div>

</header>
