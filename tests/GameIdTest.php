<?php

declare(strict_types=1);

namespace Scoreboard\Tests;

use Scoreboard\GameId;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\Test;

final class GameIdTest extends TestCase
{

    #[Test]
    public function twoGameIdsAreDifferent(): void
    {
        $gameIdOne = GameId::generate();
        $gameIdTwo = GameId::generate();

        self::assertNotSame($gameIdOne->value, $gameIdTwo->value);
    }
}
