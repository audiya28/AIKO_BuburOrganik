@extends('layouts.admin')

@section('title', 'Kelola Produk')
@section('page_title', 'Manajemen Produk / Layanan')

@section('content')
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <form action="{{ route('admin.products.index') }}" method="GET" class="d-flex gap-2">
            <input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm"
                   placeholder="Cari nama, kategori, usia..." style="min-width: 230px;">
            <button type="submit" class="btn btn-outline-success btn-sm">Cari</button>
            @if ($search !== '')
                <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            @endif
        </form>

        <div class="d-flex gap-2">
            <a href="{{ route('admin.reports.products.pdf') }}" class="btn btn-warning btn-sm fw-semibold">
                <i class="bi bi-file-earmark-pdf me-1"></i> Cetak PDF
            </a>
            <a href="{{ route('admin.products.create') }}" class="btn btn-success btn-sm">
                <i class="bi bi-plus-circle me-1"></i> Tambah Produk
            </a>
        </div>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3" style="width: 60px;">No</th>
                        <th style="width: 90px;">Gambar</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Usia Bayi</th>
                        <th>Harga</th>
                        <th>Status</th>
                        <th class="text-end pe-3" style="width: 170px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $index => $product)
                        <tr>
                            <td class="ps-3">{{ $products->firstItem() + $index }}</td>
                            <td>
                                @if ($product->gambar_url)
                                    <img src="{{ $product->gambar_url }}" alt="{{ $product->nama_produk }}"
                                         class="rounded" style="width: 64px; height: 48px; object-fit: cover;">
                                @else
                                    <span class="badge bg-light text-muted border">Tidak ada</span>
                                @endif
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $product->nama_produk }}</div>
                                <small class="text-muted">{{ \Illuminate\Support\Str::limit($product->deskripsi, 50) }}</small>
                            </td>
                            <td><span class="badge bg-light text-dark border">{{ $product->kategori }}</span></td>
                            <td>{{ $product->usia_bayi }}</td>
                            <td class="fw-semibold text-success">
                                Rp{{ number_format($product->harga, 0, ',', '.') }}
                            </td>
                            <td>
                                <span class="badge {{ $product->status === 'Tersedia' ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $product->status }}
                                </span>
                            </td>
                            <td class="text-end pe-3">
                                <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                <form action="{{ route('admin.products.destroy', $product) }}" method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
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
                            <td colspan="8" class="text-center text-muted py-4">Belum ada data produk ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($products->hasPages())
        <div class="card-footer bg-white">
            {{ $products->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
