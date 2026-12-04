@extends('layouts.app')

@section('title', $article->judul . ' | ' . ($companyProfile->nama_perusahaan ?? 'Bubur Organik Aiko'))

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="mb-4">
                <a href="{{ route('artikel.index') }}" class="btn btn-outline-success btn-sm">
                    &larr; Kembali ke Daftar Artikel
                </a>
            </div>

            <article class="card border-0 shadow-sm rounded-4 overflow-hidden">
                @if ($article->gambar_url)
                    <img src="{{ $article->gambar_url }}" alt="{{ $article->judul }}"
                         class="w-100" style="max-height: 420px; object-fit: cover;">
                @endif

                <div class="card-body p-4 p-md-5">
                    <div class="d-flex flex-wrap gap-3 text-muted small mb-3">
                        <span>
                            Tanggal Publish: {{ $article->tanggal_publish?->format('d M Y') ?? $article->created_at->format('d M Y') }}
                        </span>
                        @if ($article->user)
                            <span>&bull; Oleh: {{ $article->user->name }}</span>
                        @endif
                    </div>

                    <h1 class="fw-bold mb-4" style="color: #226B36;">{{ $article->judul }}</h1>

                    <div class="text-secondary lh-lg" style="white-space: pre-line;">
                        {{ $article->isi }}
                    </div>
                </div>
            </article>
        </div>
    </div>
</div>
@endsection
