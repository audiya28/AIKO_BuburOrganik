<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Gallery;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Menampilkan halaman beranda dengan ringkasan produk, artikel, dan galeri dari database.
     */
    public function index(): View
    {
        $featuredProducts = Product::where('status', 'Tersedia')->latest()->take(4)->get();
        $latestArticles = Article::published()->latest('tanggal_publish')->take(3)->get();
        $latestGalleries = Gallery::latest()->take(3)->get();

        return view('page.home', compact('featuredProducts', 'latestArticles', 'latestGalleries'));
    }

    /**
     * Menampilkan halaman profil / tentang perusahaan.
     */
    public function profil(): View
    {
        return view('page.profil');
    }

    /**
     * Menampilkan halaman layanan.
     */
    public function layanan(): View
    {
        return view('page.layanan');
    }

    /**
     * Menampilkan daftar artikel berstatus publish beserta pencarian sederhana.
     */
    public function artikel(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $articles = Article::published()
            ->with('user')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('judul', 'like', "%{$search}%")
                        ->orWhere('isi', 'like', "%{$search}%");
                });
            })
            ->latest('tanggal_publish')
            ->paginate(6)
            ->withQueryString();

        return view('page.artikel', compact('articles', 'search'));
    }

    /**
     * Menampilkan detail satu artikel berdasarkan slug.
     */
    public function artikelShow(string $slug): View
    {
        $article = Article::published()
            ->with('user')
            ->where('slug', $slug)
            ->firstOrFail();

        return view('page.artikel-detail', compact('article'));
    }

    /**
     * Menampilkan halaman galeri foto dari database.
     */
    public function galeri(): View
    {
        $galleries = Gallery::latest()->paginate(9);

        return view('page.galeri', compact('galleries'));
    }

    /**
     * Menampilkan halaman kontak perusahaan dari database.
     */
    public function kontak(): View
    {
        return view('page.kontak');
    }
}
