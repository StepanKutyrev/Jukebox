#!/usr/bin/env php
<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Coin\CoinAcceptor;
use App\Coin\CoinValidator;
use App\Command\JukeboxCommand;
use App\Config\SongLoader;
use App\Jukebox;
use App\SongRepository;
use Symfony\Component\Console\Application;
use Symfony\Component\Yaml\Yaml;

$songsConfig = Yaml::parseFile(__DIR__ . '/../config/songs.yaml');
$songs = SongLoader::loadFromArray($songsConfig['songs']);

$jukebox = new Jukebox(
        new SongRepository($songs),
        new CoinAcceptor(new CoinValidator()),
        new \App\Analytics\AnalyticsClient()
);

$application = new Application('Jukebox', '1.0.0');
$application->add(new JukeboxCommand($jukebox));
$application->run();
