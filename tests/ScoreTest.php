<?php

declare(strict_types=1);

namespace Scoreboard\Tests;

use Scoreboard\Score;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use InvalidArgumentException;

final class ScoreTest extends TestCase
{

    #[Test]
    #[DataProvider('validValues')]
    public function keepTeamsGoals(int $homeGoals, int $awayGoals): void
    {
        $score = new Score($homeGoals, $awayGoals);

        self::assertSame($homeGoals, $score->homeGoals);
        self::assertSame($awayGoals, $score->awayGoals);
    }

    #[Test]
    public function sumsGoalsForBothTeams(): void
    {
        $score = new Score(4, 1);

        self::assertSame(5, $score->totalGoals());
    }

    #[Test]
    #[DataProvider('negativeValues')]
    public function rejectNegativeGoals(int $homeGoals, int $awayGoals): void
    {
        $this->expectException(InvalidArgumentException::class);

        new Score($homeGoals, $awayGoals);
    }

    /** @return array<string, array{int, int}> */
    public static function validValues(): array
    {
        return ['startZero' => [0, 0], 'tie' => [3, 3], 'homeWinning' => [4, 1]];
    }

    /** @return array<string, array{int, int}> */
    public static function negativeValues(): array
    {
        return ['homeNegative' => [-2, 0], 'awayNegative' => [3, -3], 'bothNegative' => [-1, -5]];
    }
}
