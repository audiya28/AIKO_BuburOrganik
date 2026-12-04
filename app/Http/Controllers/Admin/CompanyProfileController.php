<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesImageUpload;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CompanyProfileRequest;
use App\Models\Concerns\HasMediaUrl;
use App\Models\CompanyProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CompanyProfileController extends Controller
{
    use HandlesImageUpload;

    /**
     * Menampilkan ringkasan & halaman kelola profil perusahaan.
     */
    public function index(): View
    {
        $profile = CompanyProfile::first();

        return view('admin.company-profile.index', compact('profile'));
    }

    /**
     * Menampilkan form buat profil baru jika data profil belum ada.
     */
    public function create(): View|RedirectResponse
    {
        if ($profile = CompanyProfile::first()) {
            return redirect()->route('admin.company-profile.edit', $profile);
        }

        return view('admin.company-profile.form', ['profile' => new CompanyProfile()]);
    }

    /**
     * Menyimpan profil perusahaan pertama kali.
     */
    public function store(CompanyProfileRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['logo'] = $this->handleImageUpload($request, 'logo', 'company-profile');

        CompanyProfile::create($data);

        return redirect()
            ->route('admin.company-profile.index')
            ->with('success', 'Profil perusahaan berhasil disimpan.');
    }

    /**
     * Menampilkan form edit profil perusahaan.
     */
    public function edit(CompanyProfile $companyProfile): View
    {
        return view('admin.company-profile.form', ['profile' => $companyProfile]);
    }

    /**
     * Memperbarui data profil perusahaan dan mengganti logo lama bila ada file baru.
     */
    public function update(CompanyProfileRequest $request, CompanyProfile $companyProfile): RedirectResponse
    {
        $data = $request->validated();
        $data['logo'] = $this->handleImageUpload($request, 'logo', 'company-profile', $companyProfile->logo);

        $companyProfile->update($data);

        return redirect()
            ->route('admin.company-profile.index')
            ->with('success', 'Profil perusahaan berhasil diperbarui.');
    }

    /**
     * Menghapus data profil perusahaan beserta file logo yang tersimpan.
     */
    public function destroy(CompanyProfile $companyProfile): RedirectResponse
    {
        HasMediaUrl::deleteStoredMedia($companyProfile->logo);
        $companyProfile->delete();

        return redirect()
            ->route('admin.company-profile.index')
            ->with('success', 'Data profil perusahaan berhasil dihapus.');
    }
}
