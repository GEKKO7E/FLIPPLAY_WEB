<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMediaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $mediaId = $this->route('medium') ?? $this->route('media');
        if (is_object($mediaId)) {
            $mediaId = $mediaId->id;
        }

        return [
            'title'    => [
                'sometimes',
                'required',
                'string',
                'max:255',
                Rule::unique('media', 'title')->ignore($mediaId),
            ],
            'type'     => 'sometimes|required|in:anime,manga',
            'genre'    => 'sometimes|required|string|max:255',
            'rating'   => 'sometimes|required|numeric|min:0|max:10',
            'episodes'  => 'nullable|integer|min:1',
            'chapters'  => 'nullable|integer|min:1',
            // [Modul 5 - Validasi File Upload pada Update]
            'file_path' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'    => 'Judul media tidak boleh dikosongkan.',
            'title.unique'      => 'Judul media sudah digunakan oleh media lain.',
            'type.in'           => 'Tipe media hanya boleh berupa "anime" atau "manga".',
            'genre.required'    => 'Genre media tidak boleh dikosongkan.',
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
