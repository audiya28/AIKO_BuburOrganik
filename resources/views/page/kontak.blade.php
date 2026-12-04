@extends('layouts.app')

@section('title', 'Kontak | ' . ($companyProfile->nama_perusahaan ?? 'Bubur Organik Aiko'))

@section('content')
<div class="container py-5">
    <div class="text-center mb-5">
        <span class="badge rounded-pill px-3 py-2 mb-3" style="background-color: #FFC629; color: #22251F;">
            HUBUNGI KAMI
        </span>
        <h1 class="fw-bold" style="color: #226B36;">Kontak {{ $companyProfile->nama_perusahaan ?? 'Bubur Organik Aiko' }}</h1>
        <p class="text-muted mx-auto" style="max-width: 600px;">
            Silakan hubungi kami untuk informasi produk, kemitraan, maupun pemesanan menu MPASI organik.
        </p>
    </div>

    <div class="row g-4 justify-content-center">
        <div class="col-md-5">
            <div class="card h-100 border-0 shadow-sm rounded-4 p-4">
                <h5 class="fw-bold mb-3" style="color: #226B36;">Informasi Kontak</h5>

                <div class="mb-3">
                    <div class="small text-muted fw-semibold">Nama Usaha</div>
                    <div>{{ $companyProfile->nama_perusahaan ?? 'Bubur Organik Aiko' }}</div>
                </div>

                <div class="mb-3">
                    <div class="small text-muted fw-semibold">Alamat</div>
                    <div>{{ $companyProfile->alamat ?? '-' }}</div>
                </div>

                <div class="mb-3">
                    <div class="small text-muted fw-semibold">Telepon / WhatsApp</div>
                    <div>{{ $companyProfile->telepon ?? '-' }}</div>
                </div>

                <div class="mb-0">
                    <div class="small text-muted fw-semibold">Email</div>
                    <div>{{ $companyProfile->email ?? '-' }}</div>
                </div>
            </div>
        </div>

        <div class="col-md-5">
            <div class="card h-100 border-0 shadow-sm rounded-4 p-4">
                <h5 class="fw-bold mb-3" style="color: #226B36;">Media Sosial &amp; Kanal Resmi</h5>
                <p class="text-secondary small mb-4">
                    Ikuti pembaruan menu harian dan edukasi MPASI kami melalui kanal resmi berikut:
                </p>

                <div class="d-grid gap-2">
                    @if (!empty($companyProfile?->whatsapp))
                        <a href="{{ $companyProfile->whatsapp }}" target="_blank" rel="noopener noreferrer"
                           class="btn btn-success">
                            Hubungi via WhatsApp
                        </a>
                    @endif

                    @if (!empty($companyProfile?->instagram))
                        <a href="{{ $companyProfile->instagram }}" target="_blank" rel="noopener noreferrer"
                           class="btn btn-outline-success">
                            Kunjungi Instagram
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
