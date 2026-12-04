@extends('layouts.admin')

@section('title', 'Tambah Artikel')
@section('page_title', 'Tambah Artikel Baru')

@section('content')
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="fw-bold mb-0">Form Tambah Artikel</h5>
        <a href="{{ route('admin.articles.index') }}" class="btn btn-outline-secondary btn-sm">&larr; Kembali</a>
    </div>
    <div class="card-body p-4">
        <form action="{{ route('admin.articles.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('admin.articles._form')
        </form>
    </div>
</div>
@endsection
