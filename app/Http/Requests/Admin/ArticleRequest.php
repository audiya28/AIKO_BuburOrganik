<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ArticleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Aturan validasi bersama untuk tambah dan ubah artikel.
     */
    public function rules(): array
    {
        return [
            'judul' => ['required', 'string', 'max:200'],
            'isi' => ['required', 'string'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status' => ['required', 'in:draft,publish'],
            'tanggal_publish' => ['nullable', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'judul.required' => 'Judul artikel wajib diisi.',
            'judul.max' => 'Judul artikel maksimal 200 karakter.',
            'isi.required' => 'Isi artikel wajib diisi.',
            'gambar.image' => 'File yang diunggah harus berupa gambar.',
            'gambar.mimes' => 'Format gambar hanya boleh jpg, jpeg, png, atau webp.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
            'status.required' => 'Status artikel wajib dipilih.',
            'status.in' => 'Status artikel harus draft atau publish.',
            'tanggal_publish.date' => 'Format tanggal publish tidak valid.',
        ];
    }
}
