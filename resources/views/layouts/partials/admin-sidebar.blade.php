<div class="mb-4 pb-3 border-bottom border-white border-opacity-25">
    <a href="{{ route('admin.dashboard') }}" class="text-decoration-none">
        <div class="fw-bold fs-4" style="color: #FFC629;">AIKO</div>
        <small class="text-white-50" style="letter-spacing: 1px;">PANEL ADMINISTRATOR</small>
    </a>
</div>

<ul class="nav nav-pills flex-column gap-1 mb-auto">
    <li class="nav-item">
        <a href="{{ route('admin.dashboard') }}"
           class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2 me-2"></i> Dashboard
        </a>
    </li>
    <li class="nav-item">
        <a href="{{ route('admin.company-profile.index') }}"
           class="nav-link {{ request()->routeIs('admin.company-profile.*') ? 'active' : '' }}">
            <i class="bi bi-building me-2"></i> Profil Perusahaan
        </a>
    </li>
    <li class="nav-item">
        <a href="{{ route('admin.articles.index') }}"
           class="nav-link {{ request()->routeIs('admin.articles.*') ? 'active' : '' }}">
            <i class="bi bi-newspaper me-2"></i> Artikel / Berita
        </a>
    </li>
    <li class="nav-item">
        <a href="{{ route('admin.products.index') }}"
           class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
            <i class="bi bi-box-seam me-2"></i> Produk / Layanan
        </a>
    </li>
    <li class="nav-item">
        <a href="{{ route('admin.galleries.index') }}"
           class="nav-link {{ request()->routeIs('admin.galleries.*') ? 'active' : '' }}">
            <i class="bi bi-images me-2"></i> Galeri
        </a>
    </li>
    <li class="nav-item">
        <a href="{{ route('admin.reports.index') }}"
           class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-pdf me-2"></i> Laporan PDF
        </a>
    </li>
</ul>

<div class="pt-3 mt-3 border-top border-white border-opacity-25 d-grid gap-2">
    <a href="{{ url('/') }}" target="_blank" class="btn btn-outline-light btn-sm">
        <i class="bi bi-globe me-1"></i> Lihat Website
    </a>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-warning btn-sm w-100 fw-semibold">
            <i class="bi bi-box-arrow-right me-1"></i> Logout
        </button>
    </form>
</div>
