@extends('layouts.app')

@section('title', 'Profil | Bubur Organik Aiko')

@section('content')

<div class="container py-5">

    {{-- JUDUL HALAMAN --}}
    <div class="text-center mb-5">

    <span class="badge rounded-pill px-3 py-2 mb-3"
          style="background-color: #FFC629; color: #22251F;">
        TENTANG AIKO
    </span>

    <div class="mb-4">
        <img
            src="{{ asset('images/profil.jpg') }}"
            alt="Profil Bubur Organik Aiko"
            class="img-fluid"
            style="width: 100%;
                   max-width: 480px;
                   height: 280px;
                   object-fit: contain;"
        >
    </div>

    <h2 class="fw-bold" style="color: #22251F;">
        Mengenal <span style="color: #226B36;">Aiko</span>
    </h2>

    <p class="text-muted">
        Mengenal lebih dekat produk Bubur Organik Aiko.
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
                Bubur Organik Aiko merupakan usaha di bidang pangan
                yang berfokus pada produk bubur untuk bayi dan anak.
                Aiko hadir untuk memperkenalkan pilihan makanan yang
                praktis bagi orang tua, dengan informasi produk dan
                komposisi yang jelas.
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
                Visi Bubur Organik Aiko
            </h6>

            <p class="mb-0">
                Menjadi produk bubur organik pilihan orang tua
                dalam menyediakan makanan pendamping ASI yang
                praktis dan berkualitas untuk mendukung tumbuh
                kembang bayi secara optimal.
            </p>

        </div>


    {{-- MISI AIKO --}}
    <section class="mb-5">

        <span class="fw-bold small text-aiko-green">
            MISI
        </span>

        <h3 class="fw-bold mt-2 mb-3" style="color: #22251F;">
            Komitmen Aiko untuk Si Kecil
        </h3>

        <div class="row g-3">

            {{-- MISI 1 --}}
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
                        1
                    </span>

                    <p class="mb-0">
                        Menyediakan produk bubur dengan bahan
                        pangan berkualitas untuk mendukung
                        kebutuhan MPASI bayi.
                    </p>

                </div>
            </div>

            {{-- MISI 2 --}}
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
                        2
                    </span>

                    <p class="mb-0">
                        Menghadirkan variasi menu bubur agar
                        orang tua memiliki pilihan makanan
                        yang beragam sesuai tahap usia bayi.
                    </p>

                </div>
            </div>

            {{-- MISI 3 --}}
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
                        3
                    </span>

                    <p class="mb-0">
                        Menjaga kebersihan, keamanan pangan,
                        dan kualitas dalam proses pengolahan
                        serta penyajian informasi produk.
                    </p>

                </div>
            </div>

            {{-- MISI 4 --}}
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
                        4
                    </span>

                    <p class="mb-0">
                        Memberikan informasi yang jelas mengenai
                        komposisi, cara penyajian, dan kesesuaian
                        usia produk kepada orang tua.
                    </p>

                </div>
            </div>

            {{-- MISI 5 --}}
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
                        5
                    </span>

                    <p class="mb-0">
                        Membantu orang tua menyiapkan MPASI
                        secara praktis sebagai bagian dari
                        pola makan bayi yang seimbang.
                    </p>

                </div>
            </div>

        </div>
    </section>


@endsection
