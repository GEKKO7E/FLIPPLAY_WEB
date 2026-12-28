<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     * Mengatur format JSON response yang konsisten untuk entitas User.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'         => $this->id,
            'name'       => $this->name,
            'email'      => $this->email,
            'role'       => $this->role ?? 'user', // [Modul 5 - RBAC] Menampilkan role pengguna
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),

            // [API Resource with whenLoaded]
            // Menampilkan daftar koleksi media/watchlist milik user hanya saat relasi di-load
            'watchlist'  => MediaResource::collection($this->whenLoaded('media')),
        ];
    }
}
