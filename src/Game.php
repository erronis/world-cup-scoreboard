<?php

declare(strict_types=1);

namespace Scoreboard;

use InvalidArgumentException;

final readonly class Game
{

    private function __construct(
        public GameId $id,
        public Team $homeTeam,
        public Team $awayTeam,
        public int $startOrder,
        public Score $score
    ) {
        if ($awayTeam->equals($homeTeam)) {
            throw new InvalidArgumentException("Same team cannot play against itself. Got {$homeTeam->code} - {$awayTeam->code}.");
        }
    }

    public static function start(GameId $id, Team $homeTeam, Team $awayTeam, int $startOrder): self
    {
        return new Game($id, $homeTeam, $awayTeam, $startOrder, new Score(0, 0));
    }

    public function withScore(Score $score): self
    {
        return new self($this->id, $this->homeTeam, $this->awayTeam, $this->startOrder, $score);
    }
}
