<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesImageUpload;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\GalleryRequest;
use App\Models\Concerns\HasMediaUrl;
use App\Models\Gallery;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GalleryController extends Controller
{
    use HandlesImageUpload;

    /**
     * Menampilkan daftar foto galeri dengan pencarian dan pagination.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $galleries = Gallery::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('judul', 'like', "%{$search}%")
                        ->orWhere('keterangan', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.galleries.index', compact('galleries', 'search'));
    }

    /**
     * Menampilkan form tambah foto galeri.
     */
    public function create(): View
    {
        return view('admin.galleries.create');
    }

    /**
     * Menyimpan foto galeri baru ke storage dan database.
     */
    public function store(GalleryRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['gambar'] = $this->handleImageUpload($request, 'gambar', 'galleries');

        Gallery::create($data);

        return redirect()
            ->route('admin.galleries.index')
            ->with('success', 'Foto galeri berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit foto galeri.
     */
    public function edit(Gallery $gallery): View
    {
        return view('admin.galleries.edit', compact('gallery'));
    }

    /**
     * Memperbarui data galeri dan menghapus gambar lama jika diganti.
     */
    public function update(GalleryRequest $request, Gallery $gallery): RedirectResponse
    {
        $data = $request->validated();
        $data['gambar'] = $this->handleImageUpload($request, 'gambar', 'galleries', $gallery->gambar);

        $gallery->update($data);

        return redirect()
            ->route('admin.galleries.index')
            ->with('success', 'Foto galeri berhasil diperbarui.');
    }

    /**
     * Menghapus data galeri dan file gambarnya dari storage.
     */
    public function destroy(Gallery $gallery): RedirectResponse
    {
        HasMediaUrl::deleteStoredMedia($gallery->gambar);
        $gallery->delete();

        return redirect()
            ->route('admin.galleries.index')
            ->with('success', 'Foto galeri berhasil dihapus.');
    }
}
