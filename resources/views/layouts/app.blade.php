<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#14532D">
    <title>@yield('title', 'CampRent') - Penyewaan Alat Camping</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/camprent.css') }}" rel="stylesheet">
</head>
<body class="app-shell d-flex flex-column min-vh-100">
@auth
    @php($displayRole = auth()->user()->role === 'user' ? 'penyewa' : auth()->user()->role)
@endauth
<nav class="navbar navbar-expand-xxl camprent-navbar sticky-top">
    <div class="container">
        <a class="navbar-brand camprent-brand" href="{{ route('katalog.index') }}" aria-label="CampRent, beranda">
            <span class="camprent-brand__mark" aria-hidden="true">
                <svg viewBox="0 0 48 48" fill="none">
                    <path d="M5 36.5 18.5 13l8 13.5 4-6.5L43 36.5H5Z" fill="currentColor" opacity=".16"/>
                    <path d="m7 35 11.5-20L30 35M24 35l7-12 10 12M4 39h40" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="m15.5 35 3-5 3 5M29 35l2-3.5 2 3.5" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </span>
            <span>Camp<span class="camprent-brand__accent">Rent</span></span>
        </a>

        <button class="navbar-toggler camprent-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#camprentNavigation" aria-controls="camprentNavigation"
                aria-expanded="false" aria-label="Buka navigasi">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="camprentNavigation">
            <ul class="navbar-nav me-auto camprent-nav-links">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('katalog.index') }}">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('katalog.index') }}#katalog">Katalog Alat</a>
                </li>
                @auth
                    @if($displayRole === 'penyewa')
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('transaksi.riwayat') }}">Riwayat Sewa</a>
                        </li>
                    @elseif(in_array($displayRole, ['admin', 'petugas'], true))
                        @php($panelRoutePrefix = $displayRole === 'petugas' ? 'petugas.' : 'admin.')
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route($panelRoutePrefix . 'dashboard') }}">Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route($panelRoutePrefix . 'alat.index') }}">Kelola Alat</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route($panelRoutePrefix . 'transaksi.index') }}">Kelola Transaksi</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route($panelRoutePrefix . 'laporan.index') }}">Laporan Bulanan</a>
                        </li>
                        @if($displayRole === 'admin')
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.users.index') }}">Kelola Role</a>
                            </li>
                        @endif
                    @endif
                @endauth
            </ul>

            <div class="camprent-nav-account">
                @auth
                    <div class="camprent-account">
                        <span class="camprent-account__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none">
                                <path d="M20 21a8 8 0 0 0-16 0M12 12a5 5 0 1 0 0-10 5 5 0 0 0 0 10Z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                            </svg>
                        </span>
                        <span class="camprent-account__details">
                            <span class="camprent-account__name">{{ auth()->user()->name }}</span>
                            <span class="camprent-account__role">{{ ucfirst($displayRole) }}</span>
                        </span>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-logout">Logout</button>
                    </form>
                @else
                    <a class="btn btn-login" href="{{ route('login') }}">Login</a>
                    <a class="btn btn-success btn-register" href="{{ route('register') }}">Daftar</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<main class="container app-content flex-grow-1">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger" role="alert">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>

<footer class="camprent-footer mt-auto">
    <div class="camprent-footer__landscape" aria-hidden="true">
        <svg viewBox="0 0 1440 120" preserveAspectRatio="none" fill="none">
            <path d="M0 85 145 35l90 40 122-61 151 68 139-48 114 43 159-60 133 52 133-35 154 48v38H0V85Z" fill="currentColor" opacity=".22"/>
            <path d="m0 97 155-40 114 31 130-45 143 53 130-30 137 35 133-47 150 42 122-32 126 36v20H0V97Z" fill="currentColor" opacity=".35"/>
        </svg>
    </div>
    <div class="container camprent-footer__content">
        <a class="camprent-brand camprent-brand--footer" href="{{ route('katalog.index') }}">
            <span class="camprent-brand__mark" aria-hidden="true">
                <svg viewBox="0 0 48 48" fill="none">
                    <path d="M5 36.5 18.5 13l8 13.5 4-6.5L43 36.5H5Z" fill="currentColor" opacity=".16"/>
                    <path d="m7 35 11.5-20L30 35M24 35l7-12 10 12M4 39h40" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="m15.5 35 3-5 3 5M29 35l2-3.5 2 3.5" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </span>
            <span>Camp<span class="camprent-brand__accent">Rent</span></span>
        </a>
        <p class="camprent-footer__slogan">Explore More, Rent Better</p>
        <p class="camprent-footer__copyright">© {{ date('Y') }} CampRent. Sistem Penyewaan Alat Camping & Outdoor.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
