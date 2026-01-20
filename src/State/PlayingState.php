<?php

declare(strict_types=1);

namespace App\State;

use App\Jukebox;

class PlayingState implements StateInterface
{
    public function handle(Jukebox $jukebox): void
    {
        $jukebox->playSelected();
    }
}
