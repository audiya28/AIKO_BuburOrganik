@extends('layouts.admin')

@section('title', 'Laporan Produk PDF')
@section('page_title', 'Laporan Data Produk (PDF)')

@section('content')
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <form action="{{ route('admin.reports.index') }}" method="GET" class="d-flex align-items-center gap-2">
            <label for="status" class="small fw-semibold mb-0">Filter Status:</label>
            <select name="status" id="status" class="form-select form-select-sm" style="width: 150px;" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="Tersedia" {{ $status === 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                <option value="Habis" {{ $status === 'Habis' ? 'selected' : '' }}>Habis</option>
            </select>
        </form>

        <div class="d-flex gap-2">
            <a href="{{ route('admin.reports.products.pdf', ['status' => $status]) }}"
               target="_blank"
               class="btn btn-warning btn-sm fw-semibold">
                <i class="bi bi-printer me-1"></i> Cetak PDF
            </a>
            <a href="{{ route('admin.reports.products.pdf', ['status' => $status, 'download' => 1]) }}"
               class="btn btn-success btn-sm">
                <i class="bi bi-download me-1"></i> Unduh PDF
            </a>
        </div>
    </div>

    <div class="card-body p-4">
        <div class="border-bottom pb-3 mb-3 text-center">
            <h4 class="fw-bold mb-1" style="color: #226B36;">
                {{ strtoupper($companyProfile->nama_perusahaan ?? 'BUBUR ORGANIK AIKO') }}
            </h4>
            <div class="fw-semibold">LAPORAN DATA PRODUK</div>
            <small class="text-muted">Tanggal Cetak: {{ now()->format('d/m/Y H:i') }}</small>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="text-center" style="width: 55px;">No</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Usia Bayi</th>
                        <th class="text-end">Harga</th>
                        <th class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $index => $product)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td class="fw-semibold">{{ $product->nama_produk }}</td>
                            <td>{{ $product->kategori }}</td>
                            <td>{{ $product->usia_bayi }}</td>
                            <td class="text-end">Rp{{ number_format($product->harga, 0, ',', '.') }}</td>
                            <td class="text-center">
                                <span class="badge {{ $product->status === 'Tersedia' ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $product->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Tidak ada data produk untuk ditampilkan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
