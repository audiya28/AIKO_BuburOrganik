<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Aturan validasi produk; gambar wajib saat tambah dan opsional saat ubah.
     */
    public function rules(): array
    {
        $isCreate = $this->isMethod('POST');

        return [
            'nama_produk' => ['required', 'string', 'max:150'],
            'kategori' => ['required', 'string', 'max:80'],
            'harga' => ['nullable', 'numeric', 'min:0'],
            'usia_bayi' => ['required', 'string', 'max:60'],
            'komposisi' => ['required', 'string', 'max:500'],
            'deskripsi' => ['required', 'string'],
            'status' => ['required', 'in:Tersedia,Habis'],
            'gambar' => [
                $isCreate ? 'required' : 'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'nama_produk.required' => 'Nama produk wajib diisi.',
            'kategori.required' => 'Kategori produk wajib diisi.',
            'harga.numeric' => 'Harga produk harus berupa angka.',
            'harga.min' => 'Harga produk tidak boleh negatif.',
            'usia_bayi.required' => 'Rekomendasi usia bayi wajib diisi.',
            'komposisi.required' => 'Komposisi produk wajib diisi.',
            'deskripsi.required' => 'Deskripsi produk wajib diisi.',
            'status.required' => 'Status produk wajib dipilih.',
            'status.in' => 'Status produk harus Tersedia atau Habis.',
            'gambar.required' => 'Gambar produk wajib diunggah.',
            'gambar.image' => 'File yang diunggah harus berupa gambar.',
            'gambar.mimes' => 'Format gambar hanya boleh jpg, jpeg, png, atau webp.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
        ];
    }
}
