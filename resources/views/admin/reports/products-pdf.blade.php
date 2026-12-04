<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Produk - {{ $companyProfile->nama_perusahaan ?? 'Bubur Organik Aiko' }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #22251F;
            margin: 24px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #008337;
            padding-bottom: 12px;
            margin-bottom: 18px;
        }
        .company-name {
            font-size: 18px;
            font-weight: bold;
            color: #008337;
            margin: 0 0 4px 0;
        }
        .company-contact {
            font-size: 10px;
            color: #555;
            margin: 0 0 8px 0;
        }
        .report-title {
            font-size: 14px;
            font-weight: bold;
            letter-spacing: 0.5px;
            margin: 0;
        }
        .meta {
            width: 100%;
            margin-bottom: 14px;
            font-size: 11px;
        }
        .meta td {
            padding: 2px 0;
        }
        table.data {
            width: 100%;
            border-collapse: collapse;
        }
        table.data th,
        table.data td {
            border: 1px solid #cbd5e1;
            padding: 7px 8px;
        }
        table.data th {
            background-color: #008337;
            color: #ffffff;
            text-align: left;
            font-size: 11px;
        }
        table.data tr:nth-child(even) {
            background-color: #f8fafc;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .footer {
            margin-top: 24px;
            font-size: 11px;
            text-align: right;
        }
    </style>
</head>
<body>
    <div class="header">
        <p class="company-name">{{ strtoupper($companyProfile->nama_perusahaan ?? 'BUBUR ORGANIK AIKO') }}</p>
        <p class="company-contact">
            {{ $companyProfile->alamat ?? '' }}
            @if (!empty($companyProfile?->telepon)) | Telp: {{ $companyProfile->telepon }} @endif
            @if (!empty($companyProfile?->email)) | Email: {{ $companyProfile->email }} @endif
        </p>
        <p class="report-title">LAPORAN DATA PRODUK</p>
    </div>

    <table class="meta">
        <tr>
            <td><strong>Tanggal Cetak:</strong> {{ $printedAt }}</td>
            <td class="text-right">
                <strong>Filter Status:</strong> {{ $status !== '' ? $status : 'Semua Status' }}
            </td>
        </tr>
        <tr>
            <td><strong>Jumlah Data:</strong> {{ $products->count() }} produk</td>
            <td></td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th class="text-center" style="width: 35px;">No</th>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th>Usia Bayi</th>
                <th>Komposisi</th>
                <th class="text-right" style="width: 90px;">Harga</th>
                <th class="text-center" style="width: 75px;">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($products as $index => $product)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td><strong>{{ $product->nama_produk }}</strong></td>
                    <td>{{ $product->kategori }}</td>
                    <td>{{ $product->usia_bayi }}</td>
                    <td>{{ $product->komposisi }}</td>
                    <td class="text-right">Rp{{ number_format($product->harga, 0, ',', '.') }}</td>
                    <td class="text-center">{{ $product->status }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Belum ada data produk.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak oleh Administrator &mdash; {{ $companyProfile->nama_perusahaan ?? 'Bubur Organik Aiko' }}
    </div>
</body>
</html>
