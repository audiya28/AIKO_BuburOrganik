<nav class="navbar navbar-expand-lg navbar-aiko"
     style="background-color: #008337 !important;
            border-bottom: 1px solid #f5e50d;">

    <div class="container py-2">

        <a class="navbar-brand brand-aiko"
           href="{{ url('/') }}"
           style="color: #FFC629 !important;">

            {{ strtoupper($companyProfile->nama_perusahaan ?? 'AIKO') }}

            <small class="d-block"
                   style="font-size: 9px;
                          letter-spacing: 2px;
                          color: #FFC629 !important;">
                ORGANIC BABY FOOD
            </small>

        </a>

        <button class="navbar-toggler bg-light"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarAiko"
                aria-controls="navbarAiko"
                aria-expanded="false"
                aria-label="Buka navigasi">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="navbarAiko">

            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">

                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/') }}" style="color: #FFC629 !important;">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/profil') }}" style="color: #FFC629 !important;">Profil</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/layanan') }}" style="color: #FFC629 !important;">Layanan</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('produk.index') }}" style="color: #FFC629 !important;">Produk</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('artikel.index') }}" style="color: #FFC629 !important;">Artikel</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('galeri.index') }}" style="color: #FFC629 !important;">Galeri</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('kontak.index') }}" style="color: #FFC629 !important;">Kontak</a>
                </li>

            </ul>

        </div>

    </div>

</nav>
