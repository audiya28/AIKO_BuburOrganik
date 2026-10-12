
@extends('layouts.app')

@section('title', 'Beranda | Bubur Organik Aiko')

@section('content')
<div class="container py-5">

    <div class="row justify-content-center">
        <div class="col-lg-9 col-xl-8">

            {{-- GAMBAR AIKO --}}
            <div class="text-center mb-4">
                <img
                    src="{{ asset('images/home.png') }}"
                    alt="Bubur Organik Aiko"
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
                    BUBUR ORGANIK AIKO
                </span>

                <h1 class="fw-bold mb-3"
                    style="color: #22251F;
                           line-height: 1.2;">
                    Kebaikan Alami,
                    <span style="color: #226B36;">
                        Tumbuh Bersama Si Kecil.
                    </span>
                </h1>

                <p class="mx-auto mb-0"
                   style="color: #62665B; max-width: 600px;">
                    Kenali Bubur Organik Aiko melalui informasi produk,
                    komposisi, dan layanan yang kami sajikan dengan jelas.
                </p>

            </div>

            {{-- DUA KOTAK KECIL --}}
            <div class="row g-3 justify-content-center mb-4">

                <div class="col-6">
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
                </div>

                <div class="col-6">
                    <div class="h-100 p-3 rounded-4"
                         style="background-color: #FFFFFF;
                                border: 1.5px solid #22251F;
                                box-shadow: 3px 3px 0 #E7E4CF;">

                        <h6 class="fw-bold mb-1"
                            style="color: #226B36;">
                            Informasi Jelas
                        </h6>

                        <small style="color: #62665B;">
                            Komposisi dan harga produk
                        </small>

                    </div>
                </div>

            </div>


        </div>
    </div>

</div>
@endsection
