<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Scoreboard\Scoreboard;
use Scoreboard\InMemoryGameRepository;
use Scoreboard\Team;
use Scoreboard\Score;

$scoreboard = new Scoreboard(new InMemoryGameRepository());
$gameIdMexCan = $scoreboard->startGame(
    new Team('MEX', 'Mexico'),
    new Team('CAN', 'Canada')
);
$gameIdEspBra = $scoreboard->startGame(
    new Team('ESP', 'Spain'),
    new Team('BRA', 'Brazil')
);
$gameIdGerFra = $scoreboard->startGame(
    new Team('GER', 'Germany'),
    new Team('FRA', 'France')
);
$gameIdUruIta = $scoreboard->startGame(
    new Team('URU', 'Uruguay'),
    new Team('ITA', 'Italy')
);
$gameIdArgAus = $scoreboard->startGame(
    new Team('ARG', 'Argentina'),
    new Team('AUS', 'Australia')
);

$scoreboard->updateScore($gameIdMexCan, new Score(0, 5));
$scoreboard->updateScore($gameIdEspBra, new Score(10, 2));
$scoreboard->updateScore($gameIdGerFra, new Score(2, 2));
$scoreboard->updateScore($gameIdUruIta, new Score(6, 6));
$scoreboard->updateScore($gameIdArgAus, new Score(3, 1));

echo " *** Example from task description ***" . PHP_EOL;
printSummary($scoreboard);

$scoreboard->finishGame($gameIdMexCan);

echo PHP_EOL . " *** After one game finished ***" . PHP_EOL;
printSummary($scoreboard);

function printSummary(Scoreboard $scoreboard): void
{
    foreach ($scoreboard->getSummary() as $idx => $game) {
        echo $idx + 1 . ". {$game->homeTeam->name} {$game->score->homeGoals} - {$game->awayTeam->name} {$game->score->awayGoals}" . PHP_EOL;
    }
}
