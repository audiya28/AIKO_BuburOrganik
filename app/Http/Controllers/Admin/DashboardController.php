<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Gallery;
use App\Models\Product;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman utama dashboard administrator beserta ringkasan jumlah data.
     */
    public function index(): View
    {
        $stats = [
            'total_articles' => Article::count(),
            'published_articles' => Article::published()->count(),
            'total_products' => Product::count(),
            'available_products' => Product::where('status', 'Tersedia')->count(),
            'total_galleries' => Gallery::count(),
            'has_profile' => CompanyProfile::exists(),
        ];

        $companyProfile = CompanyProfile::first();
        $latestArticles = Article::latest()->take(5)->get();
        $latestProducts = Product::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'stats',
            'companyProfile',
            'latestArticles',
            'latestProducts'
        ));
    }
}
