@extends('layouts.admin')

@section('title', 'Kelola Galeri')
@section('page_title', 'Manajemen Galeri')

@section('content')
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <form action="{{ route('admin.galleries.index') }}" method="GET" class="d-flex gap-2">
            <input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm"
                   placeholder="Cari judul atau keterangan..." style="min-width: 230px;">
            <button type="submit" class="btn btn-outline-success btn-sm">Cari</button>
            @if ($search !== '')
                <a href="{{ route('admin.galleries.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            @endif
        </form>

        <a href="{{ route('admin.galleries.create') }}" class="btn btn-success btn-sm">
            <i class="bi bi-plus-circle me-1"></i> Tambah Foto Galeri
        </a>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3" style="width: 60px;">No</th>
                        <th style="width: 110px;">Foto</th>
                        <th>Judul</th>
                        <th>Keterangan</th>
                        <th class="text-end pe-3" style="width: 170px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($galleries as $index => $gallery)
                        <tr>
                            <td class="ps-3">{{ $galleries->firstItem() + $index }}</td>
                            <td>
                                @if ($gallery->gambar_url)
                                    <img src="{{ $gallery->gambar_url }}" alt="{{ $gallery->judul }}"
                                         class="rounded" style="width: 80px; height: 54px; object-fit: cover;">
                                @endif
                            </td>
                            <td class="fw-semibold">{{ $gallery->judul }}</td>
                            <td class="text-muted small">{{ \Illuminate\Support\Str::limit($gallery->keterangan ?? '-', 70) }}</td>
                            <td class="text-end pe-3">
                                <a href="{{ route('admin.galleries.edit', $gallery) }}" class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                <form action="{{ route('admin.galleries.destroy', $gallery) }}" method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus foto galeri ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Belum ada foto galeri ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($galleries->hasPages())
        <div class="card-footer bg-white">
            {{ $galleries->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
