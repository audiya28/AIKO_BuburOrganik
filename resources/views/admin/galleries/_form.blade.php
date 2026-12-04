@php
    $gallery = $gallery ?? null;
    $isEdit = !empty($gallery?->exists);
@endphp

<div class="row g-3">
    <div class="col-12">
        <label for="judul" class="form-label fw-semibold">Judul Foto <span class="text-danger">*</span></label>
        <input type="text" id="judul" name="judul"
               value="{{ old('judul', $gallery->judul ?? '') }}"
               class="form-control @error('judul') is-invalid @enderror" required>
        @error('judul')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="keterangan" class="form-label fw-semibold">Keterangan</label>
        <textarea id="keterangan" name="keterangan" rows="3"
                  class="form-control @error('keterangan') is-invalid @enderror">{{ old('keterangan', $gallery->keterangan ?? '') }}</textarea>
        @error('keterangan')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="gambar" class="form-label fw-semibold">
            Upload Foto @if (! $isEdit) <span class="text-danger">*</span> @endif
        </label>
        <input type="file" id="gambar" name="gambar" accept="image/png,image/jpeg,image/webp"
               class="form-control @error('gambar') is-invalid @enderror" {{ $isEdit ? '' : 'required' }}>
        <small class="text-muted">Format: jpg, jpeg, png, webp. Maksimal 2 MB.</small>
        @error('gambar')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        @if (!empty($gallery?->gambar_url))
            <div class="mt-2">
                <span class="small text-muted d-block mb-1">Foto saat ini:</span>
                <img src="{{ $gallery->gambar_url }}" alt="{{ $gallery->judul }}"
                     class="img-thumbnail" style="max-height: 140px;">
            </div>
        @endif
    </div>
</div>

<div class="mt-4 d-flex gap-2">
    <button type="submit" class="btn btn-success">
        <i class="bi bi-save me-1"></i> Simpan Foto
    </button>
    <a href="{{ route('admin.galleries.index') }}" class="btn btn-light border">Batal</a>
</div>
