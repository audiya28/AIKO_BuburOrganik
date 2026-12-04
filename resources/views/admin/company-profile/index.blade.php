@extends('layouts.admin')

@section('title', 'Profil Perusahaan')
@section('page_title', 'Profil Perusahaan')

@section('content')
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h5 class="fw-bold mb-0">Identitas &amp; Informasi Perusahaan</h5>
            <small class="text-muted">Data ini ditampilkan pada halaman publik (Beranda, Profil, Header, Footer, Kontak).</small>
        </div>

        @if ($profile)
            <div class="d-flex gap-2">
                <a href="{{ route('admin.company-profile.edit', $profile) }}" class="btn btn-success btn-sm">
                    <i class="bi bi-pencil-square me-1"></i> Ubah Profil
                </a>
                <form action="{{ route('admin.company-profile.destroy', $profile) }}" method="POST"
                      onsubmit="return confirm('Yakin ingin menghapus data profil perusahaan ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger btn-sm">
                        <i class="bi bi-trash me-1"></i> Hapus
                    </button>
                </form>
            </div>
        @else
            <a href="{{ route('admin.company-profile.create') }}" class="btn btn-success btn-sm">
                <i class="bi bi-plus-circle me-1"></i> Buat Profil Perusahaan
            </a>
        @endif
    </div>

    <div class="card-body p-4">
        @if ($profile)
            <div class="row g-4">
                <div class="col-md-3 text-center">
                    <div class="border rounded-4 p-3 bg-light">
                        @if ($profile->logo_url)
                            <img src="{{ $profile->logo_url }}" alt="Logo {{ $profile->nama_perusahaan }}"
                                 class="img-fluid rounded-3 mb-2" style="max-height: 150px; object-fit: contain;">
                        @else
                            <div class="text-muted py-5">Belum ada logo</div>
                        @endif
                        <div class="small text-muted">Logo Perusahaan</div>
                    </div>
                </div>

                <div class="col-md-9">
                    <table class="table table-borderless mb-0">
                        <tr>
                            <th style="width: 180px;">Nama Perusahaan</th>
                            <td>: <strong>{{ $profile->nama_perusahaan }}</strong></td>
                        </tr>
                        <tr>
                            <th>Tagline</th>
                            <td>: {{ $profile->tagline ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td>: {{ $profile->email ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Telepon</th>
                            <td>: {{ $profile->telepon ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Alamat</th>
                            <td>: {{ $profile->alamat ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Sosial Media</th>
                            <td>:
                                <span class="me-3"><strong>IG:</strong> {{ $profile->instagram ?? '-' }}</span>
                                <span><strong>WA:</strong> {{ $profile->whatsapp ?? '-' }}</span>
                            </td>
                        </tr>
                    </table>

                    <hr>

                    <h6 class="fw-bold text-success">Deskripsi</h6>
                    <p class="text-secondary">{{ $profile->deskripsi }}</p>

                    <h6 class="fw-bold text-success">Visi</h6>
                    <p class="text-secondary">{{ $profile->visi }}</p>

                    <h6 class="fw-bold text-success">Misi</h6>
                    <ul class="text-secondary mb-0">
                        @foreach ($profile->misi_list as $item)
                            <li>{{ $item }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @else
            <div class="text-center py-5">
                <p class="text-muted mb-3">Data profil perusahaan belum diisi.</p>
                <a href="{{ route('admin.company-profile.create') }}" class="btn btn-success">
                    <i class="bi bi-plus-circle me-1"></i> Tambah Profil Perusahaan
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
