<?php

declare(strict_types=1);

namespace App\Media;

class Track implements MediaInterface
{
    public function __construct(
        protected int $id,
        protected string $artist,
        protected string $title,
        protected float $price
    ) {}

    public function getId(): int
    {
        return $this->id;
    }

    public function getTitle(): string
    {
        return $this->artist . " — " . $this->title;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function play(): void
    {
        $title = $this->getTitle();
        echo "Playing " . $title . "\n";
        sleep(2);
    }
}
