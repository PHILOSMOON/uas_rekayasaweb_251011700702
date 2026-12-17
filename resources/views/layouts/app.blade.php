<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'TokoLokal') - TokoLokal</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/tokolokal.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="tl-body">
<a href="#main-content" class="skip-link">Langsung ke konten utama</a>

<nav class="navbar navbar-expand-lg navbar-dark tl-navbar mb-4" aria-label="Navigasi utama">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">TokoLokal</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="Buka menu navigasi">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav me-auto gap-lg-1">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Katalog</a>
                </li>
                @auth
                    @if (auth()->user()->isAdmin())
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        @if (Route::has('admin.kategori.index'))
                            <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}" href="{{ route('admin.kategori.index') }}">Kategori</a></li>
                        @endif
                        @if (Route::has('admin.produk.index'))
                            <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.produk.*') ? 'active' : '' }}" href="{{ route('admin.produk.index') }}">Produk</a></li>
                        @endif
                        @if (Route::has('admin.pesanan.index'))
                            <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.pesanan.*') ? 'active' : '' }}" href="{{ route('admin.pesanan.index') }}">Pesanan</a></li>
                        @endif
                    @else
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a></li>
                        @if (Route::has('pesanan.create'))
                            <li class="nav-item"><a class="nav-link {{ request()->routeIs('pesanan.create') ? 'active' : '' }}" href="{{ route('pesanan.create') }}">Buat Pesanan</a></li>
                        @endif
                        @if (Route::has('pesanan.index'))
                            <li class="nav-item"><a class="nav-link {{ request()->routeIs('pesanan.index', 'pesanan.show') ? 'active' : '' }}" href="{{ route('pesanan.index') }}">Pesanan Saya</a></li>
                        @endif
                    @endif
                @endauth
            </ul>
            <ul class="navbar-nav align-items-lg-center gap-2 mt-2 mt-lg-0">
                @auth
                    <li class="nav-item text-white d-flex align-items-center gap-2 me-lg-2">
                        <span>{{ auth()->user()->name }}</span>
                        <span class="tl-role-tag">{{ auth()->user()->role }}</span>
                    </li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-light">Keluar</button>
                        </form>
                    </li>
                @else
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}" href="{{ route('login') }}">Masuk</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('register') ? 'active' : '' }}" href="{{ route('register') }}">Daftar</a></li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<main id="main-content" class="container tl-main pb-5">
    @include('partials.alerts')
    @yield('content')
</main>

<footer class="tl-footer text-center small py-3 mt-4">
    <div class="container">TokoLokal &copy; {{ date('Y') }} | Etalase Produk UMKM Indonesia</div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
