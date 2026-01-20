<?php

declare(strict_types=1);

namespace App\Config;

use App\Media\MediaInterface;
use App\Media\Track;
use App\Media\VipTrack;

class SongLoader
{
    public static function loadFromArray(array $songs): array
    {
        $result = [];
        foreach ($songs as $songData) {
            $result[] = self::createTrack($songData);
        }
        return $result;
    }
    
    private static function createTrack(array $data): MediaInterface
    {
        $artist = $data['artist'];
        $title = $data['title'];
        $price = (float)$data['price'];
        $type = $data['type'] ?? 'track';
        
        if ($type === 'vip') {
            return new VipTrack($artist, $title, $price);
        }
        
        return new Track($artist, $title, $price);
    }
}
