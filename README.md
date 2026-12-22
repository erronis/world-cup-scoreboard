# World Cup Scoreboard
A small PHP library that keeps live football World Cup scores in memory.

## Getting started

Required PHP 8.4+ and Composer.

```bash
composer install
```

### Run the example from the task:
```bash
php bin/demo.php
```

### Unit testing and static analysis
```bash
vendor/bin/phpunit
vendor/bin/phpstan analyse src tests bin --level=max
```

## Design decisions
This library is developed test-first. Tests describe the expected behaviour, including edge cases.

- **Scoreboard** class for library user to interact with. Implements functions like `startGame`, `getSummary`, `updateScore`, `finishGame`. Use `GameRepository` interface for easy switch from in-memory solution (`InMemoryGameRepository`) to any other implemented.
- **Scoreboard->getSummary()** Games with same score are sorted by when they started (were initialized in code). Considered using timestamp but two games could have identical one.
- **Scoreboard->startGame()**
  - Team already in game can't start new game. Assume same team cannot play two matches at same time.
  - In future if we would have GameId provided from outside (for example from API response), add GameRepository->find($gameId) before creating new game to prevent restarting existing game. Example situation: temporary API/internet throttle when many repeated requests would return in same time.
- **Scoreboard->updateScore()**
  - Updating score on non existent game throws exception to handle so won't be unnoticed.
  - Lowering game score is possible - we allow it because of VAR and potential corrections of scoring.
- **Scoreboard->finishGame()** We idempotently remove game from list - if it doesn't exist just ignore this operation. Why throw error in `updateScore` and not here? From task specification this function removes everything about match - its just cleanup, so in case of duplicate request we can simply ignore it. That said as a downside this approach ignore case when wrong game ID is passed to `finishGame`.
- **Game** game is immutable. Updating score creates new `Game` to prevent changing object received from Scoreboard. Prevent creating game with identical teams.
- **Team** planned to use ISO country codes as well-known standard, but England, Scotland and Wales play as separate teams and share one ISO code (`GB`). Decided to use FIFA codes instead. Validate only the format (3 letters), not whether the code exists. Team comparison is made only by its code, not name or any other attribute.
- **Score** reject negative goals, don't set up upper limit - to reflect real world scoring.

