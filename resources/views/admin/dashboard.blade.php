@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page_title', 'Dashboard Administrator')

@section('content')
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-4 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
        <div>
            <h4 class="fw-bold mb-1" style="color: #226B36;">
                Halo, {{ Auth::user()->name }}!
            </h4>
            <p class="text-muted mb-0">
                Selamat datang di Panel Administrator <strong>{{ $companyProfile->nama_perusahaan ?? 'Bubur Organik Aiko' }}</strong>. Kelola seluruh konten website dari sini.
            </p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.articles.create') }}" class="btn btn-success btn-sm">
                <i class="bi bi-plus-circle me-1"></i> Tambah Artikel
            </a>
            <a href="{{ route('admin.products.create') }}" class="btn btn-outline-success btn-sm">
                <i class="bi bi-plus-circle me-1"></i> Tambah Produk
            </a>
            <a href="{{ route('admin.reports.products.pdf') }}" class="btn btn-warning btn-sm fw-semibold">
                <i class="bi bi-printer me-1"></i> Cetak PDF Produk
            </a>
        </div>
    </div>
</div>

{{-- Kartu Ringkasan Data --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <span class="text-muted small">Total Artikel</span>
                        <h2 class="fw-bold mb-1 text-dark">{{ $stats['total_articles'] }}</h2>
                        <small class="text-success">{{ $stats['published_articles'] }} terbit</small>
                    </div>
                    <span class="badge rounded-3 p-3" style="background-color: #e8f5e9; color: #008337;">
                        <i class="bi bi-newspaper fs-4"></i>
                    </span>
                </div>
                <a href="{{ route('admin.articles.index') }}" class="stretched-link text-decoration-none small text-success mt-2 d-inline-block">
                    Kelola Artikel &rarr;
                </a>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <span class="text-muted small">Total Produk</span>
                        <h2 class="fw-bold mb-1 text-dark">{{ $stats['total_products'] }}</h2>
                        <small class="text-success">{{ $stats['available_products'] }} tersedia</small>
                    </div>
                    <span class="badge rounded-3 p-3" style="background-color: #fff8e1; color: #9a6e00;">
                        <i class="bi bi-box-seam fs-4"></i>
                    </span>
                </div>
                <a href="{{ route('admin.products.index') }}" class="stretched-link text-decoration-none small text-success mt-2 d-inline-block">
                    Kelola Produk &rarr;
                </a>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <span class="text-muted small">Total Galeri</span>
                        <h2 class="fw-bold mb-1 text-dark">{{ $stats['total_galleries'] }}</h2>
                        <small class="text-muted">Dokumentasi foto</small>
                    </div>
                    <span class="badge rounded-3 p-3" style="background-color: #e3f2fd; color: #0d6efd;">
                        <i class="bi bi-images fs-4"></i>
                    </span>
                </div>
                <a href="{{ route('admin.galleries.index') }}" class="stretched-link text-decoration-none small text-success mt-2 d-inline-block">
                    Kelola Galeri &rarr;
                </a>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <span class="text-muted small">Profil Perusahaan</span>
                        <h5 class="fw-bold mb-1 mt-1 text-dark">
                            {{ $stats['has_profile'] ? 'Tersedia' : 'Belum Diisi' }}
                        </h5>
                        <small class="text-muted">Identitas, visi &amp; kontak</small>
                    </div>
                    <span class="badge rounded-3 p-3" style="background-color: #f3e5f5; color: #6f42c1;">
                        <i class="bi bi-building fs-4"></i>
                    </span>
                </div>
                <a href="{{ route('admin.company-profile.index') }}" class="stretched-link text-decoration-none small text-success mt-2 d-inline-block">
                    Kelola Profil &rarr;
                </a>
            </div>
        </div>
    </div>
</div>

{{-- Data Terbaru --}}
<div class="row g-4">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0">Artikel Terbaru</h6>
                <a href="{{ route('admin.articles.index') }}" class="btn btn-sm btn-outline-success">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Judul</th>
                                <th>Status</th>
                                <th class="pe-3">Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($latestArticles as $article)
                                <tr>
                                    <td class="ps-3">{{ \Illuminate\Support\Str::limit($article->judul, 40) }}</td>
                                    <td>
                                        <span class="badge {{ $article->status === 'publish' ? 'bg-success' : 'bg-secondary' }}">
                                            {{ ucfirst($article->status) }}
                                        </span>
                                    </td>
                                    <td class="pe-3 small text-muted">
                                        {{ $article->tanggal_publish?->format('d/m/Y') ?? '-' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-3">Belum ada data artikel.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0">Produk Terbaru</h6>
                <a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-outline-success">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Nama Produk</th>
                                <th>Kategori</th>
                                <th class="pe-3">Harga</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($latestProducts as $product)
                                <tr>
                                    <td class="ps-3">{{ $product->nama_produk }}</td>
                                    <td><span class="badge bg-light text-dark border">{{ $product->kategori }}</span></td>
                                    <td class="pe-3 fw-semibold text-success">
                                        Rp{{ number_format($product->harga, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-3">Belum ada data produk.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
