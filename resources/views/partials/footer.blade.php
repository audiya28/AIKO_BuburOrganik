<footer class="mt-5 py-4 text-center"
        style="background-color: #008337; color: #f5e50d;">
    <div class="container">
        <h5 class="fw-bold mb-2">{{ $companyProfile->nama_perusahaan ?? 'Bubur Organik Aiko' }}</h5>

        <p class="text-white mb-2">
            {{ $companyProfile->tagline ?? 'Kebaikan alami untuk si kecil.' }}
        </p>

        @if (!empty($companyProfile?->alamat) || !empty($companyProfile?->telepon))
            <p class="small text-white-50 mb-2">
                {{ $companyProfile->alamat }}
                @if (!empty($companyProfile->telepon))
                    &bull; Telp: {{ $companyProfile->telepon }}
                @endif
            </p>
        @endif

        <hr style="border-color: #f5a6c8;">

        <small class="text-white">
            &copy; {{ date('Y') }} {{ $companyProfile->nama_perusahaan ?? 'Bubur Organik Aiko' }}.
            All rights reserved.
        </small>
    </div>
</footer>
