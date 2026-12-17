@extends('layouts.app')
@section('title', 'Ubah Produk')

@section('content')
<div class="tl-kicker-bar" aria-hidden="true"></div>
<h1 class="h2 mb-3">Ubah Produk</h1>
<div class="card">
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
