@extends('layouts.admin')

@section('title', 'Kelola Artikel')
@section('page_title', 'Manajemen Artikel / Berita')

@section('content')
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <form action="{{ route('admin.articles.index') }}" method="GET" class="d-flex gap-2">
            <input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm"
                   placeholder="Cari judul atau status..." style="min-width: 230px;">
            <button type="submit" class="btn btn-outline-success btn-sm">Cari</button>
            @if ($search !== '')
                <a href="{{ route('admin.articles.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            @endif
        </form>

        <a href="{{ route('admin.articles.create') }}" class="btn btn-success btn-sm">
            <i class="bi bi-plus-circle me-1"></i> Tambah Artikel
        </a>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3" style="width: 60px;">No</th>
                        <th style="width: 90px;">Gambar</th>
                        <th>Judul Artikel</th>
                        <th>Status</th>
                        <th>Tanggal Publish</th>
                        <th class="text-end pe-3" style="width: 170px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($articles as $index => $article)
                        <tr>
                            <td class="ps-3">{{ $articles->firstItem() + $index }}</td>
                            <td>
                                @if ($article->gambar_url)
                                    <img src="{{ $article->gambar_url }}" alt="{{ $article->judul }}"
                                         class="rounded" style="width: 64px; height: 48px; object-fit: cover;">
                                @else
                                    <span class="badge bg-light text-muted border">Tidak ada</span>
                                @endif
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $article->judul }}</div>
                                <small class="text-muted">{{ $article->slug }}</small>
                            </td>
                            <td>
                                <span class="badge {{ $article->status === 'publish' ? 'bg-success' : 'bg-secondary' }}">
                                    {{ ucfirst($article->status) }}
                                </span>
                            </td>
                            <td>{{ $article->tanggal_publish?->format('d/m/Y') ?? '-' }}</td>
                            <td class="text-end pe-3">
                                <a href="{{ route('admin.articles.edit', $article) }}" class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                <form action="{{ route('admin.articles.destroy', $article) }}" method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus artikel ini?')">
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
                            <td colspan="6" class="text-center text-muted py-4">Belum ada data artikel ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($articles->hasPages())
        <div class="card-footer bg-white">
            {{ $articles->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
