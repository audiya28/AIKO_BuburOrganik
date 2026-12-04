@extends('layouts.app')

@section('title', 'Artikel | ' . ($companyProfile->nama_perusahaan ?? 'Bubur Organik Aiko'))

@section('content')
<div class="container py-5">
    <div class="text-center mb-4">
        <span class="badge rounded-pill px-3 py-2 mb-3" style="background-color: #FFC629; color: #22251F;">
            ARTIKEL &amp; EDUKASI
        </span>
        <h1 class="fw-bold" style="color: #226B36;">Artikel Seputar MPASI &amp; Aiko</h1>
        <p class="text-muted mx-auto" style="max-width: 600px;">
            Informasi bermanfaat mengenai nutrisi bayi, pengolahan bahan organik, dan tips MPASI untuk orang tua.
        </p>
    </div>

    <div class="row justify-content-center mb-4">
        <div class="col-md-6">
            <form action="{{ route('artikel.index') }}" method="GET" class="d-flex gap-2">
                <input type="text" name="search" value="{{ $search }}" class="form-control"
                       placeholder="Cari judul atau topik artikel...">
                <button type="submit" class="btn text-white" style="background-color: #008337;">Cari</button>
                @if ($search !== '')
                    <a href="{{ route('artikel.index') }}" class="btn btn-outline-secondary">Reset</a>
                @endif
            </form>
        </div>
    </div>

    @if ($articles->isNotEmpty())
        <div class="row g-4">
            @foreach ($articles as $article)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm border-0 rounded-4 overflow-hidden">
                        @if ($article->gambar_url)
                            <img src="{{ $article->gambar_url }}" alt="{{ $article->judul }}"
                                 class="card-img-top" style="height: 210px; object-fit: cover;">
                        @endif
                        <div class="card-body d-flex flex-column p-4">
                            <small class="text-muted mb-2">
                                {{ $article->tanggal_publish?->format('d M Y') ?? $article->created_at->format('d M Y') }}
                            </small>
                            <h5 class="fw-bold mb-2" style="color: #226B36;">{{ $article->judul }}</h5>
                            <p class="small text-secondary mb-3">
                                {{ \Illuminate\Support\Str::limit(strip_tags($article->isi), 115) }}
                            </p>
                            <a href="{{ route('artikel.show', $article->slug) }}"
                               class="btn btn-sm text-white mt-auto align-self-start"
                               style="background-color: #008337;">
                                Baca Selengkapnya &rarr;
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @if ($articles->hasPages())
            <div class="mt-4 d-flex justify-content-center">
                {{ $articles->links() }}
            </div>
        @endif
    @else
        <div class="text-center py-5">
            <p class="text-muted mb-0">Belum ada artikel yang tersedia.</p>
        </div>
    @endif
</div>
@endsection
