@extends('layouts.app')

@section('title', 'Layanan | Bubur Organik Aiko')

@section('content')

<div class="container py-5">

    {{-- JUDUL HALAMAN --}}
    <div class="text-center mb-5">
        <h1 class="fw-bold" style="color: #22251F;">
            Layanan <span style="color: #226B36;">Aiko</span>
        </h1>

        <p class="text-muted mx-auto" style="max-width: 600px;">
            Informasi produk, panduan penyajian, dan pengetahuan
            MPASI untuk membantu orang tua menyiapkan makanan
            bagi si kecil.
        </p>
    </div>


    {{-- KARTU LAYANAN --}}
    <div class="row g-4">

        {{-- 1. INFORMASI PRODUK --}}
        <div class="col-md-6 col-lg-4">
            <div class="card card-aiko h-100 overflow-hidden">

                <img
                    src="{{ asset('images/layanan-produk.jpg') }}"
                    alt="Informasi produk Aiko"
                    class="card-img-top"
                    style="height: 220px; object-fit: cover;"
                    onerror="this.style.display='none';"
                >

                <div class="card-body p-4">
                    <h4 class="fw-bold mb-3"
                        style="color: #226B36;">
                        Informasi Produk
                    </h4>

                    <p>
                        Kenali produk Bubur Organik Aiko melalui
                        informasi yang membantu orang tua memahami
                        pilihan makanan untuk si kecil.
                    </p>

                    <h6 class="fw-bold mt-4">Informasi yang tersedia</h6>

                    <ul class="list-unstyled mb-0">
                        <li class="mb-2">✓ Nama dan varian produk</li>
                        <li class="mb-2">✓ Komposisi bahan</li>
                        <li class="mb-2">✓ Harga produk</li>
                        <li>✓ Petunjuk usia pada kemasan</li>
                    </ul>

                </div>
            </div>
        </div>


        {{-- 2. PANDUAN PENYAJIAN --}}
        <div class="col-md-6 col-lg-4">
            <div class="card card-aiko h-100 overflow-hidden">

                <img
                    src="{{ asset('images/layanan-penyajian.jpg') }}"
                    alt="Panduan penyajian bubur"
                    class="card-img-top"
                    style="height: 220px; object-fit: cover;"
                    onerror="this.style.display='none';"
                >

                <div class="card-body p-4">

                    <h4 class="fw-bold mb-3"
                        style="color: #226B36;">
                        Panduan Penyajian
                    </h4>

                    <p>
                        Perhatikan petunjuk pada kemasan agar
                        produk disiapkan dengan benar dan tetap
                        higienis sebelum diberikan kepada bayi.
                    </p>

                    <h6 class="fw-bold mt-4">Langkah penyajian</h6>

                    <ol class="ps-3 mb-3">
                        <li class="mb-2">
                            Cuci tangan dan siapkan peralatan
                            makan yang bersih.
                        </li>
                        <li class="mb-2">
                            Periksa petunjuk penyajian dan takaran
                            yang tercantum pada kemasan.
                        </li>
                        <li class="mb-2">
                            Siapkan bubur sesuai petunjuk produk.
                        </li>
                        <li class="mb-2">
                            Pastikan suhu makanan aman sebelum
                            diberikan kepada bayi.
                        </li>
                        <li>
                            Sajikan dengan alat makan yang bersih.
                        </li>
                    </ol>

                    <p class="small text-muted mb-0">
                        Catatan: Takaran, penggunaan air, dan
                        penyimpanan harus mengikuti petunjuk
                        resmi pada kemasan produk.
                    </p>

                </div>
            </div>
        </div>


        {{-- 3. INFORMASI MPASI --}}
        <div class="col-md-6 col-lg-4">
            <div class="card card-aiko h-100 overflow-hidden">

                <img
                    src="{{ asset('images/layanan-mpasi.jpg') }}"
                    alt="Informasi MPASI"
                    class="card-img-top"
                    style="height: 220px; object-fit: cover;"
                    onerror="this.style.display='none';"
                >

                <div class="card-body p-4">
                    <h4 class="fw-bold mb-3"
                        style="color: #226B36;">
                        Informasi MPASI
                    </h4>

                    <p>
                        MPASI merupakan makanan pendamping ASI
                        yang diperkenalkan ketika bayi siap
                        menerima makanan sesuai tahap usianya.
                    </p>

                    <h6 class="fw-bold mt-4">
                        Hal penting tentang MPASI
                    </h6>

                    <ul class="list-unstyled mb-3">
                        <li class="mb-2">
                            ✓ Umumnya dimulai saat bayi berusia 6 bulan.
                        </li>
                        <li class="mb-2">
                            ✓ Sesuaikan tekstur makanan dengan
                            kemampuan bayi.
                        </li>
                        <li class="mb-2">
                            ✓ Berikan makanan beragam dan bergizi
                            seimbang.
                        </li>
                        <li>
                            ✓ Perhatikan kebersihan dan keamanan
                            makanan.
                        </li>
                    </ul>

                    <p class="small text-muted mb-0">
                        Sesuaikan pemberian makanan dengan
                        kesiapan bayi dan anjuran tenaga kesehatan.
                    </p>

                </div>
            </div>
        </div>

    </div>


    {{-- PENUTUP --}}
    <section class="text-center mt-5 p-4 p-md-5 rounded-4"
             style="background-color: #FFC629;">

        <h2 class="fw-bold mb-3" style="color: #22251F;">
            Kebaikan untuk Si Kecil
        </h2>

        <p class="mx-auto mb-0"
           style="color: #22251F; max-width: 600px;">
            Kenali produk Aiko, perhatikan petunjuk penyajian,
            dan pahami kebutuhan MPASI untuk mendukung pola
            makan bayi yang seimbang.
        </p>

    </section>

</div>

@endsection
