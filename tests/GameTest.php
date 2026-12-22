<?php

declare(strict_types=1);

namespace Scoreboard\Tests;

use Scoreboard\Game;
use Scoreboard\GameId;
use Scoreboard\Team;
use Scoreboard\Score;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\Test;
use InvalidArgumentException;

final class GameTest extends TestCase
{

    #[Test]
    public function keepGameInformation(): void
    {
        $gameId = GameId::generate();
        $homeTeam = new Team('POL', 'Poland');
        $awayTeam = new Team('AUT', 'Austria');
        $game = Game::start($gameId, $homeTeam, $awayTeam, 1);

        self::assertSame($gameId, $game->id);
        self::assertTrue($homeTeam->equals($game->homeTeam));
        self::assertTrue($awayTeam->equals($game->awayTeam));
        self::assertSame(1, $game->startOrder);
    }

    #[Test]
    public function newGameHasNoGoals(): void
    {
        $gameId = GameId::generate();
        $homeTeam = new Team('POL', 'Poland');
        $awayTeam = new Team('AUT', 'Austria');
        $game = Game::start($gameId, $homeTeam, $awayTeam, 1);

        self::assertSame(0, $game->score->awayGoals);
        self::assertSame(0, $game->score->homeGoals);
    }

    #[Test]
    public function updateScoreChangesOnlyScore(): void
    {
        $gameId = GameId::generate();
        $homeTeam = new Team('POL', 'Poland');
        $awayTeam = new Team('AUT', 'Austria');
        $game = Game::start($gameId, $homeTeam, $awayTeam, 1);

        $scoreUpdated = new Score(2, 3);
        $gameUpdated = $game->withScore($scoreUpdated);

        self::assertSame(0, $game->score->awayGoals);
        self::assertSame(0, $game->score->homeGoals);

        self::assertSame(3, $gameUpdated->score->awayGoals);
        self::assertSame(2, $gameUpdated->score->homeGoals);

        self::assertSame($game->id, $gameUpdated->id);
        self::assertTrue($gameUpdated->homeTeam->equals($game->homeTeam));
        self::assertTrue($gameUpdated->awayTeam->equals($game->awayTeam));
        self::assertSame($game->startOrder, $gameUpdated->startOrder);
    }

    #[Test]
    public function rejectSameTeamInSameGame(): void
    {

        $this->expectException(InvalidArgumentException::class);

        $gameId = GameId::generate();
        $homeTeam = new Team('POL', 'Poland');
        $awayTeam = new Team('pol', 'Poland second');
        Game::start($gameId, $homeTeam, $awayTeam, 1);
    }
}
