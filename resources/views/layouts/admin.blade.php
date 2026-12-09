<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin TokoKita')</title>

    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>

    <div class="admin-wrapper">

        {{-- Sidebar --}}
        @include('partials.admin.sidebar')

        {{-- Bagian utama --}}
        <div class="main-content">

            {{-- Navbar --}}
            @include('partials.admin.navbar')

            {{-- Isi halaman --}}
            <main class="page-content">
                @yield('content')
            </main>

        </div>

    </div>

    <script src="{{ asset('js/admin.js') }}"></script>
</body>
</html>
