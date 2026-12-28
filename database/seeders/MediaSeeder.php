<?php

namespace Database\Seeders;

use App\Models\Media;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class MediaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Mengisi data awal (dummy data) untuk pengujian REST API FlipPlay.
     */
    public function run(): void
    {
        // 1. Buat Dummy Users
        $user1 = User::firstOrCreate(
            ['email' => 'pratama@flipplay.local'],
            [
                'name'     => 'Pratama',
                'password' => Hash::make('password123'),
            ]
        );

        $user2 = User::firstOrCreate(
            ['email' => 'nisrina@flipplay.local'],
            [
                'name'     => 'Nisrina',
                'password' => Hash::make('password123'),
            ]
        );

        // 2. Buat Data Media (Anime & Manga dari FlipPlay Modul 3)
        $frieren = Media::firstOrCreate(
            ['title' => "Frieren: Beyond Journey's End"],
            [
                'type'     => 'anime',
                'genre'    => 'Adventure/Drama',
                'rating'   => 9.1,
                'episodes' => 28,
                'chapters' => null,
            ]
        );

        $onePiece = Media::firstOrCreate(
            ['title' => 'One Piece'],
            [
                'type'     => 'manga',
                'genre'    => 'Action/Adventure',
                'rating'   => 9.2,
                'episodes' => null,
                'chapters' => 1110,
            ]
        );

        $aot = Media::firstOrCreate(
            ['title' => 'Attack on Titan'],
            [
                'type'     => 'anime',
                'genre'    => 'Action/Dark Fantasy',
                'rating'   => 9.0,
                'episodes' => 87,
                'chapters' => null,
            ]
        );

        $jjk = Media::firstOrCreate(
            ['title' => 'Jujutsu Kaisen'],
            [
                'type'     => 'manga',
                'genre'    => 'Supernatural/Action',
                'rating'   => 8.6,
                'episodes' => null,
                'chapters' => 271,
            ]
        );

        // 3. Pasangkan relasi awal ke koleksi user (Pratama mengoleksi Frieren)
        if (!$user1->media()->where('media_id', $frieren->id)->exists()) {
            $user1->media()->attach($frieren->id);
        }
    }
}
