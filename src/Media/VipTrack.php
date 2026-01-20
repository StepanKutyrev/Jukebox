<?php

declare(strict_types=1);

namespace App\Media;

class VipTrack extends Track
{
    public function play(): void
    {
        echo "VIP ACCESS ENABLED\n";
        parent::play();
    }
}
