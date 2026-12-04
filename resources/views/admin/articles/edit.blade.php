@extends('layouts.admin')

@section('title', 'Edit Artikel')
@section('page_title', 'Ubah Data Artikel')

@section('content')
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="fw-bold mb-0">Form Edit Artikel</h5>
        <a href="{{ route('admin.articles.index') }}" class="btn btn-outline-secondary btn-sm">&larr; Kembali</a>
    </div>
    <div class="card-body p-4">
        <form action="{{ route('admin.articles.update', $article) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.articles._form', ['article' => $article])
        </form>
    </div>
</div>
@endsection
