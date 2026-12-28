<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     * Catatan Keamanan (Modul 5 RBAC): Kolom 'role' sengaja TIDAK dimasukkan ke $fillable
     * agar pengguna tidak dapat memanipulasi/mengisi role sendiri saat melakukan registrasi.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * [Modul 5: JWTSubject]
     * Mengembalikan identifier unik pengguna (primary key / id) yang disimpan di claim 'sub' JWT.
     */
    public function getJWTIdentifier(): mixed
    {
        return $this->getKey();
    }

    /**
     * [Modul 5: JWTSubject]
     * Menambahkan custom claims ke dalam payload token JWT (opsional, di sini kita sertakan role).
     *
     * @return array<string, mixed>
     */
    public function getJWTCustomClaims(): array
    {
        return [
            'role' => $this->role ?? 'user',
        ];
    }

    /**
     * [Eloquent Relationship: belongsToMany]
     * Relasi Many-to-Many ke model Media melalui pivot table 'media_user'.
     * Menandakan satu Pengguna (User) dapat mengoleksi banyak Media (Anime/Manga) di dalam watchlist pribadinya.
     */
    public function media(): BelongsToMany
    {
        return $this->belongsToMany(Media::class, 'media_user')
                    ->withTimestamps();
    }
}
