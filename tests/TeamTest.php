<?php

declare(strict_types=1);

namespace Scoreboard\Tests;

use Scoreboard\Team;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use InvalidArgumentException;

final class TeamTest extends TestCase
{

    #[Test]
    #[DataProvider('validTeams')]
    public function keepTeamsInformation(string $teamCode, string $teamName): void
    {
        $team = new Team($teamCode, $teamName);

        self::assertSame($teamCode, $team->code);
        self::assertSame($teamName, $team->name);
    }

    #[Test]
    public function uppercaseAndTrimInformation(): void
    {
        $team = new Team('pol', '   Poland ');

        self::assertSame('POL', $team->code);
        self::assertSame('Poland', $team->name);
    }

    #[Test]
    #[DataProvider('invalidCodes')]
    public function rejectInvalidTeamCodes(string $teamCode, string $teamName): void
    {
        $this->expectException(InvalidArgumentException::class);

        new Team($teamCode, $teamName);
    }

    #[Test]
    #[DataProvider('invalidNames')]
    public function rejectInvalidTeamNames(string $teamCode, string $teamName): void
    {
        $this->expectException(InvalidArgumentException::class);

        new Team($teamCode, $teamName);
    }

    #[Test]
    public function compareTeamsOnlyByCode(): void
    {
        $teamPol = new Team('pol', 'Poland');
        $teamPolSecond = new Team('pol', 'Poland second');
        $teamPolFake = new Team('pll', 'Poland');
        $teamAustria = new Team('AUT', 'Austria');

        self::assertTrue($teamPol->equals($teamPolSecond));
        self::assertFalse($teamPol->equals($teamPolFake));
        self::assertFalse($teamPol->equals($teamAustria));
        self::assertTrue($teamPol->equals($teamPol));
    }

    /** @return array<string, array{string, string}> */
    public static function validTeams(): array
    {
        return ['poland' => ['POL', 'Poland'], 'austria' => ['AUT', 'Austria']];
    }

    /** @return array<string, array{string, string}> */
    public static function invalidCodes(): array
    {
        return ['poland' => ['P0L', 'Poland'], 'czechia' => ['CZ', 'Czechia'], 'austria' => ['Austria', 'Austria']];
    }

    /** @return array<string, array{string, string}> */
    public static function invalidNames(): array
    {
        return ['poland' => ['POL', ''], 'austria' => ['AUT', '   ']];
    }
}
