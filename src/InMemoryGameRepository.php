<?php

declare(strict_types=1);

namespace Scoreboard;

final class InMemoryGameRepository implements GameRepository
{
    /** @var array<string, Game> */
    private array $games = [];

    public function save(Game $game): void
    {
        $this->games[$game->id->value] = $game;
    }

    public function find(GameId $gameId): ?Game
    {
        return $this->games[$gameId->value] ?? null;
    }

    public function remove(GameId $gameId): void
    {
        unset($this->games[$gameId->value]);
    }

    /** @return list<Game> */
    public function all(): array
    {
        return array_values($this->games);
    }
}
