<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') | Bubur Organik Aiko</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            background-color: #f4f6f4;
        }
        .admin-sidebar {
            width: 260px;
            min-height: 100vh;
            background-color: #008337;
        }
        .admin-sidebar .nav-link {
            color: rgba(255, 255, 255, 0.88);
            border-radius: 0.5rem;
            padding: 0.65rem 0.9rem;
            font-weight: 500;
            transition: background-color 0.15s ease, color 0.15s ease;
        }
        .admin-sidebar .nav-link:hover,
        .admin-sidebar .nav-link.active {
            background-color: #FFC629;
            color: #22251F;
        }
        .admin-content {
            min-width: 0;
        }
    </style>
</head>
<body>
    <div class="d-flex min-vh-100">
        {{-- Sidebar Desktop --}}
        <aside class="admin-sidebar d-none d-lg-flex flex-column p-3 text-white flex-shrink-0">
            @include('layouts.partials.admin-sidebar')
        </aside>

        {{-- Sidebar Mobile (Offcanvas) --}}
        <div class="offcanvas offcanvas-start text-white" tabindex="-1" id="sidebarMobile" style="background-color: #008337; width: 260px;">
            <div class="offcanvas-header border-bottom border-white border-opacity-25">
                <h5 class="offcanvas-title fw-bold" style="color: #FFC629;">AIKO ADMIN</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
            </div>
            <div class="offcanvas-body d-flex flex-column p-3">
                @include('layouts.partials.admin-sidebar')
            </div>
        </div>

        {{-- Area Konten Utama --}}
        <div class="flex-grow-1 d-flex flex-column admin-content">
            <header class="bg-white border-bottom px-3 px-md-4 py-3 d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <button
                        class="btn btn-outline-success btn-sm d-lg-none"
                        type="button"
                        data-bs-toggle="offcanvas"
                        data-bs-target="#sidebarMobile"
                        aria-label="Buka menu"
                    >
                        <i class="bi bi-list fs-5"></i>
                    </button>
                    <h5 class="fw-bold mb-0 text-dark">@yield('page_title', 'Dashboard')</h5>
                </div>

                <div class="d-flex align-items-center gap-3">
                    <div class="text-end d-none sm:block d-sm-block">
                        <div class="fw-semibold small text-dark">{{ Auth::user()->name }}</div>
                        <div class="text-muted" style="font-size: 12px;">{{ Auth::user()->email }}</div>
                    </div>
                    <span class="badge rounded-pill px-3 py-2" style="background-color: #FFC629; color: #22251F;">
                        Admin
                    </span>
                </div>
            </header>

            <main class="p-3 p-md-4 flex-grow-1">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif

                @yield('content')
            </main>

            <footer class="bg-white border-top px-4 py-3 text-center text-muted small">
                &copy; {{ date('Y') }} Bubur Organik Aiko &mdash; Panel Administrator
            </footer>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
