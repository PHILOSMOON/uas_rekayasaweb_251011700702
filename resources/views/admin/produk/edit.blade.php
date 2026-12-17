@extends('layouts.app')
@section('title', 'Ubah Produk')

@section('content')
<h2 class="mb-3">Ubah Produk</h2>
<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.produk.update', $produk) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.produk._form', ['produk' => $produk])
            <div class="d-flex gap-2">
                <button class="btn btn-success">Perbarui</button>
                <a href="{{ route('admin.produk.index') }}" class="btn btn-outline-secondary">Kembali</a>
            </div>
        </form>
    </div>
</div>
@endsection
