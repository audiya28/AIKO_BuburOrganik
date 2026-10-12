
@extends('layouts.app')

@section('title', 'Produk - Bubur Organik Aiko')

@section('content')
<section class="py-5 section-aiko">
    <div class="container">

        <div class="text-center mb-5">
            <span class="badge badge-aiko px-3 py-2 mb-3">
                PRODUK AIKO
            </span>

            <h1 class="fw-bold text-aiko-green">
                Pilihan Produk Aiko
            </h1>

            <p class="text-secondary">
                Pilihan menu untuk menemani perjalanan MPASI si kecil.
            </p>
        </div>

        <div class="row g-4">
            @forelse ($products as $product)
                <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
                    <a href="{{ route('produk.show', $product->id) }}"
                       class="text-decoration-none text-dark d-block h-100">

                        <div class="card card-aiko shadow-sm h-100 overflow-hidden">

                            <img
                                src="{{ asset('images/' . $product->gambar) }}"
                                class="card-img-top"
                                alt="{{ $product->nama_produk }}"
                                style="height: 220px; object-fit: cover;"
                            >

                            <div class="card-body d-flex flex-column">
                                <span class="badge badge-aiko align-self-start mb-2">
                                    {{ $product->kategori }}
                                </span>

                                <h5 class="fw-bold text-aiko-green">
                                    {{ $product->nama_produk }}
                                </h5>

                                <p class="small text-secondary">
                                    {{ \Illuminate\Support\Str::limit($product->deskripsi, 85) }}
                                </p>

                                <p class="small">
                                    Usia: {{ $product->usia_bayi }}
                                </p>

                                <h5 class="fw-bold text-aiko-green mt-auto mb-3">
                                    Rp{{ number_format($product->harga, 0, ',', '.') }}
                                </h5>

                                <span class="btn btn-aiko text-center">
                                    Lihat Detail →
                                </span>
                            </div>

                        </div>
                    </a>
                </div>
            @empty
                <div class="col-12 text-center">
                    <p>Belum ada produk yang tersedia.</p>
                </div>
            @endforelse
        </div>

    </div>
</section>
@endsection
