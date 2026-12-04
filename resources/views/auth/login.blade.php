<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | Bubur Organik Aiko</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light d-flex align-items-center min-vh-100" style="background-color: #FAF9E8 !important;">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="p-4 text-center" style="background-color: #008337;">
                        <h3 class="fw-bold mb-1" style="color: #FFC629;">AIKO</h3>
                        <p class="small text-white mb-0">Panel Administrator Company Profile</p>
                    </div>

                    <div class="card-body p-4 p-md-5 bg-white">
                        <h4 class="fw-bold mb-1" style="color: #22251F;">Masuk ke Dashboard</h4>
                        <p class="text-muted small mb-4">Silakan masukkan email dan kata sandi akun admin Anda.</p>

                        @if (session('status'))
                            <div class="alert alert-success small" role="alert">
                                {{ session('status') }}
                            </div>
                        @endif

                        <form method="POST" action="{{ route('login.proses') }}" novalidate>
                            @csrf

                            <div class="mb-3">
                                <label for="email" class="form-label fw-semibold">Alamat Email</label>
                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    class="form-control @error('email') is-invalid @enderror"
                                    placeholder="admin@example.com"
                                    required
                                    autofocus
                                >
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="password" class="form-label fw-semibold">Kata Sandi</label>
                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    class="form-control @error('password') is-invalid @enderror"
                                    placeholder="Masukkan kata sandi"
                                    required
                                >
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn w-100 fw-semibold py-2 text-white" style="background-color: #008337;">
                                Masuk Sekarang
                            </button>
                        </form>

                        <div class="text-center mt-4">
                            <a href="{{ url('/') }}" class="text-decoration-none small" style="color: #226B36;">
                                &larr; Kembali ke Halaman Utama Website
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
