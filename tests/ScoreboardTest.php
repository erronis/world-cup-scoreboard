<?php

declare(strict_types=1);

namespace Scoreboard\Tests;

use Scoreboard\Scoreboard;
use Scoreboard\Team;
use Scoreboard\InMemoryGameRepository;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\Test;

final class ScoreboardTest extends TestCase
{

    #[Test]
    public function newScoreboardHasEmptySummary(): void
    {
        $scoreboard = new Scoreboard(new InMemoryGameRepository());

        self::assertSame([], $scoreboard->getSummary());
    }

    #[Test]
    public function oneGameInsideSummary(): void
    {
        $scoreboard = new Scoreboard(new InMemoryGameRepository());
        $gameId = $scoreboard->startGame(
            new Team('MEX', 'Mexico'),
            new Team('CAN', 'Canada')
        );
        $summary = $scoreboard->getSummary();

        self::assertCount(1, $summary);
        self::assertSame($gameId, $summary[0]->id);

        $game = $summary[0];

        self::assertSame(0, $game->score->awayGoals);
        self::assertSame(0, $game->score->homeGoals);
        self::assertSame('MEX', $game->homeTeam->code);
        self::assertSame('Mexico', $game->homeTeam->name);
        self::assertSame('CAN', $game->awayTeam->code);
        self::assertSame('Canada', $game->awayTeam->name);
    }
    #[Test]
    public function twoGamesInsideSummary(): void
    {
        $scoreboard = new Scoreboard(new InMemoryGameRepository());
        $gameIdOne = $scoreboard->startGame(
            new Team('POL', 'Poland'),
            new Team('AUT', 'Austria')
        );
        $gameIdTwo = $scoreboard->startGame(
            new Team('MEX', 'Mexico'),
            new Team('CAN', 'Canada')
        );
        $summary = $scoreboard->getSummary();

        self::assertCount(2, $summary);
    }
}
