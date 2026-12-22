<?php

declare(strict_types=1);

namespace Scoreboard;

interface GameRepository
{
    public function save(Game $game): void;
    public function find(GameId $gameId): ?Game;
    /** Does nothing if the game doesn't exist. */
    public function remove(GameId $gameId): void;
    /** @return list<Game> */
    public function all(): array;
}
