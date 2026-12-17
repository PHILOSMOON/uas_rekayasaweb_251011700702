@extends('layouts.app')
@section('title', 'Ubah Kategori')

@section('content')
<div class="tl-kicker-bar" aria-hidden="true"></div>
<h1 class="h2 mb-3">Ubah Kategori</h1>
<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.kategori.update', $kategori) }}">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label" for="nama">Nama Kategori</label>
                <input type="text" id="nama" name="nama" value="{{ old('nama', $kategori->nama) }}" class="form-control @error('nama') is-invalid @enderror" required>
            </div>
            <div class="mb-3">
                <label class="form-label" for="deskripsi">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" rows="3" class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $kategori->deskripsi) }}</textarea>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-success">Perbarui</button>
                <a href="{{ route('admin.kategori.index') }}" class="btn btn-outline-secondary">Kembali</a>
            </div>
        </form>
    </div>
</div>
@endsection
