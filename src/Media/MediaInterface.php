<?php

declare(strict_types=1);

namespace App\Media;

interface MediaInterface
{
    public function getId(): int;
    public function getTitle(): string;
    public function getPrice(): float;
    public function play(): void;
}
