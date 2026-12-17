<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Buku Tamu Bea Cukai')</title>

    @vite([
        'resources/css/app.css',
        'resources/css/tamu.css',
        'resources/js/app.js'
    ])
</head>
<body>

    <header class="topbar">
        <div class="brand">
            <div class="brand-icon">BC</div>
            <div>
                <h2>BEA CUKAI</h2>
                <span>BUKU TAMU & LAYANAN</span>
            </div>
        </div>

        <nav class="navigation">
            @auth
                <a href="{{ route('tamu.create') }}"
                   class="{{ request()->routeIs('tamu.create') ? 'active' : '' }}">
                    Form Tamu
                </a>

                <a href="{{ route('tamu.index') }}"
                   class="{{ request()->routeIs('tamu.index') ? 'active' : '' }}">
                    Daftar Kunjungan
                </a>

                <a href="{{ route('tamu.rekap') }}"
                   class="{{ request()->routeIs('tamu.rekap') ? 'active' : '' }}">
                    Rekap
                </a>

                <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn-secondary" style="cursor: pointer;">
                        Logout
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}"
                   class="{{ request()->routeIs('login') ? 'active' : '' }}">
                    Login Petugas
                </a>
            @endauth
        </nav>
    </header>

    <main class="main-container">
        @if(session('success'))
            <div class="alert success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert error">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="footer">
        <p>© {{ date('Y') }} Sistem Buku Tamu Bea Cukai</p>
        <span>Pelayanan Publik yang Transparan dan Profesional</span>
    </footer>

    @stack('scripts')
</body>
</html>