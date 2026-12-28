<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMediaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title'     => 'required|string|max:255|unique:media,title',
            'type'      => 'required|in:anime,manga',
            'genre'     => 'required|string|max:255',
            'rating'    => 'required|numeric|min:0|max:10',
            'episodes'  => 'nullable|integer|min:1',
            'chapters'  => 'nullable|integer|min:1',
            // [Modul 5 - Validasi File Upload]
            // Opsional, harus berupa gambar (jpg, jpeg, png, webp), maksimal 10 MB (10240 KB)
            'file_path' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'    => 'Judul media wajib diisi.',
            'title.unique'      => 'Judul media sudah ada di dalam sistem (tidak boleh duplikat).',
            'type.required'     => 'Tipe media wajib dipilih.',
            'type.in'           => 'Tipe media hanya boleh berupa "anime" atau "manga".',
            'genre.required'    => 'Genre media wajib diisi.',
            'rating.required'   => 'Rating media wajib diisi.',
            'rating.numeric'    => 'Rating harus berupa angka.',
            'rating.min'        => 'Rating minimal adalah 0.',
            'rating.max'        => 'Rating maksimal adalah 10.',
            'episodes.integer'  => 'Jumlah episode harus berupa bilangan bulat.',
            'chapters.integer'  => 'Jumlah chapter harus berupa bilangan bulat.',
            'file_path.image'   => 'File yang diunggah harus berupa gambar.',
            'file_path.mimes'   => 'Format gambar hanya boleh jpg, jpeg, png, atau webp.',
            'file_path.max'     => 'Ukuran gambar maksimal adalah 10 MB.',
        ];
    }
}
