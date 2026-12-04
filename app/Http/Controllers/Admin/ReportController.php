<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanyProfile;
use App\Models\Product;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class ReportController extends Controller
{
    /**
     * Menampilkan halaman pratinjau laporan produk sebelum dicetak ke PDF.
     */
    public function index(Request $request): View
    {
        $status = $request->query('status', '');

        $products = Product::query()
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->orderBy('nama_produk')
            ->get();

        $companyProfile = CompanyProfile::first();

        return view('admin.reports.index', compact('products', 'companyProfile', 'status'));
    }

    /**
     * Mengekspor data produk ke file PDF menggunakan library barryvdh/laravel-dompdf.
     */
    public function productsPdf(Request $request): Response
    {
        $status = $request->query('status', '');

        $products = Product::query()
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->orderBy('nama_produk')
            ->get();

        $companyProfile = CompanyProfile::first();
        $printedAt = now()->format('d/m/Y H:i');

        $pdf = Pdf::loadView('admin.reports.products-pdf', [
            'products' => $products,
            'companyProfile' => $companyProfile,
            'printedAt' => $printedAt,
            'status' => $status,
        ])->setPaper('a4', 'portrait');

        $filename = 'laporan-produk-' . now()->format('Ymd-His') . '.pdf';

        if ($request->boolean('download')) {
            return $pdf->download($filename);
        }

        return $pdf->stream($filename);
    }
}
