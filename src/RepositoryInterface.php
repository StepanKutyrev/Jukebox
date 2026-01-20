<?php

declare(strict_types=1);

namespace App;

use App\Media\MediaInterface;

interface RepositoryInterface
{
    public function all(): array;
    
    public function get(int $index): MediaInterface;
}
