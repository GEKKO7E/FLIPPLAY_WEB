<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MediaResource extends JsonResource
{

    public function toArray(Request $request): array
    {
        return [
            'id'                 => $this->id,
            'title'              => $this->title,
            'type'               => $this->type,
            'genre'              => $this->genre,
            'rating'             => (float) $this->rating,
            'episodes'           => $this->episodes,
            'chapters'           => $this->chapters,
            // [Modul 5 - File Storage & Public URL]
            // Mengembalikan path relatif serta URL publik yang dapat dibuka langsung di browser
            'file_path'          => $this->file_path,
            'file_url'           => $this->file_path ? asset('storage/' . $this->file_path) : null,
            'created_at'         => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at'         => $this->updated_at?->format('Y-m-d H:i:s'),

            'collected_by_users' => UserResource::collection($this->whenLoaded('users')),
        ];
    }
}
