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

        {{-- produk --}}
        @if ($products->isNotEmpty())

            <div id="produkCarousel"
                 class="carousel slide"
                 data-bs-interval="false">

                <div class="carousel-inner">

                    @foreach ($products->chunk(5) as $chunkIndex => $chunk)

                        <div class="carousel-item {{ $chunkIndex === 0 ? 'active' : '' }}">

                            <div class="row g-4 justify-content-center">

                                @foreach ($chunk as $product)

                                    <div class="col-12 col-sm-6 col-lg-4 col-xl-3">

                                        <a href="{{ route('produk.show', $product->id) }}"
                                           class="text-decoration-none text-dark d-block h-100">

                                            <div class="card card-aiko shadow-sm h-100 overflow-hidden">

                                                <img
                                                    src="{{ $product->gambar_url ?? asset('images/' . $product->gambar) }}"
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

                                @endforeach

                            </div>
                        </div>

                    @endforeach

                </div>

                @if ($products->count() > 5)

                    <div class="d-flex justify-content-end align-items-center gap-2 mt-4">

                        <button
                            type="button"
                            class="btn btn-sm rounded-circle border"
                            data-bs-target="#produkCarousel"
                            data-bs-slide="prev"
                            aria-label="Slide sebelumnya"
                            style="width: 36px; height: 36px;">
                            &larr;
                        </button>

                        @foreach ($products->chunk(5) as $slideIndex => $slideChunk)
                            <button
                                type="button"
                                class="btn btn-sm rounded-circle slide-number {{ $slideIndex === 0 ? 'active' : '' }}"
                                data-bs-target="#produkCarousel"
                                data-bs-slide-to="{{ $slideIndex }}"
                                aria-label="Slide {{ $slideIndex + 1 }}"
                                @if ($slideIndex === 0) aria-current="true" @endif
                                style="width: 36px; height: 36px;">
                                {{ $slideIndex + 1 }}
                            </button>
                        @endforeach

                        {{-- Panah selanjutnya --}}
                        <button
                            type="button"
                            class="btn btn-sm rounded-circle border"
                            data-bs-target="#produkCarousel"
                            data-bs-slide="next"
                            aria-label="Slide berikutnya"
                            style="width: 36px; height: 36px;">
                            &rarr;
                        </button>

                    </div>

                @endif

            </div>

        @else

            {{-- Jika belum ada produk --}}
            <div class="text-center">
                <p>Belum ada produk yang tersedia.</p>
            </div>

        @endif

    </div>
</section>

{{-- tampilan slide --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const carousel = document.getElementById('produkCarousel');

    if (!carousel) return;

    const buttons = carousel.querySelectorAll('.slide-number');

    function updateSlideNumber(index) {
        buttons.forEach(function (button, buttonIndex) {
            const active = buttonIndex === index;

            button.classList.toggle('active', active);
            button.style.backgroundColor = active ? '#226B36' : '#FFFFFF';
            button.style.color = active ? '#FFFFFF' : '#226B36';
            button.style.borderColor = active ? '#226B36' : '#226B36';

            if (active) {
                button.setAttribute('aria-current', 'true');
            } else {
                button.removeAttribute('aria-current');
            }
        });
    }

    carousel.addEventListener('slid.bs.carousel', function (event) {
        updateSlideNumber(event.to);
    });

    updateSlideNumber(0);
});
</script>
@endsection