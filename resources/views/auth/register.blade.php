@extends('layouts.app')
@section('title', 'Daftar Akun')

@section('content')
<div class="row justify-content-center py-2">
    <div class="col-md-6">
        <div class="card tl-card-elevated">
            <div class="card-body p-4">
                <div class="tl-kicker-bar" aria-hidden="true"></div>
                <h1 class="h3 mb-1">Buat Akun Pelanggan</h1>
                <p class="text-muted small mb-4">Isi data berikut untuk mulai memesan produk UMKM.</p>
                <form method="POST" action="{{ route('register.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="name">Nama Lengkap</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="username">Username</label>
                        <input type="text" id="username" name="username" value="{{ old('username') }}" class="form-control @error('username') is-invalid @enderror" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="email">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold" for="password">Password</label>
                            <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                            <div class="form-text">Minimal 8 karakter, kombinasi huruf dan angka.</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold" for="password_confirmation">Ulangi Password</label>
                            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="telepon">Nomor Telepon (opsional)</label>
                        <input type="text" id="telepon" name="telepon" value="{{ old('telepon') }}" class="form-control @error('telepon') is-invalid @enderror">
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold" for="alamat">Alamat Pengiriman (opsional)</label>
                        <textarea id="alamat" name="alamat" rows="2" class="form-control @error('alamat') is-invalid @enderror">{{ old('alamat') }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-success w-100">Buat Akun</button>
                </form>
                <p class="mt-3 mb-0 small text-muted">Sudah punya akun? <a href="{{ route('login') }}" class="text-success fw-semibold">Masuk di sini</a></p>
            </div>
        </div>
    </div>
</div>
@endsection
