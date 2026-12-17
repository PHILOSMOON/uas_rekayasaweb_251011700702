<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label fw-semibold" for="nama">Nama Produk</label>
        <input type="text" id="nama" name="nama" value="{{ old('nama', $produk?->nama) }}" class="form-control @error('nama') is-invalid @enderror" required>
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label fw-semibold" for="kategori_id">Kategori</label>
        <select id="kategori_id" name="kategori_id" class="form-select @error('kategori_id') is-invalid @enderror" required>
            <option value="">-- Pilih Kategori --</option>
            @foreach ($kategori as $kat)
                <option value="{{ $kat->id }}" @selected((int) old('kategori_id', $produk?->kategori_id) === $kat->id)>{{ $kat->nama }}</option>
            @endforeach
        </select>
    </div>
</div>
<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label fw-semibold" for="harga">Harga (Rp)</label>
        <input type="number" id="harga" name="harga" min="100" value="{{ old('harga', $produk?->harga) }}" class="form-control @error('harga') is-invalid @enderror" required>
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label fw-semibold" for="stok">Stok</label>
        <input type="number" id="stok" name="stok" min="0" value="{{ old('stok', $produk?->stok ?? 0) }}" class="form-control @error('stok') is-invalid @enderror" required>
    </div>
</div>
<div class="mb-3">
    <label class="form-label fw-semibold" for="deskripsi">Deskripsi</label>
    <textarea id="deskripsi" name="deskripsi" rows="3" class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $produk?->deskripsi) }}</textarea>
</div>
<div class="mb-3">
    <label class="form-label fw-semibold" for="foto">Foto Produk (JPG/PNG, maks. 2 MB)</label>
    <input type="file" id="foto" name="foto" accept="image/jpeg,image/png" class="form-control @error('foto') is-invalid @enderror">
    @if ($produk?->foto_url)
        <div class="mt-2">
            <img src="{{ $produk->foto_url }}" alt="{{ $produk->nama }}" width="120" height="120" class="rounded border" style="max-height: 120px; width: auto; object-fit: cover;">
        </div>
    @endif
</div>
<div class="form-check mb-3">
    <input type="checkbox" class="form-check-input" id="aktif" name="aktif" value="1" @checked(old('aktif', $produk?->aktif ?? true))>
    <label class="form-check-label" for="aktif">Tampilkan di katalog (Aktif)</label>
</div>
