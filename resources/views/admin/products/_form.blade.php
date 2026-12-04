@php
    $product = $product ?? null;
    $isEdit = !empty($product?->exists);
@endphp

<div class="row g-3">
    <div class="col-md-6">
        <label for="nama_produk" class="form-label fw-semibold">Nama Produk <span class="text-danger">*</span></label>
        <input type="text" id="nama_produk" name="nama_produk"
               value="{{ old('nama_produk', $product->nama_produk ?? '') }}"
               class="form-control @error('nama_produk') is-invalid @enderror" required>
        @error('nama_produk')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="kategori" class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
        <input type="text" id="kategori" name="kategori"
               value="{{ old('kategori', $product->kategori ?? '') }}"
               class="form-control @error('kategori') is-invalid @enderror"
               placeholder="Contoh: Bubur, Tim, Sup, Pure, Puding" required>
        @error('kategori')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="harga" class="form-label fw-semibold">Harga (Rp)</label>
        <input type="number" id="harga" name="harga" min="0" step="500"
               value="{{ old('harga', isset($product->harga) ? (int) $product->harga : '') }}"
               class="form-control @error('harga') is-invalid @enderror" placeholder="5000">
        @error('harga')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="usia_bayi" class="form-label fw-semibold">Rekomendasi Usia Bayi <span class="text-danger">*</span></label>
        <input type="text" id="usia_bayi" name="usia_bayi"
               value="{{ old('usia_bayi', $product->usia_bayi ?? '') }}"
               class="form-control @error('usia_bayi') is-invalid @enderror"
               placeholder="Contoh: 6 bulan+" required>
        @error('usia_bayi')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="status" class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
        <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
            @php $selectedStatus = old('status', $product->status ?? 'Tersedia'); @endphp
            <option value="Tersedia" {{ $selectedStatus === 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
            <option value="Habis" {{ $selectedStatus === 'Habis' ? 'selected' : '' }}>Habis</option>
        </select>
        @error('status')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="komposisi" class="form-label fw-semibold">Komposisi Bahan <span class="text-danger">*</span></label>
        <input type="text" id="komposisi" name="komposisi"
               value="{{ old('komposisi', $product->komposisi ?? '') }}"
               class="form-control @error('komposisi') is-invalid @enderror" required>
        @error('komposisi')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="deskripsi" class="form-label fw-semibold">Deskripsi Produk <span class="text-danger">*</span></label>
        <textarea id="deskripsi" name="deskripsi" rows="4"
                  class="form-control @error('deskripsi') is-invalid @enderror" required>{{ old('deskripsi', $product->deskripsi ?? '') }}</textarea>
        @error('deskripsi')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="gambar" class="form-label fw-semibold">
            Gambar Produk @if (! $isEdit) <span class="text-danger">*</span> @endif
        </label>
        <input type="file" id="gambar" name="gambar" accept="image/png,image/jpeg,image/webp"
               class="form-control @error('gambar') is-invalid @enderror" {{ $isEdit ? '' : 'required' }}>
        <small class="text-muted">Format: jpg, jpeg, png, webp. Maksimal 2 MB.</small>
        @error('gambar')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        @if (!empty($product?->gambar_url))
            <div class="mt-2">
                <span class="small text-muted d-block mb-1">Gambar saat ini:</span>
                <img src="{{ $product->gambar_url }}" alt="{{ $product->nama_produk }}"
                     class="img-thumbnail" style="max-height: 130px;">
            </div>
        @endif
    </div>
</div>

<div class="mt-4 d-flex gap-2">
    <button type="submit" class="btn btn-success">
        <i class="bi bi-save me-1"></i> Simpan Produk
    </button>
    <a href="{{ route('admin.products.index') }}" class="btn btn-light border">Batal</a>
</div>
