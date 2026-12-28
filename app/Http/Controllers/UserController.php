<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddToCollectionRequest;
use App\Http\Resources\MediaResource;
use App\Http\Resources\UserResource;
use App\Models\Media;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{

    public function index(): AnonymousResourceCollection
    {
        $users = User::with('media')->latest()->paginate(10);
        return UserResource::collection($users);
    }

    public function show(string $id): UserResource
    {
        $user = User::with('media')->findOrFail($id);
        return new UserResource($user);
    }

    public function addToCollection(AddToCollectionRequest $request, string $userId): JsonResponse
    {
        $user = User::findOrFail($userId);
        $mediaId = $request->validated()['media_id'];
        $media = Media::findOrFail($mediaId);

        if ($user->media()->where('media_id', $mediaId)->exists()) {
            return response()->json([
                'message' => "Media '{$media->title}' sudah ada di dalam koleksi pengguna."
            ], 409);
        }

        DB::transaction(function () use ($user, $mediaId) {
            $user->media()->attach($mediaId);
        });

        return response()->json([
            'message' => "✓ '{$media->title}' berhasil ditambahkan ke koleksi {$user->name}.",
            'data'    => new UserResource($user->load('media'))
        ], 201);
    }


    public function removeFromCollection(string $userId, string $mediaId): JsonResponse
    {
        $user = User::findOrFail($userId);
        $media = Media::findOrFail($mediaId);

        if (!$user->media()->where('media_id', $mediaId)->exists()) {
            return response()->json([
                'message' => "Media '{$media->title}' tidak ditemukan di koleksi pengguna."
            ], 404);
        }

        $user->media()->detach($mediaId);

        return response()->json([
            'message' => "✓ '{$media->title}' berhasil dihapus dari koleksi {$user->name}.",
            'data'    => new UserResource($user->load('media'))
        ], 200);
    }

    public function getCollection(string $userId): AnonymousResourceCollection
    {
        $user = User::findOrFail($userId);
        return MediaResource::collection($user->media()->get());
    }
}
