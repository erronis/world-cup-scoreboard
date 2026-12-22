<?php

declare(strict_types=1);

namespace Scoreboard;

use InvalidArgumentException;

final readonly class Team
{
    public string $code;
    public string $name;

    public function __construct(string $code, string $name)
    {
        //ASCII only so dont use mb_* functions.
        $code = strtoupper($code);
        if (strlen($code) !== 3 || !ctype_alpha($code)) {
            throw new InvalidArgumentException("FIFA team codes must be exactly 3 letters long, got {$code}.");
        }
        $this->code = $code;

        $name = trim($name);
        if ($name === '') {
            throw new InvalidArgumentException("Team name must be present, got empty string.");
        }
        $this->name = $name;
    }

    public function equals(Team $other): bool
    {
        return $this->code === $other->code;
    }
}
