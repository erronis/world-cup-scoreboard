# World Cup Scoreboard
A small PHP library that keeps live football World Cup scores in memory.

## Requirements and running tests

PHP version: `8.4+`

### For testing
```bash
composer install
vendor/bin/phpunit
```

### Static analysis
```bash
vendor/bin/phpstan analyse src tests --level=max
```

## Design decisions
This library is developed test-first. Tests describe the expected behaviour, including edge cases.

- **Score** reject negative goals, don't set up upper limit - to reflect real world scoring.
- **Team** planned to use ISO country codes as well-known standard, but England, Scotland and Wales play as separate teams and share one ISO code (`GB`). Decided to use FIFA codes instead. Validate only the format (3 letters), not whether the code exists. Team comparision is made only by its code, not name or any other attribute.
- **Game** game is immutable. Updating score creates new `Game` to prevent changing object received from Scoreboard. Prevent creating game with identical teams.
- **Scoreboard** class for library user to interact with. Implements functions like `startGame`, `getSummary`, `updateScore`. Use `GameRepository` interface for easy switch from in-memory solution (`InMemoryGameRepository`). Defines rules: Team already in game can't start new game. Updating score on non existent game throws exception to handle so won't be unnoticed. Lowering game score is possible - we allow it because of VAR and potential corrections of scoring.
- **Scoreboard->startGame()** In future if we would have GameId provided from outside (for example from API response), add GameRepository->find($gameId) before creating new game to prevent restarting existing game. Example situation: temporary API/internet throttle when many repeated requests would return in same time.
