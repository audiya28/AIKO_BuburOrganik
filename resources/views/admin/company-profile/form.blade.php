@extends('layouts.admin')

@php
    $isEdit = $profile->exists;
@endphp

@section('title', $isEdit ? 'Ubah Profil Perusahaan' : 'Buat Profil Perusahaan')
@section('page_title', $isEdit ? 'Ubah Profil Perusahaan' : 'Buat Profil Perusahaan')

@section('content')
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="fw-bold mb-0">{{ $isEdit ? 'Form Ubah Profil Perusahaan' : 'Form Buat Profil Perusahaan' }}</h5>
        <a href="{{ route('admin.company-profile.index') }}" class="btn btn-outline-secondary btn-sm">
            &larr; Kembali
        </a>
    </div>

    <div class="card-body p-4">
        <form
            action="{{ $isEdit ? route('admin.company-profile.update', $profile) : route('admin.company-profile.store') }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="nama_perusahaan" class="form-label fw-semibold">Nama Perusahaan <span class="text-danger">*</span></label>
                    <input type="text" id="nama_perusahaan" name="nama_perusahaan"
                           value="{{ old('nama_perusahaan', $profile->nama_perusahaan) }}"
                           class="form-control @error('nama_perusahaan') is-invalid @enderror" required>
                    @error('nama_perusahaan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="tagline" class="form-label fw-semibold">Tagline</label>
                    <input type="text" id="tagline" name="tagline"
                           value="{{ old('tagline', $profile->tagline) }}"
                           class="form-control @error('tagline') is-invalid @enderror">
                    @error('tagline')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label for="deskripsi" class="form-label fw-semibold">Deskripsi Perusahaan <span class="text-danger">*</span></label>
                    <textarea id="deskripsi" name="deskripsi" rows="3"
                              class="form-control @error('deskripsi') is-invalid @enderror" required>{{ old('deskripsi', $profile->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="visi" class="form-label fw-semibold">Visi <span class="text-danger">*</span></label>
                    <textarea id="visi" name="visi" rows="4"
                              class="form-control @error('visi') is-invalid @enderror" required>{{ old('visi', $profile->visi) }}</textarea>
                    @error('visi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="misi" class="form-label fw-semibold">Misi (1 poin per baris) <span class="text-danger">*</span></label>
                    <textarea id="misi" name="misi" rows="4"
                              class="form-control @error('misi') is-invalid @enderror" required>{{ old('misi', $profile->misi) }}</textarea>
                    <small class="text-muted">Pisahkan setiap poin misi dengan baris baru (Enter).</small>
                    @error('misi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="email" class="form-label fw-semibold">Email Perusahaan</label>
                    <input type="email" id="email" name="email"
                           value="{{ old('email', $profile->email) }}"
                           class="form-control @error('email') is-invalid @enderror">
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="telepon" class="form-label fw-semibold">Nomor Telepon</label>
                    <input type="text" id="telepon" name="telepon"
                           value="{{ old('telepon', $profile->telepon) }}"
                           class="form-control @error('telepon') is-invalid @enderror">
                    @error('telepon')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label for="alamat" class="form-label fw-semibold">Alamat Lengkap</label>
                    <textarea id="alamat" name="alamat" rows="2"
                              class="form-control @error('alamat') is-invalid @enderror">{{ old('alamat', $profile->alamat) }}</textarea>
                    @error('alamat')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="instagram" class="form-label fw-semibold">URL Instagram</label>
                    <input type="text" id="instagram" name="instagram"
                           value="{{ old('instagram', $profile->instagram) }}"
                           class="form-control @error('instagram') is-invalid @enderror"
                           placeholder="https://instagram.com/...">
                    @error('instagram')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="whatsapp" class="form-label fw-semibold">URL WhatsApp</label>
                    <input type="text" id="whatsapp" name="whatsapp"
                           value="{{ old('whatsapp', $profile->whatsapp) }}"
                           class="form-control @error('whatsapp') is-invalid @enderror"
                           placeholder="https://wa.me/62...">
                    @error('whatsapp')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="logo" class="form-label fw-semibold">Logo Perusahaan</label>
                    <input type="file" id="logo" name="logo" accept="image/png,image/jpeg,image/webp"
                           class="form-control @error('logo') is-invalid @enderror">
                    <small class="text-muted">Format: jpg, jpeg, png, webp. Maksimal 2 MB.</small>
                    @error('logo')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    @if ($profile->logo_url)
                        <div class="mt-2">
                            <span class="small text-muted d-block mb-1">Logo saat ini:</span>
                            <img src="{{ $profile->logo_url }}" alt="Logo" class="img-thumbnail" style="max-height: 110px;">
                        </div>
                    @endif
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-save me-1"></i> Simpan Profil
                </button>
                <a href="{{ route('admin.company-profile.index') }}" class="btn btn-light border">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
