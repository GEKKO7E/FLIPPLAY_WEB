<?php
require_once 'src/backend/Media.php';
require_once 'src/backend/Anime.php';
require_once 'src/backend/Manga.php';
require_once 'src/backend/Library.php';
require_once 'src/backend/User.php';

use FlipPlay\Models\Anime;
use FlipPlay\Models\Manga;
use FlipPlay\Models\User;
use FlipPlay\Services\Library;

// Update sedikit method penghapusan di Library jika belum ada
// (Kita buat simulasi interaktif lengkap di CLI)

$library = new Library();
$user = new User("U01", "Pratama");

// Data Awal (Default)
$library->addMedia(new Anime("A01", "Frieren: Beyond Journey's End", "Adventure/Drama", 9.1, 28));
$library->addMedia(new Manga("M01", "One Piece", "Action/Adventure", 9.2, 1110));

while (true) {
    echo "\n=========================================\n";
    echo "    SYSTEM KATALOG FLIPPLAY (CLI)        \n";
    echo "=========================================\n";
    echo "1. Tampilkan Semua Media\n";
    echo "2. Tambah Media Baru (Anime/Manga)\n";
    echo "3. Cari Media Berdasarkan Judul\n";
    echo "4. Tambah ke Koleksi User (Watchlist)\n";
    echo "5. Lihat Koleksi User\n";
    echo "0. Keluar\n";
    echo "Pilih Menu [0-5]: ";

    $pilihan = trim(fgets(STDIN));

    if ($pilihan === '1') {
        echo "\n";
        $library->listAllMedia();

    } elseif ($pilihan === '2') {
        echo "\n--- TAMBAH MEDIA BARU ---\n";
        echo "Tipe Media (1: Anime, 2: Manga): ";
        $tipe = trim(fgets(STDIN));

        echo "ID (misal A03 / M02): ";
        $id = trim(fgets(STDIN));

        echo "Judul: ";
        $title = trim(fgets(STDIN));

        echo "Genre: ";
        $genre = trim(fgets(STDIN));

        echo "Rating (misal 8.5): ";
        $rating = (float) trim(fgets(STDIN));

        if ($tipe === '1') {
            echo "Total Episode: ";
            $episodes = (int) trim(fgets(STDIN));
            $library->addMedia(new Anime($id, $title, $genre, $rating, $episodes));
            echo "✓ Anime berhasil ditambahkan!\n";
        } elseif ($tipe === '2') {
            echo "Total Chapter: ";
            $chapters = (int) trim(fgets(STDIN));
            $library->addMedia(new Manga($id, $title, $genre, $rating, $chapters));
            echo "✓ Manga berhasil ditambahkan!\n";
        } else {
            echo "❌ Tipe media tidak valid.\n";
        }

    } elseif ($pilihan === '3') {
        echo "\n--- PENCARIAN MEDIA ---\n";
        echo "Masukkan kata kunci judul: ";
        $keyword = trim(fgets(STDIN));

        $results = $library->searchByTitle($keyword);
        if (empty($results)) {
            echo "Media tidak ditemukan.\n";
        } else {
            echo "Hasil Pencarian:\n";
            foreach ($results as $item) {
                echo "- " . $item->getInfo() . "\n";
            }
        }

    } elseif ($pilihan === '4') {
        echo "\n--- TAMBAH KE KOLEKSI PENGGUNA ---\n";
        echo "Masukkan ID Media (misal A01): ";
        $id = trim(fgets(STDIN));

        $media = $library->getMediaById($id);
        if ($media) {
            $user->addToWatchlist($media);
        } else {
            echo "❌ Media dengan ID tersebut tidak ditemukan!\n";
        }

    } elseif ($pilihan === '5') {
        $user->showWatchlist();

    } elseif ($pilihan === '0') {
        echo "Terima kasih telah menggunakan sistem FlipPlay!\n";
        break;

    } else {
        echo "❌ Pilihan menu tidak valid!\n";
    }
}