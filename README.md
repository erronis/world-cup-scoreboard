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
