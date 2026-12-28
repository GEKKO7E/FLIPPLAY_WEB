<?php
namespace FlipPlay\Models;

abstract class Media
{
    public function __construct(
        protected string $id,
        protected string $title,
        protected string $genre,
        protected float $rating
    ) {}

    public function getId(): string
    {
        return $this->id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getGenre(): string
    {
        return $this->genre;
    }

    public function getRating(): float
    {
        return $this->rating;
    }

    abstract public function getInfo(): string;
}