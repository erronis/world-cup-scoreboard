<?php

declare(strict_types=1);

namespace Scoreboard;

use InvalidArgumentException;

final readonly class Score
{
    public function __construct(public int $homeGoals, public int $awayGoals)
    {
        if ($homeGoals < 0 || $awayGoals < 0) {
            throw new InvalidArgumentException("Goals cannot be negative, got {$homeGoals} and {$awayGoals}.");
        }
    }

    public function totalGoals(): int
    {
        return $this->homeGoals + $this->awayGoals;
    }
}
