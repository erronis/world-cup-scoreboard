<?php

declare(strict_types=1);

namespace Scoreboard\Tests;

use Scoreboard\Scoreboard;
use Scoreboard\GameId;
use Scoreboard\Game;
use Scoreboard\Team;
use Scoreboard\Score;
use Scoreboard\InMemoryGameRepository;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\DataProvider;
use Scoreboard\Exception\TeamAlreadyPlaying;
use Scoreboard\Exception\GameNotFound;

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
        $game = $this->findGameById($scoreboard, $gameId);

        self::assertCount(1, $summary);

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

    #[Test]
    public function updateScoreIsChanged(): void
    {
        $scoreboard = new Scoreboard(new InMemoryGameRepository());
        $gameId = $scoreboard->startGame(
            new Team('MEX', 'Mexico'),
            new Team('CAN', 'Canada')
        );
        $updatedScore = new Score(2, 1);
        $scoreboard->updateScore($gameId, $updatedScore);

        $game = $this->findGameById($scoreboard, $gameId);

        self::assertSame(2, $game->score->homeGoals);
        self::assertSame(1, $game->score->awayGoals);
    }


    #[Test]
    public function updateScoreIsChangedMultipleGames(): void
    {
        $scoreboard = new Scoreboard(new InMemoryGameRepository());
        $gameIdOne = $scoreboard->startGame(
            new Team('MEX', 'Mexico'),
            new Team('CAN', 'Canada')
        );
        $gameIdTwo = $scoreboard->startGame(
            new Team('POL', 'Poland'),
            new Team('AUT', 'Austria')
        );
        $updatedScore = new Score(2, 1);
        $scoreboard->updateScore($gameIdTwo, $updatedScore);

        $gameOne = $this->findGameById($scoreboard, $gameIdOne);
        $gameTwo = $this->findGameById($scoreboard, $gameIdTwo);

        self::assertSame(0, $gameOne->score->homeGoals);
        self::assertSame(0, $gameOne->score->awayGoals);

        self::assertSame(2, $gameTwo->score->homeGoals);
        self::assertSame(1, $gameTwo->score->awayGoals);
    }

    #[Test]
    public function updateScoreOnNonexistentGameThrow(): void
    {
        $this->expectException(GameNotFound::class);

        $scoreboard = new Scoreboard(new InMemoryGameRepository());
        $scoreboard->startGame(
            new Team('MEX', 'Mexico'),
            new Team('CAN', 'Canada')
        );
        $updatedScore = new Score(2, 1);
        $scoreboard->updateScore(GameId::generate(), $updatedScore);
    }

    #[Test]
    public function updateScoreDown(): void
    {
        $scoreboard = new Scoreboard(new InMemoryGameRepository());
        $gameId = $scoreboard->startGame(
            new Team('MEX', 'Mexico'),
            new Team('CAN', 'Canada')
        );
        $updatedScore = new Score(2, 1);
        $scoreboard->updateScore($gameId, $updatedScore);

        $game = $this->findGameById($scoreboard, $gameId);

        self::assertSame(2, $game->score->homeGoals);
        self::assertSame(1, $game->score->awayGoals);

        $updatedScore = new Score(1, 1);
        $scoreboard->updateScore($gameId, $updatedScore);

        $game = $this->findGameById($scoreboard, $gameId);

        self::assertSame(1, $game->score->homeGoals);
        self::assertSame(1, $game->score->awayGoals);
    }

    #[Test]
    public function finishGameRemovesItAndOnlyIt(): void
    {
        $scoreboard = new Scoreboard(new InMemoryGameRepository());
        $gameId = $scoreboard->startGame(
            new Team('MEX', 'Mexico'),
            new Team('CAN', 'Canada')
        );
        $gameIdTwo = $scoreboard->startGame(
            new Team('POL', 'Poland'),
            new Team('AUT', 'Austria')
        );

        $scoreboard->finishGame($gameId);

        $gameTwo = $this->findGameById($scoreboard, $gameIdTwo);
        $summary = $scoreboard->getSummary();

        self::assertSame('POL', $gameTwo->homeTeam->code);
        self::assertSame('AUT', $gameTwo->awayTeam->code);

        self::assertCount(1, $summary);
    }

    #[Test]
    public function finishGameTwiceRemovesItWithoutError(): void
    {
        $scoreboard = new Scoreboard(new InMemoryGameRepository());
        $gameId = $scoreboard->startGame(
            new Team('MEX', 'Mexico'),
            new Team('CAN', 'Canada')
        );
        $gameIdTwo = $scoreboard->startGame(
            new Team('POL', 'Poland'),
            new Team('AUT', 'Austria')
        );

        $scoreboard->finishGame($gameId);
        $scoreboard->finishGame($gameId);

        $gameTwo = $this->findGameById($scoreboard, $gameIdTwo);
        $summary = $scoreboard->getSummary();

        self::assertSame('POL', $gameTwo->homeTeam->code);
        self::assertSame('AUT', $gameTwo->awayTeam->code);

        self::assertCount(1, $summary);
    }

    #[Test]
    #[DataProvider('mexCanTeamsCombinationIncludeBoth')]
    public function sameTeamsPlayAgainLater(string $homeTeamCode, string $homeTeamName, string $awayTeamCode, string $awayTeamName): void
    {
        $scoreboard = new Scoreboard(new InMemoryGameRepository());
        $gameId = $scoreboard->startGame(
            new Team('MEX', 'Mexico'),
            new Team('CAN', 'Canada')
        );

        $scoreboard->finishGame($gameId);

        $gameIdTwo = $scoreboard->startGame(
            new Team($homeTeamCode, $homeTeamName),
            new Team($awayTeamCode, $awayTeamName)
        );

        $summary = $scoreboard->getSummary();

        self::assertNotSame($gameId->value, $gameIdTwo->value);
        self::assertCount(1, $summary);
    }

    #[Test]
    public function updateScoreFinishedGameThrow(): void
    {
        $scoreboard = new Scoreboard(new InMemoryGameRepository());
        $gameId = $scoreboard->startGame(
            new Team('MEX', 'Mexico'),
            new Team('CAN', 'Canada')
        );

        $scoreboard->finishGame($gameId);
        $updatedScore = new Score(2, 1);

        $this->expectException(GameNotFound::class);

        $scoreboard->updateScore($gameId, $updatedScore);
    }

    #[Test]
    public function summaryOrderByScore(): void
    {
        $scoreboard = new Scoreboard(new InMemoryGameRepository());
        $gameIdOne = $scoreboard->startGame(
            new Team('MEX', 'Mexico'),
            new Team('CAN', 'Canada')
        );
        $gameIdTwo = $scoreboard->startGame(
            new Team('POL', 'Poland'),
            new Team('AUT', 'Austria')
        );
        $gameIdThree = $scoreboard->startGame(
            new Team('CZE', 'Czechia'),
            new Team('USA', 'United States')
        );

        $updatedScore = new Score(2, 1);
        $scoreboard->updateScore($gameIdOne, $updatedScore);
        $updatedScore = new Score(3, 4);
        $scoreboard->updateScore($gameIdTwo, $updatedScore);
        $updatedScore = new Score(0, 5);
        $scoreboard->updateScore($gameIdThree, $updatedScore);

        $summary = $scoreboard->getSummary();

        self::assertSame($gameIdTwo->value, $summary[0]->id->value);
        self::assertSame($gameIdThree->value, $summary[1]->id->value);
        self::assertSame($gameIdOne->value, $summary[2]->id->value);
    }

    #[Test]
    public function summaryOrderTieScore(): void
    {
        $scoreboard = new Scoreboard(new InMemoryGameRepository());
        $gameIdOne = $scoreboard->startGame(
            new Team('MEX', 'Mexico'),
            new Team('CAN', 'Canada')
        );
        $gameIdTwo = $scoreboard->startGame(
            new Team('POL', 'Poland'),
            new Team('AUT', 'Austria')
        );
        $gameIdThree = $scoreboard->startGame(
            new Team('CZE', 'Czechia'),
            new Team('USA', 'United States')
        );

        $updatedScore = new Score(2, 1);
        $scoreboard->updateScore($gameIdOne, $updatedScore);
        $updatedScore = new Score(3, 0);
        $scoreboard->updateScore($gameIdTwo, $updatedScore);
        $updatedScore = new Score(1, 2);
        $scoreboard->updateScore($gameIdThree, $updatedScore);

        $summary = $scoreboard->getSummary();

        self::assertSame($gameIdThree->value, $summary[0]->id->value);
        self::assertSame($gameIdTwo->value, $summary[1]->id->value);
        self::assertSame($gameIdOne->value, $summary[2]->id->value);
    }

    #[Test]
    public function summaryOrderTieScoreReverseUpdate(): void
    {
        $scoreboard = new Scoreboard(new InMemoryGameRepository());
        $gameIdOne = $scoreboard->startGame(
            new Team('MEX', 'Mexico'),
            new Team('CAN', 'Canada')
        );
        $gameIdTwo = $scoreboard->startGame(
            new Team('POL', 'Poland'),
            new Team('AUT', 'Austria')
        );
        $updatedScore = new Score(2, 1);
        $scoreboard->updateScore($gameIdTwo, $updatedScore);
        $updatedScore = new Score(3, 0);
        $scoreboard->updateScore($gameIdOne, $updatedScore);

        $summary = $scoreboard->getSummary();

        self::assertSame($gameIdTwo->value, $summary[0]->id->value);
        self::assertSame($gameIdOne->value, $summary[1]->id->value);
    }

    #[Test]
    public function summaryMatchesExampleFromTask(): void
    {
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

        $summary = $scoreboard->getSummary();

        self::assertSame($gameIdUruIta->value, $summary[0]->id->value);
        self::assertSame($gameIdEspBra->value, $summary[1]->id->value);
        self::assertSame($gameIdMexCan->value, $summary[2]->id->value);
        self::assertSame($gameIdArgAus->value, $summary[3]->id->value);
        self::assertSame($gameIdGerFra->value, $summary[4]->id->value);
    }

    /** @return array<string, array{string, string, string, string}> */
    public static function mexCanTeamsCombinationIncludeBoth(): array
    {
        return [
            'mex-can' => ['MEX', 'Mexico', 'CAN', 'Canada'],
            'mex-aut' => ['MEX', 'Mexico', 'AUT', 'Austria'],
            'pol-mex' => ['POL', 'Poland', 'MEX', 'Mexico'],
            'can-pol' => ['CAN', 'Canada', 'POL', 'Poland'],
            'aut-can' => ['AUT', 'Austria', 'CAN', 'Canada']
        ];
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

    private function findGameById(Scoreboard $scoreboard, GameId $gameId): Game
    {
        foreach ($scoreboard->getSummary() as $game) {
            if ($game->id->value === $gameId->value) {
                return $game;
            }
        }
        self::fail("Game with ID {$gameId->value} not found.");
    }
}
