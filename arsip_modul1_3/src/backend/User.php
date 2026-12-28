<?php
namespace FlipPlay\Models;

class User
{
    /** @var Media[] */
    private array $watchlist = [];

    public function __construct(
        private string $userId,
        private string $name
    ) {}

    public function getName(): string
    {
        return $this->name;
    }

    public function addToWatchlist(Media $media): void
    {
        $this->watchlist[] = $media;
        echo "✓ '{$media->getTitle()}' berhasil ditambahkan ke koleksi {$this->name}.\n";
    }

    public function showWatchlist(): void
    {
        echo "\n=== KOLEKSI PERSONAL PENGGUNA: {$this->name} ===\n";
        if (empty($this->watchlist)) {
            echo "Koleksi masih kosong.\n";
            return;
        }

        foreach ($this->watchlist as $i => $media) {
            echo ($i + 1) . ". " . $media->getInfo() . "\n";
        }
    }
}