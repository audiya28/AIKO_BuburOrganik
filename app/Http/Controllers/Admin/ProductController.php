<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesImageUpload;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProductRequest;
use App\Models\Concerns\HasMediaUrl;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    use HandlesImageUpload;

    /**
     * Menampilkan daftar produk dengan pencarian dan pagination.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $products = Product::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('nama_produk', 'like', "%{$search}%")
                        ->orWhere('kategori', 'like', "%{$search}%")
                        ->orWhere('usia_bayi', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.products.index', compact('products', 'search'));
    }

    /**
     * Menampilkan form tambah produk baru.
     */
    public function create(): View
    {
        return view('admin.products.create');
    }

    /**
     * Menyimpan produk baru ke database dan mengunggah gambar ke storage.
     */
    public function store(ProductRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = Product::generateUniqueSlug($data['nama_produk']);
        $data['harga'] = $data['harga'] ?? 0;
        $data['gambar'] = $this->handleImageUpload($request, 'gambar', 'products');

        Product::create($data);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit produk.
     */
    public function edit(Product $product): View
    {
        return view('admin.products.edit', compact('product'));
    }

    /**
     * Memperbarui data produk dan mengganti gambar lama jika ada unggahan baru.
     */
    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = Product::generateUniqueSlug($data['nama_produk'], $product->id);
        $data['harga'] = $data['harga'] ?? 0;
        $data['gambar'] = $this->handleImageUpload($request, 'gambar', 'products', $product->gambar);

        $product->update($data);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    /**
     * Menghapus produk beserta file gambarnya dari storage.
     */
    public function destroy(Product $product): RedirectResponse
    {
        HasMediaUrl::deleteStoredMedia($product->gambar);
        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}
