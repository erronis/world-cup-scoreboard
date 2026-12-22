<?php

declare(strict_types=1);

namespace Scoreboard;

use Scoreboard\Exception\TeamAlreadyPlaying;

final class Scoreboard
{
    private int $startOrder = 0;

    public function __construct(private readonly GameRepository $gameRepository) {}

    /** @return list<Game> */
    public function getSummary(): array
    {
        return $this->gameRepository->all();
    }

    public function startGame(Team $homeTeam, Team $awayTeam): GameId
    {
        $this->assertNotPlaying($homeTeam);
        $this->assertNotPlaying($awayTeam);
        $gameId = GameId::generate();
        $game = Game::start($gameId, $homeTeam, $awayTeam, $this->startOrder++);
        $this->gameRepository->save($game);
        return $gameId;
    }

    private function assertNotPlaying(Team $team): void
    {
        foreach ($this->gameRepository->all() as $game) {
            if ($team->equals($game->awayTeam) || $team->equals($game->homeTeam)) {
                throw new TeamAlreadyPlaying("Team {$team->code} is already in another game.");
            }
        }
    }
}
