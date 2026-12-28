<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Media extends Model
{
    use HasFactory;

    protected $table = 'media';

    protected $fillable = [
        'title',
        'type',
        'genre',
        'rating',
        'episodes',
        'chapters',
        'file_path', // [Modul 5 - File Storage] Path relatif gambar/thumbnail di disk public
    ];

    protected $casts = [
        'rating' => 'float',
        'episodes' => 'integer',
        'chapters' => 'integer',
    ];


    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'media_user')
                    ->withTimestamps();
    }

    public function scopeSearch($query, ?string $keyword)
    {
        if (!empty($keyword)) {
            return $query->where('title', 'like', '%' . $keyword . '%');
        }
        return $query;
    }

    public function scopeOfType($query, ?string $type)
    {
        if (!empty($type)) {
            return $query->where('type', $type);
        }
        return $query;
    }
}
