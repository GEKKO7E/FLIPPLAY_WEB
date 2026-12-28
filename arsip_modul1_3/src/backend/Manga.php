<?php
namespace FlipPlay\Models;

class Manga extends Media
{
    public function __construct(
        string $id,
        string $title,
        string $genre,
        float $rating,
        private int $chapters
    ) {
        parent::__construct($id, $title, $genre, $rating);
    }

    public function getChapters(): int
    {
        return $this->chapters;
    }

    public function getInfo(): string
    {
        return "[MANGA] {$this->title} | Genre: {$this->genre} | Rating: {$this->rating} | Total Chapter: {$this->chapters}";
    }
}