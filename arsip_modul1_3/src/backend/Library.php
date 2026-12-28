<?php
namespace FlipPlay\Services;

use FlipPlay\Models\Media;

class Library
{
    /** @var Media[] */
    private array $mediaList = [];

    public function addMedia(Media $media): void
    {
        $this->mediaList[] = $media;
    }

    public function listAllMedia(): void
    {
        echo "=== KATALOG FLIPPLAY VIBE GRID ===\n";
        if (empty($this->mediaList)) {
            echo "Belum ada media di dalam katalog.\n";
            return;
        }

        foreach ($this->mediaList as $index => $media) {
            echo ($index + 1) . ". " . $media->getInfo() . "\n";
        }
    }

    public function searchByTitle(string $keyword): array
    {
        $results = [];
        foreach ($this->mediaList as $media) {
            if (stripos($media->getTitle(), $keyword) !== false) {
                $results[] = $media;
            }
        }
        return $results;
    }

    public function getMediaById(string $id): ?Media
    {
        foreach ($this->mediaList as $media) {
            if ($media->getId() === $id) {
                return $media;
            }
        }
        return null;
    }

    public function deleteMediaById(string $id): bool
    {
        foreach ($this->mediaList as $index => $media) {
            if ($media->getId() === $id) {
                unset($this->mediaList[$index]);
                $this->mediaList = array_values($this->mediaList);
                return true;
            }
        }
        return false;
    }
}