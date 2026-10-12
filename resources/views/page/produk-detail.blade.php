
@extends('layouts.app')

@section('title', 'Detail Produk - ' . $product->nama_produk)

@section('content')
<section class="py-5 section-aiko">
    <div class="container">

        <div class="mb-4">
            <a href="{{ route('produk.index') }}"
               class="btn btn-outline-success btn-sm">
                &larr; Kembali ke Daftar Produk
            </a>
        </div>

        <div class="card card-aiko shadow-sm border-0 overflow-hidden">
            <div class="row g-0">

                <!-- Gambar produk -->
                <div class="col-md-5">
                    <img
                        src="{{ asset('images/' . $product->gambar) }}"
                        class="img-fluid w-100 h-100"
                        alt="{{ $product->nama_produk }}"
                        style="object-fit: cover; min-height: 350px;"
                        onerror="this.onerror=null; this.src='https://placehold.co/600x600/FAF9E8/226B36?text=Produk+Aiko';"
                    >
                </div>

                <!-- Informasi detail -->
                <div class="col-md-7">
                    <div class="card-body p-4 p-lg-5">

                        <span class="badge badge-aiko mb-3">
                            {{ $product->kategori }}
                        </span>

                        <h1 class="fw-bold text-aiko-green mb-3">
                            {{ $product->nama_produk }}
                        </h1>

                        <h3 class="fw-bold text-aiko-green mb-4">
                            Rp{{ number_format($product->harga, 0, ',', '.') }}
                        </h3>

                        <hr>

                        <h5 class="fw-bold">Deskripsi Produk</h5>
                        <p class="text-secondary">
                            {{ $product->deskripsi }}
                        </p>

                        <h5 class="fw-bold mt-4">Komposisi</h5>
                        <p class="text-secondary">
                            {{ $product->komposisi }}
                        </p>

                        <h5 class="fw-bold mt-4">Usia Bayi</h5>
                        <p class="text-secondary">
                            {{ $product->usia_bayi }}
                        </p>

                        <h5 class="fw-bold mt-4">Status Produk</h5>

                        <span class="badge {{ $product->status == 'Tersedia' ? 'bg-success' : 'bg-secondary' }}">
                            {{ $product->status }}
                        </span>

                    </div>
                </div>

            </div>
        </div>

    </div>
</section>
@endsection
