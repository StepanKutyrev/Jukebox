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
        $id = (int)$data['id'];
        $artist = $data['artist'];
        $title = $data['title'];
        $price = (float)$data['price'];
        $type = $data['type'] ?? 'track';
        
        if ($type === 'vip') {
            return new VipTrack($id, $artist, $title, $price);
        }
        
        return new Track($id, $artist, $title, $price);
    }
}
