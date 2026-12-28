<?php
namespace FlipPlay\Models;

class Anime extends Media
{
    public function __construct(
        string $id,
        string $title,
        string $genre,
        float $rating,
        private int $episodes
    ) {
        parent::__construct($id, $title, $genre, $rating);
    }

    public function getEpisodes(): int
    {
        return $this->episodes;
    }

    public function getInfo(): string
    {
        return "[ANIME] {$this->title} | Genre: {$this->genre} | Rating: {$this->rating} | Total Episode: {$this->episodes}";
    }
}