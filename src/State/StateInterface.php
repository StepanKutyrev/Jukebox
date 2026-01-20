<?php

declare(strict_types=1);

namespace App\State;

use App\Jukebox;

interface StateInterface
{
    public function handle(Jukebox $jukebox): void;
}
