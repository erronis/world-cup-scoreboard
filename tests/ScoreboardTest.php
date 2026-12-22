<?php

declare(strict_types=1);

namespace Scoreboard\Tests;

use Scoreboard\Scoreboard;
use Scoreboard\Team;
use Scoreboard\InMemoryGameRepository;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\DataProvider;
use Scoreboard\Exception\TeamAlreadyPlaying;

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
        $scoreboard->startGame(
            new Team('POL', 'Poland'),
            new Team('AUT', 'Austria')
        );
        $scoreboard->startGame(
            new Team('MEX', 'Mexico'),
            new Team('CAN', 'Canada')
        );
        $summary = $scoreboard->getSummary();

        self::assertCount(2, $summary);
    }

    #[Test]
    #[DataProvider('polAutTeamsCombination')]
    public function rejectsTeamThatIsAlreadyPlaying(string $homeTeamCode, string $homeTeamName, string $awayTeamCode, string $awayTeamName): void
    {
        $scoreboard = new Scoreboard(new InMemoryGameRepository());
        $scoreboard->startGame(
            new Team('POL', 'Poland'),
            new Team('AUT', 'Austria')
        );

        $this->expectException(TeamAlreadyPlaying::class);

        $scoreboard->startGame(
            new Team($homeTeamCode, $homeTeamName),
            new Team($awayTeamCode, $awayTeamName)
        );
    }

    #[Test]
    #[DataProvider('polAutTeamsCombination')]
    public function rejectedGameIsNotSaved(string $homeTeamCode, string $homeTeamName, string $awayTeamCode, string $awayTeamName): void
    {
        $scoreboard = new Scoreboard(new InMemoryGameRepository());
        $scoreboard->startGame(
            new Team('POL', 'Poland'),
            new Team('AUT', 'Austria')
        );
        try {
            $scoreboard->startGame(
                new Team($homeTeamCode, $homeTeamName),
                new Team($awayTeamCode, $awayTeamName)
            );
        } catch (TeamAlreadyPlaying $e) {
        }

        $summary = $scoreboard->getSummary();
        self::assertCount(1, $summary);
    }


    /** @return array<string, array{string, string, string, string}> */
    public static function polAutTeamsCombination(): array
    {
        return [
            'pol-can' => ['POL', 'Poland', 'CAN', 'Canada'],
            'can-aut' => ['CAN', 'Canada', 'AUT', 'Austria'],
            'can-pol' => ['CAN', 'Canada', 'POL', 'Poland'],
            'aut-can' => ['AUT', 'Austria', 'CAN', 'Canada']
        ];
    }
}
