@php
    $article = $article ?? null;
@endphp

<div class="row g-3">
    <div class="col-12">
        <label for="judul" class="form-label fw-semibold">Judul Artikel <span class="text-danger">*</span></label>
        <input type="text" id="judul" name="judul"
               value="{{ old('judul', $article->judul ?? '') }}"
               class="form-control @error('judul') is-invalid @enderror" required>
        @error('judul')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="status" class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
        <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
            @php $selectedStatus = old('status', $article->status ?? 'draft'); @endphp
            <option value="draft" {{ $selectedStatus === 'draft' ? 'selected' : '' }}>Draft</option>
            <option value="publish" {{ $selectedStatus === 'publish' ? 'selected' : '' }}>Publish</option>
        </select>
        @error('status')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="tanggal_publish" class="form-label fw-semibold">Tanggal Publish</label>
        <input type="date" id="tanggal_publish" name="tanggal_publish"
               value="{{ old('tanggal_publish', isset($article->tanggal_publish) ? $article->tanggal_publish->format('Y-m-d') : '') }}"
               class="form-control @error('tanggal_publish') is-invalid @enderror">
        <small class="text-muted">Jika status Publish dan dikosongkan, otomatis terisi tanggal hari ini.</small>
        @error('tanggal_publish')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="isi" class="form-label fw-semibold">Isi Artikel <span class="text-danger">*</span></label>
        <textarea id="isi" name="isi" rows="7"
                  class="form-control @error('isi') is-invalid @enderror" required>{{ old('isi', $article->isi ?? '') }}</textarea>
        @error('isi')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="gambar" class="form-label fw-semibold">Gambar Artikel</label>
        <input type="file" id="gambar" name="gambar" accept="image/png,image/jpeg,image/webp"
               class="form-control @error('gambar') is-invalid @enderror">
        <small class="text-muted">Format: jpg, jpeg, png, webp. Maksimal 2 MB.</small>
        @error('gambar')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        @if (!empty($article?->gambar_url))
            <div class="mt-2">
                <span class="small text-muted d-block mb-1">Gambar saat ini:</span>
                <img src="{{ $article->gambar_url }}" alt="{{ $article->judul }}"
                     class="img-thumbnail" style="max-height: 130px;">
            </div>
        @endif
    </div>
</div>

<div class="mt-4 d-flex gap-2">
    <button type="submit" class="btn btn-success">
        <i class="bi bi-save me-1"></i> Simpan Artikel
    </button>
    <a href="{{ route('admin.articles.index') }}" class="btn btn-light border">Batal</a>
</div>
