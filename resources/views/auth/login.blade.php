@extends('layouts.app')
@section('title', 'Masuk')

@section('content')
<div class="row justify-content-center py-3">
    <div class="col-md-5">
        <div class="card tl-card-elevated">
            <div class="card-body p-4">
                <div class="tl-kicker-bar" aria-hidden="true"></div>
                <h1 class="h3 mb-1">Masuk ke TokoLokal</h1>
                <p class="text-muted small mb-4">Gunakan username atau email yang sudah terdaftar.</p>
                <form method="POST" action="{{ route('login.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="username">Username</label>
                        <input type="text" id="username" name="username" value="{{ old('username') }}" class="form-control @error('username') is-invalid @enderror" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="password">Password</label>
                        <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                    </div>
                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label" for="remember">Ingat saya di perangkat ini</label>
                    </div>
                    <button type="submit" class="btn btn-success w-100">Masuk</button>
                </form>
                <p class="mt-3 mb-0 small text-muted">Belum punya akun? <a href="{{ route('register') }}" class="text-success fw-semibold">Daftar sekarang</a></p>
            </div>
        </div>
    </div>
</div>
@endsection
