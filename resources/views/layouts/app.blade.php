<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {{-- Token CSRF untuk fetch/Axios & form (semua form wajib @csrf) --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'TokoLokal') - TokoLokal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @stack('styles')
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-success mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">TokoLokal</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            {{-- Navigasi dinamis sesuai role --}}
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Katalog</a></li>
                @auth
                    @if (auth()->user()->isAdmin())
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        @if (Route::has('admin.kategori.index'))
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.kategori.index') }}">Kategori</a></li>
                        @endif
                        @if (Route::has('admin.produk.index'))
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.produk.index') }}">Produk</a></li>
                        @endif
                        @if (Route::has('admin.pesanan.index'))
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.pesanan.index') }}">Pesanan</a></li>
                        @endif
                    @else
                        <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a></li>
                        @if (Route::has('pesanan.create'))
                            <li class="nav-item"><a class="nav-link" href="{{ route('pesanan.create') }}">Buat Pesanan</a></li>
                        @endif
                        @if (Route::has('pesanan.index'))
                            <li class="nav-item"><a class="nav-link" href="{{ route('pesanan.index') }}">Pesanan Saya</a></li>
                        @endif
                    @endif
                @endauth
            </ul>
            <ul class="navbar-nav align-items-lg-center">
                @auth
                    <li class="nav-item text-white me-3">
                        {{ auth()->user()->name }}
                        <span class="badge bg-light text-success">{{ auth()->user()->role }}</span>
                    </li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="btn btn-sm btn-outline-light">Logout</button>
                        </form>
                    </li>
                @else
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Registrasi</a></li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<main class="container pb-5">
    @include('partials.alerts')
    @yield('content')
</main>

<footer class="text-center text-muted small py-3">TokoLokal &copy; {{ date('Y') }} - UAS Rekayasa Web</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
