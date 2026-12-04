<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesImageUpload;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ArticleRequest;
use App\Models\Article;
use App\Models\Concerns\HasMediaUrl;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ArticleController extends Controller
{
    use HandlesImageUpload;

    /**
     * Menampilkan daftar artikel dengan pencarian dan pagination.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $articles = Article::query()
            ->with('user')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('judul', 'like', "%{$search}%")
                        ->orWhere('status', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.articles.index', compact('articles', 'search'));
    }

    /**
     * Menampilkan form tambah artikel baru.
     */
    public function create(): View
    {
        return view('admin.articles.create');
    }

    /**
     * Menyimpan artikel baru beserta gambar dan slug otomatis.
     */
    public function store(ArticleRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['user_id'] = Auth::id();
        $data['slug'] = Article::generateUniqueSlug($data['judul']);
        $data['gambar'] = $this->handleImageUpload($request, 'gambar', 'articles');

        if ($data['status'] === 'publish' && blank($data['tanggal_publish'] ?? null)) {
            $data['tanggal_publish'] = now()->toDateString();
        }

        Article::create($data);

        return redirect()
            ->route('admin.articles.index')
            ->with('success', 'Artikel berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit artikel.
     */
    public function edit(Article $article): View
    {
        return view('admin.articles.edit', compact('article'));
    }

    /**
     * Memperbarui artikel dan menghapus gambar lama jika diganti.
     */
    public function update(ArticleRequest $request, Article $article): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = Article::generateUniqueSlug($data['judul'], $article->id);
        $data['gambar'] = $this->handleImageUpload($request, 'gambar', 'articles', $article->gambar);

        if ($data['status'] === 'publish' && blank($data['tanggal_publish'] ?? null)) {
            $data['tanggal_publish'] = $article->tanggal_publish?->toDateString() ?? now()->toDateString();
        }

        $article->update($data);

        return redirect()
            ->route('admin.articles.index')
            ->with('success', 'Artikel berhasil diperbarui.');
    }

    /**
     * Menghapus artikel beserta file gambar terkait.
     */
    public function destroy(Article $article): RedirectResponse
    {
        HasMediaUrl::deleteStoredMedia($article->gambar);
        $article->delete();

        return redirect()
            ->route('admin.articles.index')
            ->with('success', 'Artikel berhasil dihapus.');
    }
}
