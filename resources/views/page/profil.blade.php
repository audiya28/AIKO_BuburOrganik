@extends('layouts.app')

@section('title', 'Profil | ' . ($companyProfile->nama_perusahaan ?? 'Bubur Organik Aiko'))

@section('content')

<div class="container py-5">

    {{-- JUDUL HALAMAN --}}
    <div class="text-center mb-5">

        <span class="badge rounded-pill px-3 py-2 mb-3"
              style="background-color: #FFC629; color: #22251F;">
            TENTANG {{ strtoupper($companyProfile->nama_perusahaan ?? 'AIKO') }}
        </span>

        <div class="mb-4">
            <img
                src="{{ asset('images/profil.jpg') }}"
                alt="Profil {{ $companyProfile->nama_perusahaan ?? 'Bubur Organik Aiko' }}"
                class="img-fluid"
                style="width: 100%;
                       max-width: 480px;
                       height: 280px;
                       object-fit: contain;"
            >
        </div>

        <h2 class="fw-bold" style="color: #22251F;">
            Mengenal <span style="color: #226B36;">{{ $companyProfile->nama_perusahaan ?? 'Aiko' }}</span>
        </h2>

        <p class="text-muted">
            {{ $companyProfile->tagline ?? 'Mengenal lebih dekat produk Bubur Organik Aiko.' }}
        </p>

    </div>


    {{-- PROFIL AIKO --}}
    <section class="mb-5">

        <h3 class="fw-bold mb-3" style="color: #22251F;">
            Kebaikan Alami untuk Tumbuh Kembang Si Kecil
        </h3>

        <div class="card p-3"
             style="background-color: #FFFFFF;
                    border: 1px solid #D8D5C7;
                    border-radius: 5px;">

            <p class="mb-0">
                {{ $companyProfile->deskripsi ?? 'Bubur Organik Aiko merupakan usaha di bidang pangan yang berfokus pada produk bubur untuk bayi dan anak.' }}
            </p>

        </div>
    </section>


    {{-- VISI AIKO --}}
    <section class="mb-5">

        <span class="fw-bold small text-aiko-green">
            VISI
        </span>

        <h3 class="fw-bold mt-2 mb-3" style="color: #22251F;">
            Mendukung Tumbuh Kembang Si Kecil
        </h3>

        <div class="card p-3 mb-3"
             style="border: 1px solid #226B36;
                    border-radius: 14px;
                    background-color: #FFFFFF;">

            <h6 class="fw-bold" style="color: #226B36;">
                Visi {{ $companyProfile->nama_perusahaan ?? 'Bubur Organik Aiko' }}
            </h6>

            <p class="mb-0">
                {{ $companyProfile->visi ?? 'Menjadi produk bubur organik pilihan orang tua dalam menyediakan makanan pendamping ASI yang praktis dan berkualitas.' }}
            </p>

        </div>
    </section>


    {{-- MISI AIKO --}}
    <section class="mb-5">

        <span class="fw-bold small text-aiko-green">
            MISI
        </span>

        <h3 class="fw-bold mt-2 mb-3" style="color: #22251F;">
            Komitmen Aiko untuk Si Kecil
        </h3>

        <div class="row g-3">
            @foreach ($companyProfile?->misi_list ?? [] as $index => $misiItem)
                <div class="col-md-6">
                    <div class="card card-aiko h-100 p-4">

                        <span class="badge rounded-circle mb-3"
                              style="background-color: #FFC629;
                                     color: #22251F;
                                     width: 28px;
                                     height: 28px;
                                     display: flex;
                                     align-items: center;
                                     justify-content: center;">
                            {{ $index + 1 }}
                        </span>

                        <p class="mb-0">
                            {{ $misiItem }}
                        </p>

                    </div>
                </div>
            @endforeach
        </div>
    </section>

</div>

@endsection
