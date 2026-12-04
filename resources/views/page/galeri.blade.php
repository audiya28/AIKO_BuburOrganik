@extends('layouts.app')

@section('title', 'Galeri | ' . ($companyProfile->nama_perusahaan ?? 'Bubur Organik Aiko'))

@section('content')
<div class="container py-5">
    <div class="text-center mb-5">
        <span class="badge rounded-pill px-3 py-2 mb-3" style="background-color: #FFC629; color: #22251F;">
            GALERI AIKO
        </span>
        <h1 class="fw-bold" style="color: #226B36;">Galeri &amp; Dokumentasi</h1>
        <p class="text-muted mx-auto" style="max-width: 600px;">
            Dokumentasi menu bubur organik, proses pengolahan higienis, dan aktivitas layanan kami.
        </p>
    </div>

    @if ($galleries->isNotEmpty())
        <div class="row g-4">
            @foreach ($galleries as $gallery)
                <div class="col-sm-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                        @if ($gallery->gambar_url)
                            <img src="{{ $gallery->gambar_url }}" alt="{{ $gallery->judul }}"
                                 class="card-img-top" style="height: 230px; object-fit: cover;">
                        @endif
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-2" style="color: #226B36;">{{ $gallery->judul }}</h5>
                            <p class="small text-secondary mb-0">
                                {{ $gallery->keterangan ?? '-' }}
                            </p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @if ($galleries->hasPages())
            <div class="mt-4 d-flex justify-content-center">
                {{ $galleries->links() }}
            </div>
        @endif
    @else
        <div class="text-center py-5">
            <p class="text-muted mb-0">Belum ada foto galeri yang tersedia.</p>
        </div>
    @endif
</div>
@endsection
