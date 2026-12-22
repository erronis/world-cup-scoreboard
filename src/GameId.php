<?php

declare(strict_types=1);

namespace Scoreboard;

final readonly class GameId
{
    public function __construct(public string $value) {}

    public static function generate(): self
    {
        return new GameId(bin2hex(random_bytes(16)));
    }
}
