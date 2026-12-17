@extends('layouts.app')
@section('title', 'Tambah Produk')

@section('content')
<div class="tl-kicker-bar" aria-hidden="true"></div>
<h1 class="h2 mb-3">Tambah Produk</h1>
<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.produk.store') }}" enctype="multipart/form-data">
            @csrf
            @include('admin.produk._form', ['produk' => null])
            <div class="d-flex gap-2">
                <button class="btn btn-success">Simpan</button>
                <a href="{{ route('admin.produk.index') }}" class="btn btn-outline-secondary">Kembali</a>
            </div>
        </form>
    </div>
</div>
@endsection
