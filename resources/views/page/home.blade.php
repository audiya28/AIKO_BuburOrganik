@extends('layouts.app')

@section('title', 'Beranda | ' . ($companyProfile->nama_perusahaan ?? 'Bubur Organik Aiko'))

@section('content')
<div class="container py-5">

    <div class="row justify-content-center">
        <div class="col-lg-9 col-xl-8">

            {{-- GAMBAR AIKO --}}
            <div class="text-center mb-4">
                <img
                    src="{{ $companyProfile?->logo_url ?? asset('images/home.png') }}"
                    alt="{{ $companyProfile->nama_perusahaan ?? 'Bubur Organik Aiko' }}"
                    class="img-fluid"
                    style="width: 100%;
                           max-width: 480px;
                           height: 300px;
                           object-fit: contain;"
                >
            </div>

            {{-- JUDUL DAN DESKRIPSI --}}
            <div class="text-center mb-4">

                <span class="badge rounded-pill px-3 py-2 mb-3"
                      style="background-color: #FFC629;
                             color: #22251F;">
                    {{ strtoupper($companyProfile->nama_perusahaan ?? 'BUBUR ORGANIK AIKO') }}
                </span>

                <h1 class="fw-bold mb-3"
                    style="color: #22251F;
                           line-height: 1.2;">
                    {{ $companyProfile->tagline ?? 'Kebaikan Alami, Tumbuh Bersama Si Kecil.' }}
                </h1>

                <p class="mx-auto mb-0"
                   style="color: #62665B; max-width: 600px;">
                    {{ $companyProfile->deskripsi ?? 'Kenali Bubur Organik Aiko melalui informasi produk, komposisi, dan layanan yang kami sajikan dengan jelas.' }}
                </p>

            </div>


            <div class="row g-3 justify-content-center mb-5">

                <div class="col-6">
                    <a href="{{ route('produk.index') }}" class="text-decoration-none d-block h-100">
                        <div class="h-100 p-3 rounded-4"
                             style="background-color: #FFFFFF;
                                    border: 1.5px solid #22251F;
                                    box-shadow: 3px 3px 0 #E7E4CF;">

                            <h6 class="fw-bold mb-1"
                                style="color: #226B36;">
                                Pilihan Produk
                            </h6>

                            <small style="color: #62665B;">
                                Kenali variasi bubur Aiko
                            </small>

                        </div>
                    </a>
                </div>

                <div class="col-6">
                    <a href="{{ route('artikel.index') }}" class="text-decoration-none d-block h-100">
                        <div class="h-100 p-3 rounded-4"
                             style="background-color: #FFFFFF;
                                    border: 1.5px solid #22251F;
                                    box-shadow: 3px 3px 0 #E7E4CF;">

                            <h6 class="fw-bold mb-1"
                                style="color: #226B36;">
                                Artikel &amp; Edukasi MPASI
                            </h6>

                            <small style="color: #62665B;">
                                Panduan nutrisi dan penyajian
                            </small>

                        </div>
                    </a>
                </div>

            </div>

        </div>
    </div>

    {{-- PRODUK UNGGULAN DARI DATABASE --}}
    @if ($featuredProducts->isNotEmpty())
        <section class="mt-4 mb-5">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="fw-bold mb-0" style="color: #226B36;">Menu Produk Pilihan</h3>
                <a href="{{ route('produk.index') }}" class="btn btn-sm btn-outline-success">Lihat Semua Produk &rarr;</a>
            </div>
            <div class="row g-3">
                @foreach ($featuredProducts as $product)
                    <div class="col-6 col-md-3">
                        <a href="{{ route('produk.show', $product->id) }}" class="text-decoration-none text-dark d-block h-100">
                            <div class="card h-100 shadow-sm border-0 rounded-4 overflow-hidden">
                                @if ($product->gambar_url)
                                    <img src="{{ $product->gambar_url }}" alt="{{ $product->nama_produk }}"
                                         class="card-img-top" style="height: 160px; object-fit: cover;">
                                @endif
                                <div class="card-body d-flex flex-column">
                                    <span class="badge align-self-start mb-2" style="background-color: #FFC629; color: #22251F;">
                                        {{ $product->kategori }}
                                    </span>
                                    <h6 class="fw-bold mb-1" style="color: #226B36;">{{ $product->nama_produk }}</h6>
                                    <small class="text-muted mb-2">Usia: {{ $product->usia_bayi }}</small>
                                    <span class="fw-bold mt-auto" style="color: #226B36;">
                                        Rp{{ number_format($product->harga, 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- ARTIKEL TERBARU DARI DATABASE --}}
    @if ($latestArticles->isNotEmpty())
        <section class="mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="fw-bold mb-0" style="color: #226B36;">Artikel Terbaru</h3>
                <a href="{{ route('artikel.index') }}" class="btn btn-sm btn-outline-success">Baca Semua Artikel &rarr;</a>
            </div>
            <div class="row g-3">
                @foreach ($latestArticles as $article)
                    <div class="col-md-4">
                        <div class="card h-100 shadow-sm border-0 rounded-4 overflow-hidden">
                            @if ($article->gambar_url)
                                <img src="{{ $article->gambar_url }}" alt="{{ $article->judul }}"
                                     class="card-img-top" style="height: 170px; object-fit: cover;">
                            @endif
                            <div class="card-body d-flex flex-column">
                                <small class="text-muted mb-1">
                                    {{ $article->tanggal_publish?->format('d M Y') ?? $article->created_at->format('d M Y') }}
                                </small>
                                <h6 class="fw-bold" style="color: #22251F;">{{ $article->judul }}</h6>
                                <p class="small text-secondary mb-3">
                                    {{ \Illuminate\Support\Str::limit(strip_tags($article->isi), 95) }}
                                </p>
                                <a href="{{ route('artikel.show', $article->slug) }}" class="btn btn-sm btn-success mt-auto align-self-start">
                                    Baca Selengkapnya
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

</div>
@endsection
