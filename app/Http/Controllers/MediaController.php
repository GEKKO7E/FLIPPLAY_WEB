<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMediaRequest;
use App\Http\Requests\UpdateMediaRequest;
use App\Http\Resources\MediaResource;
use App\Models\Media;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    /**
     * [CRUD 1: READ ALL / SEARCH] - GET /api/media (Public)
     * Mengambil daftar seluruh media di sistem FlipPlay.
     * Mendukung eager loading relasi 'users' dan filter pencarian:
     * - ?search= atau ?title= untuk filter judul (menggunakan query scope)
     * - ?type= untuk filter jenis ('anime' / 'manga')
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $keyword = $request->query('search') ?? $request->query('title');
        $type = $request->query('type');

        $mediaQuery = Media::with('users')
            ->search($keyword)
            ->ofType($type)
            ->latest();

        return MediaResource::collection($mediaQuery->paginate(10));
    }

    /**
     * [CRUD 2: CREATE + FILE UPLOAD] - POST /api/media atau /api/creator/media (Creator Only)
     * Menambahkan media baru ke database beserta opsional file upload gambar/thumbnail.
     * File disimpan ke disk 'public' (storage/app/public/media) agar bisa diakses via URL publik.
     */
    public function store(StoreMediaRequest $request): JsonResponse
    {
        $data = $request->validated();

        // [Modul 5 - File Upload]
        // Jika ada file gambar diunggah pada field 'file_path', simpan ke disk 'public'
        if ($request->hasFile('file_path')) {
            $data['file_path'] = $request->file('file_path')->store('media', 'public');
        }

        $media = Media::create($data);

        return (new MediaResource($media))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * [CRUD 3: READ ONE / DETAIL] - GET /api/media/{id} (Public)
     * Menampilkan detail satu media beserta daftar pengguna yang mengoleksinya.
     */
    public function show(string $id): MediaResource
    {
        $media = Media::with('users')->findOrFail($id);

        return new MediaResource($media);
    }

    /**
     * [CRUD 4: UPDATE + FILE UPLOAD] - PUT/PATCH /api/media/{id} atau /api/creator/media/{id} (Creator Only)
     * Memperbarui informasi media yang sudah ada. Jika ada gambar baru diunggah,
     * gambar lama akan dihapus dari disk 'public' lalu digantikan dengan yang baru.
     */
    public function update(UpdateMediaRequest $request, string $id): JsonResponse
    {
        $media = Media::findOrFail($id);
        $data = $request->validated();

        // [Modul 5 - File Upload Update]
        if ($request->hasFile('file_path')) {
            if ($media->file_path) {
                Storage::disk('public')->delete($media->file_path);
            }
            $data['file_path'] = $request->file('file_path')->store('media', 'public');
        }

        $media->update($data);

        return (new MediaResource($media))
            ->response()
            ->setStatusCode(200);
    }

    /**
     * [CRUD 5: DELETE] - DELETE /api/media/{id} atau /api/creator/media/{id} (Creator Only)
     * Menghapus media dari database sekaligus menghapus file gambar terkait jika ada.
     */
    public function destroy(string $id): JsonResponse
    {
        $media = Media::findOrFail($id);

        // Hapus file gambar dari storage jika ada
        if ($media->file_path) {
            Storage::disk('public')->delete($media->file_path);
        }

        $media->delete();

        return response()->json([
            'message' => "Media '{$media->title}' berhasil dihapus dari sistem."
        ], 200);
    }
}
