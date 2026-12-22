<?php

declare(strict_types=1);

namespace Scoreboard;

final class Scoreboard
{
    private int $startOrder = 0;

    public function __construct(private readonly GameRepository $gameRepository) {}

    /** @return list<Game> */
    public function getSummary(): array
    {
        $allGames = $this->gameRepository->all();
        return $allGames;
    }

    public function startGame(Team $homeTeam, Team $awayTeam): GameId
    {
        $gameId = GameId::generate();
        $game = Game::start($gameId, $homeTeam, $awayTeam, $this->startOrder++);
        $this->gameRepository->save($game);
        return $gameId;
    }
}
