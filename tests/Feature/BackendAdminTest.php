<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Gallery;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BackendAdminTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        return User::create([
            'name' => 'Administrator Aiko',
            'email' => 'admin@example.com',
            'role' => 'admin',
            'password' => Hash::make('password123'),
        ]);
    }

    public function test_unauthenticated_user_cannot_access_admin_dashboard(): void
    {
        $response = $this->get('/admin/dashboard');

        $response->assertRedirect('/login');
    }

    public function test_non_admin_user_is_blocked_from_admin_routes(): void
    {
        $user = User::create([
            'name' => 'Pengguna Biasa',
            'email' => 'user@example.com',
            'role' => 'user',
            'password' => Hash::make('password123'),
        ]);

        $response = $this->actingAs($user)->get('/admin/dashboard');

        $response->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_admin_can_login_and_logout_manually(): void
    {
        $this->createAdmin();

        $invalid = $this->post('/login', [
            'email' => 'admin@example.com',
            'password' => 'salah123',
        ]);
        $invalid->assertSessionHasErrors('email');
        $this->assertGuest();

        $valid = $this->post('/login', [
            'email' => 'admin@example.com',
            'password' => 'password123',
        ]);
        $valid->assertRedirect('/admin/dashboard');
        $this->assertAuthenticated();

        $logout = $this->post('/logout');
        $logout->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_public_pages_render_data_from_database(): void
    {
        $this->seed();

        $this->get('/')->assertStatus(200)->assertSee('Bubur Organik Aiko');
        $this->get('/profil')->assertStatus(200)->assertSee('Menjadi produk bubur organik');
        $this->get('/tentang')->assertStatus(200);
        $this->get('/layanan')->assertStatus(200);
        $this->get('/produk')->assertStatus(200)->assertSee('Bubur Organik');
        $this->get('/artikel')->assertStatus(200)->assertSee('Panduan Memulai MPASI');
        $this->get('/artikel/panduan-memulai-mpasi-pertama-di-usia-6-bulan')->assertStatus(200);
        $this->get('/galeri')->assertStatus(200)->assertSee('Dapur Produksi Higienis Aiko');
        $this->get('/kontak')->assertStatus(200)->assertSee('halo@buburorganikaiko.id');
    }

    public function test_admin_crud_and_image_lifecycle_for_products_articles_galleries_and_profile(): void
    {
        Storage::fake('public');
        $admin = $this->createAdmin();
        $this->actingAs($admin);

        // 1. Profil Perusahaan
        $logo = UploadedFile::fake()->image('logo.png', 200, 200);
        $this->post('/admin/company-profile', [
            'nama_perusahaan' => 'AIKO Organik',
            'tagline' => 'Nutrisi Alami',
            'deskripsi' => 'Deskripsi singkat perusahaan.',
            'visi' => 'Visi perusahaan.',
            'misi' => "Misi pertama\nMisi kedua",
            'email' => 'info@aiko.id',
            'logo' => $logo,
        ])->assertRedirect('/admin/company-profile');

        $profile = CompanyProfile::firstOrFail();
        $this->assertTrue(Storage::disk('public')->exists($profile->logo));

        // 2. Artikel CRUD + replace & delete image
        $articleImg1 = UploadedFile::fake()->image('art1.jpg', 400, 300);
        $this->post('/admin/articles', [
            'judul' => 'Artikel Uji MPASI',
            'isi' => 'Konten artikel uji coba lengkap.',
            'status' => 'publish',
            'gambar' => $articleImg1,
        ])->assertRedirect('/admin/articles');

        $article = Article::firstOrFail();
        $oldArticleImg = $article->gambar;
        $this->assertTrue(Storage::disk('public')->exists($oldArticleImg));

        $articleImg2 = UploadedFile::fake()->image('art2.png', 400, 300);
        $this->put("/admin/articles/{$article->id}", [
            'judul' => 'Artikel Uji MPASI Revisi',
            'isi' => 'Konten diperbarui.',
            'status' => 'publish',
            'gambar' => $articleImg2,
        ])->assertRedirect('/admin/articles');

        $article->refresh();
        $this->assertFalse(Storage::disk('public')->exists($oldArticleImg));
        $this->assertTrue(Storage::disk('public')->exists($article->gambar));

        // 3. Produk CRUD + PDF report
        $productImg = UploadedFile::fake()->image('prod.jpg', 300, 300);
        $this->post('/admin/products', [
            'nama_produk' => 'Bubur Beras Merah',
            'kategori' => 'Bubur',
            'harga' => 8000,
            'usia_bayi' => '6 bulan+',
            'komposisi' => 'Beras merah organik, kaldu ayam',
            'deskripsi' => 'Bubur lembut bernutrisi.',
            'status' => 'Tersedia',
            'gambar' => $productImg,
        ])->assertRedirect('/admin/products');

        $product = Product::firstOrFail();
        $this->assertTrue(Storage::disk('public')->exists($product->gambar));

        $pdfResponse = $this->get('/admin/reports/products/pdf');
        $pdfResponse->assertStatus(200);
        $this->assertStringContainsString('application/pdf', (string) $pdfResponse->headers->get('content-type'));

        // 4. Galeri CRUD
        $galleryImg = UploadedFile::fake()->image('gal.webp', 300, 300);
        $this->post('/admin/galleries', [
            'judul' => 'Foto Dapur',
            'keterangan' => 'Suasana dapur bersih.',
            'gambar' => $galleryImg,
        ])->assertRedirect('/admin/galleries');

        $gallery = Gallery::firstOrFail();
        $this->assertTrue(Storage::disk('public')->exists($gallery->gambar));

        // Delete checks remove stored images
        $articlePath = $article->gambar;
        $productPath = $product->gambar;
        $galleryPath = $gallery->gambar;

        $this->delete("/admin/articles/{$article->id}")->assertRedirect('/admin/articles');
        $this->delete("/admin/products/{$product->id}")->assertRedirect('/admin/products');
        $this->delete("/admin/galleries/{$gallery->id}")->assertRedirect('/admin/galleries');

        $this->assertFalse(Storage::disk('public')->exists($articlePath));
        $this->assertFalse(Storage::disk('public')->exists($productPath));
        $this->assertFalse(Storage::disk('public')->exists($galleryPath));
    }
}
