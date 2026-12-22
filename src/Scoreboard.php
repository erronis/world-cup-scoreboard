<?php

declare(strict_types=1);

namespace Scoreboard;

use Scoreboard\Exception\TeamAlreadyPlaying;
use Scoreboard\Exception\GameNotFound;

final class Scoreboard
{
    private int $startOrder = 0;

    public function __construct(private readonly GameRepository $gameRepository) {}

    /** @return list<Game> */
    public function getSummary(): array
    {
        $summary = $this->gameRepository->all();
        usort(
            $summary,
            fn(Game $a, Game $b): int =>
            [$b->score->totalGoals(), $b->startOrder] <=> [$a->score->totalGoals(), $a->startOrder]
        );
        return $summary;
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

    public function updateScore(GameId $gameId, Score $score): void
    {
        $game = $this->gameRepository->find($gameId);
        if ($game === null) {
            throw new GameNotFound("Game with id {$gameId->value} not found.");
        }
        // Do not compare new score with previous. Lowering score is possible - we allow it because of VAR and potential corrections of scoring.
        $this->gameRepository->save($game->withScore($score));
    }

    public function finishGame(GameId $gameId): void
    {
        // Idempotent: we remove game from list, and if it dont exist just does nothing.
        $this->gameRepository->remove($gameId);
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
